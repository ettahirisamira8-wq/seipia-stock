<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'description',
        'sku',
        'barcode',
        'category_id',
        'supplier_id',
        'purchase_price',
        'selling_price',
        'quantity',
        'min_stock',
        'unit',
        'image',
        'active',
    ];

    protected $casts = [
        'purchase_price' => 'float',
        'selling_price'  => 'float',
        'quantity'       => 'integer',
        'min_stock'      => 'integer',
        'active'         => 'boolean',
    ];

    protected $appends = [
        'image_url',
        'stock_status',
        'profit_margin',
        'stock_value',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Catégorie du produit
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Fournisseur principal du produit
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Toutes les entrées de stock pour ce produit
     */
    public function stockEntries()
    {
        return $this->hasMany(StockEntry::class);
    }

    /**
     * Toutes les sorties de stock pour ce produit
     */
    public function stockExits()
    {
        return $this->hasMany(StockExit::class);
    }

    /**
     * Historique complet des mouvements (entrées + sorties)
     */
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class)->latest();
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Produits dont le stock est inférieur ou égal au seuil minimum
     */
    public function scopeLowStock($query)
    {
        return $query->whereColumn('quantity', '<=', 'min_stock');
    }

    /**
     * Produits en rupture de stock totale
     */
    public function scopeOutOfStock($query)
    {
        return $query->where('quantity', 0);
    }

    /**
     * Produits actifs uniquement
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Filtrer par catégorie
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Filtrer par fournisseur
     */
    public function scopeBySupplier($query, $supplierId)
    {
        return $query->where('supplier_id', $supplierId);
    }

    /**
     * Recherche par nom, SKU ou code-barres
     */
    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('sku', 'like', "%{$term}%")
              ->orWhere('barcode', 'like', "%{$term}%");
        });
    }

    /**
     * Trier par valeur de stock décroissante
     */
    public function scopeByStockValue($query)
    {
        return $query->orderByRaw('quantity * purchase_price DESC');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    /**
     * URL publique de l'image produit
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return Storage::url($this->image);
        }

        return asset('images/product-placeholder.png');
    }

    /**
     * Statut du stock: ok | low | out
     */
    public function getStockStatusAttribute(): string
    {
        if ($this->quantity === 0) {
            return 'out';
        }

        if ($this->quantity <= $this->min_stock) {
            return 'low';
        }

        return 'ok';
    }

    /**
     * Marge bénéficiaire en pourcentage
     */
    public function getProfitMarginAttribute(): float
    {
        if ($this->purchase_price <= 0) {
            return 0;
        }

        return round(
            (($this->selling_price - $this->purchase_price) / $this->purchase_price) * 100,
            2
        );
    }

    /**
     * Valeur totale du stock (quantité × prix d'achat)
     */
    public function getStockValueAttribute(): float
    {
        return round($this->quantity * $this->purchase_price, 2);
    }

    /*
    |--------------------------------------------------------------------------
    | MUTATORS
    |--------------------------------------------------------------------------
    */

    /**
     * SKU toujours en majuscules
     */
    public function setSkuAttribute(string $value): void
    {
        $this->attributes['sku'] = strtoupper(trim($value));
    }

    /**
     * Nom avec première lettre majuscule
     */
    public function setNameAttribute(string $value): void
    {
        $this->attributes['name'] = ucfirst(trim($value));
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES UTILITAIRES
    |--------------------------------------------------------------------------
    */

    /**
     * Vérifie si le stock est suffisant pour une quantité demandée
     */
    public function hasStock(int $quantity): bool
    {
        return $this->quantity >= $quantity;
    }

    /**
     * Incrémente le stock du produit
     */
    public function incrementStock(int $quantity): void
    {
        $this->increment('quantity', $quantity);
    }

    /**
     * Décrémente le stock du produit (avec vérification)
     *
     * @throws \Exception si stock insuffisant
     */
    public function decrementStock(int $quantity): void
    {
        if (! $this->hasStock($quantity)) {
            throw new \Exception(
                "Stock insuffisant pour le produit [{$this->name}]. "
                . "Disponible: {$this->quantity}, demandé: {$quantity}."
            );
        }

        $this->decrement('quantity', $quantity);
    }

    /**
     * Libellé du statut stock pour affichage
     */
    public function getStockStatusLabel(): string
    {
        return match ($this->stock_status) {
            'out' => 'Rupture de stock',
            'low' => 'Stock faible',
            default => 'En stock',
        };
    }

    /**
     * Classe CSS Bootstrap pour le badge de statut
     */
    public function getStockStatusBadgeClass(): string
    {
        return match ($this->stock_status) {
            'out' => 'danger',
            'low' => 'warning',
            default => 'success',
        };
    }
}