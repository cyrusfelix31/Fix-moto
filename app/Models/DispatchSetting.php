<?php

namespace App\Models;

use Database\Factories\DispatchSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DispatchSetting extends Model
{
    /** @use HasFactory<DispatchSettingFactory> */

    use HasFactory;

    protected $guarded = [];

    /*
    |--------------------------------------------------------------------------
    | GET SAVED ADMIN SETTINGS
    |--------------------------------------------------------------------------
    */

    private static function setting(
        string $key,
        int $default,
        int $min,
        int $max
    ): int {

        $value = static::query()
            ->where('key', $key)
            ->value('value');

        /*
        |--------------------------------------------------------------------------
        | USE CONFIG IF NO ADMIN SETTING EXISTS
        |--------------------------------------------------------------------------
        */

        if (!is_numeric($value)) {

            $value = config(
                'fixmoto.' . $key,
                $default
            );

        }

        if (!is_numeric($value)) {

            $value = $default;

        }

        return max(
            $min,
            min($max, (int) $value)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MAXIMUM DISPATCH RADIUS
    |--------------------------------------------------------------------------
    */

    public static function radius(): int
    {
        return static::setting(
            'dispatch_radius',
            5,
            1,
            100
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SHOP RESPONSE TIMEOUT
    |--------------------------------------------------------------------------
    |
    | Default: 90 seconds
    |
    */

    public static function responseTimeout(): int
    {
        return static::setting(
            'response_timeout',
            90,
            10,
            600
        );
    }

    /*
    |--------------------------------------------------------------------------
    | OVERALL REQUEST EXPIRATION
    |--------------------------------------------------------------------------
    |
    | Default and maximum: 30 minutes
    |
    */

    public static function dispatchTimeout(): int
    {
        return static::setting(
            'dispatch_timeout',
            30,
            10,
            30
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GET ALL EFFECTIVE DISPATCH SETTINGS
    |--------------------------------------------------------------------------
    */

    public static function current(): array
    {
        return [

            'dispatch_radius' =>
                static::radius(),

            'response_timeout' =>
                static::responseTimeout(),

            'dispatch_timeout' =>
                static::dispatchTimeout(),

        ];
    }
}