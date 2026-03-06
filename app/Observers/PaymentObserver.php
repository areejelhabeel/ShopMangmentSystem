<?php

namespace App\Observers;

use App\Models\Payment;

class PaymentObserver
{
    protected function updateOrder(Payment $payment): void
    {
        $order = $payment->order;

        if (! $order) {
            return;}
             $totalPaid = $order->payments()->sum('amount');

        if ($totalPaid >= $order->total) {
            $order->status = 'shipped';
        } else {
            $order->status = 'processing';
        }

        $order->save();
    }
    
    public function created(Payment $payment): void
    {
        $this->updateOrder($payment);
    }

   
    public function updated(Payment $payment): void
    {
        $this->updateOrder($payment);
    }

   
    public function deleted(Payment $payment): void
    {
         $this->updateOrder($payment);
    }

    /**
     * Handle the Payment "restored" event.
     */
    public function restored(Payment $payment): void
    {
        $this->updateOrder($payment);
    }

   
}
