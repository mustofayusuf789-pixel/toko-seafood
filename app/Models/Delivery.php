<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = [
        'customer_name',
        'destination',
        'contact_phone',
        'items_summary',
        'delivery_date',
        'delivery_time',
        'driver_info',
        'status',
        'proof_photo',
    ];
}