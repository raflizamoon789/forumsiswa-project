<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed default user for testing
        User::create([
            'name' => 'Siswa Test',
            'nis' => '12209001',
            'username' => 'siswa_test',
            'email' => 'siswa@wikrama.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);
    }

    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Selamat Datang Kembali');
    }

    public function test_register_page_renders_successfully(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Buat Akun Baru');
    }

    public function test_user_can_login_with_nis(): void
    {
        $response = $this->post('/login', [
            'login' => '12209001',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/posts');
        $this->assertAuthenticated();
    }

    public function test_user_can_login_with_username(): void
    {
        $response = $this->post('/login', [
            'login' => 'siswa_test',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/posts');
        $this->assertAuthenticated();
    }

    public function test_user_can_register_as_siswa(): void
    {
        $response = $this->post('/register', [
            'name' => 'Muhammad Bintang',
            'nis' => '12209099',
            'email' => 'bintang@wikrama.sch.id',
            'username' => 'bintang_wikrama',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
        $this->assertGuest();

        $user = User::where('nis', '12209099')->first();
        $this->assertNotNull($user);
        $this->assertEquals('siswa', $user->role);
    }
}
