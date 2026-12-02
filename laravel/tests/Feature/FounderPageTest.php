<?php

namespace Tests\Feature;

use App\Models\CmsLocale;
use App\Models\CmsPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class FounderPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        CmsLocale::query()->firstOrCreate(['code' => 'en'], ['name' => 'English', 'is_enabled' => true, 'is_default' => true]);
    }

    public function test_founder_page_renders_owner_equipment_and_partners(): void
    {
        $this->get('/jean-kizito')->assertOk()
            ->assertSee('Munyarugerero')
            ->assertSee('Multipurpose Drill MD35')
            ->assertSee('Africa Drilling &amp; Exploration Ltd', false)
            ->assertSee('Soil mechanics &amp; geotechnical laboratory', false)
            ->assertSee('"@type":"ProfilePage"', false);
    }

    public function test_founder_page_never_names_other_staff_or_private_cv_details(): void
    {
        $html = $this->get('/jean-kizito')->assertOk()->getContent();
        foreach (['Aline', 'Mukaneza', 'Tuyisenge', 'Rwagashayija', 'Habyarimana', 'Muhawenimana', 'Musonera', 'Uwineza', 'Musabyimana', 'Ryoba', 'Ntawugayumugabo', 'Rugwiro', '1977', 'business@ictonline.com', '+91'] as $needle) {
            $this->assertStringNotContainsStringIgnoringCase($needle, $html, "Founder page must not mention {$needle}.");
        }
    }

    public function test_published_cms_edits_replace_defaults(): void
    {
        Artisan::call('cms:sync-page-fields');
        $translation = CmsPage::query()->where('page_key', 'founder')->firstOrFail()->translations()->where('locale_code', 'en')->firstOrFail();
        $translation->update(['published_fields' => array_merge($translation->published_fields, ['storyQuote' => 'Edited in the CMS'])]);

        $this->get('/jean-kizito')->assertOk()->assertSee('Edited in the CMS');
    }

    public function test_team_page_redirects_and_sitemap_lists_founder_page(): void
    {
        $this->get('/team')->assertRedirect('/jean-kizito')->assertStatus(301);
        $this->get('/sitemap.xml')->assertOk()->assertSee(route('founder'), false);
    }

    public function test_founder_page_is_editable_and_previewable_in_the_cms(): void
    {
        Artisan::call('cms:sync-page-fields');
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'a-long-password-123', 'is_active' => true]);

        $this->actingAs($admin)->get('/admin/pages/founder')->assertOk()->assertSee('Career timeline');
        $this->actingAs($admin)->get('/admin/pages/founder/preview')->assertOk()->assertSee('Munyarugerero');
    }

    public function test_about_page_spotlights_only_the_founder_with_equipment_and_partners(): void
    {
        $html = $this->get('/about')->assertOk()
            ->assertSee('id="our-founder"', false)
            ->assertSee('Multipurpose Drill MD35')
            ->assertSee('id="partners"', false)
            ->assertSee(route('founder'), false)
            ->getContent();
        foreach (['Aline', 'Mukaneza', 'Uwineza', 'Muhawenimana', 'shareholders', 'Experienced people'] as $needle) {
            $this->assertStringNotContainsStringIgnoringCase($needle, $html, "About page must not mention {$needle}.");
        }
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('/team<', false);
    }
}
