<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Brand extends Model
{
      use HasFactory;
    protected $table = 'brands';
    protected $fillable = [
        'name',
        'description',
        'slug',];
    
    protected $casts= [
       
        'visiblity' => 'boolean',

    ];
  public function addresses(): MorphToMany
    {
        return $this->morphToMany(Address::class, 'addressable');
    }


    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'brand_id','id');
    }
}
