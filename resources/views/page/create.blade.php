@extends('layouts.main')

@section('content')
<div class="form-page">
    <a href="{{ route('produk.index') }}" class="back-link">← Kembali ke produk</a>
    <div class="mb-4 mt-3">
        <span class="eyebrow eyebrow-dark">INVENTARIS</span>
        <h1 class="page-title mt-2 mb-1">Tambah Produk</h1>
        <p class="text-secondary mb-0">Lengkapi informasi produk yang ingin dicatat.</p>
    </div>

    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="content-card form-card">
        @csrf
        @include('page.partials.produk-form')
        <div class="form-actions">
            <a href="{{ route('produk.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-green">Simpan produk</button>
        </div>
    </form>
</div>
@endsection
