<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom di tabel Users (Membership)
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'membership_tier')) {
                $table->enum('membership_tier', ['bronze', 'silver', 'gold'])->default('bronze')->after('role');
            }
            if (!Schema::hasColumn('users', 'points')) {
                $table->integer('points')->default(0)->after('membership_tier');
            }
        });

        // 2. Tambah kolom di tabel Products (Harga Coret/Promo)
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'discount_price')) {
                $table->bigInteger('discount_price')->nullable()->after('price');
            }
        });

        // 3. Tambah kolom di tabel Orders (Catatan Diskon Member)
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'membership_discount')) {
                $table->bigInteger('membership_discount')->default(0)->after('shipping_cost');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['membership_tier', 'points']);
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('discount_price');
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('membership_discount');
        });
    }
};