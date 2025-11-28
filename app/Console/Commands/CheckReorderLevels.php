<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class CheckReorderLevels extends Command
{
    protected $signature = 'inventory:check-reorder';
    protected $description = 'Check products at or below reorder level and notify admin';

    public function handle()
    {
        $low = Product::whereColumn('quantity', '<=', 'reorder_level')->get();

        if ($low->count()) {
            Log::info('Low stock items: ' . $low->pluck('name')->join(', '));
            // Uncomment to send email notification
            // Mail::to('admin@example.com')->send(new \App\Mail\LowStockAlert($low));
            
            $this->info("Found {$low->count()} product(s) at or below reorder level.");
        } else {
            $this->info('All products are above reorder level.');
        }

        return 0;
    }
}