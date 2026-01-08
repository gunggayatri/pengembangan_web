<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $table = 'order_details';

    protected $fillable = [
        'order_id',
        'category_id',
        'qty',
        'price',
        'subtotal'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
