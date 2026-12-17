@extends('layouts.main')

@section('content')
<section class="hero-panel">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="eyebrow">INVENTARIS PERLENGKAPAN OLAHRAGA</span>
            <h1 class="display-5 fw-bold mt-3 mb-3">Semua kebutuhan sport, <span class="text-lime">lebih terorganisir.</span></h1>
            <p class="lead text-white-75 mb-4">Pantau produk, harga, kategori, dan stok perlengkapan olahraga dalam satu tempat.</p>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('produk.index') }}" class="btn btn-lime btn-lg">Lihat daftar produk <span aria-hidden="true">→</span></a>
                <a href="{{ route('produk.create') }}" class="btn btn-outline-light btn-lg">Tambah produk</a>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="hero-card">
                <div class="hero-icon" aria-hidden="true">🏃</div>
                <p class="text-uppercase small fw-semibold text-white-50 mb-2">Kelola inventaris dengan praktis</p>
                <h2 class="h3 fw-bold mb-3">Siap untuk bergerak?</h2>
                <p class="text-white-75 mb-0">Data yang rapi membantu Anda mengambil keputusan stok dengan lebih cepat.</p>
            </div>
        </div>
    </div>
</section>

<section class="row g-4 mt-4">
    <div class="col-md-4">
        <article class="feature-card h-100">
            <span class="feature-number">01</span>
            <h2 class="h5 fw-bold mt-3">Data lebih tertata</h2>
            <p class="text-secondary mb-0">Simpan nama, kategori, harga, dan stok produk secara terpusat.</p>
        </article>
    </div>
    <div class="col-md-4">
        <article class="feature-card h-100">
            <span class="feature-number">02</span>
            <h2 class="h5 fw-bold mt-3">Pembaruan mudah</h2>
            <p class="text-secondary mb-0">Tambah, ubah, dan hapus data produk melalui formulir sederhana.</p>
        </article>
    </div>
    <div class="col-md-4">
        <article class="feature-card h-100">
            <span class="feature-number">03</span>
            <h2 class="h5 fw-bold mt-3">Stok terpantau</h2>
            <p class="text-secondary mb-0">Lihat ringkasan jumlah produk dan persediaan dengan cepat.</p>
        </article>
    </div>
</section>
@endsection