
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(
            'mechanic_profiles',
            function (Blueprint $table) {

                $table->boolean('appointments_enabled')
                    ->default(true);

                $table->json('appointment_slots')
                    ->nullable();

                $table->json('appointment_days')
                    ->nullable();

            }
        );

        Schema::create(
            'appointments',
            function (Blueprint $table) {

                $table->id();

                $table->string('reference')
                    ->unique();

                $table->foreignId('rider_id')
                    ->constrained('users')
                    ->restrictOnDelete();

                $table->foreignId('vehicle_id')
                    ->constrained('vehicles')
                    ->restrictOnDelete();

                $table->foreignId('mechanic_profile_id')
                    ->constrained('mechanic_profiles')
                    ->restrictOnDelete();

                $table->foreignId('mechanic_shop_member_id')
                    ->nullable()
                    ->constrained('mechanic_shop_members')
                    ->nullOnDelete();

                $table->json('services');

                $table->dateTime('scheduled_at');

                $table->string('status')
                    ->default('pending');

                $table->text('notes')
                    ->nullable();

                $table->text('reason')
                    ->nullable();

                $table->timestamps();

                $table->index(
                    [
                        'mechanic_profile_id',
                        'scheduled_at',
                        'status',
                    ],
                    'appointments_shop_schedule_idx'
                );

            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');

        Schema::table(
            'mechanic_profiles',
            function (Blueprint $table) {

                $table->dropColumn([
                    'appointments_enabled',
                    'appointment_slots',
                    'appointment_days',
                ]);

            }
        );
    }
};
