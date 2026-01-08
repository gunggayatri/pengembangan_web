<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'customer_name',
        'whatsapp',
        'status',
        'total_price'
    ];

    public function details()
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }
}
