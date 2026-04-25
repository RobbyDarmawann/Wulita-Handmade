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
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('recipient_name');
            $table->string('phone_number');
            $table->text('shipping_address')->nullable();
            
            $table->enum('delivery_option', ['diantar', 'diambil']);
            $table->integer('shipping_cost');
            $table->integer('total_price');

            $table->string('payment_method')->nullable(); 
            $table->string('payment_receipt')->nullable(); 
            
            $table->enum('status', ['menunggu pembayaran', 'dibayar', 'dikemas', 'sedang_dikirim', 'siap_diambil', 'pesanan selesai'])->default('menunggu pembayaran');
            
            $table->integer('points_used')->default(0);
            $table->integer('points_earned')->default(0);
            $table->text('customer_notes')->nullable();
            
            $table->timestamps();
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
