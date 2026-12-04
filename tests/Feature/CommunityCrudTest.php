<?php

namespace Tests\Feature;

use App\Models\Community;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommunityCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_communities_list_and_detail(): void
    {
        $student = User::create([
            'name' => 'Siswa Test',
            'role' => 'siswa',
            'username' => 'siswa_comm',
            'email' => 'siswa_comm@example.com',
            'password' => bcrypt('password'),
            'nis' => '12349001',
        ]);

        $community = Community::create([
            'name' => 'Teknologi',
            'description' => 'Diskusi IT dan coding.',
            'icon' => '💻',
        ]);

        $responseIndex = $this->actingAs($student)->get('/communities');
        $responseIndex->assertStatus(200);
        $responseIndex->assertSee('Teknologi');

        $responseShow = $this->actingAs($student)->get("/communities/{$community->id}");
        $responseShow->assertStatus(200);
        $responseShow->assertSee('Teknologi');
        $responseShow->assertSee('Diskusi IT dan coding.');
    }

    public function test_student_can_toggle_join_community(): void
    {
        $student = User::create([
            'name' => 'Siswa Join',
            'role' => 'siswa',
            'username' => 'siswa_join',
            'email' => 'siswa_join@example.com',
            'password' => bcrypt('password'),
            'nis' => '12349002',
        ]);

        $community = Community::create([
            'name' => 'Gaming',
            'description' => 'Komunitas gaming.',
            'icon' => '🎮',
        ]);

        // Join
        $responseJoin = $this->actingAs($student)->post("/communities/{$community->id}/join");
        $responseJoin->assertSessionHas('success');
        $this->assertDatabaseHas('community_user', [
            'user_id' => $student->id,
            'community_id' => $community->id,
        ]);

        // Leave (toggle)
        $responseLeave = $this->actingAs($student)->post("/communities/{$community->id}/join");
        $responseLeave->assertSessionHas('success');
        $this->assertDatabaseMissing('community_user', [
            'user_id' => $student->id,
            'community_id' => $community->id,
        ]);
    }

    public function test_siswa_cannot_create_or_edit_or_delete_community(): void
    {
        $student = User::create([
            'name' => 'Siswa Unauthorized',
            'role' => 'siswa',
            'username' => 'siswa_unauth',
            'email' => 'siswa_unauth@example.com',
            'password' => bcrypt('password'),
            'nis' => '12349003',
        ]);

        $community = Community::create([
            'name' => 'Musik',
            'description' => 'Komunitas musik.',
            'icon' => '🎸',
        ]);

        $this->actingAs($student)->get('/admin/communities/create')->assertRedirect(route('posts.index'))->assertSessionHas('error');
        $this->actingAs($student)->post('/admin/communities', ['name' => 'Baru'])->assertRedirect(route('posts.index'))->assertSessionHas('error');
        $this->actingAs($student)->get("/admin/communities/{$community->id}/edit")->assertRedirect(route('posts.index'))->assertSessionHas('error');
        $this->actingAs($student)->put("/admin/communities/{$community->id}", ['name' => 'Edit'])->assertRedirect(route('posts.index'))->assertSessionHas('error');
        $this->actingAs($student)->delete("/admin/communities/{$community->id}")->assertRedirect(route('posts.index'))->assertSessionHas('error');
    }

    public function test_admin_can_perform_full_crud_on_community(): void
    {
        $admin = User::forceCreate([
            'name' => 'Admin Sekolah',
            'role' => 'admin',
            'username' => 'admin_test',
            'email' => 'admin_test@example.com',
            'password' => bcrypt('password'),
            'nis' => '00000099',
        ]);

        // Create page
        $this->actingAs($admin)->get('/admin/communities/create')->assertStatus(200);

        // Store
        $responseStore = $this->actingAs($admin)->post('/admin/communities', [
            'name' => 'Robotika',
            'description' => 'Komunitas sains robotika dan IoT.',
            'icon' => '🤖',
        ]);
        $responseStore->assertRedirect('/communities');
        $this->assertDatabaseHas('communities', [
            'name' => 'Robotika',
            'icon' => '🤖',
        ]);

        $community = Community::where('name', 'Robotika')->first();

        // Edit page
        $this->actingAs($admin)->get("/admin/communities/{$community->id}/edit")->assertStatus(200);

        // Update
        $responseUpdate = $this->actingAs($admin)->put("/admin/communities/{$community->id}", [
            'name' => 'Robotika & AI',
            'description' => 'Komunitas sains robotika, IoT, dan Artificial Intelligence.',
            'icon' => '🦾',
        ]);
        $responseUpdate->assertRedirect('/communities');
        $this->assertDatabaseHas('communities', [
            'id' => $community->id,
            'name' => 'Robotika & AI',
            'icon' => '🦾',
        ]);

        // Destroy
        $responseDelete = $this->actingAs($admin)->delete("/admin/communities/{$community->id}");
        $responseDelete->assertRedirect('/communities');
        $this->assertDatabaseMissing('communities', [
            'id' => $community->id,
        ]);
    }
}
