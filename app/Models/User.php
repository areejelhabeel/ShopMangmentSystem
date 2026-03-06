<?php

namespace App\Models;
use Spatie\Permission\Traits\HasRoles;
use Filament\Models\Contracts\FilamentUser;
use Filament\Notifications\Collection;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Testing\Fluent\Concerns\Has;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{ 
    use HasFactory, Notifiable, HasRoles;
  use HasApiTokens;
        /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */
        protected $fillable = [
            'name',
            'email',
            'password',
        ];
         protected $hidden = [
        'password',
        'remember_token',
    ];
        protected $guard_name = 'web';

       public function canAccessPanel(Panel $panel): bool
{
    if ($panel->getId() === 'dashboard') {
        return $this->hasRole(['admin','manager','assistant','guest']);
    }

    

    return false;
}
}




