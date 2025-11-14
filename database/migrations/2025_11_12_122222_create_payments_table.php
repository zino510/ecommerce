<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('provider')->nullable(); // xendit/midtrans/stripe
            $table->string('provider_payment_id')->nullable();
            $table->decimal('amount', 12, 2);
            $table->enum('status', ['pending','paid','failed','refunded'])->default('pending');
            $table->json('payload')->nullable(); // full response from provider
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
