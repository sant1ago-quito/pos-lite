<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class StockEntry extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedProduct = null;
    public $quantity = '';
    public $notes = '';
    public $movementType = 'entrada'; // entrada o ajuste

    protected $rules = [
        'selectedProduct' => 'required',
        'quantity' => 'required|integer|min:1',
        'notes' => 'nullable|string|max:500',
    ];

    protected $messages = [
        'selectedProduct.required' => 'Debes seleccionar un producto',
        'quantity.required' => 'La cantidad es obligatoria',
        'quantity.integer' => 'La cantidad debe ser un número entero',
        'quantity.min' => 'La cantidad debe ser mayor a 0',
    ];

    public function selectProduct($productId)
    {
        $this->selectedProduct = Product::find($productId);
        $this->search = '';
    }

    public function clearProduct()
    {
        $this->selectedProduct = null;
        $this->quantity = '';
        $this->notes = '';
    }

    public function addStock()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $product = Product::find($this->selectedProduct->id);
            $previousStock = $product->stock;
            $newStock = $previousStock + $this->quantity;

            // Registrar movimiento
            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'entrada',
                'quantity' => $this->quantity,
                'previous_stock' => $previousStock,
                'new_stock' => $newStock,
                'notes' => $this->notes ?: 'Entrada de stock',
            ]);

            // Actualizar stock del producto
            $product->update(['stock' => $newStock]);

            DB::commit();

            session()->flash('success', "Stock actualizado: {$product->name} ahora tiene {$newStock} unidades");
            
            $this->clearProduct();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error al registrar entrada de stock: ' . $e->getMessage());
        }
    }

    public function render()
    {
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

        // Obtener últimos movimientos de entrada
        $recentMovements = StockMovement::with('product')
            ->where('type', 'entrada')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('livewire.stock-entry', [
            'products' => $products,
            'recentMovements' => $recentMovements,
        ])->layout('layouts.app');
    }
}
