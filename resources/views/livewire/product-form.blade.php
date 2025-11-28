<div>
  <!-- You can implement this as a modal. We'll rely on simple JS show/hide events -->
  <div id="product-form-modal" style="display:none;" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded w-11/12 md:w-2/3">
      <h2 class="text-lg font-semibold mb-4">{{ $productId ? 'Edit Product' : 'Add Product' }}</h2>
      <div class="grid grid-cols-1 gap-3">
        <input wire:model.defer="name" placeholder="Name" class="border p-2 rounded" />
        <input wire:model.defer="sku" placeholder="SKU" class="border p-2 rounded" />
        <textarea wire:model.defer="description" placeholder="Description" class="border p-2 rounded"></textarea>
        <div class="flex gap-2">
          <input wire:model.defer="price" type="number" step="0.01" placeholder="Price" class="border p-2 rounded" />
          <input wire:model.defer="quantity" type="number" placeholder="Quantity" class="border p-2 rounded" />
          <input wire:model.defer="reorder_level" type="number" placeholder="Reorder level" class="border p-2 rounded" />
        </div>
      </div>

      <div class="mt-4 flex justify-end gap-2">
        <button onclick="document.getElementById('product-form-modal').style.display='none'" class="px-4 py-2 rounded border">Cancel</button>
        <button wire:click="save" class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
      </div>
    </div>
  </div>

  <script>
    window.addEventListener('show-product-form', () => {
      document.getElementById('product-form-modal').style.display = 'flex';
    });
    window.addEventListener('hide-product-form', () => {
      document.getElementById('product-form-modal').style.display = 'none';
    });
  </script>
</div>
