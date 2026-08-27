<?php

return [

    
    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | This option controls the default authentication "guard" and password
    | reset options for your application. You may change these defaults
    | as required, but they're a perfect start for most applications.
    |
    */
    

    'defaults' => [
        // Use a guard that actually exists in the system
        'guard' => 'driver', // default guard can be any role you consider primary
        'passwords' => 'users', // keep password reset config (will be unused if no users table)
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Next, you may define every authentication guard for your application.
    | Of course, a great default configuration has been defined for you
    | here which uses session storage and the Eloquent user provider.
    |
    | All authentication drivers have a user provider. This defines how the
    | users are actually retrieved out of your database or other storage
    | mechanisms used by this application to persist your user's data.
    |
    | Supported: "session"
    |
    */

   'guards' => [
    // The default 'web' guard is not usable because there is no `users` table.
    // If you later add a generic users table you can uncomment this section.
    // 'web' => [
    //     'driver' => 'session',
    //     'provider' => 'users',
    // ],

    'super_admin' => [
        'driver' => 'session',
        'provider' => 'super_admins',
    ],

    'admin' => [
        'driver' => 'session',
        'provider' => 'admins',
    ],

    'director' => [
        'driver' => 'session',
        'provider' => 'directors',
    ],

    'employee' => [
        'driver' => 'session',
        'provider' => 'employees',
    ],
     'driver' => [
        'driver' => 'session',
        'provider' => 'drivers',
    ],
    
       'department_head' => [
        'driver' => 'session',
        'provider' => 'department_heads',
    ],



    'vehicle_manager' => [
        'driver' => 'session',
        'provider' => 'vehicle_managers',
    ],
    'fuel_actor' => [
        'driver' => 'session',
        'provider' => 'fuel_actors',
    ],
],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | All authentication drivers have a user provider. This defines how the
    | users are actually retrieved out of your database or other storage
    | mechanisms used by this application to persist your user's data.
    |
    | If you have multiple user tables or models you may configure multiple
    | sources which represent each model / table. These sources may then
    | be assigned to any extra authentication guards you have defined.
    |
    | Supported: "database", "eloquent"
    |
    */

   'providers' => [

    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],

    'super_admins' => [
        'driver' => 'eloquent',
        'model' => App\Models\SuperAdmin::class,
    ],

    'admins' => [
        'driver' => 'eloquent',
        'model' => App\Models\Admin::class,
    ],

    'directors' => [
        'driver' => 'eloquent',
        'model' => App\Models\Director::class,
    ],

    'employees' => [
        'driver' => 'eloquent',
        'model' => App\Models\Employee::class,
    ],
 'drivers' => [
        'driver' => 'eloquent',
        'model' => App\Models\Driver::class,
    ],
        'department_heads' => [
        'driver' => 'eloquent',
        'model' => App\Models\DepartmentHead::class,
    ],



    'vehicle_managers' => [
        'driver' => 'eloquent',
        'model' => App\Models\VehicleManager::class,
    ],
    'fuel_actors' => [
        'driver' => 'eloquent',
        'model' => App\Models\FuelActor::class,
    ],
    

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    |
    | You may specify multiple password reset configurations if you have more
    | than one user table or model in the application and you want to have
    | separate password reset settings based on the specific user types.
    |
    | The expiry time is the number of minutes that each reset token will be
    | considered valid. This security feature keeps tokens short-lived so
    | they have less time to be guessed. You may change this as needed.
    |
    | The throttle setting is the number of seconds a user must wait before
    | generating more password reset tokens. This prevents the user from
    | quickly generating a very large amount of password reset tokens.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    |
    | Here you may define the amount of seconds before a password confirmation
    | times out and the user is prompted to re-enter their password via the
    | confirmation screen. By default, the timeout lasts for three hours.
    |
    */

    'password_timeout' => 10800,
    

];

