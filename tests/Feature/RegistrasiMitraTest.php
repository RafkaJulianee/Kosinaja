<?php

namespace Tests\Feature;

use App\Models\AdminKos;
use App\Models\PaketLangganan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrasiMitraTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_registrasi_mitra_dapat_diakses(): void
    {
        $response = $this->get(route('registrasi-mitra'));

        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Mitra KosinAja');
    }

    public function test_pendaftaran_mitra_menyimpan_data_pending_dan_tidak_bisa_login_sebelum_verifikasi(): void
    {
        $paket = PaketLangganan::create([
            'nama_paket' => 'Paket Basic',
            'harga' => 150000,
            'durasi_bulan' => 1,
            'maks_kos' => 2,
            'deskripsi' => 'Paket dasar',
        ]);

        $response = $this->post(route('registrasi-mitra.store'), [
            'nama' => 'Budi Santoso',
            'email' => 'budi@mitra.test',
            'no_hp' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'id_paket' => $paket->id_paket,
        ]);

        $response->assertRedirect(route('login'));

        $adminKos = AdminKos::where('email', 'budi@mitra.test')->first();
        $this->assertNotNull($adminKos);
        $this->assertSame('pending', $adminKos->status_akun);

        $this->assertDatabaseHas('tb_langganan', [
            'id_admin_kos' => $adminKos->id_admin_kos,
            'id_paket' => $paket->id_paket,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('tb_pembayaran_langganan', [
            'jumlah_bayar' => 150000,
            'status' => 'menunggu_verifikasi',
        ]);

        // Pastikan tidak bisa login sebelum diverifikasi Admin Super
        $loginResponse = $this->post(route('login.submit'), [
            'email' => 'budi@mitra.test',
            'password' => 'password123',
        ]);

        $loginResponse->assertSessionHasErrors('email');
        $this->assertGuest('admin_kos');
    }
}
