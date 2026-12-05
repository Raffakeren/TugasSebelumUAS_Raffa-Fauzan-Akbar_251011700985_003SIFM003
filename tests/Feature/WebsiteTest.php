<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Product;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Tes tidak membutuhkan hasil build Vite (npm run build).
        $this->withoutVite();
        $this->seed(ProductSeeder::class);
    }

    public function test_ada_10_produk(): void
    {
        $this->assertSame(10, Product::count());
    }

    public function test_beranda_menampilkan_5_produk_saja(): void
    {
        $response = $this->get('/')->assertOk()->assertSee('Raffa Thrift');

        $response->assertSee('Topi Trucker Vintage')
            ->assertSee('Jam Tangan Klasik')
            ->assertDontSee('Beanie Rajut Kabel')   // bukan produk pilihan
            ->assertDontSee('Bucket Hat Washed');   // bukan produk pilihan

        $this->assertSame(5, substr_count($response->getContent(), 'class="hang-tag'));
    }

    public function test_halaman_tentang_tampil(): void
    {
        $this->get('/tentang')->assertOk()->assertSee('Tentang Kami')->assertSee('Visi');
    }

    public function test_produk_dibagi_dua_halaman(): void
    {
        // Halaman 1: 5 produk pertama + tombol Berikutnya.
        $page1 = $this->get('/produk')->assertOk()
            ->assertSee('Topi Trucker Vintage')
            ->assertSee('Kacamata Retro Frame')
            ->assertDontSee('Jam Tangan Klasik')
            ->assertSee('Berikutnya');
        $this->assertSame(5, substr_count($page1->getContent(), 'class="hang-tag'));

        // Halaman 2: 5 produk sisanya.
        $page2 = $this->get('/produk?page=2')->assertOk()
            ->assertSee('Jam Tangan Klasik')
            ->assertSee('Bucket Hat Washed')
            ->assertDontSee('Topi Trucker Vintage');
        $this->assertSame(5, substr_count($page2->getContent(), 'class="hang-tag'));
    }

    public function test_detail_produk_tampil_sebagai_popup_dengan_link_whatsapp(): void
    {
        $this->get('/produk')
            ->assertOk()
            ->assertSee('class="modal fade"', false)
            ->assertSee('Rp 45.000')
            ->assertSee('wa.me/6288212025096', false);
    }

    public function test_info_toko_ada_di_halaman(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="waWidget"', false)
            ->assertSee('tiktok.com/@humoncylus', false);
    }

    public function test_gambar_produk_memakai_svg_bawaan(): void
    {
        $product = Product::where('slug', 'topi-trucker-vintage')->firstOrFail();

        $this->assertStringEndsWith('images/products/topi-trucker-vintage.svg', $product->image_url);
    }

    public function test_foto_asli_didahulukan_dari_svg(): void
    {
        $product = Product::where('slug', 'tote-bag-kanvas')->firstOrFail();
        $file    = public_path('images/products/tote-bag-kanvas.png');

        file_put_contents($file, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg=='));

        try {
            $this->assertStringEndsWith('images/products/tote-bag-kanvas.png', $product->fresh()->image_url);
        } finally {
            @unlink($file);
        }
    }

    public function test_halaman_kontak_tampil(): void
    {
        $this->get('/kontak')->assertOk()->assertSee('Kirim pesan')->assertSee('0882-1202-5096');
    }

    public function test_kirim_pesan_kontak_berhasil(): void
    {
        $this->post('/kontak', [
            'name'    => 'Budi Santoso',
            'email'   => 'budi@example.com',
            'phone'   => '081234567890',
            'subject' => 'Tanya stok',
            'message' => 'Apakah topi trucker vintage masih tersedia?',
        ])->assertRedirect(route('contact'))->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', ['email' => 'budi@example.com']);
        $this->assertSame(1, ContactMessage::count());
    }

    public function test_kirim_pesan_kontak_divalidasi(): void
    {
        $this->from('/kontak')
            ->post('/kontak', ['name' => '', 'email' => 'bukan-email', 'subject' => '', 'message' => 'pendek'])
            ->assertRedirect('/kontak')
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertSame(0, ContactMessage::count());
    }
}
