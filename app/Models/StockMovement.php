<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockMovement extends Model
{
    use HasFactory;

    protected $table = 'stock_movements';

    // Pas de updated_at nécessaire, un mouvement est immuable
    const UPDATED_AT = null;

    protected $fillable = [
        'product_id',
        'type',
        'quantity',
        'quantity_before',
        'quantity_after',
        'reference',
        'movable_type',
        'movable_id',
        'user_id',
    ];

    protected $casts = [
        'quantity'        => 'integer',
        'quantity_before' => 'integer',
        'quantity_after'  => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /**
     * Relation polymorphique: pointe vers StockEntry ou StockExit
     */
    public function movable()
    {
        return $this->morphTo();
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeEntries($query)
    {
        return $query->where('type', 'IN');
    }

    public function scopeExits($query)
    {
        return $query->where('type', 'OUT');
    }

    public function scopeByProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
                     ->whereYear('created_at', now()->year);
    }

    public function scopeForChart($query, int $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days))
                     ->selectRaw('DATE(created_at) as date, type, SUM(quantity) as total')
                     ->groupBy('date', 'type')
                     ->orderBy('date');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getTypeIconAttribute(): string
    {
        return $this->type === 'IN' ? '↑' : '↓';
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'IN' ? 'Entrée' : 'Sortie';
    }

    public function getTypeBadgeClassAttribute(): string
    {
        return $this->type === 'IN' ? 'success' : 'danger';
    }
}