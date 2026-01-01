<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use \Illuminate\Database\Eloquent\SoftDeletes;
    

class Seller extends Model
{
    use SoftDeletes;


     protected $fillable = [
        'name',
        'email',
        'mobile_no',
        'country',
        'state',
        'skills',
        'password',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'skills' => 'array',
    ];
}