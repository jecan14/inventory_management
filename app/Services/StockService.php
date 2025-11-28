<?php
<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function updateStock(Product $product, int $delta, string $type = null, string $notes = null)
    {
        DB::transaction(function () use ($product, $delta, $type, $notes) {
            StockMovement::create([
                'product_id' => $product->id,
                'quantity_change' => $delta,
                'type' => $type,
                'notes' => $notes,
            ]);

            $product->quantity = $product->quantity + $delta;
            $product->save();
        });

        return $product;
    }

    public function getInventoryValue()
    {
        return Product::sum(DB::raw('quantity * price'));
    }

    public function getLowStockReport()
    {
        return Product::whereColumn('quantity', '<=', 'reorder_level')
                      ->select('id', 'name', 'quantity', 'reorder_level', 
                               DB::raw('(reorder_level - quantity) as required_qty'))
                      ->get();
    }

    public function getStockMovementsByDate($startDate, $endDate)
    {
        return StockMovement::whereBetween('created_at', [$startDate, $endDate])
                            ->with('product')
                            ->orderBy('created_at', 'desc')
                            ->get();
    }
}