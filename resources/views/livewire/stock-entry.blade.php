<div>
    {{-- Mensajes --}}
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

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Formulario de Entrada --}}
        <div>
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-2xl font-bold mb-6">📦 Entrada de Stock</h2>

                {{-- Buscar Producto --}}
                @if(!$selectedProduct)
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Buscar Producto</label>
                        <input 
                            wire:model.live.debounce.300ms="search"
                            type="text" 
                            placeholder="🔍 Busca por nombre o código..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            autofocus>
                    </div>

                    {{-- Resultados de búsqueda --}}
                    @if($search)
                        <div class="space-y-2 mb-6">
                            @forelse($products as $product)
                                <div 
                                    wire:click="selectProduct({{ $product->id }})"
                                    class="p-3 border border-gray-200 rounded-lg hover:bg-blue-50 cursor-pointer transition">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <div class="font-semibold">{{ $product->name }}</div>
                                            <div class="text-sm text-gray-500">
                                                Código: {{ $product->code }} | Stock actual: 
                                                <span class="{{ $product->stock <= $product->min_stock ? 'text-red-600 font-bold' : 'text-green-600' }}">
                                                    {{ $product->stock }}
                                                </span>
                                            </div>
                                        </div>
                                        <button class="bg-blue-500 text-white px-4 py-1 rounded hover:bg-blue-600 text-sm">
                                            Seleccionar
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">No se encontraron productos</p>
                            @endforelse
                        </div>
                    @endif
                @else
                    {{-- Producto Seleccionado --}}
                    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="font-bold text-lg">{{ $selectedProduct->name }}</div>
                                <div class="text-sm text-gray-600">Código: {{ $selectedProduct->code }}</div>
                                <div class="text-sm text-gray-600">Stock actual: 
                                    <span class="font-bold text-blue-600">{{ $selectedProduct->stock }}</span> unidades
                                </div>
                            </div>
                            <button 
                                wire:click="clearProduct"
                                class="text-red-500 hover:text-red-700">
                                ✕
                            </button>
                        </div>
                    </div>

                    {{-- Formulario --}}
                    <form wire:submit.prevent="addStock">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cantidad a Agregar *</label>
                            <input 
                                type="number" 
                                wire:model="quantity"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('quantity') border-red-500 @enderror"
                                placeholder="Ej: 50"
                                min="1">
                            @error('quantity') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Notas</label>
                            <textarea 
                                wire:model="notes"
                                rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                placeholder="Ej: Compra a proveedor XYZ, factura #123"></textarea>
                            @error('notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        {{-- Vista previa --}}
                        @if($quantity)
                            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <div class="text-sm text-gray-600 mb-1">Nuevo stock será:</div>
                                <div class="text-2xl font-bold text-green-600">
                                    {{ $selectedProduct->stock + (int)$quantity }} unidades
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    (Stock actual: {{ $selectedProduct->stock }} + Entrada: {{ $quantity }})
                                </div>
                            </div>
                        @endif

                        <div class="flex gap-3">
                            <button 
                                type="button"
                                wire:click="clearProduct"
                                class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 rounded-lg">
                                Cancelar
                            </button>
                            <button 
                                type="submit"
                                class="flex-1 bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-lg">
                                ✅ Registrar Entrada
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            {{-- Ayuda --}}
            <div class="bg-blue-50 rounded-lg p-4 text-sm">
                <h3 class="font-bold mb-2">💡 ¿Cuándo usar esto?</h3>
                <ul class="space-y-1 text-gray-700">
                    <li>• Cuando recibes mercancía nueva</li>
                    <li>• Al comprar productos a proveedores</li>
                    <li>• Para ajustar inventario después de un conteo</li>
                    <li>• Al devolver productos defectuosos</li>
                </ul>
            </div>
        </div>

        {{-- Historial de Entradas --}}
        <div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">📋 Últimas Entradas</h2>
                
                <div class="space-y-3">
                    @forelse($recentMovements as $movement)
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <div class="font-semibold">{{ $movement->product->name }}</div>
                                    <div class="text-xs text-gray-500">Código: {{ $movement->product->code }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-bold text-green-600">+{{ $movement->quantity }}</div>
                                    <div class="text-xs text-gray-500">
                                        {{ $movement->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex justify-between items-center text-sm">
                                <div class="text-gray-600">
                                    Stock: {{ $movement->previous_stock }} → 
                                    <span class="font-bold text-blue-600">{{ $movement->new_stock }}</span>
                                </div>
                            </div>
                            
                            @if($movement->notes)
                                <div class="mt-2 text-xs text-gray-500 italic">
                                    📝 {{ $movement->notes }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No hay entradas registradas</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
