<?php

namespace App\Filament\Resources\Payments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ColumnGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table


->defaultSort('id', 'desc')

           ->columns([
                ColumnGroup::make('Details')
                    ->columns([
                TextColumn::make('order.number')->label('Order')->sortable()->searchable(),
                        TextColumn::make('reference')
                            ->searchable(),
                            
                        TextColumn::make('amount')
                            ->sortable()
                            ->money(fn ($record) => $record->currency->value),]),
                     ColumnGroup::make('Context')
                    ->columns([
                        TextColumn::make('provider')
                            ->formatStateUsing(fn ($state) => Str::headline($state))
                            ->sortable(),

                        TextColumn::make('method')
                            ->formatStateUsing(fn ($state) => Str::headline($state))
                            ->sortable(),
                    ]),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->groupedBulkActions([
                DeleteBulkAction::make(),
            ]);
    }
}