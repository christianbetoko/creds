<?php

use App\Livewire\AdhesionPage;
use App\Livewire\AncrageUNIKINPage;
use App\Livewire\BailleursPage;
use App\Livewire\CentresPage;
use App\Livewire\ContactPage;
use App\Livewire\EquipePage;
use App\Livewire\GouvernancePage;
use App\Livewire\HistoriquePage;
use App\Livewire\HomePage;
use App\Livewire\InstitutionsPage;
use App\Livewire\MissionPage;
use App\Livewire\NavigationPage;
use App\Livewire\ONGPage;
use App\Livewire\PresentationPage;
use App\Livewire\ReseauxPage;
use App\Livewire\SecteurPrivePage;
use App\Livewire\UniversitesPage;
use App\Livewire\VisionPage;
use App\Models\MembershipApplication;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', HomePage::class)->name('home');
Route::get('/contact', ContactPage::class)->name('contact');
Route::get('/adhesion', AdhesionPage::class)->name('adhesion');
Route::get('/admin/membership-applications/{application}/documents/{document}', function (MembershipApplication $application, string $document) {
    if (! auth()->check()) {
        return redirect()->guest(route('filament.admin.auth.login'));
    }

    abort_unless(ctype_digit($document), 404);

    $attachment = array_values($application->documents ?? [])[(int) $document] ?? null;
    $path = $attachment['path'] ?? null;
    $applicationDirectory = 'membership-applications/'.(string) $application->getKey().'/';

    abort_unless(
        is_string($path)
            && str_starts_with($path, $applicationDirectory)
            && Storage::disk('local')->exists($path),
        404,
    );

    $stream = Storage::disk('local')->readStream($path);
    abort_unless(is_resource($stream), 404);

    return response()->streamDownload(function () use ($stream): void {
        try {
            fpassthru($stream);
        } finally {
            fclose($stream);
        }
    }, basename($attachment['name'] ?? $path));
})->name('admin.membership-applications.documents.download');

Route::get('/presentation', PresentationPage::class)->defaults('slug', 'presentation')->name('presentation');
Route::get('/vision', VisionPage::class)->defaults('slug', 'vision')->name('vision');
Route::get('/mission', MissionPage::class)->defaults('slug', 'mission')->name('mission');
Route::get('/historique', HistoriquePage::class)->defaults('slug', 'historique')->name('historique');
Route::get('/ancrage-unikin', AncrageUNIKINPage::class)->defaults('slug', 'ancrage-unikin')->name('ancrage-unikin');
Route::get('/gouvernance', GouvernancePage::class)->defaults('slug', 'gouvernance')->name('gouvernance');
Route::get('/equipe', EquipePage::class)->defaults('slug', 'equipe')->name('equipe');
Route::get('/universites', UniversitesPage::class)->defaults('slug', 'universites')->name('universites');
Route::get('/centres', CentresPage::class)->defaults('slug', 'centres')->name('centres');
Route::get('/institutions', InstitutionsPage::class)->defaults('slug', 'institutions')->name('institutions');
Route::get('/ong', ONGPage::class)->defaults('slug', 'ong')->name('ong');
Route::get('/bailleurs', BailleursPage::class)->defaults('slug', 'bailleurs')->name('bailleurs');
Route::get('/secteur-prive', SecteurPrivePage::class)->defaults('slug', 'secteur-prive')->name('secteur-prive');
Route::get('/reseaux', ReseauxPage::class)->defaults('slug', 'reseaux')->name('reseaux');

foreach (array_diff(array_keys(config('navigation')), [
    'presentation',
    'vision',
    'mission',
    'historique',
    'ancrage-unikin',
    'gouvernance',
    'equipe',
    'universites',
    'centres',
    'institutions',
    'ong',
    'bailleurs',
    'secteur-prive',
    'reseaux',
]) as $slug) {
    Route::get("/{$slug}", NavigationPage::class)
        ->defaults('slug', $slug)
        ->name("navigation.{$slug}");
}
