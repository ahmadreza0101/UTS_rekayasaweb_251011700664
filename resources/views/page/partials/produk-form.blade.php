<div class="row g-3">
    <div class="col-12">
        <label for="nama_produk" class="form-label">Nama produk</label>
        <input
            type="text"
            id="nama_produk"
            name="nama_produk"
            value="{{ old('nama_produk', $produk->nama_produk ?? '') }}"
            class="form-control @error('nama_produk') is-invalid @enderror"
            placeholder="Contoh: Bola basket"
            minlength="5"
            maxlength="255"
            required
        >
        @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="deskripsi" class="form-label">Deskripsi produk</label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            class="form-control @error('deskripsi') is-invalid @enderror"
            rows="3"
            minlength="10"
            maxlength="2000"
            required
        >{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="kategori" class="form-label">Kategori</label>
        <input
            type="text"
            id="kategori"
            name="kategori"
            value="{{ old('kategori', $produk->kategori ?? '') }}"
            class="form-control @error('kategori') is-invalid @enderror"
            placeholder="Contoh: Olahraga bola"
            minlength="3"
            maxlength="100"
            required
        >
        @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="harga" class="form-label">Harga (Rp)</label>
        <input
            type="number"
            id="harga"
            name="harga"
            value="{{ old('harga', $produk->harga ?? '') }}"
            class="form-control @error('harga') is-invalid @enderror"
            min="0"
            step="1"
            placeholder="150000"
            required
        >
        @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="stok" class="form-label">Stok (unit)</label>
        <input
            type="number"
            id="stok"
            name="stok"
            value="{{ old('stok', $produk->stok ?? '') }}"
            class="form-control @error('stok') is-invalid @enderror"
            min="0"
            step="1"
            placeholder="20"
            required
        >
        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
