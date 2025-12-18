<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
        'upazila_thana',
        'district',
        'order_note',
        'payment_method',
        'delivery_method',
        'delivery_charge',
        'user_id',
        'total_amount',
        'status'
    ];

    protected $casts = [
        'delivery_charge' => 'decimal:2',
        'total_amount'    => 'decimal:2',
    ];
}