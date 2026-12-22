<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', fn (Blueprint $table) => $table->renameColumn('price_cents', 'price_toman'));
        Schema::table('orders', fn (Blueprint $table) => $table->renameColumn('total_cents', 'total_toman'));
        Schema::table('order_items', fn (Blueprint $table) => $table->renameColumn('unit_price_cents', 'unit_price_toman'));
    }

    public function down(): void
    {
        Schema::table('order_items', fn (Blueprint $table) => $table->renameColumn('unit_price_toman', 'unit_price_cents'));
        Schema::table('orders', fn (Blueprint $table) => $table->renameColumn('total_toman', 'total_cents'));
        Schema::table('products', fn (Blueprint $table) => $table->renameColumn('price_toman', 'price_cents'));
    }
};
