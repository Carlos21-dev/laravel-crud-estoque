<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    private function productData(): array
    {
        return [
            'name' => 'Monitor',
            'quantity' => 5,
            'description' => 'Monitor 24 polegadas',
            'price' => 899.90,
        ];
    }

    public function test_can_create_product(): void
    {
        $data = $this->productData();

        $response = $this->post(route('products.store'), $data);

        $response->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', $data);
    }

    public function test_can_list_products(): void
    {
        Product::create($this->productData());

        $response = $this->get(route('products.index'));

        $response->assertOk();
        $response->assertSee('Monitor');
    }

    public function test_can_update_product(): void
    {
        $product = Product::create($this->productData());

        $data = $this->productData();
        $data['quantity'] = 10;

        $response = $this->put(
            route('products.update', $product),
            $data
        );

        $response->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 10,
        ]);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::create($this->productData());

        $response = $this->delete(
            route('products.destroy', $product)
        );

        $response->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_cannot_create_invalid_product(): void
    {
        $response = $this->post(route('products.store'), [
            'name' => '',
            'quantity' => -1,
            'description' => '',
            'price' => -10,
        ]);

        $response->assertSessionHasErrors([
            'name',
            'quantity',
            'description',
            'price',
        ]);

        $this->assertDatabaseCount('products', 0);
    }
}
