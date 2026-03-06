<?php

namespace App\Models;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Product extends Model implements HasMedia
{       use HasFactory;

    use InteractsWithMedia;

  
    protected $table = 'products';

    protected $fillable  = [
        'name',
        'description',
        'sku',
        'price',
        'featured',
        'visibility',
        'backorder',
        'requires_shipping',
        'published_at',
    ];
    

 public function categories():BelongsToMany{

return  $this->belongsToMany(Category::class,'category_product','product_id','category_id')->withTimestamps();
        }


public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }


 public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('product-images')
            ->useDisk('product-images')
            ->acceptsMimeTypes(['image/jpeg'])
            ->registerMediaConversions(function (Media $media): void {
                $this
                    ->addMediaConversion('thumb')
                    ->width(40)
                    ->height(40);
            });
    }
}
