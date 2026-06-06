{{-- resources/views/admin/products/_form.blade.php --}}
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $product->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">SKU <span class="text-danger">*</span></label>
        <input type="text" name="sku" class="form-control font-monospace @error('sku') is-invalid @enderror"
               value="{{ old('sku', $product->sku ?? '') }}" required>
        @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Catégorie <span class="text-danger">*</span></label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">— Sélectionner —</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                    {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Fournisseur</label>
        <select name="supplier_id" class="form-select">
            <option value="">— Aucun —</option>
            @foreach($suppliers as $sup)
                <option value="{{ $sup->id }}"
                    {{ old('supplier_id', $product->supplier_id ?? '') == $sup->id ? 'selected' : '' }}>
                    {{ $sup->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Prix achat (MAD) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" name="purchase_price"
               class="form-control @error('purchase_price') is-invalid @enderror"
               value="{{ old('purchase_price', $product->purchase_price ?? '') }}" required>
        @error('purchase_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Prix vente (MAD) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" name="selling_price"
               class="form-control @error('selling_price') is-invalid @enderror"
               value="{{ old('selling_price', $product->selling_price ?? '') }}" required>
        @error('selling_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Stock initial</label>
        <input type="number" min="0" name="quantity"
               class="form-control @error('quantity') is-invalid @enderror"
               value="{{ old('quantity', $product->quantity ?? 0) }}">
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Stock minimum (alerte)</label>
        <input type="number" min="0" name="min_stock"
               class="form-control"
               value="{{ old('min_stock', $product->min_stock ?? 5) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Unité</label>
        <input type="text" name="unit" class="form-control"
               value="{{ old('unit', $product->unit ?? 'unité') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Code-barres</label>
        <input type="text" name="barcode" class="form-control font-monospace @error('barcode') is-invalid @enderror"
               value="{{ old('barcode', $product->barcode ?? '') }}">
        @error('barcode')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Statut</label>
        <div class="form-check form-switch mt-2">
            <input class="form-check-input" type="checkbox" name="active" value="1" id="activeSwitch"
                   {{ old('active', $product->active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="activeSwitch">Produit actif</label>
        </div>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control" rows="2">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Image</label>
        @if(!empty($product->image))
            <div class="mb-2">
                <img src="{{ $product->image_url }}" alt="" style="height:80px;border-radius:8px;object-fit:cover">
            </div>
        @endif
        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
               accept="image/*">
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>