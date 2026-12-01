<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_see_the_public_landing_page(): void
    {
        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertSeeText('De la réception à la vente,')
            ->assertSeeText('Essentiel')
            ->assertSeeText('Croissance')
            ->assertSeeText('Entreprise')
            ->assertSeeText('Tarif à venir')
            ->assertSee('data-testimonials-viewport', false)
            ->assertSee(route('register'))
            ->assertSee(route('login'));
    }
}
