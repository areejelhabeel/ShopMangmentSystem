<?php

namespace App\Filament\Resources\Orders\Pages;
use App\Filament\Resources\Orders\OrdersResource;
use App\Filament\Resources\Orders\Schemas\OrdersForm;
use App\Models\Order;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\CreateRecord\Concerns\HasWizard;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Support\Icons\Heroicon;

class CreateOrders extends CreateRecord
{
    use HasWizard;

    protected static string $resource = OrdersResource::class;

   
    protected function getSteps(): array
    {
        return [
            Step::make('Order Details')
                ->schema([
                    Section::make()
                        ->schema(OrdersForm::getDetailsComponents())
                        ->columns(),
                ]),

            Step::make('Order Items')
                ->schema([
                    Section::make()
                        ->schema([OrdersForm::getItemsRepeater()]),
                ]),
        ];
    }

    protected function afterCreate(): void
    {
       
        $order = $this->record;

     //   $user = auth()->user();

        Notification::make()
            ->title('New order')
            ->icon(Heroicon::ShoppingBag)
            ->body("**{$order->customer?->name} ordered {$order->orderItems->count()} products.**")
            ->actions([
                Action::make('View')
                    ->url(OrdersResource::getUrl('edit', ['record' => $order])),
            ]);
          //  ->sendToDatabase($user);
    }
}