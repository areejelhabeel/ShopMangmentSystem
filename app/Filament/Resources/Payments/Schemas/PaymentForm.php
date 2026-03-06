<?php

namespace App\Filament\Resources\Payments\Schemas;
use App\Enums\CurrencyCode;
use App\Enums\PaymentMethod;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;


class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                  Select::make('order_id')
                ->label('Order')
                ->relationship('order', 'number')
                ->searchable()
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    $order = \App\Models\Order::find($state);
                   
                }),

           
              TextInput::make('reference')
                    ->columnSpan('full')
                    ->required()
                ->maxLength(255),

            TextInput::make('amount')
                ->numeric()
                ->required()
                ->minValue(0.01)
                ->step(0.01),

            ToggleButtons::make('provider')
            ->inline()
            ->grouped()
                ->options([
                    'paypal' => 'PayPal',
                    'stripe' => 'Stripe',
                   
                ])
                ->required(),

            Select::make('method')
              ->enum(PaymentMethod::class)
                ->options(PaymentMethod::class)
                ->required(),

             Select::make('currency')
                    ->options(CurrencyCode::class)
                    ->searchable()
                    ->required(),
        ]);
    }
}