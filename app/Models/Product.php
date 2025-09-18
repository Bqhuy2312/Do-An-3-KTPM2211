<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'description', 'price', 'stock', 'category_id', 'status'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function specifications() {
        return $this->hasMany(Specification::class);
    }

    public function images() {
        return $this->hasMany(ProductImage::class);
    }

    public function reviews() {
        return $this->hasMany(Review::class);
    }
    public function orderItems() {
        return $this->hasMany(OrderItem::class);
    }
}