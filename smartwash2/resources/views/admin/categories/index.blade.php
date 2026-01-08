@extends('layouts.admin')

@section('content')
<h2 class="mb-3">Data Kategori</h2>

<a href="{{ route('admin.categories.create') }}" class="btn btn-success mb-3">
    + Tambah Kategori
</a>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Satuan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($categories as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->name }}</td>
            <td>Rp {{ number_format($item->price) }}</td>
            <td>{{ $item->unit }}</td>
            <td>
                <a href="{{ route('admin.categories.edit', $item->id) }}"
                   class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('admin.categories.destroy', $item->id) }}"
                      method="POST"
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger"
                        onclick="return confirm('Hapus kategori?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Belum ada kategori</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $categories->links() }}
@endsection
