<?php

namespace Tests\Feature;

use App\Models\CmsPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsPageEditorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed explicitly: $seed only applies when the test database is first built.
        $this->seed();
    }

    private function admin(): User
    {
        return User::create(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'a-long-password-123', 'is_active' => true]);
    }

    /** Submit the page form the way the browser does: only the fields the editor shows. */
    private function editorPayload(string $pageKey, array $overrides = []): array
    {
        $fields = CmsPage::query()->where('page_key', $pageKey)->with('translations')->first()->draftFields('en');
        $payload = [];
        foreach ($fields as $key => $value) {
            if (in_array($key, ['canonicalUrl', 'preloadImage', 'homeSections', 'structuredData'], true)) {
                continue;
            }
            $payload[$key] = is_array($value) ? json_encode($value) : $value;
        }

        return array_replace($payload, $overrides);
    }

    public function test_publishing_a_page_keeps_hidden_canonical_url_and_preload_image(): void
    {
        $before = CmsPage::query()->where('page_key', 'services')->with('translations')->first()->draftFields('en');
        $this->assertNotEmpty($before['canonicalUrl'] ?? null);

        $this->actingAs($this->admin())
            ->post('/admin/pages/services/publish', ['fields' => $this->editorPayload('services', ['pageTitle' => 'Services title edited'])])
            ->assertRedirect();

        $after = CmsPage::query()->where('page_key', 'services')->with('translations')->first();
        $this->assertSame($before['canonicalUrl'], $after->publishedFields('en')['canonicalUrl']);
        $this->assertSame($before['preloadImage'] ?? null, $after->publishedFields('en')['preloadImage'] ?? null);
        $this->assertSame('Services title edited', $after->publishedFields('en')['pageTitle']);
    }

    public function test_page_editor_uses_plain_labels_and_hides_technical_fields(): void
    {
        $this->actingAs($this->admin())->get('/admin/pages/home')
            ->assertOk()
            ->assertSee('Browser tab and Google title')
            ->assertSee('data-page-image-picker', false)
            ->assertSee('data-media-dialog', false)
            ->assertSee('data-picker-upload', false)
            ->assertSee('Search &amp; sharing', false)
            ->assertDontSee('name="fields[canonicalUrl]"', false)
            ->assertDontSee('name="fields[preloadImage]"', false)
            ->assertDontSee('Og Image');
    }

    public function test_uploaded_page_image_is_added_to_the_media_library(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin())->postJson('/admin/media', [
            'files' => [UploadedFile::fake()->createWithContent('homepage.gif', base64_decode('R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs='))],
        ]);

        $response->assertOk()->assertJsonPath('items.0.name', 'homepage.gif');
        $value = $response->json('items.0.value');
        $this->assertStringStartsWith('storage/cms/', $value);
        Storage::disk('public')->assertExists(substr($value, strlen('storage/')));
    }
}
