<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class POS extends Component
{
    public $search = ''; // Búsqueda de productos
    public $cart = []; // Carrito de compras
    public $total = 0; // Total de la venta

    // Actualiza la búsqueda en tiempo real
    public function updatedSearch()
    {
        // Livewire automáticamente actualiza la vista
    }

    // Agregar producto al carrito
    public function addToCart($productId)
    {
        $product = Product::find($productId);

        if (!$product || !$product->active) {
            session()->flash('error', 'Producto no disponible');
            return;
        }

        if ($product->stock <= 0) {
            session()->flash('error', 'Producto sin stock');
            return;
        }

        // Si ya está en el carrito, incrementar cantidad
        if (isset($this->cart[$productId])) {
            // Verificar que no exceda el stock disponible
            if ($this->cart[$productId]['quantity'] >= $product->stock) {
                session()->flash('error', 'No hay suficiente stock disponible');
                return;
            }
            $this->cart[$productId]['quantity']++;
        } else {
            // Agregar nuevo producto al carrito
            $this->cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'cost' => $product->cost,
                'quantity' => 1,
                'stock' => $product->stock,
            ];
        }

        $this->calculateTotal();
        $this->search = ''; // Limpiar búsqueda
    }

    // Incrementar cantidad de producto en carrito
    public function incrementQuantity($productId)
    {
        if (isset($this->cart[$productId])) {
            $product = Product::find($productId);
            
            if ($this->cart[$productId]['quantity'] >= $product->stock) {
                session()->flash('error', 'No hay más stock disponible');
                return;
            }
            
            $this->cart[$productId]['quantity']++;
            $this->calculateTotal();
        }
    }

    // Decrementar cantidad de producto en carrito
    public function decrementQuantity($productId)
    {
        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity']--;
            
            if ($this->cart[$productId]['quantity'] <= 0) {
                unset($this->cart[$productId]);
            }
            
            $this->calculateTotal();
        }
    }

    // Remover producto del carrito
    public function removeFromCart($productId)
    {
        if (isset($this->cart[$productId])) {
            unset($this->cart[$productId]);
            $this->calculateTotal();
        }
    }

    // Calcular total
    public function calculateTotal()
    {
        $this->total = collect($this->cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
    }

    // Procesar venta (con atomicidad para evitar problemas de stock)
    public function processSale()
    {
        if (empty($this->cart)) {
            session()->flash('error', 'El carrito está vacío');
            return;
        }

        try {
            DB::beginTransaction();

            $totalProfit = 0;
            $totalItems = 0;

            // Verificar stock disponible antes de procesar
            foreach ($this->cart as $item) {
                $product = Product::lockForUpdate()->find($item['id']);
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stock insuficiente para {$product->name}");
                }
            }

            // Crear la venta
            $sale = Sale::create([
                'total' => $this->total,
                'total_items' => 0, // Lo actualizaremos después
                'profit' => 0, // Lo actualizaremos después
            ]);

            // Procesar cada item del carrito
            foreach ($this->cart as $item) {
                $product = Product::find($item['id']);
                
                // Crear item de venta
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'cost' => $product->cost,
                    'subtotal' => $product->price * $item['quantity'],
                ]);

                // Registrar movimiento de stock
                $previousStock = $product->stock;
                $newStock = $previousStock - $item['quantity'];

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'salida',
                    'quantity' => $item['quantity'],
                    'previous_stock' => $previousStock,
                    'new_stock' => $newStock,
                    'notes' => "Venta #{$sale->id}",
                ]);

                // Actualizar stock del producto
                $product->update(['stock' => $newStock]);

                // Calcular ganancia
                $profit = ($product->price - $product->cost) * $item['quantity'];
                $totalProfit += $profit;
                $totalItems += $item['quantity'];
            }

            // Actualizar totales de la venta
            $sale->update([
                'total_items' => $totalItems,
                'profit' => $totalProfit,
            ]);

            DB::commit();

            // Limpiar carrito
            $this->cart = [];
            $this->total = 0;

            session()->flash('success', "¡Venta procesada! Total: $" . number_format($this->total, 2) . " - Ganancia: $" . number_format($totalProfit, 2));

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error al procesar la venta: ' . $e->getMessage());
        }
    }

    // Cancelar venta (limpiar carrito)
    public function clearCart()
    {
        $this->cart = [];
        $this->total = 0;
        $this->search = '';
    }

    public function render()
    {
        // Buscar productos activos
        $products = Product::active()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('code', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('name')
            ->limit(10)
            ->get();

        // Obtener productos con stock bajo
        $lowStockProducts = Product::active()->lowStock()->count();

        return view('livewire.p-o-s', [
            'products' => $products,
            'lowStockProducts' => $lowStockProducts,
        ])->layout('layouts.app');
    }
}
