<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_submitted_details_newest_first_and_escaped(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $olderMessage = ContactMessage::factory()->create();
        $submission = ContactMessage::factory()->raw([
            'name' => 'Nursery Customer',
            'email' => 'customer@example.test',
            'phone' => '+91 90000 00000',
            'subject' => 'Delivery enquiry',
            'message' => 'Can you deliver <plants> to my address?',
        ]);

        $this->post(route('contact.store'), $submission)->assertRedirect(route('contact.index'));

        $this->actingAs($admin)->get(route('admin.contact-messages.index'))
            ->assertOk()
            ->assertSeeInOrder([$submission['subject'], $olderMessage->subject])
            ->assertSee($submission['name'])
            ->assertSee($submission['email'])
            ->assertSee($submission['phone'])
            ->assertSee($submission['message'])
            ->assertDontSee($submission['message'], false);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.contact-messages.index'))->assertRedirect(route('admin.login'));
    }

    public function test_customer_cannot_read_contact_messages(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);

        $this->actingAs($customer)->get(route('admin.contact-messages.index'))->assertForbidden();
    }
}
