<?php

namespace Tests\Feature;

use App\Models\CmsLocale;
use App\Models\CmsPage;
use App\Models\CmsPageTranslation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_public_page_renders_the_main_navigation_landmark(): void
    {
        foreach ([
            '/', '/about', '/services', '/projects', '/jean-kizito', '/partners', '/gallery',
            '/blog', '/blog/why-ground-investigation-comes-first', '/activities', '/contact',
        ] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('aria-label="Main navigation"', false);
        }
    }

    public function test_unknown_page_uses_the_branded_not_found_view(): void
    {
        $this->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('Go to Home')
            ->assertSee('name="robots" content="noindex"', false);
    }

    public function test_home_principles_focus_on_engineering_and_reliable_delivery(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Engineering excellence.')
            ->assertSee('Lasting impact.')
            ->assertSee('A trusted engineering partner')
            ->assertSee('Reliable engineering delivery')
            ->assertDontSee('Quality that serves society');
    }

    public function test_home_principles_migration_updates_existing_cms_copy(): void
    {
        CmsLocale::query()->firstOrCreate(
            ['code' => 'en'],
            ['name' => 'English', 'is_enabled' => true, 'is_default' => true],
        );
        $page = CmsPage::query()->create(['page_key' => 'home']);
        $legacyFields = [
            'principlesHeading' => 'Technical purpose.',
            'principlesAccentHeading' => 'Human value.',
            'principlesIntro' => 'GECO Africa’s vision, objective and motto guide the company’s work and the way it serves clients.',
            'companyPrinciples' => [
                ['title' => 'A premier engineering voice', 'text' => 'To become a premier Rwandan, African and international think tank on geotechnical engineering, infrastructure projects and service provision.'],
                ['title' => 'Quality that serves society', 'text' => 'To improve society through the quality of our work, and spread our technical expertise and human values to the whole world.'],
            ],
        ];
        $translation = CmsPageTranslation::query()->create([
            'page_id' => $page->id,
            'locale_code' => 'en',
            'draft_fields' => $legacyFields,
            'published_fields' => $legacyFields,
            'published_at' => now(),
        ]);

        $migration = require database_path('migrations/2026_12_30_000001_update_home_principles_copy.php');
        $migration->up();

        $publishedFields = $translation->fresh()->published_fields;
        $this->assertSame('Engineering excellence.', $publishedFields['principlesHeading']);
        $this->assertSame('Lasting impact.', $publishedFields['principlesAccentHeading']);
        $this->assertSame('A trusted engineering partner', $publishedFields['companyPrinciples'][0]['title']);
        $this->assertSame('Reliable engineering delivery', $publishedFields['companyPrinciples'][1]['title']);
    }

    public function test_standalone_server_error_view_renders_without_the_site_layout(): void
    {
        $this->view('errors.500')
            ->assertSee('We’re having trouble loading this page.')
            ->assertSee('href="/"', false)
            ->assertDontSee('primary-navigation');
    }
}
