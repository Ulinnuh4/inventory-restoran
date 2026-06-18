@php $u = $user ?? null; $isEdit = isset($user); @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control"
               value="{{ old('name', $u->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
               value="{{ old('email', $u->email ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Role</label>
        <select name="role" class="form-select" required>
            <option value="">-- Pilih Role --</option>
            <option value="manajer" {{ old('role', $u->role ?? '') === 'manajer' ? 'selected' : '' }}>Manajer Restoran</option>
            <option value="kapten" {{ old('role', $u->role ?? '') === 'kapten' ? 'selected' : '' }}>Kapten Dapur</option>
        </select>
    </div>
    <div class="col-md-6"></div>
    <div class="col-md-6">
        <label class="form-label">
            Password
            @if($isEdit)<small class="text-muted">(kosongkan jika tidak diubah)</small>@endif
        </label>
        <input type="password" name="password" class="form-control"
               {{ $isEdit ? '' : 'required' }}>
    </div>
    <div class="col-md-6">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control"
               {{ $isEdit ? '' : 'required' }}>
    </div>
</div>