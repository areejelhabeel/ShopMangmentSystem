<?php

namespace App\Models;
use Database\Factories\OrderItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class OrderItem extends Model
{
  use HasFactory;



    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
        'qty',
    ];
    protected static function booted()
{
    static::creating(function ($item) {
        $item->total_price = $item->qty * $item->unit_price;
    });
}
      public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
     public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
