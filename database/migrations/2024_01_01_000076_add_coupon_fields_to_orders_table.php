<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('coupon_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->foreignId('gift_card_id')->nullable()->after('coupon_id')->constrained('gift_cards')->nullOnDelete();
            $table->string('coupon_code')->nullable()->after('gift_card_id');
            $table->string('gift_card_code')->nullable()->after('coupon_code');
            $table->string('stripe_payment_intent_id')->nullable()->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['coupon_id', 'gift_card_id', 'coupon_code', 'gift_card_code', 'stripe_payment_intent_id']);
        });
    }
};
