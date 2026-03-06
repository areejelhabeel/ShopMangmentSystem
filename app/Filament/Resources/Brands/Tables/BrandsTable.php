<?php

namespace App\Filament\Resources\Brands\Tables;

use App\Models\Brand;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BrandsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                 TextColumn::make('id'),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('website')
                    ->searchable()
                    ->sortable(),
                IconColumn::make('visiblity')
                    ->label('Visibility')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Last modified at')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
             
            ])
            ->recordActions([
                     Action::make('visit_website')
                    ->icon(Heroicon::ArrowTopRightOnSquare)
                    ->color('gray')
                    ->tooltip('Open brand website')
                    ->url(fn (Brand $record): ?string => $record->website)
                    ->openUrlInNewTab()
                    ->hidden(fn (Brand $record): bool => blank($record->website)),
                Action::make('toggle_visibility')
                    ->icon(fn (Brand $record): Heroicon => $record->visiblity ? Heroicon::EyeSlash : Heroicon::Eye)
                    ->color('gray')
                    ->tooltip(fn (Brand $record): string => $record->visiblity ? 'Hide brand' : 'Show brand')
                    ->action(fn (Brand $record) => $record->update(['Visibilty' => ! $record->visiblity])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
