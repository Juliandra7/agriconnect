<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\UploadedImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AgriConnectDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_registration_persists_the_application_profile(): void
    {
        $response = $this->post('/register', [
            'nama_lengkap' => 'Pembeli Uji',
            'email' => 'buyer@example.test',
            'password' => 'Password-12345',
            'password_confirmation' => 'Password-12345',
            'role' => 'Pembeli',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('users', [
            'name' => 'Pembeli Uji',
            'nama_lengkap' => 'Pembeli Uji',
            'email' => 'buyer@example.test',
            'role' => 'Pembeli',
            'status_verifikasi' => 'Disetujui',
        ]);
        $this->assertTrue(Hash::check(
            'Password-12345',
            DB::table('users')->where('email', 'buyer@example.test')->value('password')
        ));
    }

    public function test_uploaded_images_use_public_storage_and_can_be_removed(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');

        $path = UploadedImage::store(UploadedFile::fake()->createWithContent('tomat.jpg', 'image'));

        $this->assertStringStartsWith('uploads/', $path);
        Storage::disk('public')->assertExists($path);
        $this->assertSame(Storage::disk('public')->url($path), UploadedImage::url($path));

        UploadedImage::delete($path);

        Storage::disk('public')->assertMissing($path);
    }

    public function test_market_and_dashboards_work_with_the_application_schema(): void
    {
        $buyer = $this->createUser('Pembeli Uji', 'buyer@example.test', 'Pembeli');
        $farmer = $this->createUser('Petani Uji', 'farmer@example.test', 'Petani');
        $admin = $this->createUser('Admin Uji', 'admin@example.test', 'Admin');

        $lahanId = DB::table('lahan')->insertGetId([
            'petani_id' => $farmer->id,
            'komoditas' => 'Tomat',
            'luas_lahan' => '1000',
            'estimasi_panen' => '2027-01-15',
            'harga_min' => 1000,
            'harga_max' => 2000,
            'bisa_nego' => false,
            'alamat_lahan' => 'Bandung',
            'link_gmaps' => 'https://maps.example.test/lahan',
            'status' => 'approved',
            'status_listing' => 'Buka',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $productId = DB::table('produk')->insertGetId([
            'petani_id' => $farmer->id,
            'nama_produk' => 'Beras Organik',
            'kategori' => 'Beras & Biji-bijian',
            'harga' => 15000,
            'stok' => 5,
            'satuan' => 'Kg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($buyer)->get('/pembeli/dashboard')->assertOk();
        $this->get('/pembeli/cari-lahan')->assertOk()->assertSee('Tomat');
        $this->get('/pembeli/belanja')->assertOk()->assertSee('Beras Organik');
        $this->actingAs($farmer)->get('/petani/dashboard')->assertOk();
        $this->get('/lahan-saya')->assertOk();
        $this->get('/produk-saya')->assertOk();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->get('/admin/statistik')->assertOk();

        $cartId = DB::table('keranjang')->insertGetId([
            'pembeli_id' => $buyer->id,
            'produk_id' => $productId,
            'jumlah' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($buyer)
            ->post('/pembeli/checkout/proses', [
                'selected_ids' => [$cartId],
                'alamat_tujuan' => 'Bandung',
                'metode_pembayaran' => 'COD',
            ])
            ->assertRedirect('/riwayat-pesanan');

        $this->assertDatabaseHas('pesanan', [
            'pembeli_id' => $buyer->id,
            'total_harga' => 30000,
            'status_pesanan' => 'Menunggu Konfirmasi',
            'status_pembayaran' => 'Belum Bayar',
        ]);
        $this->assertDatabaseHas('detail_pesanan', [
            'produk_id' => $productId,
            'jumlah' => 2,
            'harga_saat_beli' => 15000,
        ]);
        $this->assertDatabaseHas('produk', ['id' => $productId, 'stok' => 3]);
        $this->assertDatabaseMissing('keranjang', ['id' => $cartId]);

        $this->assertDatabaseHas('lahan', ['id' => $lahanId]);
    }

    private function createUser(string $name, string $email, string $role): User
    {
        return User::create([
            'name' => $name,
            'nama_lengkap' => $name,
            'email' => $email,
            'password' => Hash::make('Password-12345'),
            'role' => $role,
            'status_verifikasi' => 'Disetujui',
        ]);
    }
}
