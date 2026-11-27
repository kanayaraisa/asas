<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaundrySystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dan_kasir_memiliki_tampilan_ui_yang_berbeda(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@laundry.com',
            'role' => 'admin',
        ]);

        $kasir = User::factory()->create([
            'email' => 'kasir@laundry.com',
            'role' => 'kasir',
        ]);

        // Admin login & UI check (Dark sidebar + Ringkasan Usaha & Keuangan)
        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Panel Admin')
            ->assertSee('Ringkasan Usaha &amp; Keuangan', false)
            ->assertSee('Omzet per Layanan')
            ->assertSee('Data Layanan')
            ->assertSee('Rekap Transaksi Laundry')
            ->assertDontSee('Workspace Kasir');

        $this->actingAs($admin)->get(route('layanan.index'))
            ->assertOk()
            ->assertSee('+ Tambah Layanan');

        $this->actingAs($admin)->get(route('transaksi.index'))
            ->assertOk()
            ->assertSee('Cetak Laporan')
            ->assertSee('Total Omzet:');

        $this->post('/logout');

        // Kasir login & UI check (Teal topbar + Workspace Kasir + Antrean Proses)
        $this->post('/login', [
            'email' => $kasir->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->actingAs($kasir)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Kasir')
            ->assertSee('Workspace Kasir')
            ->assertSee('Antrean Sedang Proses')
            ->assertSee('Data Layanan')
            ->assertSee('Rekap Transaksi Laundry')
            ->assertDontSee('Panel Admin');

        $this->actingAs($kasir)->get(route('layanan.index'))
            ->assertOk()
            ->assertSee('Daftar Tarif Layanan')
            ->assertDontSee('+ Tambah Layanan');

        $this->actingAs($kasir)->get(route('transaksi.index'))
            ->assertOk()
            ->assertSee('Rekap Transaksi Laundry')
            ->assertDontSee('Cetak Laporan');
    }

    public function test_admin_dapat_crud_layanan_sedangkan_kasir_hanya_lihat(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kasir = User::factory()->create(['role' => 'kasir']);

        $this->actingAs($admin)->post(route('layanan.store'), [
            'nama_layanan' => 'Reguler',
            'harga_per_kg' => 7000,
            'estimasi_waktu' => '3-4 hari',
        ])->assertRedirect(route('layanan.index'));

        $this->actingAs($admin)->post(route('layanan.store'), [
            'nama_layanan' => 'Ekspres',
            'harga_per_kg' => 12000,
            'estimasi_waktu' => '1-2 hari',
        ])->assertRedirect(route('layanan.index'));

        $this->actingAs($admin)->post(route('layanan.store'), [
            'nama_layanan' => 'Superkilat',
            'harga_per_kg' => 25000,
            'estimasi_waktu' => '5 jam selesai',
        ])->assertRedirect(route('layanan.index'));

        $reguler = Layanan::where('nama_layanan', 'Reguler')->firstOrFail();

        $this->actingAs($admin)->put(route('layanan.update', $reguler), [
            'nama_layanan' => 'Reguler Hemat',
            'harga_per_kg' => 7500,
            'estimasi_waktu' => '3 hari',
        ])->assertRedirect(route('layanan.index'));

        $this->assertDatabaseHas('layanans', [
            'id' => $reguler->id,
            'nama_layanan' => 'Reguler Hemat',
            'harga_per_kg' => 7500,
        ]);

        $this->actingAs($kasir)->get(route('layanan.index'))
            ->assertOk()
            ->assertSee('Reguler Hemat')
            ->assertSee('Ekspres')
            ->assertSee('Superkilat');

        $this->actingAs($kasir)->get(route('layanan.create'))->assertForbidden();
        $this->actingAs($kasir)->post(route('layanan.store'), [
            'nama_layanan' => 'Ilegal',
            'harga_per_kg' => 5000,
            'estimasi_waktu' => '1 hari',
        ])->assertForbidden();
        $this->actingAs($kasir)->get(route('layanan.edit', $reguler))->assertForbidden();
        $this->actingAs($kasir)->delete(route('layanan.destroy', $reguler))->assertForbidden();

        $superkilat = Layanan::where('nama_layanan', 'Superkilat')->firstOrFail();
        $this->actingAs($admin)->delete(route('layanan.destroy', $superkilat))
            ->assertRedirect(route('layanan.index'));
        $this->assertDatabaseMissing('layanans', ['id' => $superkilat->id]);
    }

    public function test_alur_transaksi_relasi_layanan_status_dan_laporan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kasir = User::factory()->create(['role' => 'kasir']);

        $reguler = Layanan::create([
            'nama_layanan' => 'Reguler',
            'harga_per_kg' => 7000,
            'estimasi_waktu' => '3-4 hari',
        ]);

        $superkilat = Layanan::create([
            'nama_layanan' => 'Superkilat',
            'harga_per_kg' => 25000,
            'estimasi_waktu' => '5 jam selesai',
        ]);

        $this->actingAs($kasir)->post(route('transaksi.store'), [
            'layanan_id' => $reguler->id,
            'nama_pelanggan' => 'Budi Santoso',
            'no_hp' => '081234567890',
            'berat_kg' => 4,
        ])->assertRedirect(route('transaksi.index'));

        $trx = Transaksi::where('nama_pelanggan', 'Budi Santoso')->firstOrFail();
        $this->assertSame($reguler->id, $trx->layanan_id);
        $this->assertSame(28000, $trx->total_harga);
        $this->assertSame('Proses', $trx->status_pengerjaan);

        $this->actingAs($kasir)->post(route('transaksi.store'), [
            'layanan_id' => $superkilat->id,
            'nama_pelanggan' => 'Siti Aminah',
            'no_hp' => '085678901234',
            'berat_kg' => 2,
        ])->assertRedirect(route('transaksi.index'));

        $this->actingAs($admin)->delete(route('layanan.destroy', $reguler))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('layanans', ['id' => $reguler->id]);

        $this->actingAs($kasir)->patch(route('transaksi.selesai', $trx))
            ->assertSessionHas('success');
        $this->assertSame('Selesai', $trx->fresh()->status_pengerjaan);

        $this->actingAs($admin)->get(route('transaksi.index'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Aminah')
            ->assertSee('Reguler')
            ->assertSee('Superkilat')
            ->assertSee('Rp 78.000');

        $this->actingAs($admin)->get(route('transaksi.index', ['layanan_id' => $superkilat->id]))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertDontSee('Budi Santoso')
            ->assertSee('Rp 50.000');

        $this->actingAs($admin)->get(route('transaksi.index', ['status' => 'Selesai']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Aminah')
            ->assertSee('Rp 28.000');

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Rp 78.000')
            ->assertSee('Omzet per Layanan')
            ->assertSee('Reguler')
            ->assertSee('Superkilat');
    }
}
