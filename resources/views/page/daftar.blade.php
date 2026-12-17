@extends('layouts.main')

@section('content')
<section class="catalog-heading">
    <span class="eyebrow eyebrow-dark">PILIH PERLENGKAPAN FAVORITMU</span>
    <h1 class="page-title mt-2 mb-2">Daftar Produk</h1>
    <p class="text-secondary mb-0">Temukan perlengkapan olahraga yang kamu butuhkan, lalu pesan langsung lewat WhatsApp.</p>
</section>

@if ($produks->isEmpty())
    <div class="content-card empty-state mt-4">
        <div class="empty-icon" aria-hidden="true">📦</div>
        <h2 class="h5 fw-bold">Produk belum tersedia</h2>
        <p class="text-secondary mb-0">Silakan kembali lagi nanti untuk melihat produk terbaru.</p>
    </div>
@else
    <section class="row g-4 mt-2" aria-label="Katalog produk">
        @foreach ($produks as $produk)
            @php
                $pesan = "Halo, saya tertarik membeli {$produk->nama_produk} dengan harga Rp" . number_format($produk->harga, 0, ',', '.') . '. Apakah produk ini masih tersedia?';
            @endphp
            <div class="col-sm-6 col-lg-4">
                <article class="product-card h-100">
                    <div class="product-card-art" aria-hidden="true">
                        @if ($produk->gambar)
                            <img src="{{ asset('storage/'.$produk->gambar) }}" alt="{{ $produk->nama_produk }}" class="product-card-image" loading="lazy">
                        @else
                            <span class="product-card-mark">S</span>
                        @endif
                    </div>
                    <div class="product-card-body">
                        <span class="category-pill">{{ $produk->kategori }}</span>
                        <h2 class="h5 fw-bold mt-3 mb-2">{{ $produk->nama_produk }}</h2>
                        <p class="product-price mb-3">Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>
                        <div class="product-card-footer">
                            @if ($produk->stok > 0)
                                <span class="stock-available">{{ number_format($produk->stok) }} tersedia</span>
                                <a
                                    class="btn btn-whatsapp"
                                    href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ rawurlencode($pesan) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="Beli {{ $produk->nama_produk }} melalui WhatsApp"
                                >
                                    Beli via WhatsApp <span aria-hidden="true">↗</span>
                                </a>
                            @else
                                <span class="stock-empty">Stok habis</span>
                                <button type="button" class="btn btn-secondary" disabled>Stok habis</button>
                            @endif
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </section>
@endif
@endsection
