<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_lists_products(): void
    {
        Product::create([
            'name' => 'Test Product',
            'desc' => 'Test description',
            'price' => 199.50,
            'image' => '/images/test-product.jpg',
        ]);

        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Test Product')
            ->assertSee('199.5')
            ->assertSee('Test description');
    }
}
