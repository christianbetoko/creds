<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\NewsletterSubscriber;
use App\Models\ResourceDocument;
use App\Models\StaticPage;
use Livewire\Livewire;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ResourcesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        StaticPage::syncFromConfig();
    }

    public function test_resource_pages_render_and_filter(): void
    {
        ResourceDocument::create(['type' => 'rapport_annuel', 'title' => 'Rapport 2026 test', 'year' => 2026, 'is_published' => true]);
        ResourceDocument::create(['type' => 'guide', 'title' => 'Guide caché', 'is_published' => false]);
        ResourceDocument::create(['type' => 'guide', 'title' => 'Guide méthodo', 'is_published' => true]);

        $this->get('/rapports-annuels')->assertOk()->assertSee('Rapport 2026 test')->assertDontSee('Guide métho');
        $this->get('/documents')->assertOk()->assertSee('Guide méthodo')->assertDontSee('Guide caché');
        $this->get('/donnees')->assertOk();
        $this->get('/bibliotheque?q=méthodo')->assertOk()->assertSee('Guide méthodo')->assertDontSee('Rapport 2026 test');
    }

    public function test_custom_document_type_appears_in_its_section(): void
    {
        \App\Models\DocumentType::create(['slug' => 'brochure', 'name' => 'Brochure test', 'section' => 'documents']);
        ResourceDocument::create(['type' => 'brochure', 'title' => 'Ma brochure', 'is_published' => true]);

        $this->get('/documents')->assertOk()->assertSee('Ma brochure')->assertSee('Brochure test');
        $this->get('/rapports-annuels')->assertOk()->assertDontSee('Ma brochure');
        $this->get('/bibliotheque')->assertOk()->assertSee('Ma brochure');
    }

    public function test_pdf_can_be_read_inline(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        \Illuminate\Support\Facades\Storage::disk('public')->put('library/a.pdf', '%PDF-1.4 test');
        $doc = ResourceDocument::create(['type' => 'guide', 'title' => 'Lisible', 'file' => 'library/a.pdf', 'is_published' => true]);

        $this->get('/documents')->assertOk()->assertSee('Lire en ligne');
        $this->get(route('resources.read', $doc))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertSame(0, $doc->fresh()->downloads);

        $doc->update(['is_published' => false]);
        $this->get(route('resources.read', $doc))->assertNotFound();
    }

    public function test_download_counts_and_hides_unpublished(): void
    {
        $doc = ResourceDocument::create(['type' => 'guide', 'title' => 'G', 'url' => 'https://example.org/x', 'is_published' => true]);
        $this->get(route('resources.download', $doc))->assertRedirect('https://example.org/x');
        $this->assertSame(1, $doc->fresh()->downloads);

        $doc->update(['is_published' => false]);
        $this->get(route('resources.download', $doc))->assertNotFound();
    }

    public function test_faq_lists_published_only(): void
    {
        Faq::create(['question' => 'Visible ?', 'answer' => 'Oui', 'is_published' => true]);
        Faq::create(['question' => 'Masquée ?', 'answer' => 'Non', 'is_published' => false]);

        $this->get('/faq')->assertOk()->assertSee('Visible ?')->assertDontSee('Masquée ?');
    }

    public function test_faq_category_filter(): void
    {
        $a = \App\Models\FaqCategory::create(['name' => 'Cat A']);
        $b = \App\Models\FaqCategory::create(['name' => 'Cat B']);
        Faq::create(['faq_category_id' => $a->id, 'question' => 'QA ?', 'answer' => 'x']);
        Faq::create(['faq_category_id' => $b->id, 'question' => 'QB ?', 'answer' => 'x']);

        $this->get('/faq')->assertSee('Cat A')->assertSee('Cat B');
        $this->get('/faq?categorie='.$a->id)->assertSee('QA ?')->assertDontSee('QB ?');
    }

    public function test_newsletter_subscription(): void
    {
        $this->get('/newsletter')->assertOk();

        Livewire::test(\App\Livewire\NewsletterPage::class, ['slug' => 'newsletter'])
            ->set('email', 'Abo@Example.org')->call('subscribe')->assertSet('submitted', true);
        Livewire::test(\App\Livewire\NewsletterPage::class, ['slug' => 'newsletter'])
            ->set('email', 'abo@example.org')->call('subscribe');

        $this->assertSame(1, NewsletterSubscriber::count());
        $this->assertSame('abo@example.org', NewsletterSubscriber::first()->email);

        Livewire::test(\App\Livewire\NewsletterPage::class, ['slug' => 'newsletter'])
            ->set('email', 'bot@example.org')->set('website', 'x')->call('subscribe');
        $this->assertSame(1, NewsletterSubscriber::count());
    }
}
