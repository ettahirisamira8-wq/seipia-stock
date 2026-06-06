<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockEntry extends Model
{
    use HasFactory;

    protected $table = 'stock_entries';

    protected $fillable = [
        'product_id',
        'supplier_id',
        'user_id',
        'quantity',
        'unit_price',
        'total_price',
        'entry_date',
        'reference',
        'notes',
    ];

    protected $casts = [
        'entry_date'  => 'date',
        'unit_price'  => 'decimal:2',
        'total_price' => 'decimal:2',
        'quantity'    => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function stockMovement()
    {
        return $this->morphOne(StockMovement::class, 'movable');
    }

    public function scopeByProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeBySupplier($query, $supplierId)
    {
        return $query->where('supplier_id', $supplierId);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('entry_date', now()->month)
                     ->whereYear('entry_date', now()->year);
    }

    public function scopeBetweenDates($query, $from, $to)
    {
        return $query->whereBetween('entry_date', [$from, $to]);
    }
}