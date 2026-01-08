@extends('layouts.admin')

@section('content')

<h4 class="mb-3">Tambah Pesanan Laundry</h4>

<div class="card">
    <div class="card-body">

        <form method="POST" action="{{ route('admin.orders.store') }}">
            @csrf

            {{-- NAMA --}}
            <div class="mb-3">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="customer_name" class="form-control" required>
            </div>

            {{-- WHATSAPP --}}
            <div class="mb-3">
                <label class="form-label">Nomor WhatsApp</label>
                <input type="text" name="whatsapp" class="form-control" required>
            </div>

            {{-- KATEGORI --}}
            <div class="mb-3">
                <label class="form-label">Kategori Cucian</label>
                <select name="category_id" id="category"
                        class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}"
                                data-price="{{ $cat->price }}"
                                data-unit="{{ $cat->unit }}">
                            {{ $cat->name }}
                            (Rp {{ number_format($cat->price) }} / {{ $cat->unit }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- HARGA --}}
            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="text" id="price" class="form-control" readonly>
            </div>

            {{-- QTY --}}
            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number"
                       name="qty"
                       id="qty"
                       class="form-control"
                       min="1"
                       step="1"
                       required>
                <small class="text-muted" id="unitText"></small>
            </div>

            {{-- TOTAL --}}
            <div class="mb-3">
                <label class="form-label">Total Harga</label>
                <input type="number"
                       name="total_price"
                       id="total"
                       class="form-control"
                       readonly>
            </div>

            <button class="btn btn-primary">Simpan Pesanan</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                Batal
            </a>

        </form>

    </div>
</div>

{{-- SCRIPT --}}
<script>
    const category = document.getElementById('category');
    const priceInput = document.getElementById('price');
    const qtyInput = document.getElementById('qty');
    const totalInput = document.getElementById('total');
    const unitText = document.getElementById('unitText');

    function hitungTotal() {
        const selected = category.options[category.selectedIndex];
        if (!selected.value) return;

        const price = parseFloat(selected.dataset.price);
        const unit  = selected.dataset.unit;
        const qty   = parseFloat(qtyInput.value || 0);

        priceInput.value = 'Rp ' + price.toLocaleString('id-ID');
        unitText.innerText = `Satuan: ${unit}`;

        totalInput.value = price * qty;
    }

    category.addEventListener('change', hitungTotal);
    qtyInput.addEventListener('input', hitungTotal);
</script>

@endsection
