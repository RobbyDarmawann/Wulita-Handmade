<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    protected $guarded = ['id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getStockAttribute($value)
    {
        if ($this->variants()->count() > 0) {
            return $this->variants()->sum('stock');
        }
        
        return $value;
    }

    public function getIsPromoAttribute()
    {
        return !is_null($this->discount_price) && $this->discount_price > 0;
    }

    public function getFinalPriceAttribute()
    {
        return $this->is_promo ? $this->discount_price : $this->price;
    }
}