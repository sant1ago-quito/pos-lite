<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'total',
        'total_items',
        'profit'
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'profit' => 'decimal:2',
    ];

    // Relación: una venta tiene muchos items
    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}
