<?php

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    */

    'guards' => [
        'super_admin' => [
            'driver' => 'session',
            'provider' => 'super_admins',
        ],

        'school_admin' => [
            'driver' => 'session',
            'provider' => 'school_admins',
        ],

        'teacher' => [
            'driver' => 'session',
            'provider' => 'teachers',
        ],

        'student' => [
            'driver' => 'session',
            'provider' => 'students',
        ],

        'parent' => [
            'driver' => 'session',
            'provider' => 'parents',
        ],

        // default guard
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    */

    'providers' => [
        'super_admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Super_admin::class,
        ],

        'school_admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\SchoolAdmin::class,
        ],

        'teachers' => [
            'driver' => 'eloquent',
            'model' => App\Models\Teacher::class,
        ],

        'students' => [
            'driver' => 'eloquent',
            'model' => App\Models\Student::class,
        ],

        'parents' => [
            'driver' => 'eloquent',
            'model' => App\Models\ParentModel::class,
        ],

        // Default Laravel User
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Reset
    |--------------------------------------------------------------------------
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        // If needed later:
        // 'super_admins' => [
        //     'provider' => 'super_admins',
        //     'table' => 'password_reset_tokens',
        //     'expire' => 60,
        //     'throttle' => 60,
        // ],
    ],

    'password_timeout' => 10800,

];
