<?php

namespace Tests\Unit;

use App\Models\Warga;
use App\Models\KartuKeluarga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WargaTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_warga()
    {
        $kk = KartuKeluarga::factory()->create();

        $warga = Warga::create([
            'kartu_keluarga_id' => $kk->id,
            'nik' => '3201010101000001',
            'nama_depan' => 'Test',
            'nama_belakang' => 'Warga',
            'nama' => 'Test Warga',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'status_tinggal' => 'tetap',
            'status_kawin' => 'belum_kawin',
            'hubungan_keluarga' => 'kepala',
            'agama' => 'Islam',
        ]);

        $this->assertDatabaseHas('warga', [
            'nik' => '3201010101000001',
            'nama' => 'Test Warga',
        ]);
    }

    public function test_warga_belongs_to_kartu_keluarga()
    {
        $kk = KartuKeluarga::factory()->create();
        $warga = Warga::factory()->create(['kartu_keluarga_id' => $kk->id]);

        $this->assertInstanceOf(KartuKeluarga::class, $warga->kartuKeluarga);
        $this->assertEquals($kk->id, $warga->kartuKeluarga->id);
    }

    public function test_usia_accessor_returns_correct_age()
    {
        $kk = KartuKeluarga::factory()->create();
        $warga = Warga::factory()->create([
            'kartu_keluarga_id' => $kk->id,
            'tanggal_lahir' => now()->subYears(30)->format('Y-m-d'),
        ]);

        $this->assertEquals(30, $warga->usia);
    }

    public function test_is_lansia_returns_true_for_elderly()
    {
        $kk = KartuKeluarga::factory()->create();
        $warga = Warga::factory()->create([
            'kartu_keluarga_id' => $kk->id,
            'tanggal_lahir' => now()->subYears(65)->format('Y-m-d'),
        ]);

        $this->assertTrue($warga->isLansia());
    }

    public function test_is_lansia_returns_false_for_young()
    {
        $kk = KartuKeluarga::factory()->create();
        $warga = Warga::factory()->create([
            'kartu_keluarga_id' => $kk->id,
            'tanggal_lahir' => now()->subYears(30)->format('Y-m-d'),
        ]);

        $this->assertFalse($warga->isLansia());
    }

    public function test_is_balita_returns_true_for_child()
    {
        $kk = KartuKeluarga::factory()->create();
        $warga = Warga::factory()->create([
            'kartu_keluarga_id' => $kk->id,
            'tanggal_lahir' => now()->subYears(3)->format('Y-m-d'),
        ]);

        $this->assertTrue($warga->isBalita());
    }

    public function test_is_eligible_dpt_returns_true_for_adult_tetap()
    {
        $kk = KartuKeluarga::factory()->create();
        $warga = Warga::factory()->create([
            'kartu_keluarga_id' => $kk->id,
            'tanggal_lahir' => now()->subYears(25)->format('Y-m-d'),
            'status_tinggal' => 'tetap',
            'status_kawin' => 'kawin',
        ]);

        $this->assertTrue($warga->isEligibleDpt());
    }

    public function test_is_eligible_dpt_returns_false_for_kontrak()
    {
        $kk = KartuKeluarga::factory()->create();
        $warga = Warga::factory()->create([
            'kartu_keluarga_id' => $kk->id,
            'tanggal_lahir' => now()->subYears(25)->format('Y-m-d'),
            'status_tinggal' => 'kontrak',
        ]);

        $this->assertFalse($warga->isEligibleDpt());
    }

    public function test_skor_kelayakan_calculates_correctly()
    {
        $kk = KartuKeluarga::factory()->create();
        $warga = Warga::factory()->create([
            'kartu_keluarga_id' => $kk->id,
            'penghasilan' => '<500000',
            'status_pekerjaan' => 'pengangguran',
            'status_rumah' => 'menumpang',
            'kendaraan' => 'tidak_ada',
            'jumlah_tanggungan' => 5,
            'is_disabilitas' => true,
        ]);

        // 30 + 20 + 15 + 10 + 15 + 10 = 100
        $this->assertEquals(100, $warga->skor_kelayakan);
    }

    public function test_status_kelayakan_returns_layak_for_high_score()
    {
        $kk = KartuKeluarga::factory()->create();
        $warga = Warga::factory()->create([
            'kartu_keluarga_id' => $kk->id,
            'penghasilan' => '<500000',
            'status_pekerjaan' => 'pengangguran',
            'status_rumah' => 'menumpang',
            'kendaraan' => 'tidak_ada',
        ]);

        $this->assertEquals('layak', $warga->status_kelayakan);
    }
}
