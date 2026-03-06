<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
         TextColumn ::make('id'),
         TextColumn ::make('name')->searchable()->sortable(),
         IconColumn::make('visiblity')->label('Visibilty')->sortable(),
         TextColumn::make('parent.name')
                    ->searchable()
                    ->sortable(),
         TextColumn::make('updated_at')
                    ->label('Last modified at')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                         Action::make('toggle_visibility')
                    ->link()
                    ->icon(Heroicon::Eye)
                    ->color('gray')
                    ->label(fn (Category $record): string => $record->visiblity ? 'Hide' : 'Show')
                    ->action(fn (Category $record) => $record->update(['Visibilty' => ! $record->visiblity])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
