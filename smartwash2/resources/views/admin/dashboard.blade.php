@extends('layouts.admin')

@section('content')
<h3 class="mb-4">Dashboard SmartWash</h3>

<div class="row">
    @php
        $cards = [
            ['Pesanan Hari Ini', $todayOrders, 'primary'],
            ['Total Pesanan', $totalOrders, 'dark'],
            ['Menunggu', $menunggu, 'secondary'],
            ['Dicuci', $dicuci, 'warning'],
            ['Disetrika', $disetrika, 'info'],
            ['Selesai', $selesai, 'success'],
        ];
    @endphp

    @foreach ($cards as [$title, $value, $color])
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-{{ $color }}">
            <div class="card-body">
                <h6>{{ $title }}</h6>
                <h2>{{ $value }}</h2>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-4">
    <a href="/admin/orders/create" class="btn btn-success">+ Tambah Pesanan</a>
    <a href="/admin/orders" class="btn btn-outline-dark">Lihat Semua Pesanan</a>
</div>
@endsection
