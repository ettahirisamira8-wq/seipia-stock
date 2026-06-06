{{-- resources/views/admin/categories/_form.blade.php --}}

<div class="row g-4">

    <div class="col-md-8">
        <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
        <input type="text" name="name"
               class="form-control form-control-lg @error('name') is-invalid @enderror"
               placeholder="Ex: Pompes, Irrigation..."
               value="{{ old('name', $category->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <div class="w-100 p-3 rounded-3 border bg-light">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="active" value="1"
                       id="activeSwitch" role="switch"
                       {{ old('active', $category->active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="activeSwitch">Catégorie active</label>
                <div class="text-muted small">Visible dans l'application</div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control" rows="2"
                  placeholder="Description optionnelle...">{{ old('description', $category->description ?? '') }}</textarea>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Couleur</label>
        <div class="input-group">
            <input type="color" name="color" id="colorPicker"
                   class="form-control form-control-color"
                   style="width:55px;cursor:pointer"
                   value="{{ old('color', $category->color ?? '#2563eb') }}"
                   oninput="syncColor(this.value)">
            <input type="text" id="colorHex" class="form-control font-monospace"
                   placeholder="#2563eb"
                   value="{{ old('color', $category->color ?? '#2563eb') }}"
                   oninput="syncColorFromText(this.value)">
        </div>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">
            Icône Bootstrap
            <a href="https://icons.getbootstrap.com" target="_blank" class="ms-1 small text-primary">
                <i class="bi bi-box-arrow-up-right"></i> Voir
            </a>
        </label>
        <div class="input-group">
            <span class="input-group-text bg-white">
                <i id="iconPreview" class="bi bi-{{ old('icon', $category->icon ?? 'tag') }} fs-5"></i>
            </span>
            <input type="text" name="icon" class="form-control"
                   placeholder="ex: box-seam, droplet, sun..."
                   value="{{ old('icon', $category->icon ?? '') }}"
                   oninput="updateIcon(this.value)">
        </div>
        <div class="text-muted small mt-1">Sans "bi-"</div>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Aperçu</label>
        <div id="previewCard" class="rounded-3 p-3 text-white d-flex align-items-center gap-3"
             style="background:{{ old('color', $category->color ?? '#2563eb') }}">
            <i id="previewIcon" class="bi bi-{{ old('icon', $category->icon ?? 'tag') }} fs-2"></i>
            <div>
                <div class="fw-bold" id="previewName">{{ old('name', $category->name ?? 'Nom catégorie') }}</div>
                <div class="small opacity-75">Aperçu</div>
            </div>
        </div>
    </div>

</div>

<script>
function syncColor(val) {
    document.getElementById('colorHex').value = val;
    document.getElementById('previewCard').style.background = val;
}
function syncColorFromText(val) {
    if (/^#[0-9A-Fa-f]{6}$/.test(val)) {
        document.getElementById('colorPicker').value = val;
        document.getElementById('previewCard').style.background = val;
    }
}
function updateIcon(val) {
    const icon = val || 'tag';
    document.getElementById('iconPreview').className = 'bi bi-' + icon + ' fs-5';
    document.getElementById('previewIcon').className = 'bi bi-' + icon + ' fs-2';
}
document.querySelector('input[name=name]').addEventListener('input', function() {
    document.getElementById('previewName').textContent = this.value || 'Nom catégorie';
});
</script>