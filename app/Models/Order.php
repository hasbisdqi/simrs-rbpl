<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'visit_id',
        'order_type',
        'status',
        'clinical_notes',
        'expertise_text',
        'file_path',
    ];

    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}