<?php

namespace Tests\Feature;

use App\Jobs\ProcessCashbackPayout;
use App\Jobs\ProcessVendorPayout;
use App\Jobs\RewardMilesForOrder;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Setting;
use App\Services\Momo\CollectionClient;
use App\Services\Payments\MomoPaymentService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Mockery;
use Tests\TestCase;

class MomoPaymentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpDatabase();
        Http::fake(); // Prevent real HTTP calls during tests
    }

    protected function tearDown(): void
    {
        $this->tearDownDatabase();
        Mockery::close();
        parent::tearDown();
    }

    public function test_can_initiate_request_to_pay(): void
    {
        [$order] = $this->prepareOrderFixture();
        $product = Product::first();
        $this->assertTrue((bool) $product->getAttribute('can_have_cashback'));
        $this->assertEquals(2.0, (float) $product->getAttribute('cashback_percentage'));

        $referenceId = (string) Str::uuid();
        $collectionMock = Mockery::mock(CollectionClient::class);
        $collectionMock->shouldReceive('requestToPay')
            ->once()
            ->andReturn([
                'reference_id' => $referenceId,
                'response' => Http::response([], 202),
            ]);

        $this->app->instance(CollectionClient::class, $collectionMock);

        $service = $this->app->make(MomoPaymentService::class);
        $payment = $service->initiatePayment($order, '250788000777');

        $payment->refresh();

        $this->assertEquals(Payment::STATUS_PROCESSING, $payment->status);
        $this->assertSame($referenceId, $payment->external_reference);
        $this->assertCount(1, $payment->transactions);
        $this->assertEquals(PaymentTransaction::STATUS_PENDING, $payment->transactions->first()->status);
    }

    public function test_successful_callback_dispatches_jobs_and_updates_records(): void
    {
        [$order] = $this->prepareOrderFixture();

        $referenceId = (string) Str::uuid();
        $collectionMock = Mockery::mock(CollectionClient::class);
        $collectionMock->shouldReceive('requestToPay')
            ->andReturn([
                'reference_id' => $referenceId,
                'response' => Http::response([], 202),
            ]);
        $this->app->instance(CollectionClient::class, $collectionMock);

        $service = $this->app->make(MomoPaymentService::class);
        $payment = $service->initiatePayment($order, '250788000777');

        Bus::fake([ProcessVendorPayout::class, ProcessCashbackPayout::class, RewardMilesForOrder::class]);

        $service->handleCallback([
            'referenceId' => $referenceId,
            'externalId' => 'ORDER-' . $order->id,
            'status' => 'SUCCESSFUL',
            'financialTransactionId' => 'FT-' . Str::random(10),
        ]);

        $payment->refresh();
        $order->refresh();

        $vendorPayment = Payment::where('payment_type', Payment::TYPE_VENDOR_SHARE)->first();
        $this->assertNotNull($vendorPayment);

        Bus::assertDispatched(ProcessVendorPayout::class, function ($job) use ($vendorPayment) {
            return $job->getPaymentId() === $vendorPayment->id;
        });
        Bus::assertDispatched(RewardMilesForOrder::class, function ($job) {
            return $job->getMilesOverride() === 1;
        });

        $this->assertEquals(Payment::STATUS_COMPLETED, $payment->status);
        $this->assertEquals('paid', $order->payment_status);
        $this->assertSame('miles', $order->reward_type);
        $this->assertEquals(1.0, (float) $order->reward_amount);
        $this->assertEquals(800.0, (float) $order->vendor_amount);
        $this->assertEquals(180.0, (float) $order->toonga_amount);
        $this->assertEquals(20.0, (float) $order->cashback_amount);

        $meta = $payment->metadata;
        $this->assertEquals(200.0, (float) $meta['commission_amount']);
        $this->assertEquals(180.0, (float) $meta['toonga_amount_net']);
        $this->assertEquals(20.0, (float) $meta['cashback_amount']);
        $this->assertEquals(1, $meta['reward_miles']);

        $this->assertEquals(800.0, (float) $vendorPayment->amount);
        $this->assertEquals(20.0, (float) ($vendorPayment->metadata['cashback_amount'] ?? 0));

        $cashbackPayments = Payment::where('payment_type', Payment::TYPE_CASHBACK)->get();
        $cashbackPayment = Payment::where('payment_type', Payment::TYPE_CASHBACK)
            ->where('currency', $payment->currency)
            ->where('user_id', $order->user_id)
            ->first();
        $this->assertNotNull($cashbackPayment);
        $this->assertEquals(20.0, (float) $cashbackPayment->amount);
        $this->assertEquals(Payment::STATUS_PENDING, $cashbackPayment->status);

        Bus::assertDispatched(ProcessCashbackPayout::class, function ($job) use ($cashbackPayment) {
            return $job->getPaymentId() === $cashbackPayment->id;
        });
    }

    public function test_simulation_mode_auto_completes_pending_payment(): void
    {
        config()->set('services.momo.simulate_success', true);

        [$order] = $this->prepareOrderFixture();

        $referenceId = (string) Str::uuid();
        $collectionMock = Mockery::mock(CollectionClient::class);
        $collectionMock->shouldReceive('requestToPay')
            ->andReturn([
                'reference_id' => $referenceId,
                'response' => Http::response([], 202),
            ]);
        $this->app->instance(CollectionClient::class, $collectionMock);

        Bus::fake([ProcessVendorPayout::class, ProcessCashbackPayout::class, RewardMilesForOrder::class]);

        $service = $this->app->make(MomoPaymentService::class);
        $payment = $service->initiatePayment($order, '250788000777');

        $result = $service->simulateSuccessfulPayment($payment);
        $this->assertTrue($result);

        $payment->refresh();
        $order->refresh();

        $this->assertEquals(Payment::STATUS_COMPLETED, $payment->status);
        $this->assertEquals('paid', $order->payment_status);

        $transaction = $payment->transactions()->first();
        $callbackPayload = $transaction->transaction_data['callback'] ?? [];
        $this->assertTrue($callbackPayload['simulation_mode'] ?? false);
        $this->assertEquals('SUCCESSFUL', $callbackPayload['status'] ?? null);

        Bus::assertDispatched(ProcessVendorPayout::class);
        Bus::assertDispatched(RewardMilesForOrder::class);
        Bus::assertDispatched(ProcessCashbackPayout::class);

        config()->set('services.momo.simulate_success', false);
    }

    public function test_failed_callback_marks_payment_failed(): void
    {
        [$order] = $this->prepareOrderFixture();

        $referenceId = (string) Str::uuid();
        $collectionMock = Mockery::mock(CollectionClient::class);
        $collectionMock->shouldReceive('requestToPay')
            ->andReturn([
                'reference_id' => $referenceId,
                'response' => Http::response([], 202),
            ]);
        $this->app->instance(CollectionClient::class, $collectionMock);

        $service = $this->app->make(MomoPaymentService::class);
        $payment = $service->initiatePayment($order, '250788000777');

        $service->handleCallback([
            'referenceId' => $referenceId,
            'externalId' => 'ORDER-' . $order->id,
            'status' => 'FAILED',
            'reason' => 'Rejected by payer',
        ]);

        $payment->refresh();
        $this->assertEquals(Payment::STATUS_FAILED, $payment->status);
        $this->assertEquals('failed', $payment->transactions->first()->status);
    }

    private function prepareOrderFixture(): array
    {
        $customer = User::factory()->create();
        $vendorUser = User::factory()->create();

        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronics',
            'color' => '#000000',
            'icon' => 'bolt',
            'default_commission_rate' => 15,
            'default_reward_type' => 'miles',
            'is_active' => true,
            'sort_order' => 1,
            'settings' => [],
        ]);

        $vendor = Vendor::create([
            'user_id' => $vendorUser->id,
            'category_id' => $category->id,
            'business_name' => 'Vendor ' . Str::random(5),
            'contact_name' => 'Vendor Rep',
            'email' => Str::random(5) . '@vendor.test',
            'phone' => '250788000888',
            'address' => 'Kigali',
            'description' => 'Test vendor',
            'commission_rate' => 20,
            'reward_type' => 'miles',
            'status' => 'approved',
        ]);

        $order = Order::create([
            'order_number' => 'ORD-' . Str::random(8),
            'user_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'subtotal' => 1000,
            'tax_amount' => 0,
            'shipping_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 1000,
            'commission_rate' => 20,
            'commission_amount' => 200,
            'vendor_amount' => 800,
            'toonga_amount' => 200,
            'reward_type' => 'miles',
            'reward_amount' => 0,
            'cashback_amount' => 0,
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => null,
            'payment_transaction_id' => null,
            'billing_address' => ['line1' => 'Street 1', 'city' => 'Kigali'],
            'shipping_address' => ['line1' => 'Street 1', 'city' => 'Kigali'],
            'notes' => null,
        ]);

        $product = Product::create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'currency_id' => null,
            'name' => 'Test Beer',
            'slug' => Str::slug('Test Beer-' . Str::random(4)),
            'price' => 1000,
            'sale_price' => null,
            'quantity' => 10,
            'can_have_cashback' => true,
            'cashback_percentage' => 2,
            'can_have_miles' => true,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => null,
            'price' => 1000,
            'quantity' => 1,
            'total' => 1000,
        ]);

        return [$order, $customer, $vendor];
    }

    protected function setUpDatabase(): void
    {
        foreach (['payment_transactions', 'payments', 'orders', 'order_items', 'products', 'vendors', 'categories', 'settings', 'user_miles', 'miles_transactions', 'users'] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('user');
            $table->string('phone')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string');
            $table->string('category')->nullable();
            $table->string('label')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('color')->nullable();
            $table->string('icon')->nullable();
            $table->decimal('default_commission_rate', 5, 2)->default(0);
            $table->string('default_reward_type')->default('none');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->json('settings')->nullable();
            $table->timestamps();
        });

        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('category_id');
            $table->string('business_name');
            $table->string('contact_name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->text('address');
            $table->text('description')->nullable();
            $table->decimal('commission_rate', 5, 2)->nullable();
            $table->string('reward_type')->nullable();
            $table->string('status')->default('pending');
            $table->decimal('total_sales', 12, 2)->default(0);
            $table->decimal('total_commission', 12, 2)->default(0);
            $table->json('bank_details')->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('currency_id')->nullable();
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('price', 12, 2);
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('stock_quantity')->default(0);
            $table->boolean('can_have_cashback')->default(false);
            $table->decimal('cashback_percentage', 5, 2)->nullable();
            $table->boolean('can_have_miles')->default(false);
            $table->decimal('commission_rate', 5, 2)->nullable();
            $table->string('status')->nullable();
            $table->string('product_status')->nullable();
            $table->string('approval_status')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('category_id');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('shipping_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->decimal('commission_rate', 5, 2)->default(0);
            $table->decimal('commission_amount', 12, 2)->default(0);
            $table->decimal('vendor_amount', 12, 2)->default(0);
            $table->decimal('toonga_amount', 12, 2)->default(0);
            $table->string('reward_type')->default('none');
            $table->decimal('reward_amount', 10, 2)->default(0);
            $table->decimal('cashback_amount', 12, 2)->default(0);
            $table->string('status')->default('pending');
            $table->string('payment_status')->default('pending');
            $table->string('payment_method')->nullable();
            $table->string('payment_transaction_id')->nullable();
            $table->text('payment_reference')->nullable();
            $table->json('billing_address');
            $table->json('shipping_address');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('product_name');
            $table->string('product_sku')->nullable();
            $table->decimal('price', 12, 2);
            $table->integer('quantity');
            $table->decimal('total', 12, 2);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_type');
            $table->string('reference_number')->unique();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->unsignedBigInteger('partner_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('RWF');
            $table->string('status')->default('pending');
            $table->string('payment_method')->nullable();
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->string('external_reference')->nullable();
            $table->timestamps();
        });

        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_id');
            $table->string('transaction_type');
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('RWF');
            $table->string('status');
            $table->text('description')->nullable();
            $table->string('reference_number')->unique();
            $table->string('external_transaction_id')->nullable();
            $table->json('transaction_data')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('user_miles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->decimal('total_miles', 12, 2)->default(0);
            $table->decimal('available_miles', 12, 2)->default(0);
            $table->decimal('used_miles', 12, 2)->default(0);
            $table->decimal('expired_miles', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('miles_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('batch_id');
            $table->string('type');
            $table->decimal('amount', 12, 2);
            $table->decimal('remaining_amount', 12, 2)->default(0);
            $table->decimal('balance_after', 12, 2);
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('description')->nullable();
            $table->date('expires_at')->nullable();
            $table->boolean('is_expired')->default(false);
            $table->timestamps();
        });

        Setting::set('default_cashback_percentage', 0, 'float');
        Setting::set('miles_conversion_rate', 1000, 'float');
    }

    protected function tearDownDatabase(): void
    {
        foreach (['payment_transactions', 'payments', 'order_items', 'orders', 'products', 'vendors', 'categories', 'settings', 'user_miles', 'miles_transactions', 'users'] as $table) {
            Schema::dropIfExists($table);
        }
        Setting::clearCache();
    }
}
