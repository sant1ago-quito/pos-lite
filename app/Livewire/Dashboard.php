<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Dashboard extends Component
{
    public $period = 'today'; // today, week, month

    public function render()
    {
        // Calcular fecha inicial según el periodo
        $startDate = match($this->period) {
            'today' => Carbon::today(),
            'week' => Carbon::now()->startOfWeek(),
            'month' => Carbon::now()->startOfMonth(),
            default => Carbon::today(),
        };

        // Ventas del periodo
        $sales = Sale::where('created_at', '>=', $startDate)->get();
        $totalSales = $sales->sum('total');
        $totalProfit = $sales->sum('profit');
        $salesCount = $sales->count();
        $itemsSold = $sales->sum('total_items');

        // Promedio por venta
        $averageTicket = $salesCount > 0 ? $totalSales / $salesCount : 0;

        // Productos más vendidos del periodo
        $topProducts = SaleItem::select('product_name', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as revenue'))
            ->whereHas('sale', function($query) use ($startDate) {
                $query->where('created_at', '>=', $startDate);
            })
            ->groupBy('product_name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // Productos con stock bajo
        $lowStockProducts = Product::active()
            ->lowStock()
            ->orderBy('stock')
            ->limit(10)
            ->get();

        // Ventas recientes
        $recentSales = Sale::with('items')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Estadísticas generales
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::where('active', true)->count(),
            'low_stock_count' => Product::active()->lowStock()->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
            'total_inventory_value' => Product::sum(DB::raw('stock * cost')),
        ];

        return view('livewire.dashboard', [
            'totalSales' => $totalSales,
            'totalProfit' => $totalProfit,
            'salesCount' => $salesCount,
            'itemsSold' => $itemsSold,
            'averageTicket' => $averageTicket,
            'topProducts' => $topProducts,
            'lowStockProducts' => $lowStockProducts,
            'recentSales' => $recentSales,
            'stats' => $stats,
        ])->layout('layouts.app');
    }
}
