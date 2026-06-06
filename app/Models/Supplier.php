<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'suppliers';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'city',
        'ice',
        'contact_person',
        'active',
        'notes',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    protected $appends = [
        'total_entries_count',
        'total_purchased_value',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function stockEntries()
    {
        return $this->hasMany(StockEntry::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('email', 'like', "%{$term}%")
              ->orWhere('phone', 'like', "%{$term}%")
              ->orWhere('city', 'like', "%{$term}%")
              ->orWhere('ice', 'like', "%{$term}%");
        });
    }

    public function scopeWithEntriesCount($query)
    {
        return $query->withCount('stockEntries');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getTotalEntriesCountAttribute(): int
    {
        return $this->stockEntries()->count();
    }

    public function getTotalPurchasedValueAttribute(): float
    {
        return (float) $this->stockEntries()->sum('total_price');
    }

    public function getFormattedTotalPurchasedAttribute(): string
    {
        return number_format($this->total_purchased_value, 2, '.', ' ') . ' MAD';
    }

    /*
    |--------------------------------------------------------------------------
    | MUTATORS
    |--------------------------------------------------------------------------
    */

    public function setNameAttribute(string $value): void
    {
        $this->attributes['name'] = ucwords(strtolower(trim($value)));
    }

    public function setEmailAttribute(?string $value): void
    {
        $this->attributes['email'] = $value ? strtolower(trim($value)) : null;
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES UTILITAIRES
    |--------------------------------------------------------------------------
    */

    /**
     * Vérifie si le fournisseur peut être supprimé (aucune entrée liée)
     */
    public function isDeletable(): bool
    {
        return $this->stockEntries()->count() === 0;
    }

    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= strtoupper($word[0] ?? '');
        }
        return $initials;
    }
}