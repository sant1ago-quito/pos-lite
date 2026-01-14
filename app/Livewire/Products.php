<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class Products extends Component
{
    use WithPagination;

    // Propiedades del formulario
    public $productId = null;
    public $code = '';
    public $name = '';
    public $description = '';
    public $price = '';
    public $cost = '';
    public $stock = 0;
    public $min_stock = 5;
    public $active = true;

    // Control de modal
    public $showModal = false;
    public $isEditMode = false;

    // Búsqueda y filtros
    public $search = '';
    public $filterStock = 'all'; // all, low, out

    protected $rules = [
        'code' => 'required|string|max:50',
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'cost' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'min_stock' => 'required|integer|min:0',
        'active' => 'boolean',
    ];

    protected $messages = [
        'code.required' => 'El código es obligatorio',
        'code.unique' => 'Este código ya está en uso',
        'name.required' => 'El nombre es obligatorio',
        'price.required' => 'El precio es obligatorio',
        'price.numeric' => 'El precio debe ser un número',
        'cost.required' => 'El costo es obligatorio',
        'cost.numeric' => 'El costo debe ser un número',
        'stock.required' => 'El stock es obligatorio',
        'stock.integer' => 'El stock debe ser un número entero',
    ];

    // Resetear paginación al buscar
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStock()
    {
        $this->resetPage();
    }

    // Abrir modal para crear
    public function create()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->showModal = true;
    }

    // Abrir modal para editar
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        
        $this->productId = $product->id;
        $this->code = $product->code;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->cost = $product->cost;
        $this->stock = $product->stock;
        $this->min_stock = $product->min_stock;
        $this->active = $product->active;
        
        $this->isEditMode = true;
        $this->showModal = true;
    }

    // Guardar producto (crear o actualizar)
    public function save()
    {
        // Validación dinámica para código único
        $rules = $this->rules;
        if ($this->isEditMode) {
            $rules['code'] = 'required|string|max:50|unique:products,code,' . $this->productId;
        } else {
            $rules['code'] = 'required|string|max:50|unique:products,code';
        }

        $this->validate($rules);

        $data = [
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'cost' => $this->cost,
            'stock' => $this->stock,
            'min_stock' => $this->min_stock,
            'active' => $this->active,
        ];

        if ($this->isEditMode) {
            $product = Product::findOrFail($this->productId);
            $product->update($data);
            session()->flash('success', 'Producto actualizado correctamente');
        } else {
            Product::create($data);
            session()->flash('success', 'Producto creado correctamente');
        }

        $this->closeModal();
    }

    // Eliminar producto
    public function delete($id)
    {
        $product = Product::findOrFail($id);
        
        // Verificar si tiene ventas asociadas
        if ($product->saleItems()->count() > 0) {
            session()->flash('error', 'No se puede eliminar: el producto tiene ventas registradas');
            return;
        }

        $product->delete();
        session()->flash('success', 'Producto eliminado correctamente');
    }

    // Cambiar estado activo/inactivo
    public function toggleActive($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['active' => !$product->active]);
        
        $status = $product->active ? 'activado' : 'desactivado';
        session()->flash('success', "Producto {$status} correctamente");
    }

    // Cerrar modal
    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
        $this->resetValidation();
    }

    // Resetear formulario
    private function resetForm()
    {
        $this->productId = null;
        $this->code = '';
        $this->name = '';
        $this->description = '';
        $this->price = '';
        $this->cost = '';
        $this->stock = 0;
        $this->min_stock = 5;
        $this->active = true;
    }

    public function render()
    {
        $products = Product::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('code', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterStock === 'low', function ($query) {
                $query->whereColumn('stock', '<=', 'min_stock');
            })
            ->when($this->filterStock === 'out', function ($query) {
                $query->where('stock', 0);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $stats = [
            'total' => Product::count(),
            'active' => Product::where('active', true)->count(),
            'low_stock' => Product::whereColumn('stock', '<=', 'min_stock')->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
        ];

        return view('livewire.products', [
            'products' => $products,
            'stats' => $stats,
        ])->layout('layouts.app');
    }
}
