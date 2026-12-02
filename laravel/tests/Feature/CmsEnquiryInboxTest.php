<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsEnquiryInboxTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'a-long-password-123', 'is_active' => true]);
    }

    private function enquiry(array $attributes): ContactMessage
    {
        $enquiry = ContactMessage::create(array_merge(['name' => 'Sender', 'email' => 's@example.com', 'phone' => '+250 788 000 111', 'service' => 'Geotechnical engineering', 'message' => 'Hello'], $attributes));
        $enquiry->status = $attributes['status'] ?? 'new';
        $enquiry->save();

        return $enquiry;
    }

    public function test_list_shows_a_short_preview_and_the_detail_page_shows_the_full_message(): void
    {
        $long = str_repeat('We manufacture road construction machinery in India. ', 30).'THE-VERY-END';
        $enquiry = $this->enquiry(['name' => 'Dhaval Pandya', 'message' => $long]);

        $this->actingAs($this->admin)->get('/admin/enquiries')->assertOk()
            ->assertSee('Dhaval Pandya')
            ->assertDontSee('THE-VERY-END')
            ->assertSee(route('admin.enquiries.show', $enquiry), false);

        $this->get(route('admin.enquiries.show', $enquiry))->assertOk()
            ->assertSee('THE-VERY-END')
            ->assertSee('mailto:s@example.com?subject=', false)
            ->assertSee('https://wa.me/250788000111', false);
    }

    public function test_spam_leaves_the_inbox_but_stays_under_the_spam_tab(): void
    {
        $spam = $this->enquiry(['name' => 'Advertiser']);
        $this->enquiry(['name' => 'Real Client']);

        $this->actingAs($this->admin)->put(route('admin.enquiries.update', $spam), ['status' => 'spam', 'admin_note' => 'Advert'])->assertSessionHasNoErrors();
        $this->assertSame('spam', $spam->fresh()->status);

        $this->get('/admin/enquiries')->assertOk()->assertSee('Real Client')->assertDontSee('Advertiser');
        $this->get('/admin/enquiries?status=spam')->assertOk()->assertSee('Advertiser')->assertDontSee('Real Client');
    }

    public function test_search_filters_by_name_email_or_message(): void
    {
        $this->enquiry(['name' => 'Claudine', 'message' => 'Soil testing in Kicukiro']);
        $this->enquiry(['name' => 'Eric', 'message' => 'Road design question']);

        $this->actingAs($this->admin)->get('/admin/enquiries?q=Kicukiro')->assertOk()->assertSee('Claudine')->assertDontSee('Eric');
    }

    public function test_pages_list_shows_real_public_addresses(): void
    {
        $this->actingAs($this->admin)->get('/admin/pages')->assertOk()->assertSee('/jean-kizito')->assertDontSee('<code>/founder</code>', false);
    }
}
