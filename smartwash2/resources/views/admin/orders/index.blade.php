@extends('layouts.admin')

@section('content')
<h3>Pencatatan Pesanan</h3>

<div class="d-flex justify-content-between mb-3">
    <a href="/admin/orders/create" class="btn btn-success">+ Tambah Pesanan</a>

    <form method="GET">
        <input type="text" name="search" placeholder="Cari pelanggan..." class="form-control">
    </form>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>WhatsApp</th>
            <th>Status</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($orders as $order)
        <tr>
            <td>LDR-{{ $order->id }}</td>
            <td>{{ $order->customer_name }}</td>
            <td>{{ $order->whatsapp }}</td>
            <td>{{ ucfirst($order->status) }}</td>
            <td>Rp {{ number_format($order->total_price) }}</td>
            <td>
    @if ($order->status != 'selesai')
        <div class="dropdown">
            <button class="btn btn-sm btn-secondary dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown">
                Aksi
            </button>

            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item text-warning"
                       href="{{ route('admin.orders.status', [$order->id, 'dicuci']) }}">
                        Dicuci
                    </a>
                </li>
                <li>
                    <a class="dropdown-item text-info"
                       href="{{ route('admin.orders.status', [$order->id, 'disetrika']) }}">
                        Disetrika
                    </a>
                </li>
                <li>
                    <a class="dropdown-item text-success"
                       href="{{ route('admin.orders.status', [$order->id, 'selesai']) }}">
                        Selesai
                    </a>
                </li>
            </ul>
        </div>
    @else
        <span class="badge bg-success">Selesai</span>
    @endif
</td>

        </tr>
        @endforeach
    </tbody>
</table>

{{ $orders->links() }}

@endsection
 @if (session('wa_link'))
<script>
    window.open("{{ session('wa_link') }}", "_blank");
</script>
@endif
