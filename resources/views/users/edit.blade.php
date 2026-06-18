@extends('layouts.app')
@section('title', 'Edit User')

@section('content')
<div class="card stat-card">
    <div class="card-body">
        <h6 class="fw-semibold mb-3">Form Edit User</h6>
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf @method('PUT')
            @include('users.form', ['user' => $user])
            <div class="mt-3">
                <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg"></i> Update</button>
                <a href="{{ route('users.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection