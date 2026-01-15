<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Warga;
use App\Models\KartuKeluarga;
use App\Models\Surat;
use App\Models\RolePermission;
use App\Policies\WargaPolicy;
use App\Policies\SuratPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RolePermission::create([
            'role' => 'superuser',
            'manage_warga' => true,
            'manage_keuangan' => true,
            'manage_surat' => true,
            'approve_surat' => true,
            'manage_users' => true,
        ]);

        RolePermission::create([
            'role' => 'sekretaris',
            'manage_warga' => true,
            'manage_keuangan' => false,
            'manage_surat' => true,
            'approve_surat' => false,
            'manage_users' => false,
        ]);

        RolePermission::create([
            'role' => 'bendahara',
            'manage_warga' => false,
            'manage_keuangan' => true,
            'manage_surat' => false,
            'approve_surat' => false,
            'manage_users' => false,
        ]);

        RolePermission::create([
            'role' => 'ketua_rt',
            'manage_warga' => false,
            'manage_keuangan' => false,
            'manage_surat' => false,
            'approve_surat' => true,
            'manage_users' => false,
        ]);
    }

    // WargaPolicy Tests
    public function test_warga_policy_allows_sekretaris_to_view()
    {
        $policy = new WargaPolicy();
        $user = User::factory()->create(['role' => 'sekretaris']);
        $kk = KartuKeluarga::factory()->create();
        $warga = Warga::factory()->create(['kartu_keluarga_id' => $kk->id]);

        $this->assertTrue($policy->view($user, $warga));
    }

    public function test_warga_policy_denies_bendahara_to_create()
    {
        $policy = new WargaPolicy();
        $user = User::factory()->create(['role' => 'bendahara']);

        $this->assertFalse($policy->create($user));
    }

    public function test_warga_policy_allows_superuser_all_actions()
    {
        $policy = new WargaPolicy();
        $user = User::factory()->create(['role' => 'superuser']);
        $kk = KartuKeluarga::factory()->create();
        $warga = Warga::factory()->create(['kartu_keluarga_id' => $kk->id]);

        $this->assertTrue($policy->viewAny($user));
        $this->assertTrue($policy->view($user, $warga));
        $this->assertTrue($policy->create($user));
        $this->assertTrue($policy->update($user, $warga));
        $this->assertTrue($policy->delete($user, $warga));
    }

    // SuratPolicy Tests
    public function test_surat_policy_allows_sekretaris_to_manage()
    {
        $policy = new SuratPolicy();
        $user = User::factory()->create(['role' => 'sekretaris']);

        $this->assertTrue($policy->create($user));
    }

    public function test_surat_policy_denies_sekretaris_to_approve()
    {
        $policy = new SuratPolicy();
        $user = User::factory()->create(['role' => 'sekretaris']);
        $surat = Surat::factory()->create();

        $this->assertFalse($policy->approve($user, $surat));
    }

    public function test_surat_policy_allows_ketua_rt_to_approve()
    {
        $policy = new SuratPolicy();
        $user = User::factory()->create(['role' => 'ketua_rt']);
        $surat = Surat::factory()->create();

        $this->assertTrue($policy->approve($user, $surat));
    }

    // UserPolicy Tests
    public function test_user_policy_denies_self_deletion()
    {
        $policy = new UserPolicy();
        $user = User::factory()->create(['role' => 'superuser']);

        $this->assertFalse($policy->delete($user, $user));
    }

    public function test_user_policy_allows_superuser_to_delete_others()
    {
        $policy = new UserPolicy();
        $superuser = User::factory()->create(['role' => 'superuser']);
        $otherUser = User::factory()->create(['role' => 'sekretaris']);

        $this->assertTrue($policy->delete($superuser, $otherUser));
    }

    public function test_user_policy_denies_sekretaris_to_manage_users()
    {
        $policy = new UserPolicy();
        $user = User::factory()->create(['role' => 'sekretaris']);

        $this->assertFalse($policy->viewAny($user));
        $this->assertFalse($policy->create($user));
    }
}
