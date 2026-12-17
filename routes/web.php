<?php

use App\Livewire\ActualiteDetailPage;
use App\Livewire\ActualitesPage;
use App\Livewire\AdhesionPage;
use App\Livewire\AgendaPage;
use App\Livewire\GaleriePage;
use App\Livewire\ResourcesPage;
use App\Livewire\NewsletterPage;
use App\Livewire\FaqPage;
use App\Http\Controllers\ResourceDownloadController;
use App\Livewire\MediasPage;
use App\Livewire\CongresPage;
use App\Livewire\ConferencesPage;
use App\Livewire\EventDetailPage;
use App\Models\Event;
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
Route::get('/recherche', \App\Livewire\SearchPage::class)->name('search');
Route::get('/sitemap.xml', \App\Http\Controllers\SitemapController::class)->name('sitemap');
Route::get('/newsletter/desabonnement/{token}', function (string $token) {
    $subscriber = App\Models\NewsletterSubscriber::where('unsubscribe_token', $token)->first();
    $subscriber?->update(['status' => 'unsubscribed', 'unsubscribed_at' => now()]);

    return view('newsletter-unsubscribe', ['done' => (bool) $subscriber]);
})->name('newsletter.unsubscribe');
Route::get('/adhesion', AdhesionPage::class)->name('adhesion');
Route::get('/admin/membership-applications/{application}/documents/{document}', function (MembershipApplication $application, string $document) {
    if (! auth()->check()) {
        return redirect()->guest(route('filament.admin.auth.login'));
    }

    // Pièces d'identité, CV… : réservé aux rôles ayant accès aux adhésions (config/roles.php).
    abort_unless(auth()->user()->can('view', $application), 403);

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
foreach (\App\Livewire\InstitutionalPage::PAGES as $institutionalSlug) {
    Route::get("/$institutionalSlug", \App\Livewire\InstitutionalPage::class)->defaults('slug', $institutionalSlug)->name($institutionalSlug);
}
Route::get('/mentions-legales', \App\Livewire\LegalPage::class)->defaults('slug', 'mentions-legales')->name('mentions-legales');
Route::get('/politique-confidentialite', \App\Livewire\LegalPage::class)->defaults('slug', 'politique-confidentialite')->name('politique-confidentialite');
Route::get('/plan-du-site', \App\Livewire\SitemapPage::class)->name('plan-du-site');

Route::get('/actualites', ActualitesPage::class)->defaults('slug', 'actualites')->name('navigation.actualites');
Route::get('/actualites/{slug}', ActualiteDetailPage::class)->name('actualites.show');

Route::get('/agenda', AgendaPage::class)->defaults('slug', 'agenda')->name('navigation.agenda');
Route::get('/conferences', ConferencesPage::class)->defaults('slug', 'conferences')->name('navigation.conferences');
Route::get('/congres', CongresPage::class)->defaults('slug', 'congres')->name('navigation.congres');
Route::get('/medias', MediasPage::class)->defaults('slug', 'medias')->name('navigation.medias');
Route::get('/galerie', GaleriePage::class)->defaults('slug', 'galerie')->name('navigation.galerie');
foreach (['bibliotheque', 'documents', 'rapports-annuels', 'donnees'] as $resSlug) {
    Route::get("/$resSlug", ResourcesPage::class)->defaults('slug', $resSlug)->name("navigation.$resSlug");
}
Route::get('/newsletter', NewsletterPage::class)->defaults('slug', 'newsletter')->name('navigation.newsletter');
Route::get('/faq', FaqPage::class)->defaults('slug', 'faq')->name('navigation.faq');
Route::get('/ressources/telecharger/{document}', ResourceDownloadController::class)->name('resources.download');
Route::get('/ressources/lire/{document}', [ResourceDownloadController::class, 'read'])->name('resources.read');
Route::get('/evenements/{slug}', EventDetailPage::class)->name('events.show');

foreach (['articles', 'ouvrages', 'revue', 'actes', 'rapports', 'working-papers', 'policy-briefs'] as $pubSlug) {
    Route::get("/$pubSlug", \App\Livewire\PublicationsPage::class)->defaults('slug', $pubSlug)->name("navigation.$pubSlug");
}
foreach (['bourses', 'stages', 'fellowships', 'appels-projets', 'appels-communications', 'carrieres'] as $oppSlug) {
    Route::get("/$oppSlug", \App\Livewire\OpportunitiesPage::class)->defaults('slug', $oppSlug)->name("navigation.$oppSlug");
}
Route::get('/admin/opportunity-applications/{application}/{kind}', function (\App\Models\OpportunityApplication $application, string $kind) {
    if (! auth()->check()) {
        return redirect()->guest(route('filament.admin.auth.login'));
    }

    abort_unless(auth()->user()->can('view', $application), 403);

    abort_unless(in_array($kind, ['cv', 'document'], true), 404);

    $path = $application->{$kind.'_path'};
    abort_unless($path && Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->download($path, $application->{$kind.'_name'} ?: basename($path));
})->name('admin.opportunity-applications.file');
Route::get('/admin/collaboration-requests/{collaborationRequest}/fichier', function (\App\Models\CollaborationRequest $collaborationRequest) {
    if (! auth()->check()) {
        return redirect()->guest(route('filament.admin.auth.login'));
    }

    abort_unless(auth()->user()->can('view', $collaborationRequest), 403);

    $path = $collaborationRequest->attachment_path;
    abort_unless($path && str_starts_with($path, 'collaboration-requests/'.$collaborationRequest->id.'/') && Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->download($path, $collaborationRequest->attachment_name ?: basename($path));
})->name('admin.collaboration-requests.file');
Route::get('/publication/{slug}', \App\Livewire\PublicationDetailPage::class)->name('publications.show');
Route::get('/opportunite/{slug}', \App\Livewire\OpportunityDetailPage::class)->name('opportunities.show');
Route::get('/publication/{publication}/telecharger', [\App\Http\Controllers\PublicationFileController::class, 'download'])->name('publications.download');
Route::get('/publication/{publication}/lire', [\App\Http\Controllers\PublicationFileController::class, 'read'])->name('publications.read');
Route::get('/evenements/{slug}/calendrier.ics', function (string $slug) {
    $event = Event::published()->where('slug', $slug)->firstOrFail();

    return response($event->toIcs(), 200, [
        'Content-Type' => 'text/calendar; charset=utf-8',
        'Content-Disposition' => 'attachment; filename="'.$event->slug.'.ics"',
    ]);
})->name('events.ics');

foreach (['axes-recherche', 'equipes-recherche', 'observatoires'] as $resInfoSlug) {
    Route::get("/$resInfoSlug", \App\Livewire\ResearchInfoPage::class)->defaults('slug', $resInfoSlug)->name("navigation.$resInfoSlug");
}
Route::get('/programmes', \App\Livewire\ProgramsPage::class)->defaults('slug', 'programmes')->name('navigation.programmes');
Route::get('/projets', \App\Livewire\ProjectsPage::class)->defaults('slug', 'projets')->name('navigation.projets');
Route::get('/chercheurs', \App\Livewire\ResearchersPage::class)->defaults('slug', 'chercheurs')->name('navigation.chercheurs');
Route::get('/chercheur/{slug}', \App\Livewire\ResearcherDetailPage::class)->name('researchers.show');
Route::get('/programme/{slug}', \App\Livewire\ProgramDetailPage::class)->name('programs.show');
Route::get('/projet/{slug}', \App\Livewire\ProjectDetailPage::class)->name('projects.show');
foreach (['formations', 'certificats', 'mentorat', 'ateliers', 'seminaires', 'ecoles-terrain', 'webinaires'] as $trainingSlug) {
    Route::get("/$trainingSlug", \App\Livewire\TrainingsPage::class)->defaults('slug', $trainingSlug)->name("navigation.$trainingSlug");
}
Route::get('/formation/{slug}', \App\Livewire\TrainingDetailPage::class)->name('trainings.show');
foreach (['etudes', 'audits', 'evaluation', 'appui-technique', 'sauvegardes', 'dechets', 'climat', 'recherche-action', 'savoirs-endogenes', 'sensibilisation', 'politiques-publiques', 'histoires-impact'] as $entrySlug) {
    Route::get("/$entrySlug", \App\Livewire\EntriesPage::class)->defaults('slug', $entrySlug)->name("navigation.$entrySlug");
}
Route::get('/initiative/{slug}', \App\Livewire\EntryDetailPage::class)->name('entries.show');

foreach (array_diff(array_keys(config('navigation')), [
    'articles', 'ouvrages', 'revue', 'actes', 'rapports', 'working-papers', 'policy-briefs',
    'bourses', 'stages', 'fellowships', 'appels-projets', 'appels-communications', 'carrieres',
    'actualites',
    'agenda',
    'conferences',
    'congres',
    'medias',
    'galerie',
    'bibliotheque',
    'documents',
    'rapports-annuels',
    'donnees',
    'newsletter',
    'faq',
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
    'axes-recherche', 'equipes-recherche', 'observatoires', 'programmes', 'projets', 'chercheurs',
    'formations', 'certificats', 'mentorat', 'ateliers', 'seminaires', 'ecoles-terrain', 'webinaires',
    'etudes', 'audits', 'evaluation', 'appui-technique', 'sauvegardes', 'dechets', 'climat',
    'recherche-action', 'savoirs-endogenes', 'sensibilisation', 'politiques-publiques', 'histoires-impact',
]) as $slug) {
    Route::get("/{$slug}", NavigationPage::class)
        ->defaults('slug', $slug)
        ->name("navigation.{$slug}");
}

// Adresse inconnue : passe par le groupe « web » (session, langue choisie) avant d'afficher la page 404.
Route::fallback(fn () => abort(404));
