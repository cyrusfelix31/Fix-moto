<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\MechanicProfile;
use App\Models\ServiceRequest;

class MechanicPerformanceService
{
    public static function forShop(
        MechanicProfile $profile
    ): array {

        $members = $profile->members()
            ->orderBy('name')
            ->get(['id', 'name', 'is_active']);

        $services = array_values(
            ShopServiceCatalog::normalize(
                $profile->services ?? []
            )
        );

        $options = [];
        $indexes = [];
        $rows = [];

        foreach ($services as $index => $service) {

            $options[] = [
                'id' => $index,
                'name' => ShopServiceCatalog::label(
                    $service
                ),
            ];

            $indexes[
                mb_strtolower(trim($service))
            ] = $index;
        }

        foreach ($members as $member) {

            $rows[$member->id] = [

                'id' => $member->id,

                'name' => $member->name,

                'active' => (bool) $member->is_active,

                'request' => [
                    'total' => 0,
                    'services' => array_fill(
                        0,
                        count($services),
                        0
                    ),
                ],

                'appointment' => [
                    'total' => 0,
                    'services' => array_fill(
                        0,
                        count($services),
                        0
                    ),
                ],

            ];
        }

        $countJob = function (
            $job,
            string $type
        ) use (
            &$rows,
            $indexes
        ): void {

            $id = $job->mechanic_shop_member_id;

            if (!isset($rows[$id])) {
                return;
            }

            $rows[$id][$type]['total']++;

            $raw = $job->services;

            if (empty($raw) && $type === 'request') {
                $raw = [$job->issue_category];
            }

            $jobServices = ShopServiceCatalog::normalize(
                $raw
            );

            foreach ($jobServices as $service) {

                $key = mb_strtolower(trim($service));

                if (array_key_exists($key, $indexes)) {

                    $index = $indexes[$key];

                    $rows[$id][$type]['services'][$index]++;

                }
            }
        };

        $memberIds = $members->pluck('id');

        // COMPLETED REQUEST HELP

        $requests = ServiceRequest::query()
            ->where('mechanic_id', $profile->user_id)
            ->where('service_status', 'completed')
            ->whereIn(
                'mechanic_shop_member_id',
                $memberIds
            )
            ->select([
                'id',
                'mechanic_shop_member_id',
                'services',
                'issue_category',
            ])
            ->lazyById(500);

        foreach ($requests as $job) {

            $countJob($job, 'request');

        }

        // COMPLETED APPOINTMENTS

        $appointments = Appointment::query()
            ->where('mechanic_profile_id', $profile->id)
            ->where('status', 'completed')
            ->whereIn(
                'mechanic_shop_member_id',
                $memberIds
            )
            ->select([
                'id',
                'mechanic_shop_member_id',
                'services',
            ])
            ->lazyById(500);

        foreach ($appointments as $job) {

            $countJob($job, 'appointment');

        }

        return [
            'services' => $options,
            'mechanics' => array_values($rows),
        ];
    }
}