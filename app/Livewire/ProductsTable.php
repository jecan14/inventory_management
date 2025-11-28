<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;

class ProductsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortField = 'id';
    public $sortDirection = 'desc';
    public $selectedProductId = null; // for edit/delete
    protected $listeners = ['productSaved' => '$refresh'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function confirmDelete($id)
    {
        $this->selectedProductId = $id;
        $this->dispatchBrowserEvent('confirm-delete'); // you can handle with JS modal
    }

    public function delete()
    {
        if ($this->selectedProductId) {
            Product::find($this->selectedProductId)->delete();
            session()->flash('status', 'Product deleted.');
            $this->selectedProductId = null;
            $this->emit('productSaved');
        }
    }

    public function render()
    {
        $query = Product::query()
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('sku', 'like', "%{$this->search}%"));

        $products = $query->orderBy($this->sortField, $this->sortDirection)
                          ->paginate($this->perPage);

        // quick counts for alerts
        $lowStockCount = Product::whereColumn('quantity', '<=', 'reorder_level')->count();

        return view('livewire.products-table', compact('products', 'lowStockCount'));
    }
}
