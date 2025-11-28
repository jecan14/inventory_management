<x-layouts.app>
  <div>
    @livewire('products-table')
    @livewire('product-form')
  </div>
</x-layouts.app>

{{-- or if not using custom AppLayout component --}}
{{-- @extends('layouts.app') and use @section('content') ... --}}
