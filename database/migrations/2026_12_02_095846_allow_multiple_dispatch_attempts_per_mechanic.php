<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | ALLOW MULTIPLE DISPATCH ATTEMPTS
    |--------------------------------------------------------------------------
    */

    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | ADD NEW DATABASE INDEXES
        |--------------------------------------------------------------------------
        |
        | Keep the service request and mechanic relationship indexed.
        | Allow multiple attempts using different attempt numbers.
        |
        */

        Schema::table(
            'dispatch_attempts',
            function (Blueprint $table) {

                $table->index(
                    [
                        'service_request_id',
                        'mechanic_id',
                    ],
                    'dispatch_attempts_request_mechanic_index'
                );

                $table->unique(
                    [
                        'service_request_id',
                        'mechanic_id',
                        'attempt_number',
                    ],
                    'dispatch_attempts_request_mechanic_attempt_unique'
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | REMOVE OLD UNIQUE CONSTRAINT
        |--------------------------------------------------------------------------
        |
        | The previous constraint allowed only one dispatch
        | attempt per request and mechanic shop.
        |
        */

        Schema::table(
            'dispatch_attempts',
            function (Blueprint $table) {

                $table->dropUnique(
                    'dispatch_attempts_service_request_id_mechanic_id_unique'
                );

            }
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ROLLBACK MIGRATION
    |--------------------------------------------------------------------------
    */

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | CHECK EXISTING MULTIPLE ATTEMPTS
        |--------------------------------------------------------------------------
        |
        | Prevent restoring the old constraint if multiple
        | dispatch attempts already exist.
        |
        | This protects existing dispatch history.
        |
        */

        $hasDuplicates = DB::table('dispatch_attempts')

            ->select(
                'service_request_id',
                'mechanic_id'
            )

            ->groupBy(
                'service_request_id',
                'mechanic_id'
            )

            ->havingRaw('COUNT(*) > 1')

            ->exists();


        if ($hasDuplicates) {

            throw new \RuntimeException(
                'Cannot restore the old unique constraint because multiple dispatch attempts already exist.'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | RESTORE ORIGINAL UNIQUE CONSTRAINT
        |--------------------------------------------------------------------------
        */

        Schema::table(
            'dispatch_attempts',
            function (Blueprint $table) {

                $table->unique(
                    [
                        'service_request_id',
                        'mechanic_id',
                    ],
                    'dispatch_attempts_service_request_id_mechanic_id_unique'
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | REMOVE NEW INDEXES
        |--------------------------------------------------------------------------
        */

        Schema::table(
            'dispatch_attempts',
            function (Blueprint $table) {

                $table->dropUnique(
                    'dispatch_attempts_request_mechanic_attempt_unique'
                );

                $table->dropIndex(
                    'dispatch_attempts_request_mechanic_index'
                );

            }
        );
    }
};
