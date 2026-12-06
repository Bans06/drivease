<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            $table->string('pidx')->nullable()->unique();
            $table->string('gateway_payment_url', 1000)->nullable();
            $table->string('gateway_status')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            $table->dropUnique(['pidx']);
            $table->dropColumn(['pidx', 'gateway_payment_url', 'gateway_status']);
        });
    }
};
