<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'appointment_email_deliveries',
            function (Blueprint $table) {

                $table->id();

                $table->foreignId('appointment_id')
                    ->constrained('appointments')
                    ->cascadeOnDelete();

                $table->foreignId('recipient_id')
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->string('event_key', 100);

                $table->timestamp('sent_at');

                $table->unique(
                    [
                        'appointment_id',
                        'recipient_id',
                        'event_key',
                    ],
                    'fm_appointment_email_unique'
                );

            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'appointment_email_deliveries'
        );
    }
};