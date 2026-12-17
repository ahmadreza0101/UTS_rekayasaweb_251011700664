<?php

namespace Tests\Feature;

use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProdukCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_pages_are_available(): void
    {
        $this->get('/')->assertOk();
        $this->get(route('produk.index'))->assertOk();
        $this->get(route('produk.create'))->assertOk();
        $this->get('/produk-list')->assertOk();
        $this->get(route('daftar'))->assertOk();
        $this->get('/about')->assertOk();
        $this->get('/terms')->assertOk();
    }

    public function test_product_catalog_shows_created_products_with_whatsapp_purchase_link(): void
    {
        config(['services.whatsapp.number' => '6285174410132']);

        Produk::query()->create([
            'nama_produk' => 'Bola basket',
            'kategori' => 'Olahraga bola',
            'deskripsi' => 'Bola basket ukuran resmi untuk latihan dan pertandingan.',
            'harga' => 250000,
            'stok' => 12,
        ]);

        $this->get(route('daftar'))
            ->assertOk()
            ->assertSee('Daftar Produk')
            ->assertSeeText('Bola basket')
            ->assertSeeText('Olahraga bola')
            ->assertSeeText('Rp250.000')
            ->assertSee('https://wa.me/6285174410132?text=', false)
            ->assertSee('Beli via WhatsApp');
    }

    public function test_product_without_stock_cannot_be_purchased(): void
    {
        Produk::query()->create([
            'nama_produk' => 'Raket tenis',
            'kategori' => 'Tenis',
            'deskripsi' => 'Raket tenis untuk latihan dan pertandingan.',
            'harga' => 500000,
            'stok' => 0,
        ]);

        $this->get(route('daftar'))
            ->assertOk()
            ->assertSeeText('Stok habis')
            ->assertSee('disabled', false)
            ->assertDontSee('https://wa.me/', false);
    }

    public function test_products_can_be_created_updated_and_deleted(): void
    {
        $this->post(route('produk.store'), [
            'nama_produk' => 'Bola basket',
            'kategori' => 'Olahraga bola',
            'deskripsi' => 'Bola basket ukuran resmi untuk latihan dan pertandingan.',
            'harga' => 250000,
            'stok' => 12,
        ])->assertRedirect(route('produk.index'));

        $produk = Produk::query()->firstOrFail();
        $this->assertSame('Bola basket', $produk->nama_produk);
        $this->assertSame('Bola basket ukuran resmi untuk latihan dan pertandingan.', $produk->deskripsi);
        $this->assertDatabaseHas('produks', [
            'id' => $produk->id,
            'harga' => 250000,
            'stok' => 12,
        ]);

        $this->get(route('produk.edit', $produk))->assertOk();

        $this->put(route('produk.update', $produk), [
            'nama_produk' => 'Bola basket pro',
            'kategori' => 'Olahraga bola',
            'deskripsi' => 'Bola basket profesional untuk latihan dan pertandingan.',
            'harga' => 300000,
            'stok' => 8,
        ])->assertRedirect(route('produk.index'));

        $this->assertDatabaseHas('produks', [
            'id' => $produk->id,
            'nama_produk' => 'Bola basket pro',
            'harga' => 300000,
            'stok' => 8,
        ]);

        $this->delete(route('produk.destroy', $produk))
            ->assertRedirect(route('produk.index'));

        $this->assertDatabaseMissing('produks', ['id' => $produk->id]);
    }

    public function test_product_form_rejects_invalid_values(): void
    {
        $this->from(route('produk.create'))
            ->post(route('produk.store'), [
                'nama_produk' => '',
                'kategori' => '',
                'deskripsi' => '',
                'harga' => -1,
                'stok' => -1,
            ])
            ->assertRedirect(route('produk.create'))
            ->assertSessionHasErrors(['nama_produk', 'kategori', 'deskripsi', 'harga', 'stok']);

        $this->assertDatabaseCount('produks', 0);
    }

    public function test_product_management_uses_datatables_and_ajax_endpoints(): void
    {
        $this->get(route('produk.index'))
            ->assertOk()
            ->assertSee('produkTable')
            ->assertSee('datatables.net')
            ->assertSee('toastr.min.css')
            ->assertSee('sweetalert2')
            ->assertSee('ghifariSport')
            ->assertSee('js/produk.js?v='.filemtime(public_path('js/produk.js')))
            ->assertDontSee('Penulis');

        $produk = Produk::query()->create([
            'nama_produk' => 'Bola voli',
            'kategori' => 'Olahraga bola',
            'deskripsi' => 'Bola voli untuk latihan di dalam dan luar ruangan.',
            'harga' => 175000,
            'stok' => 9,
        ]);

        $this->getJson(route('produk.data'))
            ->assertOk()
            ->assertJsonPath('data.0.id', $produk->id)
            ->assertJsonPath('data.0.nama_produk', 'Bola voli')
            ->assertDontSee('"penulis"', false);
    }

    public function test_products_can_be_managed_with_ajax_and_return_inline_validation_errors(): void
    {
        $this->postJson(route('produk.store'), [
            'nama_produk' => 'Sepatu lari',
            'kategori' => 'Lari',
            'deskripsi' => 'Sepatu ringan untuk latihan lari harian.',
            'harga' => 450000,
            'stok' => 15,
        ])->assertCreated()
            ->assertJsonPath('message', 'Produk berhasil ditambahkan.');

        $produk = Produk::query()->firstOrFail();

        $this->getJson(route('produk.show', $produk))
            ->assertOk()
            ->assertJsonPath('nama_produk', 'Sepatu lari');

        $this->putJson(route('produk.update', $produk), [
            'nama_produk' => 'Sepatu trail',
            'kategori' => 'Lari',
            'deskripsi' => 'Sepatu khusus untuk berlari di jalur trail.',
            'harga' => 550000,
            'stok' => 7,
        ])->assertOk()
            ->assertJsonPath('produk.nama_produk', 'Sepatu trail');

        $this->assertDatabaseHas('produks', [
            'id' => $produk->id,
            'nama_produk' => 'Sepatu trail',
            'stok' => 7,
        ]);

        $this->postJson(route('produk.store'), [
            'nama_produk' => 'X',
            'kategori' => 'A',
            'deskripsi' => 'singkat',
            'harga' => -1,
            'stok' => -1,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['nama_produk', 'kategori', 'deskripsi', 'harga', 'stok']);

        $this->deleteJson(route('produk.destroy', $produk))
            ->assertOk()
            ->assertJsonPath('message', 'Produk berhasil dihapus.');

        $this->assertDatabaseMissing('produks', ['id' => $produk->id]);
    }

    public function test_product_image_can_be_uploaded_replaced_and_removed(): void
    {
        Storage::fake('public');

        $response = $this->post(route('produk.store'), [
            'nama_produk' => 'Bola basket',
            'kategori' => 'Olahraga bola',
            'deskripsi' => 'Bola basket ukuran resmi untuk latihan dan pertandingan.',
            'harga' => 250000,
            'stok' => 12,
            'gambar' => UploadedFile::fake()->image('bola-basket.png'),
        ]);

        $response->assertRedirect(route('produk.index'));
        $produk = Produk::query()->firstOrFail();
        $gambarLama = $produk->gambar;
        $this->assertNotNull($gambarLama);
        Storage::disk('public')->assertExists($gambarLama);

        $this->get(route('daftar'))
            ->assertOk()
            ->assertSee('storage/'.$gambarLama, false)
            ->assertSee('alt="Bola basket"', false);

        $this->getJson(route('produk.data'))
            ->assertOk()
            ->assertJsonPath('data.0.gambar_url', Storage::disk('public')->url($gambarLama));

        $this->put(route('produk.update', $produk), [
            'nama_produk' => 'Bola basket pro',
            'kategori' => 'Olahraga bola',
            'deskripsi' => 'Bola basket profesional untuk latihan dan pertandingan.',
            'harga' => 300000,
            'stok' => 8,
            'gambar' => UploadedFile::fake()->image('bola-basket-baru.png'),
        ])->assertRedirect(route('produk.index'));

        $produk->refresh();
        $this->assertNotSame($gambarLama, $produk->gambar);
        Storage::disk('public')->assertExists($produk->gambar);
        Storage::disk('public')->assertMissing($gambarLama);

        $this->delete(route('produk.destroy', $produk))
            ->assertRedirect(route('produk.index'));

        Storage::disk('public')->assertMissing($produk->gambar);
    }

    public function test_product_image_must_be_a_supported_image_under_two_megabytes(): void
    {
        Storage::fake('public');

        $this->from(route('produk.create'))
            ->post(route('produk.store'), [
                'nama_produk' => 'Bola basket',
                'kategori' => 'Olahraga bola',
                'deskripsi' => 'Bola basket ukuran resmi untuk latihan dan pertandingan.',
                'harga' => 250000,
                'stok' => 12,
                'gambar' => UploadedFile::fake()->create('dokumen.txt', 10, 'text/plain'),
            ])
            ->assertRedirect(route('produk.create'))
            ->assertSessionHasErrors('gambar');

        $this->assertDatabaseCount('produks', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('produk'));
    }
}
