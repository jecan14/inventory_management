<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function printReport(Request $request)
    {
        $products = Product::orderBy('name')->get();
        $lowStock = $this->stockService->getLowStockReport();
        $totalValue = $this->stockService->getInventoryValue();

        $pdf = Pdf::loadView('reports.print', compact('products', 'lowStock', 'totalValue'))
                  ->setPaper('a4', 'portrait');

        return $pdf->stream('inventory-report.pdf');
    }

    public function lowStock()
    {
        $lowStock = $this->stockService->getLowStockReport();
        return view('reports.lowstock', compact('lowStock'));
    }

    public function inventoryValue()
    {
        $totalValue = $this->stockService->getInventoryValue();
        $products = Product::select('id', 'name', 'quantity', 'price', DB::raw('quantity * price as total_value'))
                           ->orderByDesc(DB::raw('quantity * price'))
                           ->get();

        return view('reports.inventory-value', compact('totalValue', 'products'));
    }

    public function stockMovements(Request $request)
    {
        $movements = StockMovement::with('product')
                                  ->orderBy('created_at', 'desc')
                                  ->paginate(50);

        return view('reports.stock-movements', compact('movements'));
    }

    public function stockMovementsByDate(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $movements = $this->stockService->getStockMovementsByDate(
            $validated['start_date'],
            $validated['end_date']
        );

        return view('reports.stock-movements-filtered', compact('movements'));
    }
}