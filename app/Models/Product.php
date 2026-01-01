<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
 use \Illuminate\Database\Eloquent\SoftDeletes; 

class Product extends Model
{
    use SoftDeletes; 

    protected $table = 'products';

     protected $fillable = [
        'product_name',
        'description',
        'details',
        'image',
        'price',
        'created_by',
    ];

   

    public function brands()
    {
        return $this->hasMany(Brand::class);
    }

     protected static function booted()
    {
        static::deleting(function ($product) {
            if ($product->isForceDeleting()) {
                $product->brands()->forceDelete();
            } else {
                $product->brands()->delete();
            }
        });
    }

}
