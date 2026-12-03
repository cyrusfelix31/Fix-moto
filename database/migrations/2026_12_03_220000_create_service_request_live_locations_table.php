<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'service_request_live_locations',
            function (Blueprint $table) {

                $table->foreignId('service_request_id')
                    ->primary()
                    ->constrained('service_requests')
                    ->cascadeOnDelete();

                $table->foreignId('mechanic_id')
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->foreignId('mechanic_shop_member_id')
                    ->constrained('mechanic_shop_members')
                    ->cascadeOnDelete();

                $table->decimal('latitude', 10, 7);

                $table->decimal('longitude', 10, 7);

                $table->decimal('accuracy', 8, 2);

                $table->timestamp('reported_at');

            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'service_request_live_locations'
        );
    }
};