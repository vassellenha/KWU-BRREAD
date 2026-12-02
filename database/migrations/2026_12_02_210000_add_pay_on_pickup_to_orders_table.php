<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "Bayar di tempat": a customer who chooses to pay at the counter skips the WhatsApp chat. Such an order is created
 * with its public tracking link already live (see Api\OrderController), so the cart can send the customer straight to it.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('pay_on_pickup')->default(false)->after('chat_admin');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('pay_on_pickup');
        });
    }
};
