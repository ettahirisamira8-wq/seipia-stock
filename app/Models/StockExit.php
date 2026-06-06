<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockExit extends Model
{
    use HasFactory;

    protected $table = 'stock_exits';

    const REASONS = [
        'sale'       => 'Vente',
        'loss'       => 'Perte',
        'damage'     => 'Dommage',
        'return'     => 'Retour',
        'adjustment' => 'Ajustement',
        'other'      => 'Autre',
    ];

    protected $fillable = [
        'product_id',
        'user_id',
        'quantity',
        'unit_price',
        'total_price',
        'exit_date',
        'reason',
        'reference',
        'notes',
    ];

    protected $casts = [
        'exit_date'   => 'date',
        'unit_price'  => 'decimal:2',
        'total_price' => 'decimal:2',
        'quantity'    => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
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

    public function scopeByReason($query, $reason)
    {
        return $query->where('reason', $reason);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('exit_date', now()->month)
                     ->whereYear('exit_date', now()->year);
    }

    public function scopeBetweenDates($query, $from, $to)
    {
        return $query->whereBetween('exit_date', [$from, $to]);
    }

    public function getReasonLabelAttribute(): string
    {
        return self::REASONS[$this->reason] ?? $this->reason;
    }
}