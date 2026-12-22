<?php

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('it shows a product description', function () {
    $product = Product::create([
        'name' => 'Keyboard',
        'price' => 99.99,
        'description' => 'Mechanical keyboard',
    ]);

    $response = $this->get(route('products.show', $product));

    $response->assertOk();
    $response->assertSee('Mechanical keyboard');
});

test('it updates a product description', function () {
    $product = Product::create([
        'name' => 'Keyboard',
        'price' => 99.99,
        'description' => 'Old description',
    ]);

    $response = $this->put(route('products.update', $product), [
        'name' => 'Gaming keyboard',
        'price' => 129.99,
        'description' => 'New description',
    ]);

    $response->assertRedirect(route('products.index'));
    expect($product->refresh()->description)->toBe('New description');
});
