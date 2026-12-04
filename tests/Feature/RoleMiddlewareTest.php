<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    private User $siswa;
    private User $moderator;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->siswa = User::forceCreate([
            'name' => 'Siswa Test',
            'nis' => '12209001',
            'username' => 'siswa_test',
            'email' => 'siswa@wikrama.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        $this->moderator = User::forceCreate([
            'name' => 'Moderator Test',
            'nis' => 'MOD001',
            'username' => 'mod_test',
            'email' => 'mod@wikrama.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'moderator',
        ]);

        $this->admin = User::forceCreate([
            'name' => 'Admin Test',
            'nis' => 'ADM001',
            'username' => 'admin_test',
            'email' => 'admin@wikrama.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }

    /** Guest redirected to login */
    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/moderator/reports')->assertRedirect('/login');
        $this->get('/admin/reports')->assertRedirect('/login');
    }

    /** Siswa redirected to posts.index with error from moderator and admin routes */
    public function test_siswa_cannot_access_moderator_or_admin_routes(): void
    {
        $this->actingAs($this->siswa)->get('/moderator/reports')->assertRedirect(route('posts.index'))->assertSessionHas('error');
        $this->actingAs($this->siswa)->get('/admin/reports')->assertRedirect(route('posts.index'))->assertSessionHas('error');
        $this->actingAs($this->siswa)->get('/admin/communities/create')->assertRedirect(route('posts.index'))->assertSessionHas('error');
    }

    /** Moderator can access moderator routes, but redirected from admin routes */
    public function test_moderator_can_access_moderator_route_but_not_admin_route(): void
    {
        // Moderator passes middleware on moderator route
        $response = $this->actingAs($this->moderator)->get('/moderator/reports');
        $response->assertStatus(200);

        // Moderator redirected from admin routes with error
        $this->actingAs($this->moderator)->get('/admin/reports')->assertRedirect(route('moderator.dashboard'))->assertSessionHas('error');
        $this->actingAs($this->moderator)->get('/admin/communities/create')->assertRedirect(route('moderator.dashboard'))->assertSessionHas('error');
    }

    /** Admin can access both moderator and admin routes */
    public function test_admin_can_access_moderator_and_admin_routes(): void
    {
        $response1 = $this->actingAs($this->admin)->get('/moderator/reports');
        $this->assertNotEquals(403, $response1->status());

        $response2 = $this->actingAs($this->admin)->get('/admin/reports');
        $this->assertNotEquals(403, $response2->status());

        $response3 = $this->actingAs($this->admin)->get('/admin/communities/create');
        $this->assertNotEquals(403, $response3->status());
    }
}
