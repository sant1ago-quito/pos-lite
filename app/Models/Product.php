<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'price',
        'cost',
        'stock',
        'min_stock',
        'active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost' => 'decimal:2',
        'active' => 'boolean',
    ];

    // Relación: un producto tiene muchos movimientos de stock
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // Relación: un producto puede estar en muchas ventas
    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    // Scope para productos con stock bajo
    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }

    // Scope para productos activos
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
