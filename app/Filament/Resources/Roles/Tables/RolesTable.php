<?php

namespace App\Filament\Resources\Roles\Tables;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class RolesTable
{
    public static function configure(Table $table): Table
    {

        return $table
->modifyQueryUsing(fn ($query) => 
        $query->withCount('users'))
            ->columns([
              
 TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->badge()
                 ->color(fn ($record) => match ($record->name) {
    'admin' => 'danger',
    'manager' => 'info',
    'assistant' => 'success',
    'guest' => 'primary',
   'default' => 'secondary',
}),
                TextColumn::make('users_count')
                    ->label('Users')
                    ->badge()
->sortable()  ->color('success'),
                TextColumn::make('permissions.name')
                    ->badge()
                    ->separator(',')
                    ->limitList(3),

                       TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make()->visible(fn ($record) => $record->name !== 'admin'),
               DeleteAction::make()
                    ->visible(fn ($record) => $record->name !== 'admin'),
            ])
       
               ->toolbarActions([
                BulkActionGroup::make([
                   DeleteBulkAction::make()   
             
                ]),
            ]);
    }
 protected  static ?string $model = Role::class;
          

   
}

             