{{-- resources/views/admin/stock-entries/_form.blade.php --}}

@php
    $stockEntry = $stockEntry ?? null;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Produit <span class="text-danger">*</span></label>
        <select name="product_id" id="productSelect"
                class="form-select @error('product_id') is-invalid @enderror" required>
            <option value="">— Sélectionner —</option>
            @foreach($products as $p)
                <option value="{{ $p->id }}"
                        data-stock="{{ $p->quantity }}"
                        data-unit="{{ $p->unit }}"
                        {{ old('product_id', $stockEntry?->product_id ?? request('product_id')) == $p->id ? 'selected' : '' }}>
                    {{ $p->name }} ({{ $p->sku }})
                </option>
            @endforeach
        </select>
        <div id="stockInfo" class="form-text text-muted"></div>
        @error('product_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Fournisseur</label>
        <select name="supplier_id" class="form-select">
            <option value="">— Aucun —</option>
            @foreach($suppliers as $s)
                <option value="{{ $s->id }}"
                    {{ old('supplier_id', $stockEntry?->supplier_id ?? '') == $s->id ? 'selected' : '' }}>
                    {{ $s->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Quantité <span class="text-danger">*</span></label>
        <input type="number"
               name="quantity"
               min="1"
               class="form-control @error('quantity') is-invalid @enderror"
               value="{{ old('quantity', $stockEntry?->quantity ?? '') }}"
               required>

        @error('quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Prix unitaire (MAD) <span class="text-danger">*</span></label>
        <input type="number"
               step="0.01"
               min="0"
               name="unit_price"
               id="unitPrice"
               class="form-control @error('unit_price') is-invalid @enderror"
               value="{{ old('unit_price', $stockEntry?->unit_price ?? '') }}"
               required>

        @error('unit_price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Total (MAD)</label>
        <input type="text"
               id="totalDisplay"
               class="form-control bg-light"
               readonly
               placeholder="Calculé auto">
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Date d'entrée <span class="text-danger">*</span></label>
        <input type="date"
               name="entry_date"
               class="form-control @error('entry_date') is-invalid @enderror"
               value="{{ old('entry_date', $stockEntry?->entry_date?->format('Y-m-d') ?? date('Y-m-d')) }}"
               required>

        @error('entry_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Référence</label>
        <input type="text"
               name="reference"
               class="form-control font-monospace @error('reference') is-invalid @enderror"
               value="{{ old('reference', $stockEntry?->reference ?? '') }}"
               placeholder="Générée automatiquement si vide">

        @error('reference')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Notes</label>
        <textarea name="notes"
                  class="form-control"
                  rows="2">{{ old('notes', $stockEntry?->notes ?? '') }}</textarea>
    </div>
</div>

<script>
function calcTotal() {
    const qty = parseFloat(document.querySelector('[name=quantity]')?.value) || 0;
    const pu  = parseFloat(document.getElementById('unitPrice')?.value) || 0;

    document.getElementById('totalDisplay').value =
        (qty * pu).toFixed(2) + ' MAD';
}

document.querySelector('[name=quantity]')?.addEventListener('input', calcTotal);
document.getElementById('unitPrice')?.addEventListener('input', calcTotal);

document.getElementById('productSelect')?.addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];

    if (!opt) return;

    const stock = opt.dataset.stock;
    const unit = opt.dataset.unit;

    document.getElementById('stockInfo').textContent =
        stock ? `Stock actuel: ${stock} ${unit}` : '';
});

window.addEventListener('load', () => {
    calcTotal();
    document.getElementById('productSelect')?.dispatchEvent(new Event('change'));
});
</script>