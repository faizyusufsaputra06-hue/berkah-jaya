<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccountTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name'     => 'Admin Berkah Jaya',
            'email'    => 'admin@berkahjaya.test',
            'password' => Hash::make('admin12345'),
        ]);
    }

    public function test_guest_cannot_access_admin_account_page(): void
    {
        $this->get(route('admin.akun.edit'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_update_name_and_email(): void
    {
        $admin = $this->createAdmin();

        $this->withSession(['admin_id' => $admin->id])
            ->put(route('admin.akun.profile'), [
                'name'  => 'Pemilik Toko Berkah',
                'email' => 'owner@berkahjaya.test',
            ])
            ->assertRedirect(route('admin.akun.edit'))
            ->assertSessionHas('success');

        $admin->refresh();
        $this->assertSame('Pemilik Toko Berkah', $admin->name);
        $this->assertSame('owner@berkahjaya.test', $admin->email);
    }

    public function test_admin_can_update_password_and_login_with_new_password(): void
    {
        $admin = $this->createAdmin();

        $this->withSession(['admin_id' => $admin->id])
            ->put(route('admin.akun.password'), [
                'current_password'      => 'admin12345',
                'password'              => 'rahasia2026',
                'password_confirmation' => 'rahasia2026',
            ])
            ->assertRedirect(route('admin.akun.edit'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('rahasia2026', $admin->fresh()->password));

        $this->post(route('login.process'), [
            'email'    => 'admin@berkahjaya.test',
            'password' => 'rahasia2026',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_update_password_fails_when_current_password_is_wrong(): void
    {
        $admin = $this->createAdmin();

        $this->withSession(['admin_id' => $admin->id])
            ->put(route('admin.akun.password'), [
                'current_password'      => 'salah123',
                'password'              => 'rahasia2026',
                'password_confirmation' => 'rahasia2026',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('admin12345', $admin->fresh()->password));
    }
}
