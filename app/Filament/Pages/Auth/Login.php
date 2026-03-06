<?php

namespace App\Filament\Pages\Auth;

class Login extends \Filament\Auth\Pages\Login
{ 
   protected function getRedirectUrl(): string
{
    $user = auth()->user();

    if ($user->hasRole(['admin','manager','assistant','guest'])) {
        return '/dashboard';
    }

  

    return '/';
}
}
