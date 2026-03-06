<?php

namespace App\Models;
use Database\Factories\PaymentFactory;
use App\Enums\CurrencyCode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Payment extends Model
{
     use HasFactory;
     protected $table = 'payments';
    protected $guarded = [];
    
   protected $casts = [
        'currency' => CurrencyCode::class,
    ];

 public function order():BelongsTo{
    
return $this->belongsTo(Order::class);
 }
}
