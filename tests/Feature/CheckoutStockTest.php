<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Services\MidtransPaymentService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class CheckoutStockTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('password');
            $table->string('role')->default('pelanggan');
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_produk');
            $table->string('harga');
            $table->string('stok');
            $table->string('gambar')->nullable();
            $table->timestamps();
        });

        Schema::create('carts', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedInteger('quantity');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('transactions', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->decimal('total_amount', 12, 2);
            $table->text('shipping_address');
            $table->string('phone');
            $table->string('status');
            $table->string('payment_order_id')->unique();
            $table->string('payment_status');
            $table->timestamp('payment_expires_at')->nullable();
            $table->string('payment_token')->nullable();
            $table->timestamps();
        });

        Schema::create('transaction_details', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('transaction_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedInteger('quantity');
            $table->decimal('price', 12, 2);
            $table->timestamps();
        });
    }

    public function test_checkout_decrements_stock_from_a_text_column_numerically(): void
    {
        $user = User::create([
            'name' => 'Pembeli',
            'email' => 'pembeli@example.test',
            'password' => 'password',
        ]);
        $product = Product::create([
            'nama_produk' => 'Bandeng Presto',
            'harga' => '10000',
            'stok' => '10',
            'gambar' => 'bandeng.jpg',
        ]);
        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $paymentService = Mockery::mock(MidtransPaymentService::class);
        $paymentService->shouldReceive('createSnapToken')->once()->andReturn('snap-token');
        $this->app->instance(MidtransPaymentService::class, $paymentService);

        $this->actingAs($user)
            ->post(route('checkout.process'), [
                'shipping_address' => 'Jalan Merdeka 1',
                'phone' => '08123456789',
            ])
            ->assertRedirect(route('checkout.success', Transaction::first()));

        $this->assertSame('8', (string) $product->fresh()->stok);
        $this->assertDatabaseCount('transaction_details', 1);
        $this->assertDatabaseCount('carts', 0);
    }

    public function test_checkout_rejects_stock_that_changed_after_the_cart_was_loaded(): void
    {
        $user = User::create([
            'name' => 'Pembeli',
            'email' => 'pembeli@example.test',
            'password' => 'password',
        ]);
        $product = Product::create([
            'nama_produk' => 'Bandeng Presto',
            'harga' => '10000',
            'stok' => '10',
            'gambar' => 'bandeng.jpg',
        ]);
        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        Transaction::creating(function () use ($product): void {
            Product::query()->whereKey($product->id)->update(['stok' => '1']);
        });

        $this->actingAs($user)
            ->from('/checkout')
            ->post(route('checkout.process'), [
                'shipping_address' => 'Jalan Merdeka 1',
                'phone' => '08123456789',
            ])
            ->assertSessionHasErrors('stock');

        $this->assertSame('10', (string) $product->fresh()->stok);
        $this->assertDatabaseCount('transactions', 0);
        $this->assertDatabaseCount('carts', 1);
    }
}
