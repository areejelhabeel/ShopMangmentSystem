@component('mail::message')
# Payment Receipt

Dear {{ $order->customer->name }},

Thank you for your payment of **{{ $payment->amount }} {{ strtoupper($payment->currency) }}**.

**Order Number:** {{ $order->number }}  
**Payment Reference:** {{ $payment->reference }}  

@component('mail::button', ['url' => route('orders.show', $order)])
View Order
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent