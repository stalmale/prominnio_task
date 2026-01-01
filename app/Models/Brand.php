<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use \Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use SoftDeletes;

    protected $table = 'brands';

    protected $fillable = [
        'product_id',
        'name',
        'price',
        'image',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Relationship: Brand belongs to a Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
