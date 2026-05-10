<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\RolePermission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_user()
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'sekretaris',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'sekretaris',
        ]);
    }

    public function test_is_superuser_returns_true()
    {
        $user = User::factory()->create(['role' => 'superuser']);
        $this->assertTrue($user->isSuperuser());
    }

    public function test_is_superuser_returns_false_for_other_roles()
    {
        $user = User::factory()->create(['role' => 'sekretaris']);
        $this->assertFalse($user->isSuperuser());
    }

    public function test_is_ketua_rt_returns_true()
    {
        $user = User::factory()->create(['role' => 'ketua_rt']);
        $this->assertTrue($user->isKetuaRt());
    }

    public function test_is_sekretaris_returns_true()
    {
        $user = User::factory()->create(['role' => 'sekretaris']);
        $this->assertTrue($user->isSekretaris());
    }

    public function test_is_bendahara_returns_true()
    {
        $user = User::factory()->create(['role' => 'bendahara']);
        $this->assertTrue($user->isBendahara());
    }

    public function test_role_label_attribute_returns_formatted_label()
    {
        $user = User::factory()->create(['role' => 'ketua_rt']);
        $this->assertEquals('Ketua RT', $user->role_label);
    }

    public function test_superuser_can_manage_warga()
    {
        // Update or create permission for superuser
        RolePermission::updateOrCreate(
            ['role' => 'superuser'],
            [
                'manage_warga' => true,
                'manage_keuangan' => true,
                'manage_surat' => true,
                'approve_surat' => true,
                'manage_users' => true,
            ]
        );

        $user = User::factory()->create(['role' => 'superuser']);
        $this->assertTrue($user->canManageWarga());
    }

    public function test_sekretaris_can_manage_warga()
    {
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

        $user = User::factory()->create(['role' => 'sekretaris']);
        $this->assertTrue($user->canManageWarga());
        $this->assertFalse($user->canManageKeuangan());
    }

    public function test_bendahara_can_manage_keuangan()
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

        $user = User::factory()->create(['role' => 'bendahara']);
        $this->assertTrue($user->canManageKeuangan());
        $this->assertFalse($user->canManageWarga());
    }

    public function test_ketua_rt_can_approve_surat()
    {
        RolePermission::updateOrCreate(
            ['role' => 'ketua_rt'],
            [
                'manage_warga' => false,
                'manage_keuangan' => false,
                'manage_surat' => false,
                'approve_surat' => true,
                'manage_users' => false,
            ]
        );

        $user = User::factory()->create(['role' => 'ketua_rt']);
        $this->assertTrue($user->canApproveSurat());
    }
}
