<?php

namespace App\Filament\Resources\Payments\Pages;
use App\Jobs\ProcessPayment;
use App\Filament\Resources\Payments\PaymentResource;
use App\Jobs\SendPaymentReceipt;
use Filament\Resources\Pages\CreateRecord;

class CreatePayment extends CreateRecord
{
    protected static string $resource = PaymentResource::class;

    protected function afterCreate(): void
    {
        ProcessPayment::dispatch($this->record);
      
    }
}
