<?php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = ['product_id', 'quantity_change', 'type', 'notes'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}