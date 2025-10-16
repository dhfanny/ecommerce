<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
protected $fillable = [
        'user_id', 'product_id', 'product_name', 'quantity', 'total_price', 'status', 'payment_url'
    ];
}
