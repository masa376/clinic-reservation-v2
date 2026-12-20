<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_未ログインだとログイン画面に飛ばされる(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/reservations')->assertRedirect('/login');
        $this->get('/patients')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_新規登録画面は存在しない(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_職員は予約と患者の画面を開ける(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->get('reservations')->assertOk();
        $this->actingAs($staff)->get('/patients')->assertOk();
    }

    public function test_職員は管理者の画面を開けない(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->get('/admin/users')->assertForbidden();
    }

    public function test_管理者は管理者の画面を開ける(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin/users')->assertOk();
    }
}
