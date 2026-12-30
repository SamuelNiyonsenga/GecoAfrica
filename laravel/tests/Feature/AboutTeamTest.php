<?php

namespace Tests\Feature;

use App\Models\CmsContentEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutTeamTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_displays_cms_team_cards_by_group_without_a_founder_card(): void
    {
        $this->teamMember('jean-kizito', 'core', ['name' => 'MUNYARUGERERO Jean Kizito']);
        $this->teamMember('aline-test', 'core', [
            'name' => 'Aline Card Test',
            'shortName' => 'Aline Card Test',
            'role' => 'Technical Manager',
            'image' => 'images/team/aline-mukaneza.png',
            'qualification' => 'Civil Engineer',
            'bio' => 'A card biography managed in the CMS.',
            'experience' => '15 years of experience',
            'expertise' => ['Highway design', 'Project supervision'],
            'cv' => 'assets/cv/aline-mukaneza.pdf',
            'socialLinks' => [['label' => 'LinkedIn', 'url' => 'https://example.com/aline']],
        ]);
        $this->teamMember('support-test', 'supporting', [
            'name' => 'Supporting Card Test',
            'role' => 'Geology Expert',
        ]);

        $response = $this->get('/about')->assertOk()
            ->assertSee('Core team')
            ->assertSee('Supporting team')
            ->assertSee('Aline Card Test')
            ->assertSee('Technical Manager')
            ->assertSee('Civil Engineer')
            ->assertSee('A card biography managed in the CMS.')
            ->assertSee('class="about-team-portrait has-photo"', false)
            ->assertSee('15 years of experience')
            ->assertSee('Highway design')
            ->assertSee('More about Aline Card Test')
            ->assertSee('data-reveal', false)
            ->assertSee('href="https://example.com/aline"', false)
            ->assertSee('href="'.asset('assets/cv/aline-mukaneza.pdf').'"', false)
            ->assertSee('Supporting Card Test');

        $html = $response->getContent();
        $this->assertLessThan(strpos($html, 'Supporting team'), strpos($html, 'Core team'));
        $this->assertSame(2, substr_count($html, 'class="about-team-card"'));
        $this->assertStringNotContainsString('MUNYARUGERERO Jean Kizito</h4>', $html);
    }

    public function test_cms_exposes_team_fields_and_rejects_non_web_profile_urls(): void
    {
        $admin = User::create([
            'name' => 'CMS Admin',
            'email' => 'team-admin@example.com',
            'password' => 'a-long-password-123',
            'is_active' => true,
        ]);
        $member = $this->teamMember('editable-team-member', 'core', ['name' => 'Editable Team Member']);

        $this->actingAs($admin)
            ->get(route('admin.content.edit', ['team', $member]))
            ->assertOk()
            ->assertSee('Position / professional title')
            ->assertSee('Social and professional links');

        $this->get(route('admin.content.index', 'team'))
            ->assertOk()
            ->assertSee('href="'.route('admin.content.index', 'team').'"', false)
            ->assertSee('href="'.route('about').'#our-team"', false);

        $this->put(route('admin.content.update', ['team', $member]), [
            'slug' => 'editable-team-member',
            'sort_order' => 0,
            'group_key' => 'core',
            'fields' => [
                'name' => 'Editable Team Member',
                'socialLinks' => json_encode([['label' => 'Profile', 'url' => 'javascript:alert(1)']]),
            ],
        ])->assertSessionHasErrors('fields.socialLinks');

        $this->put(route('admin.content.update', ['team', $member]), [
            'slug' => 'editable-team-member',
            'sort_order' => 0,
            'group_key' => 'core',
            'fields' => [
                'name' => 'Editable Team Member',
                'socialLinks' => json_encode([['label' => 'LinkedIn', 'url' => 'https://example.com/member']]),
            ],
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(
            [['label' => 'LinkedIn', 'url' => 'https://example.com/member']],
            $member->fresh()->draftFields('en')['socialLinks']
        );
    }

    private function teamMember(string $slug, string $group, array $fields): CmsContentEntry
    {
        $entry = CmsContentEntry::create([
            'type' => 'team_member',
            'slug' => $slug,
            'group_key' => $group,
            'status' => 'published',
            'published_at' => now(),
            'sort_order' => 10,
        ]);
        $entry->translations()->create([
            'locale_code' => 'en',
            'draft_fields' => $fields,
            'published_fields' => $fields,
        ]);

        return $entry;
    }
}
