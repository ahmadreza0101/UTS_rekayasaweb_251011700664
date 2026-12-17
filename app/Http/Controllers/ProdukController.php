<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(): View
    {
        return view('page.produk', [
            'title' => 'Kelola Produk - ghifariSport',
        ]);
    }

    public function data(): JsonResponse
    {
        return response()->json([
            'data' => Produk::query()
                ->latest()
                ->get()
                ->map(fn (Produk $produk): array => [
                    'id' => $produk->id,
                    'nama_produk' => $produk->nama_produk,
                    'kategori' => $produk->kategori,
                    'deskripsi' => $produk->deskripsi,
                    'gambar_url' => $produk->gambar ? Storage::disk('public')->url($produk->gambar) : null,
                    'harga' => $produk->harga,
                    'stok' => $produk->stok,
                ]),
        ]);
    }

    public function daftar(): View
    {
        return view('page.daftar', [
            'title' => 'Daftar Produk - ghifariSport',
            'produks' => Produk::query()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('page.create', [
            'title' => 'Tambah Produk - ghifariSport',
        ]);
    }

    public function show(Produk $produk): JsonResponse
    {
        return response()->json([
            ...$produk->toArray(),
            'gambar_url' => $produk->gambar ? Storage::disk('public')->url($produk->gambar) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $this->validatedData($request);
        $gambar = $data['gambar'] ?? null;
        unset($data['gambar']);

        if ($gambar instanceof UploadedFile) {
            $data['gambar'] = $this->storeImage($gambar);
        }

        $produk = Produk::create($data);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Produk berhasil ditambahkan.',
                'produk' => [
                    ...$produk->toArray(),
                    'gambar_url' => $produk->gambar ? Storage::disk('public')->url($produk->gambar) : null,
                ],
            ], 201);
        }

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk): View
    {
        return view('page.edit', [
            'title' => 'Edit Produk - ghifariSport',
            'produk' => $produk,
        ]);
    }

    public function update(Request $request, Produk $produk): RedirectResponse|JsonResponse
    {
        $data = $this->validatedData($request);
        $gambar = $data['gambar'] ?? null;
        unset($data['gambar']);
        $gambarLama = $produk->gambar;

        if ($gambar instanceof UploadedFile) {
            $data['gambar'] = $this->storeImage($gambar);
        }

        $produk->update($data);

        if ($gambar instanceof UploadedFile && $gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Produk berhasil diperbarui.',
                'produk' => [
                    ...$produk->refresh()->toArray(),
                    'gambar_url' => $produk->gambar ? Storage::disk('public')->url($produk->gambar) : null,
                ],
            ]);
        }

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, Produk $produk): RedirectResponse|JsonResponse
    {
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Produk berhasil dihapus.',
            ]);
        }

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * @return array{nama_produk: string, kategori: string, deskripsi: string, harga: int, stok: int, gambar?: UploadedFile}
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama_produk' => ['required', 'string', 'min:5', 'max:255'],
            'kategori' => ['required', 'string', 'min:3', 'max:100'],
            'deskripsi' => ['required', 'string', 'min:10', 'max:2000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);
    }

    private function storeImage(UploadedFile $gambar): string
    {
        $path = $gambar->store('produk', 'public');

        if ($path === false) {
            throw new \RuntimeException('Gambar produk gagal disimpan ke storage publik.');
        }

        return $path;
    }
}
