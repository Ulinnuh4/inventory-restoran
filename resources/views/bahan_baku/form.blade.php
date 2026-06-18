@php $b = $bahanBaku ?? null; @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Bahan</label>
        <input type="text" name="nama_bahan" class="form-control"
               value="{{ old('nama_bahan', $b->nama_bahan ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Satuan</label>
        <input type="text" name="satuan" class="form-control"
               placeholder="kg / liter / pcs"
               value="{{ old('satuan', $b->satuan ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Stok Awal</label>
        <input type="number" name="stok" class="form-control" min="0" step="0.01"
               value="{{ old('stok', $b->stok ?? 0) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Stok Minimum</label>
        <input type="number" name="stok_minimum" class="form-control" min="0" step="0.01"
               value="{{ old('stok_minimum', $b->stok_minimum ?? 0) }}" required>
    </div>
</div>