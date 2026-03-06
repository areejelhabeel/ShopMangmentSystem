<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        
        'App\Models\User' => 'App\Policies\UserPolicy',
        'App\Models\Product' => 'App\Policies\ProductPolicy',
        'App\Models\Payment' => 'App\Policies\PaymentPolicy',
        'App\Models\Order' => 'App\Policies\OrderPolicy',
        'App\Models\Customer' => 'App\Policies\CustomerPolicy',
        'App\Models\Category' => 'App\Policies\CategoryPolicy',
        'App\Models\Brand' => 'App\Policies\BrandPolicy',
        'App\Models\Address' => 'App\Policies\AddressPolicy',
        'App\Models\OrderItem' => 'App\Policies\OrderItemPolicy',
        'App\Models\OrderAddress' => 'App\Policies\OrderAddressPolicy',
        'App\Models\Role' => 'App\Policies\RolePolicy',
           


    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
