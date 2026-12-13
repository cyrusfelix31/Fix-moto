<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn(
            'mechanic_shop_members',
            'is_away_for_dispatch'
        )) {

            Schema::table(
                'mechanic_shop_members',
                function (Blueprint $table) {

                    $table->boolean(
                        'is_away_for_dispatch'
                    )->default(false)->index();

                }
            );
        }

        // LOCK MECHANICS WITH EXISTING ACTIVE REQUESTS

        DB::table('mechanic_shop_members')
            ->whereIn('id', function ($query) {

                $query->select(
                    'mechanic_shop_member_id'
                )
                    ->from('service_requests')
                    ->whereNotNull(
                        'mechanic_shop_member_id'
                    )
                    ->whereIn('service_status', [
                        'accepted',
                        'on_the_way',
                        'arrived',
                        'diagnosing',
                        'repairing',
                    ]);

            })
            ->update([
                'is_away_for_dispatch' => true,
            ]);
    }

    public function down(): void
    {
        Schema::table(
            'mechanic_shop_members',
            function (Blueprint $table) {

                $table->dropColumn(
                    'is_away_for_dispatch'
                );

            }
        );
    }
};