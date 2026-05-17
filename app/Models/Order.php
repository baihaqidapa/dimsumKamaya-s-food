<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'nama',
        'no_hp',
        'alamat',
        'total_price',
        'status',
        'payment_status',
        'payment_proof'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
