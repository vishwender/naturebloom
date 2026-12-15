<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_about_page_links_to_the_shop_and_nursery_directions(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSeeText('Nature Bloom Flower Nursery is an owner-operated nursery')
            ->assertSee(route('shop.index'))
            ->assertSee(route('contact.index').'#directions');
    }
}
