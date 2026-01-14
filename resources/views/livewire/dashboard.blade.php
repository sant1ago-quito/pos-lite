<div>
    {{-- Selector de Periodo --}}
    <div class="mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center gap-4">
                <span class="font-semibold text-gray-700">📅 Ver datos de:</span>
                <div class="flex gap-2">
                    <button 
                        wire:click="$set('period', 'today')"
                        class="px-4 py-2 rounded-lg {{ $period == 'today' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Hoy
                    </button>
                    <button 
                        wire:click="$set('period', 'week')"
                        class="px-4 py-2 rounded-lg {{ $period == 'week' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Esta Semana
                    </button>
                    <button 
                        wire:click="$set('period', 'month')"
                        class="px-4 py-2 rounded-lg {{ $period == 'month' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Este Mes
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Tarjetas de KPIs --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between mb-2">
                <div class="text-sm opacity-90">Total Ventas</div>
                <div class="text-3xl">💰</div>
            </div>
            <div class="text-3xl font-bold">${{ number_format($totalSales, 2) }}</div>
            <div class="text-xs opacity-75 mt-1">{{ $salesCount }} transacciones</div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between mb-2">
                <div class="text-sm opacity-90">Ganancias</div>
                <div class="text-3xl">📈</div>
            </div>
            <div class="text-3xl font-bold">${{ number_format($totalProfit, 2) }}</div>
            <div class="text-xs opacity-75 mt-1">
                Margen: {{ $totalSales > 0 ? number_format(($totalProfit / $totalSales) * 100, 1) : 0 }}%
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between mb-2">
                <div class="text-sm opacity-90">Productos Vendidos</div>
                <div class="text-3xl">📦</div>
            </div>
            <div class="text-3xl font-bold">{{ $itemsSold }}</div>
            <div class="text-xs opacity-75 mt-1">unidades</div>
        </div>

        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between mb-2">
                <div class="text-sm opacity-90">Ticket Promedio</div>
                <div class="text-3xl">🎫</div>
            </div>
            <div class="text-3xl font-bold">${{ number_format($averageTicket, 2) }}</div>
            <div class="text-xs opacity-75 mt-1">por venta</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Top Productos Más Vendidos --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4 flex items-center">
                <span class="mr-2">🏆</span> Top 5 Productos
            </h2>
            
            @if($topProducts->count() > 0)
                <div class="space-y-3">
                    @foreach($topProducts as $index => $product)
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold">
                                {{ $index + 1 }}
                            </div>
                            <div class="flex-1">
                                <div class="font-semibold text-sm">{{ $product->product_name }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ $product->total_sold }} unidades vendidas
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-green-600">${{ number_format($product->revenue, 2) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No hay ventas en este periodo</p>
            @endif
        </div>

        {{-- Productos con Stock Bajo --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4 flex items-center">
                <span class="mr-2">⚠️</span> Stock Bajo
            </h2>
            
            @if($lowStockProducts->count() > 0)
                <div class="space-y-2">
                    @foreach($lowStockProducts as $product)
                        <div class="flex items-center justify-between p-3 border-l-4 {{ $product->stock == 0 ? 'border-red-500 bg-red-50' : 'border-yellow-500 bg-yellow-50' }} rounded">
                            <div>
                                <div class="font-semibold text-sm">{{ $product->name }}</div>
                                <div class="text-xs text-gray-600">Código: {{ $product->code }}</div>
                            </div>
                            <div class="text-right">
                                @if($product->stock == 0)
                                    <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                        SIN STOCK
                                    </span>
                                @else
                                    <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                        {{ $product->stock }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">✅ Todo el stock está bien</p>
            @endif
        </div>
    </div>

    {{-- Ventas Recientes --}}
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">🛒 Últimas Ventas</h2>
        
        @if($recentSales->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#ID</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Productos</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Ganancia</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($recentSales as $sale)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm font-medium">#{{ $sale->id }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $sale->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500">
                                    {{ $sale->items->pluck('product_name')->take(2)->implode(', ') }}
                                    @if($sale->items->count() > 2)
                                        <span class="text-blue-600">+{{ $sale->items->count() - 2 }} más</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">{{ $sale->total_items }}</td>
                                <td class="px-4 py-3 text-sm font-bold text-blue-600">
                                    ${{ number_format($sale->total, 2) }}
                                </td>
                                <td class="px-4 py-3 text-sm font-bold text-green-600">
                                    ${{ number_format($sale->profit, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-8">No hay ventas registradas</p>
        @endif
    </div>

    {{-- Estadísticas Generales --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-gray-500 text-sm mb-1">Valor del Inventario</div>
            <div class="text-2xl font-bold text-blue-600">
                ${{ number_format($stats['total_inventory_value'], 2) }}
            </div>
            <div class="text-xs text-gray-500 mt-1">
                {{ $stats['total_products'] }} productos totales
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-gray-500 text-sm mb-1">Productos Activos</div>
            <div class="text-2xl font-bold text-green-600">
                {{ $stats['active_products'] }}
            </div>
            <div class="text-xs text-gray-500 mt-1">
                disponibles para venta
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-gray-500 text-sm mb-1">Alertas de Stock</div>
            <div class="text-2xl font-bold text-yellow-600">
                {{ $stats['low_stock_count'] }}
            </div>
            <div class="text-xs text-gray-500 mt-1">
                {{ $stats['out_of_stock'] }} sin stock
            </div>
        </div>
    </div>
</div>
