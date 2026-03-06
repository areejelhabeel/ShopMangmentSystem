<?php

namespace App\Models;
use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Customer extends Model
{  
    use HasFactory;
    protected $fillable = [
        'name',
        'email',
        'country',
        'photo',
        'phone',
        ];
         protected $casts = [
        'birthday' => 'date',
    ];
       public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    } 

     public function addresses(): MorphToMany
    {
        return $this->morphToMany(Address::class, 'addressable');
    }
        public function payments(): HasManyThrough
    {
        return $this->hasManyThrough(Payment::class, Order::class, 'customer_id');
    }
}
