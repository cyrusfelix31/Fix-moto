<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_invoices', function (Blueprint $table) {

            $table->id();

            $table->string('source_type', 30);
            $table->unsignedBigInteger('source_id');

            $table->foreignId('rider_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('shop_owner_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('service_reference');
            $table->string('rider_name');
            $table->string('shop_name');
            $table->text('shop_address')->nullable();
            $table->string('vehicle_name');
            $table->text('services');

            $table->unsignedBigInteger('labor_cents')->default(0);
            $table->unsignedBigInteger('parts_cents')->default(0);
            $table->unsignedBigInteger('other_cents')->default(0);
            $table->unsignedBigInteger('total_cents');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(
                ['source_type', 'source_id'],
                'fm_unique_service_invoice'
            );

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_invoices');
    }
};