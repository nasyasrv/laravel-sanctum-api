<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sold extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'customer_id',
        'worker_id',
        'quantity',
        'total_price',
        'sold_date',
        'status',
        'payment_method',
    ];

    public function product()
    {
        return $this->belongsTo(product::class);
    }

    public function customer()
    {
        return $this->belongsTo(customer::class);
    }

    public function worker()
    {
        return $this->belongsTo(worker::class);
    }
}
