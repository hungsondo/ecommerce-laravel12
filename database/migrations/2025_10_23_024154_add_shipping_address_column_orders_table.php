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
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('shipping_address_id')->after('user_id')->constrained();
            $table->string('name', 100);
            $table->string('phone', 20);
            $table->text('address');
            $table->string('city', 100);
            $table->string('postcode', 100)->nullable();
            $table->string('country', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['shipping_address_id']);
            $table->dropColumn(['shipping_address_id', 'name', 'phone', 'address', 'city', 'postcode', 'country']);
        });
    }
};
