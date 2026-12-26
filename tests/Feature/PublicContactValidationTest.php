<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicContactValidationTest extends TestCase
{
    public function test_contact_form_rejects_an_invalid_email_and_missing_message(): void
    {
        $this->from(route('contact.create'))
            ->post(route('contact.store'), [
                'full_name' => 'Amina Nambasa',
                'email' => 'not-an-email',
                'subject' => 'A question',
            ])
            ->assertRedirect(route('contact.create'))
            ->assertSessionHasErrors([
                'email' => 'The email field must be a valid email address.',
                'message' => 'The message field is required.',
            ]);
    }
}
