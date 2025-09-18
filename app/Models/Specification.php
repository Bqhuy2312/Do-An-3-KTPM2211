<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specification extends Model
{
    public $timestamps = false;
    protected $fillable = ['product_id', 'hw', 'value'];

    public function product() {
        return $this->belongsTo(Product::class);
    }
}