@extends('layouts.app')
@section('title', 'Edit Bahan Baku')

@section('content')
<div class="card stat-card">
    <div class="card-body">
        <h6 class="fw-semibold mb-3">Form Edit Bahan Baku</h6>
        <form method="POST" action="{{ route('bahan-baku.update', $bahanBaku) }}">
            @csrf @method('PUT')
            @include('bahan_baku.form', ['bahanBaku' => $bahanBaku])
            <div class="mt-3">
                <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg"></i> Update</button>
                <a href="{{ route('bahan-baku.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection