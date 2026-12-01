<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PhaseOneIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function createStaf(?UnitKerja $unitKerja = null, array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'staf',
            'unit_kerja_id' => $unitKerja?->id,
        ], $attributes));
    }

    private function createBarang(array $overrides = []): Barang
    {
        $kategori = $overrides['kategori'] ?? Kategori::create(['nama' => 'Kategori ' . Str::random(5)]);
        $unit = $overrides['unit'] ?? UnitKerja::create(['nama' => 'Unit ' . Str::random(5)]);

        unset($overrides['kategori'], $overrides['unit']);

        return Barang::create(array_merge([
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unit->id,
            'kode_inventaris' => 'INV-2026-' . strtoupper(Str::random(5)),
            'nama' => 'Barang Uji ' . Str::random(4),
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'qr_token' => Str::random(40),
        ], $overrides));
    }

    public function test_katalog_filters_by_search_jenis_unit_kerja_and_kondisi_and_includes_pic_photo(): void
    {
        $admin = $this->createAdmin();
        $unitA = UnitKerja::create(['nama' => 'Unit Alpha']);
        $unitB = UnitKerja::create(['nama' => 'Unit Beta']);
        $kategori = Kategori::create(['nama' => 'Elektronik']);
        $stafA = $this->createStaf($unitA, ['foto' => 'profile-photos/staf-a.jpg']);

        $target = $this->createBarang([
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unitA->id,
            'user_id' => $stafA->id,
            'no_wa_pic' => '081234567890',
            'kode_inventaris' => 'INV-2026-101',
            'nama' => 'Laptop Khusus Alpha',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'kondisi' => 'Butuh Pemeliharaan',
        ]);

        $this->createBarang([
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unitB->id,
            'kode_inventaris' => 'INV-2026-102',
            'nama' => 'Proyektor Beta',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'kondisi' => 'Baik',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.katalog', [
            'search' => 'Alpha',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'unit_kerja' => 'Unit Alpha',
            'kondisi' => 'Butuh Pemeliharaan',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Laptop Khusus Alpha');
        $response->assertDontSee('Proyektor Beta');

        $items = $response->viewData('barangs')->items();
        $this->assertCount(1, $items);
        $this->assertSame($target->id, $items[0]['id']);
        $this->assertSame(asset('storage/profile-photos/staf-a.jpg'), $items[0]['foto_pic']);
    }

    public function test_katalog_paginates_twelve_items_per_page_and_preserves_query_string(): void
    {
        $admin = $this->createAdmin();
        $unit = UnitKerja::create(['nama' => 'Unit Paginasi']);
        $kategori = Kategori::create(['nama' => 'Furnitur']);

        for ($i = 1; $i <= 14; $i++) {
            $this->createBarang([
                'kategori_id' => $kategori->id,
                'unit_kerja_id' => $unit->id,
                'kode_inventaris' => sprintf('INV-2026-%03d', $i),
                'nama' => sprintf('Meja Kerja %02d', $i),
                'jenis_penggunaan' => Barang::JENIS_BERSAMA,
                'kondisi' => 'Baik',
            ]);
        }

        $page1 = $this->actingAs($admin)->get(route('admin.katalog', ['kondisi' => 'Baik']));
        $page1->assertStatus(200);
        $this->assertCount(12, $page1->viewData('barangs')->items());
        $this->assertSame(14, $page1->viewData('barangs')->total());
        $page1->assertSee('kondisi=Baik');

        $page2 = $this->actingAs($admin)->get(route('admin.katalog', ['kondisi' => 'Baik', 'page' => 2]));
        $page2->assertStatus(200);
        $this->assertCount(2, $page2->viewData('barangs')->items());
    }

    public function test_update_barang_validates_individu_pic_fields_and_clears_pic_when_changed_to_bersama(): void
    {
        $admin = $this->createAdmin();
        $unit = UnitKerja::create(['nama' => 'Unit Operasional']);
        $kategori = Kategori::create(['nama' => 'Perangkat IT']);
        $staf = $this->createStaf($unit);

        $barang = $this->createBarang([
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unit->id,
            'user_id' => $staf->id,
            'no_wa_pic' => '081234567890',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'kondisi' => 'Baik',
        ]);

        // Gagal jika Individu tetapi user_id dan no_wa_pic kosong
        $invalidResponse = $this->actingAs($admin)
            ->from(route('admin.barang.edit', $barang))
            ->put(route('admin.barang.update', $barang), [
                'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
                'kategori_id' => $kategori->id,
                'nama' => 'Laptop Updated',
                'unit_kerja_id' => $unit->id,
                'kondisi' => 'Baik',
            ]);

        $invalidResponse->assertSessionHasErrors(['user_id', 'no_wa_pic']);

        // Berhasil update dengan tanggal_perolehan dan no_wa_pic
        $validUpdate = $this->actingAs($admin)->put(route('admin.barang.update', $barang), [
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'kategori_id' => $kategori->id,
            'nama' => 'Laptop Updated',
            'unit_kerja_id' => $unit->id,
            'user_id' => $staf->id,
            'no_wa_pic' => '089876543210',
            'kondisi' => 'Butuh Pemeliharaan',
            'tanggal_perolehan' => '2026-01-15',
            'lokasi_penempatan' => 'Ruang 101',
        ]);

        $validUpdate->assertRedirect(route('admin.katalog'));
        $barang->refresh();
        $this->assertSame('Laptop Updated', $barang->nama);
        $this->assertSame('089876543210', $barang->no_wa_pic);
        $this->assertSame('2026-01-15', $barang->tanggal_perolehan?->format('Y-m-d'));

        // Ubah ke Bersama -> user_id dan no_wa_pic harus dibersihkan
        $toBersama = $this->actingAs($admin)->put(route('admin.barang.update', $barang), [
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'kategori_id' => $kategori->id,
            'nama' => 'Laptop Bersama',
            'unit_kerja_id' => $unit->id,
            'user_id' => $staf->id,
            'no_wa_pic' => '089876543210',
            'kondisi' => 'Baik',
        ]);

        $toBersama->assertRedirect(route('admin.katalog'));
        $barang->refresh();
        $this->assertNull($barang->user_id);
        $this->assertNull($barang->no_wa_pic);
    }

    public function test_staf_can_view_and_update_own_profile_and_old_photo_is_deleted_safely(): void
    {
        Storage::fake('public');

        $oldPhoto = UploadedFile::fake()->image('old.jpg')->store('profile-photos', 'public');
        $staf = $this->createStaf(null, [
            'name' => 'Staf Lama',
            'foto' => $oldPhoto,
        ]);
        $otherStaf = $this->createStaf(null, ['name' => 'Staf Lain']);

        // Staf dapat membuka halaman profil staf tanpa navbar
        $editPage = $this->actingAs($staf)->get(route('staf.profil.edit'));
        $editPage->assertStatus(200);
        $editPage->assertSee(route('staf.profil.update'));
        $editPage->assertDontSee('<nav', false);
        $editPage->assertDontSee('<header', false);

        // Admin juga membuka halaman profil admin tanpa navbar
        $admin = $this->createAdmin();
        $adminEditPage = $this->actingAs($admin)->get(route('admin.profil.edit'));
        $adminEditPage->assertStatus(200);
        $adminEditPage->assertDontSee('<nav', false);
        $adminEditPage->assertDontSee('<header', false);

        // Halaman Scan QR Staf memiliki elemen lengkap agar kamera dapat diaktifkan
        $scanPage = $this->actingAs($staf)->get(route('staf.scan-qr'));
        $scanPage->assertStatus(200);
        $scanPage->assertSee('id="qr-reader"', false);
        $scanPage->assertSee('id="btn-start-camera"', false);
        $scanPage->assertSee('id="btn-switch-camera"', false);
        $scanPage->assertSee('id="scanner-status"', false);
        $scanPage->assertSee('id="kode"', false);
        $scanPage->assertSee('id="manual-search-form"', false);

        // Staf diblokir dari profil admin
        $this->actingAs($staf)->get(route('admin.profil.edit'))->assertStatus(403);
        $this->actingAs($staf)->put(route('admin.profil.update'), ['name' => 'Hack'])->assertStatus(403);

        // Staf memperbarui profil dan mengganti foto
        $newUpload = UploadedFile::fake()->image('new.png');
        $updateResponse = $this->actingAs($staf)->put(route('staf.profil.update'), [
            'name' => 'Staf Baru',
            'foto' => $newUpload,
            'foto_position' => 30,
            'foto_position_y' => 70,
        ]);

        $updateResponse->assertRedirect(route('staf.profil.edit'));
        $updateResponse->assertSessionHas('success');

        $staf->refresh();
        $otherStaf->refresh();

        $this->assertSame('Staf Baru', $staf->name);
        $this->assertSame(30, $staf->foto_position);
        $this->assertSame(70, $staf->foto_position_y);
        $this->assertNotSame($oldPhoto, $staf->foto);
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertExists($staf->foto);

        // Profil pengguna lain tidak berubah
        $this->assertSame('Staf Lain', $otherStaf->name);
    }

    public function test_admin_qr_encodes_public_route_and_staf_can_only_download_authorized_qr(): void
    {
        $admin = $this->createAdmin();
        $unitA = UnitKerja::create(['nama' => 'Unit A']);
        $unitB = UnitKerja::create(['nama' => 'Unit B']);
        $kategori = Kategori::create(['nama' => 'Jaringan']);

        $stafA = $this->createStaf($unitA);
        $stafALain = $this->createStaf($unitA);

        $barangIndividuMilikA = $this->createBarang([
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unitA->id,
            'user_id' => $stafA->id,
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'kode_inventaris' => 'INV-2026-201',
        ]);

        $barangIndividuMilikALain = $this->createBarang([
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unitA->id,
            'user_id' => $stafALain->id,
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'kode_inventaris' => 'INV-2026-202',
        ]);

        $barangBersamaUnitA = $this->createBarang([
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unitA->id,
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'kode_inventaris' => 'INV-2026-203',
        ]);

        $barangBersamaUnitB = $this->createBarang([
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unitB->id,
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'kode_inventaris' => 'INV-2026-204',
        ]);

        // Admin QR endpoint mengembalikan SVG yang mengarah ke halaman publik /qr/{qr_token}
        $adminQr = $this->actingAs($admin)->get(route('admin.barang.qr', $barangIndividuMilikA));
        $adminQr->assertStatus(200);
        $adminQr->assertHeader('Content-Type', 'image/svg+xml');
        $this->assertStringStartsWith('<?xml', $adminQr->getContent());
        $this->assertStringContainsString('<svg', $adminQr->getContent());

        // Pastikan routes/web.php tidak memiliki leading whitespace sebelum <?php yang dapat merusak output XML/SVG
        $this->assertStringStartsWith('<?php', file_get_contents(base_path('routes/web.php')));

        // Staf tetap dilarang mengakses endpoint QR Admin
        $this->actingAs($stafA)->get(route('admin.barang.qr', $barangIndividuMilikA))->assertStatus(403);

        // Staf dapat mengunduh QR barang Individu miliknya
        $stafQrIndividu = $this->actingAs($stafA)->get(route('staf.barang.qr', $barangIndividuMilikA));
        $stafQrIndividu->assertStatus(200);
        $stafQrIndividu->assertHeader('Content-Type', 'image/svg+xml');
        $this->assertStringStartsWith('<?xml', $stafQrIndividu->getContent());
        $this->assertStringContainsString('attachment; filename="qr-INV-2026-201.svg"', (string) $stafQrIndividu->headers->get('Content-Disposition'));

        // Staf dapat mengunduh QR barang Bersama unit kerjanya
        $stafQrBersama = $this->actingAs($stafA)->get(route('staf.barang.qr', $barangBersamaUnitA));
        $stafQrBersama->assertStatus(200);

        // Staf ditolak saat mengunduh QR barang Individu milik staf lain atau Bersama unit kerja lain
        $this->actingAs($stafA)->get(route('staf.barang.qr', $barangIndividuMilikALain))->assertStatus(403);
        $this->actingAs($stafA)->get(route('staf.barang.qr', $barangBersamaUnitB))->assertStatus(403);

        // Halaman Barang Saya menampilkan link publik QR dan endpoint unduh QR staf
        $barangSaya = $this->actingAs($stafA)->get(route('staf.barang-saya'));
        $barangSaya->assertStatus(200);
        $barangSaya->assertSee($barangIndividuMilikA->qr_token, false);

        $barangIndividuView = $barangSaya->viewData('barangIndividu');
        $this->assertSame(route('publik.barang.show', $barangIndividuMilikA->qr_token), $barangIndividuView[0]['qr_url']);
        $this->assertSame(route('staf.barang.qr', $barangIndividuMilikA), $barangIndividuView[0]['qr_download_url']);
    }
}
