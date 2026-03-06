<?php

namespace App\Models;

use App\Enums\CountryCode;
use App\Models\Brand;
use App\Models\Customer;
use Database\Factories\AddressFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Address extends Model
{

    use HasFactory;

    protected $table = 'addresses';
protected $fillable = [
        'street',
        'city',
        'state',
        'postal_code',
        'country',
    ];

    protected function casts(): array
    {
        return [
            'country' => CountryCode::class,
        ];
    }

 
    public function customers(): MorphToMany
    {
        return $this->morphedByMany(Customer::class, 'addressable');
    }

   
    public function brands(): MorphToMany
    {
        return $this->morphedByMany(Brand::class, 'addressable');
    }
}