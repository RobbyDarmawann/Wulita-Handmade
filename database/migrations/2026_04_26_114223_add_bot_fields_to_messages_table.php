<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            if (!Schema::hasColumn('messages', 'product_id')) {
                $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            }
            if (!Schema::hasColumn('messages', 'sender')) {
                $table->enum('sender', ['user', 'admin', 'bot', 'system'])->default('user');
            }
            if (!Schema::hasColumn('messages', 'is_escalated')) {
                // Flag penanda apakah chat ini butuh admin manusia
                $table->boolean('is_escalated')->default(false); 
            }
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropColumn(['product_id', 'sender', 'is_escalated']);
        });
    }
};