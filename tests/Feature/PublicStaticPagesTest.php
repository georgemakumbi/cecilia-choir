<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicStaticPagesTest extends TestCase
{
    public function test_about_page_renders_for_visitors(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('About the choir')
            ->assertSee('Kampala, Uganda');
    }

    public function test_contact_page_renders_a_public_message_form(): void
    {
        $this->get(route('contact.create'))
            ->assertOk()
            ->assertSee('Send a message to St. Cecilia Choir.')
            ->assertSee(route('contact.store'));
    }
}
