<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->decimal('subtotal_amount', 12, 2)
                ->default(0)
                ->after('sale_date');

            $table->decimal('discount_amount', 12, 2)
                ->default(0)
                ->after('subtotal_amount');

            $table->unsignedInteger('points_earned')
                ->default(0)
                ->after('discount_amount');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn([
                'subtotal_amount',
                'discount_amount',
                'points_earned',
            ]);
        });
    }
};
