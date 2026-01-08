@extends('layouts.admin')

@section('content')
<h3>Edit Kategori Cucian</h3>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('admin.categories.update', $category->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Kategori</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ $category->name }}"
               required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number"
               name="price"
               class="form-control"
               value="{{ $category->price }}"
               required>
    </div>

    <div class="mb-3">
        <label>Satuan</label>
        <select name="unit" class="form-control" required>
            <option value="kg" {{ $category->unit == 'kg' ? 'selected' : '' }}>Kg</option>
            <option value="lembar" {{ $category->unit == 'lembar' ? 'selected' : '' }}>Lembar</option>
            <option value="pcs" {{ $category->unit == 'pcs' ? 'selected' : '' }}>Pcs</option>
        </select>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>
@endsection
