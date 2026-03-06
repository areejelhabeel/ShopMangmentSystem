<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Category extends Model implements HasMedia
{
   
    use HasFactory;

    use InteractsWithMedia;

    protected $table = 'categories';

   protected $fillable = [
        'name',
        'description',
        'slug',
        'parent_id',
    ];
    protected $casts = [
        'visiblity' => 'boolean',
    ];

   
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

  
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

   
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'category_product', 'category_id', 'product_id');
    }
}