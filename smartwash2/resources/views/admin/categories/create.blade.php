@extends('layouts.admin')

@section('content')
<h3>Tambah Kategori Cucian</h3>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('admin.categories.store') }}">
    @csrf

    <div class="mb-3">
        <label>Nama Kategori</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="price" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Satuan</label>
        <select name="unit" class="form-control" required>
            <option value="">-- Pilih --</option>
            <option value="kg">Kg</option>
            <option value="pcs">Pcs</option>
            <option value="lembar">Lembar</option>
        </select>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
