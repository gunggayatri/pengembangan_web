@extends('layouts.admin')

@section('content')

<h3 class="mb-4">Profile Website</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <h5 class="mb-3">Pengaturan Tampilan</h5>

        <form method="POST" action="{{ route('admin.profile.update') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Judul Website</label>
                <input type="text"
                       name="title"
                       value="{{ $setting->title }}"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Subtitle</label>
                <input type="text"
                       name="subtitle"
                       value="{{ $setting->subtitle }}"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Template WhatsApp</label>
                <textarea name="wa_template"
                          rows="5"
                          class="form-control">{{ $setting->wa_template }}</textarea>
                <small class="text-muted">
                    Gunakan <b>{nama}</b> untuk nama pelanggan
                </small>
            </div>

            <button class="btn btn-primary">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="mb-3">Test Kirim WhatsApp</h5>

        <form method="POST" action="{{ route('admin.profile.wa') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor WhatsApp</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <button class="btn btn-success">
                Kirim WhatsApp
            </button>
        </form>
    </div>
</div>

{{-- TAMBAH ANGGOTA --}}
<div class="card mt-4">
    <div class="card-body">
        <h5 class="mb-3">Tambah Anggota</h5>

        <form method="POST" action="{{ route('admin.profile.register') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-primary">
                Tambah Anggota
            </button>
        </form>
    </div>
</div>

@endsection
