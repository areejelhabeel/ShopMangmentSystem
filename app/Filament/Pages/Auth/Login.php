<?php

namespace App\Filament\Pages\Auth;
use Filament\Auth\Pages\Login as BaseLogin;


class Login extends BaseLogin
{
  


    protected function getRedirectUrl(): string
    {
        $user = app('auth')->user(); 

        if (! $user) {
            return parent::getRedirectUrl();
        }

        $roleRedirects = [
            'admin' => '/admin/dashboard',
            'manager' => '/manager/dashboard',
            'assistant' => '/assistant/dashboard',
            'guest' => '/guest/home',
        ];

        foreach ($roleRedirects as $role => $url) {
            if ($user->hasRole($role)) {
                return $url;
            }
        }

        return '/';
    }
}


    

    