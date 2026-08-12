<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory , SoftDeletes;

    protected $fillable = [
        'brand_id',
        'category_id',
        'name',
        'slug',
        'regular_price',
        'sale_price',
        'sku',
        'stock_quantity',
        'stock_status',
        'featured',
        'short_description',
        'description',
        'status',
        'thumbnail',
        'created_by',
    ];



    public function brand(){
        return $this->belongsTo(Brand::class,'brand_id');
    }

    public function category(){
        return $this->belongsTo(Category::class,'category_id');
    }

    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function images(){
        return $this->hasMany(Productimage::class,'product_id');
    }

    public function products(){
        return $this->hasMany(Product::class,'brand_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tags::class, 'product_tags', 'product_id', 'tag_id');
    }


    public function scopeDraft($query){
        return $query->where('status','draft');
    }

    public function scopeStatus($query, $statusType){
        return $query->where('status', $statusType);
    }
}
