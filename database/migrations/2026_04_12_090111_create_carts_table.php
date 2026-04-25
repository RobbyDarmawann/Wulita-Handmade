<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            // Relasi ke siapa yang punya keranjang
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Relasi ke produk apa yang dimasukkan
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            
            // Menyimpan spesifikasi yang dipilih
            $table->string('variant_name')->nullable();
            $table->integer('price');
            $table->integer('quantity')->default(1);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
