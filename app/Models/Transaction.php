<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_number', 'items', 'subtotal', 'total', 'paid', 'change',
    ];

    protected $casts = [
        'items' => 'array',
    ];
}
