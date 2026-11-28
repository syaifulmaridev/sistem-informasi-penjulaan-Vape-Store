<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 25)->nullable();
            $table->string('recipient_name')->nullable();
            $table->text('shipping_address')->nullable();
            $table->boolean('has_shipping_address')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'recipient_name',
                'shipping_address',
                'has_shipping_address',
            ]);
        });
    }
};