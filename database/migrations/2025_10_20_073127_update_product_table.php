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
        Schema::table('products', function (Blueprint $table) {
            $table->string('default_locale', 10)->default('vi');
            $table->dropColumn(['name', 'description', 'price', 'quantity']);
            $table->unsignedTinyInteger('status')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->double('price');
            $table->integer('quantity');
            $table->string('name');
            $table->string('description')->nullable();
            $table->dropColumn(['default_locale', 'status']);
        });
    }
};
