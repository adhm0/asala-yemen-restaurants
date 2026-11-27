<?php

namespace Tests\Feature\Controllers;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_submission_creates_message_and_redirects(): void
    {
        $this->post('/contact', [
            'name' => 'Sara',
            'email' => 'sara@example.com',
            'phone' => '+966 55 000 0000',
            'subject' => 'Booking',
            'message' => 'Table for six on Friday.',
        ])
            ->assertRedirect()
            ->assertSessionHas('status', 'message-sent');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'sara@example.com',
            'message' => 'Table for six on Friday.',
        ]);
    }

    public function test_invalid_submission_is_rejected(): void
    {
        $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => '',
        ])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertSame(0, ContactMessage::count());
    }
}
