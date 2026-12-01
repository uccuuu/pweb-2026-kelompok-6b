<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\UnitKerja;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        putenv('DEMO_ADMIN_EMAIL');
        putenv('DEMO_ADMIN_PASSWORD');
        putenv('DEMO_STAF_PASSWORD');
        unset($_ENV['DEMO_ADMIN_EMAIL'], $_ENV['DEMO_ADMIN_PASSWORD'], $_ENV['DEMO_STAF_PASSWORD']);
        unset($_SERVER['DEMO_ADMIN_EMAIL'], $_SERVER['DEMO_ADMIN_PASSWORD'], $_SERVER['DEMO_STAF_PASSWORD']);

        parent::tearDown();
    }

    private function setDemoEnv(string $email, string $adminPass, string $stafPass): void
    {
        putenv("DEMO_ADMIN_EMAIL={$email}");
        putenv("DEMO_ADMIN_PASSWORD={$adminPass}");
        putenv("DEMO_STAF_PASSWORD={$stafPass}");
        $_ENV['DEMO_ADMIN_EMAIL'] = $email;
        $_ENV['DEMO_ADMIN_PASSWORD'] = $adminPass;
        $_ENV['DEMO_STAF_PASSWORD'] = $stafPass;
        $_SERVER['DEMO_ADMIN_EMAIL'] = $email;
        $_SERVER['DEMO_ADMIN_PASSWORD'] = $adminPass;
        $_SERVER['DEMO_STAF_PASSWORD'] = $stafPass;
    }

    public function test_external_and_local_foto_urls_resolve_correctly_across_views(): void
    {
        $unit = UnitKerja::create(['nama' => 'Unit TI']);
        $kategori = Kategori::create(['nama' => 'Elektronik']);
        $admin = User::factory()->create(['role' => 'admin']);
        $staf = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unit->id]);

        $externalUrl = 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=800&q=80';

        $barangEksternal = Barang::create([
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unit->id,
            'user_id' => $staf->id,
            'kode_inventaris' => 'DEMO-EXT-001',
            'nama' => 'Laptop Eksternal',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'kondisi' => 'Baik',
            'foto' => $externalUrl,
            'qr_token' => Str::random(32),
        ]);

        $barangLokal = Barang::create([
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unit->id,
            'user_id' => $staf->id,
            'kode_inventaris' => 'DEMO-LOC-001',
            'nama' => 'Monitor Lokal',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'kondisi' => 'Baik',
            'foto' => 'barang/monitor-lokal.jpg',
            'qr_token' => Str::random(32),
        ]);

        $this->assertSame($externalUrl, $barangEksternal->foto_url);
        $this->assertSame(Storage::disk('public')->url('barang/monitor-lokal.jpg'), $barangLokal->foto_url);
        $this->assertTrue(Barang::isExternalUrl($externalUrl));
        $this->assertFalse(Barang::isExternalUrl('barang/monitor-lokal.jpg'));

        // Katalog Admin menampilkan URL asli tanpa /storage/https://
        $katalog = $this->actingAs($admin)->get(route('admin.katalog'));
        $katalog->assertStatus(200);
        $katalog->assertSee($externalUrl);
        $katalog->assertDontSee('/storage/https://', false);

        // Halaman publik QR menampilkan URL asli
        $publik = $this->get(route('publik.barang.show', $barangEksternal->qr_token));
        $publik->assertStatus(200);
        $publik->assertSee($externalUrl);
        $publik->assertDontSee('/storage/https://', false);

        // Halaman Barang Saya Staf memakai URL asli
        $barangSaya = $this->actingAs($staf)->get(route('staf.barang-saya'));
        $barangSaya->assertStatus(200);
        $barangSaya->assertSee($externalUrl);
        $barangSaya->assertDontSee('/storage/https://', false);
    }

    public function test_admin_upload_validates_image_files_and_does_not_delete_external_urls(): void
    {
        Storage::fake('public');

        $unit = UnitKerja::create(['nama' => 'Unit Operasional']);
        $kategori = Kategori::create(['nama' => 'Elektronik']);
        $admin = User::factory()->create(['role' => 'admin']);
        $staf = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unit->id]);

        $externalUrl = 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=800&q=80';

        $barang = Barang::create([
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unit->id,
            'user_id' => $staf->id,
            'no_wa_pic' => '081234567890',
            'kode_inventaris' => 'DEMO-UPD-001',
            'nama' => 'Monitor Uji',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'kondisi' => 'Baik',
            'foto' => $externalUrl,
            'qr_token' => Str::random(32),
        ]);

        // Menolak file non-gambar
        $this->actingAs($admin)->put(route('admin.barang.update', $barang), [
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unit->id,
            'user_id' => $staf->id,
            'no_wa_pic' => '081234567890',
            'nama' => 'Monitor Uji',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'kondisi' => 'Baik',
            'foto' => UploadedFile::fake()->create('bukan-gambar.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('foto');

        // Edit tanpa mengunggah foto baru mempertahankan URL foto lama
        $this->actingAs($admin)->put(route('admin.barang.update', $barang), [
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unit->id,
            'user_id' => $staf->id,
            'no_wa_pic' => '081234567890',
            'nama' => 'Monitor Uji Diperbarui',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'kondisi' => 'Baik',
        ])->assertRedirect(route('admin.katalog'));

        $this->assertSame($externalUrl, $barang->fresh()->foto);

        // Upload foto baru mengganti foto eksternal dengan file lokal yang tersimpan di disk public
        $pngHeader = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $imageFile = UploadedFile::fake()->createWithContent('baru.png', $pngHeader);

        $this->actingAs($admin)->put(route('admin.barang.update', $barang), [
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unit->id,
            'user_id' => $staf->id,
            'no_wa_pic' => '081234567890',
            'nama' => 'Monitor Uji Foto Baru',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'kondisi' => 'Baik',
            'foto' => $imageFile,
        ])->assertRedirect(route('admin.katalog'));

        $freshFoto = $barang->fresh()->foto;
        $this->assertNotNull($freshFoto);
        $this->assertFalse(Barang::isExternalUrl($freshFoto));
        Storage::disk('public')->assertExists($freshFoto);
    }

    public function test_demo_seeder_requires_credentials_and_is_idempotent_without_overwriting_existing_data(): void
    {
        // Tanpa env kredensial, seeder menolak berjalan
        putenv('DEMO_ADMIN_EMAIL');
        putenv('DEMO_ADMIN_PASSWORD');
        putenv('DEMO_STAF_PASSWORD');
        unset($_ENV['DEMO_ADMIN_EMAIL'], $_ENV['DEMO_ADMIN_PASSWORD'], $_ENV['DEMO_STAF_PASSWORD']);

        $this->expectException(RuntimeException::class);
        $this->seed(DemoDataSeeder::class);
    }

    public function test_demo_seeder_can_run_twice_without_duplicates_or_overwriting_existing_users(): void
    {
        $existingUser = User::factory()->create([
            'name' => 'Pengguna Asli',
            'email' => 'budi.demo@inventra.test',
            'role' => 'staf',
            'password' => Hash::make('sandi-asli-pengguna'),
        ]);
        $originalPasswordHash = $existingUser->password;

        $this->setDemoEnv('admin.demo@inventra.test', 'AdminKuat#2026!Xy', 'StafKuat#2026!Ab');

        $this->seed(DemoDataSeeder::class);
        $this->seed(DemoDataSeeder::class);

        $this->assertDatabaseCount('unit_kerjas', 4);
        $this->assertDatabaseCount('kategoris', 4);
        $this->assertDatabaseCount('users', 4);
        $this->assertDatabaseCount('barangs', 10);
        $this->assertDatabaseCount('laporan_penemuans', 2);
        $this->assertDatabaseCount('laporan_kerusakans', 2);

        // Akun yang sudah ada sebelum seeder tidak tertimpa
        $existingUser->refresh();
        $this->assertSame('Pengguna Asli', $existingUser->name);
        $this->assertSame($originalPasswordHash, $existingUser->password);
    }
}
