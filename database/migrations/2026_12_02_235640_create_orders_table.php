<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_number')->unique();

            // Guest customer information
            $table->string('customer_name');
            $table->string('email')->nullable();
            $table->string('phone');

            // Shipping address
            $table->string('address');
            $table->string('city');
            $table->string('province');
            $table->string('municipality');
            $table->string('barangay');
            $table->string('postal_code');

            // Amounts in centavos
            $table->unsignedInteger('subtotal_centavos');
            $table->unsignedInteger('shipping_fee_centavos');
            $table->unsignedInteger('total_centavos');

            $table->string('payment_method')->default('cod');
            $table->string('payment_status')->default('unpaid');

            $table->string('status')->default('pending');

            // Store only the hash of the tracking token
            $table->string('tracking_token_hash', 64)->unique();

            $table->string('courier')->nullable();
            $table->string('tracking_number')->nullable();

            $table->text('notes')->nullable();

            $table->text('remarks')->nullable();

            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('cancelled_by')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
