<?php

namespace App\Models;

use App\Enums\CountryCode;
use Database\Factories\OrderAddressFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderAddress extends Model
{
  
    use HasFactory;

    protected $table = 'order_addresses';

  
    protected function casts(): array
    {
        return [
            'country' => CountryCode::class,
        ];
    }

 
    public function addressable(): MorphTo
    {
        return $this->morphTo();
    }
}