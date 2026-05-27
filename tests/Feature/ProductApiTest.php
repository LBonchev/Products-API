<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_can_list_products()
    {
        $response = $this->getJson('/api/products');

        $response->dump();

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'links',
                'current_page',
                'total',
                'per_page'
            ]);
    }
}
