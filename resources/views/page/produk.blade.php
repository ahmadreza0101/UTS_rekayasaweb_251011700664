@extends('layouts.main')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
@endpush

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <span class="eyebrow eyebrow-dark">INVENTARIS PERALATAN OLAHRAGA</span>
        <h1 class="page-title mt-2 mb-1">Kelola Produk</h1>
        <p class="text-secondary mb-0">Tambah, cari, ubah, dan hapus data inventaris secara langsung.</p>
    </div>
    <button type="button" class="btn btn-green" id="addProductButton">
        <span aria-hidden="true">＋</span> Tambah produk
    </button>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card">
            <span class="stat-label">Total produk</span>
            <strong class="stat-value" id="totalProduk">0</strong>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <span class="stat-label">Total stok</span>
            <strong class="stat-value" id="totalStok">0</strong>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <span class="stat-label">Kategori</span>
            <strong class="stat-value" id="totalKategori">0</strong>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 w-100" id="produkTable">
            <thead>
                <tr>
                    <th scope="col">Gambar</th>
                    <th scope="col">Nama produk</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Stok</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="produkModal" tabindex="-1" aria-labelledby="produkModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <form id="produkForm" action="{{ route('produk.store') }}" method="POST" novalidate>
                @csrf
                <input type="hidden" name="_method" id="produkMethod" value="POST">
                <div class="modal-header border-0 px-4 pt-4">
                    <div>
                        <span class="eyebrow eyebrow-dark">INVENTARIS</span>
                        <h2 class="modal-title h4 fw-bold mt-1 mb-0" id="produkModalTitle">Tambah Produk</h2>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar produk <span class="text-secondary fw-normal">(opsional)</span></label>
                        <input type="file" id="gambar" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <div class="form-text">Format JPG, PNG, atau WebP. Maksimal 2 MB.</div>
                        <div class="invalid-feedback"></div>
                        <div class="product-image-preview-wrap mt-3 d-none" id="imagePreviewWrap">
                            <img src="" alt="Pratinjau gambar produk" class="product-image-preview" id="imagePreview">
                            <span class="form-text d-block mt-2">Pratinjau gambar produk</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama produk</label>
                        <input type="text" id="nama_produk" name="nama_produk" class="form-control" minlength="5" maxlength="255" placeholder="Contoh: Bola basket" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <input type="text" id="kategori" name="kategori" class="form-control" minlength="3" maxlength="100" placeholder="Contoh: Olahraga bola" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi produk</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" minlength="10" maxlength="2000" placeholder="Jelaskan informasi produk minimal 10 karakter" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="harga" class="form-label">Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" class="form-control" min="0" step="1" placeholder="150000" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-sm-6">
                            <label for="stok" class="form-label">Stok (unit)</label>
                            <input type="number" id="stok" name="stok" class="form-control" min="0" step="1" placeholder="20" required>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-green" id="saveProductButton">Simpan produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.produkConfig = {
            dataUrl: @json(route('produk.data')),
            storeUrl: @json(route('produk.store')),
            showUrl: @json(route('produk.show', ['produk' => '__ID__'])),
            updateUrl: @json(route('produk.update', ['produk' => '__ID__'])),
            deleteUrl: @json(route('produk.destroy', ['produk' => '__ID__'])),
            csrfToken: @json(csrf_token())
        };
        window.produkFlashMessage = @json(session('success'));
    </script>
    <script src="{{ asset('js/produk.js') }}?v={{ filemtime(public_path('js/produk.js')) }}"></script>
@endpush
