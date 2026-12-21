<div class="mb-3">
    <label class="form-label">Certification Name</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $certification->name ?? '') }}">
    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Issuer (e.g. Cisco, Microsoft)</label>
    <input type="text" name="issuer" class="form-control"
           value="{{ old('issuer', $certification->issuer ?? '') }}">
    @error('issuer') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
        @foreach (['Planned', 'In Progress', 'Completed'] as $s)
            <option value="{{ $s }}" {{ old('status', $certification->status ?? 'Planned') == $s ? 'selected' : '' }}>
                {{ $s }}
            </option>
        @endforeach
    </select>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Date Obtained</label>
        <input type="date" name="date_obtained" class="form-control"
               value="{{ old('date_obtained', isset($certification->date_obtained) ? $certification->date_obtained->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Expiry Date</label>
        <input type="date" name="expiry_date" class="form-control"
               value="{{ old('expiry_date', isset($certification->expiry_date) ? $certification->expiry_date->format('Y-m-d') : '') }}">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Notes (optional)</label>
    <textarea name="notes" rows="3" class="form-control">{{ old('notes', $certification->notes ?? '') }}</textarea>
</div>