<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Inventory Report</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th, td { border: 1px solid #333; padding: 6px; text-align: left; }
    .low { background: #ffecec; }
  </style>
</head>
<body>
  <h1>Inventory Report</h1>
  <p>Generated at: {{ now()->toDateTimeString() }}</p>

  <h2>All Products</h2>
  <table>
    <thead>
      <tr><th>#</th><th>Name</th><th>SKU</th><th>Price</th><th>Quantity</th><th>Reorder Level</th></tr>
    </thead>
    <tbody>
      @foreach($products as $p)
        <tr @if($p->quantity <= $p->reorder_level) class="low" @endif>
          <td>{{ $p->id }}</td>
          <td>{{ $p->name }}</td>
          <td>{{ $p->sku }}</td>
          <td>{{ number_format($p->price,2) }}</td>
          <td>{{ $p->quantity }}</td>
          <td>{{ $p->reorder_level }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <h2>Low Stock Items</h2>
  @if($lowStock->count())
    <table>
      <thead><tr><th>#</th><th>Name</th><th>Quantity</th><th>Reorder Level</th></tr></thead>
      <tbody>
        @foreach($lowStock as $p)
          <tr><td>{{ $p->id }}</td><td>{{ $p->name }}</td><td>{{ $p->quantity }}</td><td>{{ $p->reorder_level }}</td></tr>
        @endforeach
      </tbody>
    </table>
  @else
    <p>No low stock items.</p>
  @endif
</body>
</html>
