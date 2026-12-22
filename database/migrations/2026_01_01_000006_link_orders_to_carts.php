<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('cart_id')->nullable()->constrained('carts')->restrictOnDelete();
            $table->unique(['cart_id', 'seller_id']);
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->unique(['order_id', 'product_id']);
        });
    }
    public function down(): void {
        Schema::table('order_items', fn (Blueprint $table) => $table->dropUnique(['order_id', 'product_id']));
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['cart_id', 'seller_id']);
            $table->dropConstrainedForeignId('cart_id');
        });
    }
};
