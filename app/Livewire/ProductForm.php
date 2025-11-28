<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Product;

class ProductForm extends Component
{
    public $productId = null;
    public $name, $sku, $description, $price = 0, $quantity = 0, $reorder_level = 0;

    protected $listeners = ['openProductForm' => 'open'];

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:255|unique:products,sku,' . ($this->productId ?? 'NULL') . ',id',
            'description' => 'nullable|string',
            'price' => 'numeric|min:0',
            'quantity' => 'integer|min:0',
            'reorder_level' => 'integer|min:0',
        ];
    }

    public function open($id = null)
    {
        $this->productId = $id;
        if ($id) {
            $p = Product::find($id);
            $this->name = $p->name;
            $this->sku = $p->sku;
            $this->description = $p->description;
            $this->price = $p->price;
            $this->quantity = $p->quantity;
            $this->reorder_level = $p->reorder_level;
        } else {
            $this->reset(['name','sku','description','price','quantity','reorder_level','productId']);
        }

        $this->dispatchBrowserEvent('show-product-form');
    }

    public function save()
    {
        $this->validate();

        $data = $this->only(['name','sku','description','price','quantity','reorder_level']);

        if ($this->productId) {
            $product = Product::find($this->productId)->update($data);
            session()->flash('status', 'Product updated.');
        } else {
            Product::create($data);
            session()->flash('status', 'Product created.');
        }

        $this->emit('productSaved');
        $this->dispatchBrowserEvent('hide-product-form');
    }

    public function render()
    {
        return view('livewire.product-form');
    }
}
