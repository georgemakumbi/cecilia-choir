<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_send_a_contact_message(): void
    {
        $this->post(route('contact.store'), [
            'full_name' => 'Amina Nambasa',
            'email' => 'amina@example.com',
            'phone' => '+256700123456',
            'subject' => 'Choir membership information',
            'message' => 'Please share information about joining the choir.',
        ])
            ->assertRedirect(route('contact.create'))
            ->assertSessionHas('status', 'Thank you. Your message has been received.');

        $this->assertDatabaseHas('contact_messages', [
            'full_name' => 'Amina Nambasa',
            'email' => 'amina@example.com',
            'subject' => 'Choir membership information',
            'message' => 'Please share information about joining the choir.',
        ]);
    }
}
