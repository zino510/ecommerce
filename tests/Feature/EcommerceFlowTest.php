<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EcommerceFlowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test complete ecommerce flow: browse → add to cart → checkout → order
     */
    public function test_complete_shopping_flow()
    {
        // Create test data
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'status' => 'published',
            'stock' => 10,
        ]);
        $user = User::factory()->create();

        // Test 1: Browse products
        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertSee($product->title);

        // Test 2: View product detail
        $response = $this->get(route('product.show', $product->slug));
        $response->assertStatus(200);
        $response->assertSee($product->title);
        $response->assertSee(number_format($product->price, 0, ',', '.'));

        // Test 3: Add to cart (authenticated)
        $response = $this->actingAs($user)
            ->post(route('cart.add', $product->id), ['quantity' => 2]);
        $response->assertRedirect();

        // Test 4: View cart
        $response = $this->actingAs($user)->get(route('cart.index'));
        $response->assertStatus(200);

        // Test 5: Checkout page
        $response = $this->actingAs($user)->get(route('checkout.index'));
        $response->assertStatus(200);

        // Test 6: Create address first
        $address = $user->addresses()->create([
            'label' => 'Rumah',
            'receiver_name' => 'Test User',
            'phone' => '081234567890',
            'address_line' => 'Jl. Test No. 1',
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'postal_code' => '12345',
        ]);

        // Test 7: Process checkout
        $response = $this->actingAs($user)
            ->post(route('checkout.process'), [
                'address_id' => $address->id,
                'payment_method' => 'bank_transfer',
                'notes' => 'Test order',
            ]);
        $response->assertRedirect();

        // Test 8: Verify order was created
        $this->assertCount(1, $user->orders);
        $order = $user->orders->first();
        $this->assertEquals('pending', $order->status);
        $this->assertCount(1, $order->items);
        $this->assertEquals(2, $order->items->first()->qty);

        // Test 9: View order detail
        $response = $this->actingAs($user)->get(route('order.show', $order->id));
        $response->assertStatus(200);
        $response->assertSee($order->getOrderNumber());
    }

    /**
     * Test wishlist functionality
     */
    public function test_wishlist_functionality()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['status' => 'published']);

        // Add to wishlist
        $response = $this->actingAs($user)
            ->post(route('wishlist.add', $product->id));
        $response->assertRedirect();

        // Check wishlist
        $response = $this->actingAs($user)->get(route('wishlist.index'));
        $response->assertStatus(200);

        // Remove from wishlist
        $response = $this->actingAs($user)
            ->delete(route('wishlist.remove', $product->id));
        $response->assertRedirect();
    }

    /**
     * Test guest cannot access checkout
     */
    public function test_guest_cannot_checkout()
    {
        $response = $this->get(route('checkout.index'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Test product search
     */
    public function test_product_search()
    {
        $product = Product::factory()->create([
            'title' => 'Laptop Gaming Bekas',
            'status' => 'published',
        ]);

        $response = $this->get(route('products.index', ['search' => 'Laptop']));
        $response->assertStatus(200);
        $response->assertSee('Laptop Gaming Bekas');
    }

    /**
     * Test product filtering by category
     */
    public function test_filter_by_category()
    {
        $category = Category::factory()->create(['name' => 'Elektronik']);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $response = $this->get(route('products.index', ['category' => $category->id]));
        $response->assertStatus(200);
    }

    /**
     * Test product filtering by condition
     */
    public function test_filter_by_condition()
    {
        Product::factory()->create([
            'condition' => 'used',
            'status' => 'published',
        ]);

        $response = $this->get(route('products.index', ['condition' => 'used']));
        $response->assertStatus(200);
    }

    /**
     * Test product review creation
     */
    public function test_create_product_review()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        
        // Create an order with this product
        $order = $user->orders()->create([
            'subtotal' => 100000,
            'shipping_fee' => 25000,
            'total_amount' => 125000,
            'status' => 'delivered',
            'shipping_address_id' => null,
        ]);

        $orderItem = $order->items()->create([
            'product_id' => $product->id,
            'seller_id' => $product->user_id,
            'qty' => 1,
            'unit_price' => 100000,
            'item_total' => 100000,
        ]);

        // Add review
        $response = $this->actingAs($user)
            ->post(route('order.review', $orderItem->id), [
                'rating' => 5,
                'comment' => 'Produk bagus, sangat puas!',
            ]);
        
        $response->assertRedirect();

        // Verify review was created
        $this->assertCount(1, $product->reviews);
        $review = $product->reviews->first();
        $this->assertEquals(5, $review->rating);
    }
}
