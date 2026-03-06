<?php

namespace App\Filament\Resources\Users\Schemas;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
 use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('email')->email()->required()->unique(User::class,'email',ignoreRecord: true),
          
                TextInput::make('password')
                    ->password()
                    ->minLength(6)
                    ->required(fn ($context) => $context === 'create')
                    ->dehydrated(fn ($state) => filled($state))
                    ->afterStateHydrated(fn ($component) => $component->state(null))
                    ->dehydrateStateUsing(fn ($state) => Hash::make($state)),
        Select::make('roles')
                    ->label('Role')
                    ->relationship(
                        name: 'roles',
                        titleAttribute: 'name',
                        modifyQueryUsing: function ($query) {

                            $user = Auth::user();

                            if (! $user) {
                                return $query;
                            }

                          
                            if ($user->hasRole('admin')) {
                                return $query;
                            }

                            if ($user->hasRole('manager')) {
                                return $query->where('name', 'assistant');
                            }

                            if ($user->hasRole('assistant')) {
                                return $query->whereRaw('1 = 0');
                            }

                            return $query;
                        }
                    )
                    ->preload()
                    ->searchable()
                    ->required()
                    ->multiple(false),

            ]);
    }
}

          
