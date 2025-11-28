<div>
  <div class="flex items-center justify-between mb-4">
    <div class="flex items-center">
      <input wire:model.debounce.300ms="search" placeholder="Search product..." class="border p-2 rounded" />
      <select wire:model="perPage" class="ml-2 border p-2 rounded">
        <option value="5">5</option>
        <option value="10">10</option>
        <option value="25">25</option>
      </select>
    </div>

    <div>
      <button onclick="Livewire.emit('openProductForm', null)" class="px-4 py-2 bg-blue-600 text-white rounded">Add product</button>
    </div>
  </div>

  @if($lowStockCount > 0)
    <div class="mb-4 p-3 bg-yellow-50 border-l-4 border-yellow-400">
      <strong>{{ $lowStockCount }}</strong> product(s) at or below reorder level. <a href="#reorder-list" class="underline">View</a>
    </div>
  @endif

  <table class="min-w-full bg-white shadow rounded">
    <thead>
      <tr>
        <th wire:click="sortBy('id')" class="cursor-pointer p-2">#</th>
        <th wire:click="sortBy('name')" class="cursor-pointer p-2">Name</th>
        <th class="p-2">SKU</th>
        <th wire:click="sortBy('price')" class="cursor-pointer p-2">Price</th>
        <th class="p-2">Quantity</th>
        <th class="p-2">Reorder level</th>
        <th class="p-2">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($products as $product)
        <tr class="border-t">
          <td class="p-2">{{ $product->id }}</td>
          <td class="p-2">{{ $product->name }}</td>
          <td class="p-2">{{ $product->sku }}</td>
          <td class="p-2">{{ number_format($product->price,2) }}</td>
          <td class="p-2">
            {{ $product->quantity }}
            @if($product->quantity <= $product->reorder_level)
              <span class="ml-2 text-sm text-red-600 font-semibold">Low</span>
            @endif
          </td>
          <td class="p-2">{{ $product->reorder_level }}</td>
          <td class="p-2">
            <button wire:click="$emit('openProductForm', {{ $product->id }})" class="px-2 py-1 bg-green-500 text-white rounded">Edit</button>
            <button wire:click="confirmDelete({{ $product->id }})" class="px-2 py-1 bg-red-500 text-white rounded">Delete</button>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" class="p-4 text-center">No products found.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="mt-4">
    {{ $products->links() }}
  </div>

  {{-- confirmation JS listener --}}
  <script>
    window.addEventListener('confirm-delete', () => {
      if (confirm('Delete product?')) {
        Livewire.emit('deleteConfirmed');
      }
    });

    Livewire.on('deleteConfirmed', () => {
      Livewire.emit('delete');
    });

    // Hook opening product form
    Livewire.on('openProductForm', (id) => {
      // triggers in ProductForm component
    });
  </script>
</div>
