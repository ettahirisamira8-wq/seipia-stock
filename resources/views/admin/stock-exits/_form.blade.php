@php
    $stockExit = $stockExit ?? null;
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
                        data-price="{{ $p->selling_price }}"
                        data-unit="{{ $p->unit }}"
                        {{ old('product_id', $stockExit?->product_id ?? '') == $p->id ? 'selected' : '' }}>
                    {{ $p->name }} (Stock: {{ $p->quantity }} {{ $p->unit }})
                </option>
            @endforeach
        </select>

        <div id="stockInfo" class="form-text"></div>

        @error('product_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Raison <span class="text-danger">*</span></label>
        <select name="reason"
                class="form-select @error('reason') is-invalid @enderror"
                required>
            @foreach($reasons as $key => $label)
                <option value="{{ $key }}"
                    {{ old('reason', $stockExit?->reason ?? 'sale') === $key ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        @error('reason')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Quantité <span class="text-danger">*</span></label>

        <input type="number"
               name="quantity"
               id="qtyInput"
               min="1"
               class="form-control @error('quantity') is-invalid @enderror"
               value="{{ old('quantity', $stockExit?->quantity ?? '') }}"
               required>

        <div id="qtyWarning" class="text-danger small mt-1 d-none">
            <i class="bi bi-exclamation-triangle"></i>
            Quantité dépasse le stock disponible
        </div>

        @error('quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Prix unitaire (MAD)</label>

        <input type="number"
               step="0.01"
               min="0"
               name="unit_price"
               id="unitPrice"
               class="form-control @error('unit_price') is-invalid @enderror"
               value="{{ old('unit_price', $stockExit?->unit_price ?? '') }}"
               placeholder="Auto depuis produit">

        @error('unit_price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Total (MAD)</label>

        <input type="text"
               id="totalDisplay"
               class="form-control bg-light"
               readonly>
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Date de sortie <span class="text-danger">*</span></label>

        <input type="date"
               name="exit_date"
               class="form-control @error('exit_date') is-invalid @enderror"
               value="{{ old('exit_date', $stockExit?->exit_date?->format('Y-m-d') ?? date('Y-m-d')) }}"
               required>

        @error('exit_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Référence</label>

        <input type="text"
               name="reference"
               class="form-control font-monospace @error('reference') is-invalid @enderror"
               value="{{ old('reference', $stockExit?->reference ?? '') }}"
               placeholder="Générée automatiquement si vide">

        @error('reference')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Notes</label>

        <textarea name="notes"
                  class="form-control"
                  rows="2">{{ old('notes', $stockExit?->notes ?? '') }}</textarea>
    </div>
</div>

<script>
let maxStock = 0;

document.getElementById('productSelect')?.addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];

    if (!opt) return;

    maxStock = parseInt(opt.dataset.stock) || 0;

    const price = opt.dataset.price || '';
    const unit  = opt.dataset.unit || '';

    document.getElementById('stockInfo').textContent =
        maxStock > 0
            ? 'Disponible: ' + maxStock + ' ' + unit
            : 'Stock insuffisant';

    document.getElementById('stockInfo').className =
        'form-text ' + (maxStock > 0 ? 'text-muted' : 'text-danger');

    if (price) {
        document.getElementById('unitPrice').value = price;
    }

    calcTotal();
    checkQty();
});

function checkQty() {
    const qty = parseInt(document.getElementById('qtyInput')?.value) || 0;
    const warn = document.getElementById('qtyWarning');

    if (maxStock > 0 && qty > maxStock) {
        warn.classList.remove('d-none');
    } else {
        warn.classList.add('d-none');
    }
}

function calcTotal() {
    const qty = parseFloat(document.getElementById('qtyInput')?.value) || 0;
    const pu  = parseFloat(document.getElementById('unitPrice')?.value) || 0;

    document.getElementById('totalDisplay').value =
        (qty * pu).toFixed(2) + ' MAD';
}

document.getElementById('qtyInput')?.addEventListener('input', () => {
    calcTotal();
    checkQty();
});

document.getElementById('unitPrice')?.addEventListener('input', calcTotal);

window.addEventListener('load', () => {
    calcTotal();
    document.getElementById('productSelect')?.dispatchEvent(new Event('change'));
});
</script>