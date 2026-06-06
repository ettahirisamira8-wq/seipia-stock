{{-- resources/views/admin/suppliers/_form.blade.php --}}
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $supplier->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">ICE</label>
        <input type="text" name="ice" class="form-control @error('ice') is-invalid @enderror"
               value="{{ old('ice', $supplier->ice ?? '') }}" placeholder="Numéro ICE (15 chiffres)">
        @error('ice')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $supplier->email ?? '') }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Téléphone</label>
        <input type="text" name="phone" class="form-control"
               value="{{ old('phone', $supplier->phone ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Personne de contact</label>
        <input type="text" name="contact_person" class="form-control"
               value="{{ old('contact_person', $supplier->contact_person ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Ville</label>
        <input type="text" name="city" class="form-control"
               value="{{ old('city', $supplier->city ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Adresse</label>
        <input type="text" name="address" class="form-control"
               value="{{ old('address', $supplier->address ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Notes</label>
        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $supplier->notes ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="active" value="1" id="activeSwitch"
                   {{ old('active', $supplier->active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="activeSwitch">Fournisseur actif</label>
        </div>
    </div>
</div>