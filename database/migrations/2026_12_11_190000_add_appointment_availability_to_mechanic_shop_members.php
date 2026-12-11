<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mechanic_shop_members', function (Blueprint $table) {
            $table->json('appointment_days')->nullable();
            $table->json('appointment_slots')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('mechanic_shop_members', function (Blueprint $table) {
            $table->dropColumn(['appointment_days', 'appointment_slots']);
        });
    }
};
