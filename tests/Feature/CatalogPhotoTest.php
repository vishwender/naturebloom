<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogPhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads_without_catalog_photos(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
