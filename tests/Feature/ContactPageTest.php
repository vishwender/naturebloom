<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_displays_the_form(): void
    {
        $this->get(route('contact.index'))->assertOk()->assertSee('Send message');
    }

    public function test_guest_can_send_a_message(): void
    {
        $data = ContactMessage::factory()->raw();

        $this->post(route('contact.store'), $data)
            ->assertRedirect(route('contact.index'))
            ->assertSessionHas('success', 'Thank you! Your message has been received.');

        $this->assertDatabaseHas('contact_messages', $data);
    }

    public function test_required_fields_are_validated(): void
    {
        $this->from(route('contact.index'))->post(route('contact.store'), [])
            ->assertRedirect(route('contact.index'))
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_invalid_email_is_rejected_and_input_preserved(): void
    {
        $data = ContactMessage::factory()->raw(['email' => 'invalid']);

        $this->from(route('contact.index'))->post(route('contact.store'), $data)
            ->assertSessionHasErrors(['email'])
            ->assertSessionHasInput('message', $data['message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_oversized_fields_are_rejected(): void
    {
        $data = ContactMessage::factory()->raw([
            'name' => str_repeat('a', 256),
            'email' => str_repeat('a', 250).'@example.com',
            'phone' => str_repeat('1', 21),
            'subject' => str_repeat('a', 256),
            'message' => str_repeat('a', 5001),
        ]);

        $this->post(route('contact.store'), $data)
            ->assertSessionHasErrors(['name', 'email', 'phone', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_repeated_submissions_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('contact.store'), [])->assertStatus(302);
        }

        $this->post(route('contact.store'), [])->assertStatus(429);
        $this->assertDatabaseCount('contact_messages', 0);
    }
}
