@extends('layouts.main')

@section('content')
<div class="form-page">
    <a href="{{ route('produk.index') }}" class="back-link">← Kembali ke produk</a>
    <div class="mb-4 mt-3">
        <span class="eyebrow eyebrow-dark">INVENTARIS</span>
        <h1 class="page-title mt-2 mb-1">Edit Produk</h1>
        <p class="text-secondary mb-0">Perbarui informasi {{ $produk->nama_produk }}.</p>
    </div>

    <form action="{{ route('produk.update', $produk) }}" method="POST" enctype="multipart/form-data" class="content-card form-card">
        @csrf
        @method('PUT')
        @include('page.partials.produk-form', ['produk' => $produk])
        <div class="form-actions">
            <a href="{{ route('produk.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-green">Simpan perubahan</button>
        </div>
    </form>
</div>
@endsection
