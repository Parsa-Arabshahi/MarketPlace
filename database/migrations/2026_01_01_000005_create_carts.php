<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            // Active carts carry 1; completed carts carry NULL.
            $table->unsignedTinyInteger('active_slot')->nullable()->default(1);
            $table->string('status')->default('active');
            $table->timestamp('checked_out_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'active_slot']);
        });
    }
    public function down(): void { Schema::dropIfExists('carts'); }
};
