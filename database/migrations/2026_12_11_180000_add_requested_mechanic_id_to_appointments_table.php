<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('appointments', 'requested_mechanic_id')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->foreignId('requested_mechanic_id')->nullable()
                    ->constrained('mechanic_shop_members')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('appointments', 'requested_mechanic_id')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->dropConstrainedForeignId('requested_mechanic_id');
            });
        }
    }
};
