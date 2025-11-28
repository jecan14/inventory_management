<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'sku', 'description', 'price', 'quantity', 'reorder_level', 'is_active'
    ];

    // helper: whether this product is at or below reorder level
    public function needsReorder(): bool
    {
        return $this->quantity <= $this->reorder_level;
    }
}
