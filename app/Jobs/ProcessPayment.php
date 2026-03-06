<?php

namespace App\Jobs;

use App\Models\Payment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentReceiptMail;

class ProcessPayment implements ShouldQueue

{ use Dispatchable, InteractsWithQueue,Queueable;

    
    public function __construct(public Payment $payment)
    {
        
    }

     public function handle(): void
    {
        $order = $this->payment->order;

        if (! $order) {
            return;
        }

      
        $totalPaid = $order->payments()->sum('amount');

        if ($totalPaid >= $order->total) {
            $order->update(['status' => 'paid']);
        } else {
            $order->update(['status' => 'pending']);
        }

     if (!empty($order->customer?->email)) {
            Mail::to($order->customer->email)
                ->send(new PaymentReceiptMail($this->payment));
        }
    }
} 

