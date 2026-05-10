<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Warga;
use App\Models\KartuKeluarga;
use App\Models\RolePermission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WargaControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected KartuKeluarga $kk;

    protected function setUp(): void
    {
        parent::setUp();

        // Update or create permission for sekretaris
        RolePermission::updateOrCreate(
            ['role' => 'sekretaris'],
            [
                'manage_warga' => true,
                'manage_keuangan' => false,
                'manage_surat' => true,
                'approve_surat' => false,
                'manage_users' => false,
            ]
        );

        $this->user = User::factory()->create(['role' => 'sekretaris']);
        $this->kk = KartuKeluarga::factory()->create();
    }

    public function test_index_returns_successful_response()
    {
        $response = $this->actingAs($this->user)->get(route('warga.index'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.warga.index');
    }

    public function test_index_displays_warga_data()
    {
        $warga = Warga::factory()->create(['kartu_keluarga_id' => $this->kk->id]);

        $response = $this->actingAs($this->user)->get(route('warga.index'));
        $response->assertSee($warga->nama);
    }

    public function test_index_can_search_by_nik()
    {
        $warga = Warga::factory()->create([
            'kartu_keluarga_id' => $this->kk->id,
            'nik' => '1234567890123456',
        ]);

        $response = $this->actingAs($this->user)->get(route('warga.index', ['search' => '1234567890']));
        $response->assertSee($warga->nik);
    }

    public function test_create_returns_successful_response()
    {
        $response = $this->actingAs($this->user)->get(route('warga.create'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.warga.create');
    }

    public function test_store_creates_new_warga()
    {
        $data = [
            'kartu_keluarga_id' => $this->kk->id,
            'nik' => '3201010101000001',
            'nama_depan' => 'Test',
            'nama_belakang' => 'Warga Baru',
            'nama' => 'Test Warga Baru',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'status_tinggal' => 'tetap',
            'status_kawin' => 'belum_kawin',
            'hubungan_keluarga' => 'kepala',
            'agama' => 'Islam',
        ];

        $response = $this->actingAs($this->user)->post(route('warga.store'), $data);

        $response->assertRedirect(route('warga.index'));
        $this->assertDatabaseHas('warga', ['nik' => '3201010101000001']);
    }

    public function test_store_validates_nik_must_be_16_digits()
    {
        $data = [
            'kartu_keluarga_id' => $this->kk->id,
            'nik' => '12345', // Invalid - not 16 digits
            'nama' => 'Test',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'status_tinggal' => 'tetap',
            'status_kawin' => 'belum_kawin',
            'hubungan_keluarga' => 'kepala',
        ];

        $response = $this->actingAs($this->user)->post(route('warga.store'), $data);
        $response->assertSessionHasErrors('nik');
    }

    public function test_store_validates_nik_must_be_unique()
    {
        Warga::factory()->create([
            'kartu_keluarga_id' => $this->kk->id,
            'nik' => '3201010101000001',
        ]);

        $data = [
            'kartu_keluarga_id' => $this->kk->id,
            'nik' => '3201010101000001', // Duplicate
            'nama' => 'Test',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'status_tinggal' => 'tetap',
            'status_kawin' => 'belum_kawin',
            'hubungan_keluarga' => 'kepala',
        ];

        $response = $this->actingAs($this->user)->post(route('warga.store'), $data);
        $response->assertSessionHasErrors('nik');
    }

    public function test_show_displays_warga_details()
    {
        $warga = Warga::factory()->create(['kartu_keluarga_id' => $this->kk->id]);

        $response = $this->actingAs($this->user)->get(route('warga.show', $warga));
        $response->assertStatus(200);
        $response->assertSee($warga->nama);
    }

    public function test_edit_returns_successful_response()
    {
        $warga = Warga::factory()->create(['kartu_keluarga_id' => $this->kk->id]);

        $response = $this->actingAs($this->user)->get(route('warga.edit', $warga));
        $response->assertStatus(200);
        $response->assertViewIs('admin.warga.edit');
    }

    public function test_update_modifies_warga()
    {
        $warga = Warga::factory()->create([
            'kartu_keluarga_id' => $this->kk->id,
            'nama' => 'Original Name',
        ]);

        $data = [
            'kartu_keluarga_id' => $this->kk->id,
            'nik' => $warga->nik,
            'nama_depan' => 'Updated',
            'nama_belakang' => 'Name',
            'nama' => 'Updated Name',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'status_tinggal' => 'tetap',
            'status_kawin' => 'belum_kawin',
            'hubungan_keluarga' => 'kepala',
            'agama' => 'Islam',
        ];

        $response = $this->actingAs($this->user)->put(route('warga.update', $warga), $data);

        $response->assertRedirect(route('warga.index'));
        $this->assertDatabaseHas('warga', ['id' => $warga->id, 'nama' => 'Updated Name']);
    }

    public function test_destroy_deletes_warga()
    {
        $warga = Warga::factory()->create(['kartu_keluarga_id' => $this->kk->id]);

        $response = $this->actingAs($this->user)->delete(route('warga.destroy', $warga));

        $response->assertRedirect(route('warga.index'));
        $this->assertDatabaseMissing('warga', ['id' => $warga->id]);
    }

    public function test_unauthorized_user_cannot_access_warga()
    {
        RolePermission::updateOrCreate(
            ['role' => 'bendahara'],
            [
                'manage_warga' => false,
                'manage_keuangan' => true,
                'manage_surat' => false,
                'approve_surat' => false,
                'manage_users' => false,
            ]
        );

        $bendahara = User::factory()->create(['role' => 'bendahara']);

        $response = $this->actingAs($bendahara)->get(route('warga.index'));
        $response->assertStatus(403);
    }
}
