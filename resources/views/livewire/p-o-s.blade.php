<div>
    {{-- Alertas y Mensajes --}}
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Alerta de Stock Bajo --}}
    @if ($lowStockProducts > 0)
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
            ⚠️ <strong>{{ $lowStockProducts }}</strong> productos con stock bajo
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Panel Izquierdo: Búsqueda y Productos --}}
        <div class="lg:col-span-2 space-y-4">
            {{-- Búsqueda de Productos --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">🔍 Buscar Producto</h2>
                <input 
                    wire:model.live.debounce.300ms="search"
                    type="text" 
                    placeholder="Busca por nombre o código..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    autofocus
                >
            </div>

            {{-- Lista de Productos --}}
            @if ($search)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-4">Resultados</h3>
                    <div class="space-y-2">
                        @forelse ($products as $product)
                            <div class="flex items-center justify-between p-3 hover:bg-gray-50 border border-gray-200 rounded-lg cursor-pointer"
                                 wire:click="addToCart({{ $product->id }})">
                                <div class="flex-1">
                                    <div class="font-semibold">{{ $product->name }}</div>
                                    <div class="text-sm text-gray-500">
                                        Código: {{ $product->code }} | 
                                        Stock: <span class="{{ $product->stock <= $product->min_stock ? 'text-red-600 font-bold' : 'text-green-600' }}">
                                            {{ $product->stock }}
                                        </span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-bold text-blue-600">${{ number_format($product->price, 2) }}</div>
                                    <button class="bg-blue-500 text-white px-4 py-1 rounded hover:bg-blue-600 text-sm">
                                        + Agregar
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-4">No se encontraron productos</p>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>

        {{-- Panel Derecho: Carrito y Total --}}
        <div class="space-y-4">
            {{-- Carrito de Compras --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">🛒 Carrito</h2>
                
                @if (empty($cart))
                    <p class="text-gray-500 text-center py-8">El carrito está vacío</p>
                @else
                    <div class="space-y-3 mb-4">
                        @foreach ($cart as $item)
                            <div class="border border-gray-200 rounded-lg p-3">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex-1">
                                        <div class="font-semibold text-sm">{{ $item['name'] }}</div>
                                        <div class="text-xs text-gray-500">${{ number_format($item['price'], 2) }} c/u</div>
                                    </div>
                                    <button 
                                        wire:click="removeFromCart({{ $item['id'] }})"
                                        class="text-red-500 hover:text-red-700 text-sm">
                                        ✕
                                    </button>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <button 
                                            wire:click="decrementQuantity({{ $item['id'] }})"
                                            class="bg-gray-200 hover:bg-gray-300 w-8 h-8 rounded flex items-center justify-center">
                                            -
                                        </button>
                                        <span class="font-bold w-8 text-center">{{ $item['quantity'] }}</span>
                                        <button 
                                            wire:click="incrementQuantity({{ $item['id'] }})"
                                            class="bg-gray-200 hover:bg-gray-300 w-8 h-8 rounded flex items-center justify-center">
                                            +
                                        </button>
                                    </div>
                                    <div class="font-bold text-blue-600">
                                        ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Total --}}
                    <div class="border-t pt-4">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-xl font-bold">TOTAL:</span>
                            <span class="text-3xl font-bold text-green-600">${{ number_format($total, 2) }}</span>
                        </div>

                        {{-- Botones de Acción --}}
                        <div class="space-y-2">
                            <button 
                                wire:click="processSale"
                                class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-lg">
                                💰 PROCESAR VENTA
                            </button>
                            <button 
                                wire:click="clearCart"
                                class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 rounded-lg">
                                ✕ Cancelar
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Instrucciones Rápidas --}}
            <div class="bg-blue-50 rounded-lg p-4 text-sm">
                <h3 class="font-bold mb-2">💡 Ayuda Rápida</h3>
                <ul class="space-y-1 text-gray-700">
                    <li>• Busca productos por nombre o código</li>
                    <li>• Click para agregar al carrito</li>
                    <li>• Ajusta cantidades con +/-</li>
                    <li>• Procesa la venta cuando estés listo</li>
                </ul>
            </div>
        </div>
    </div>
</div>
