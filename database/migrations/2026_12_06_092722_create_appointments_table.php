<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | MECHANIC SHOP APPOINTMENT SETTINGS
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('mechanic_profiles', 'appointments_enabled')) {

            Schema::table('mechanic_profiles', function (Blueprint $table) {

                $table->boolean('appointments_enabled')
                    ->default(true);

            });

        }

        if (!Schema::hasColumn('mechanic_profiles', 'appointment_slots')) {

            Schema::table('mechanic_profiles', function (Blueprint $table) {

                $table->json('appointment_slots')
                    ->nullable();

            });

        }

        if (!Schema::hasColumn('mechanic_profiles', 'appointment_days')) {

            Schema::table('mechanic_profiles', function (Blueprint $table) {

                $table->json('appointment_days')
                    ->nullable();

            });

        }

        /*
        |--------------------------------------------------------------------------
        | APPOINTMENTS TABLE
        |--------------------------------------------------------------------------
        */

        Schema::create('appointments', function (Blueprint $table) {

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

            $table->index(
                [
                    'rider_id',
                    'scheduled_at',
                ],
                'appointments_rider_schedule_idx'
            );

            $table->index(
                [
                    'mechanic_shop_member_id',
                    'scheduled_at',
                ],
                'appointments_member_schedule_idx'
            );

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');

        // Preserve shop settings to avoid deleting
        // columns that may have existed before this migration.
    }
};
