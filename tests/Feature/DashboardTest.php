<?php

namespace Tests\Feature;

use App\Models\Community;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_posts_dashboard(): void
    {
        $response = $this->get('/posts');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_student_can_view_dashboard(): void
    {
        $student = User::create([
            'name' => 'Rafli King',
            'role' => 'siswa',
            'username' => 'rafli_king',
            'email' => 'rafli@example.com',
            'password' => bcrypt('password'),
            'nis' => '12345678',
        ]);

        $community = Community::create([
            'name' => 'Teknologi',
            'description' => 'Diskusi seputar coding dan IT',
            'icon' => '💻',
        ]);

        $student->communities()->attach($community->id);

        Post::create([
            'user_id' => $student->id,
            'community_id' => $community->id,
            'content' => "Ada yang pernah coba Laravel 11?\nProject ujian akhir sekolah mantap.",
        ]);

        $response = $this->actingAs($student)->get('/posts');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Siswa');
        $response->assertSee('Teknologi');
        $response->assertSee('Ada yang pernah coba Laravel 11?');
        $response->assertSee('rafli_king');
    }

    public function test_student_can_toggle_like_on_a_post(): void
    {
        $student = User::create([
            'name' => 'Test Siswa',
            'role' => 'siswa',
            'username' => 'siswa_like',
            'email' => 'siswa_like@example.com',
            'password' => bcrypt('password'),
            'nis' => '12345679',
        ]);

        $community = Community::create([
            'name' => 'Gaming',
            'description' => 'Komunitas game',
            'icon' => '🎮',
        ]);

        $post = Post::create([
            'user_id' => $student->id,
            'community_id' => $community->id,
            'content' => 'Open recruitment tim MLBB',
        ]);

        $response = $this->actingAs($student)->post("/posts/{$post->id}/like");
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('likes', [
            'user_id' => $student->id,
            'post_id' => $post->id,
        ]);

        // Toggle unlike
        $response2 = $this->actingAs($student)->post("/posts/{$post->id}/like");
        $response2->assertSessionHas('success');
        $this->assertDatabaseMissing('likes', [
            'user_id' => $student->id,
            'post_id' => $post->id,
        ]);
    }

    public function test_student_can_report_a_post(): void
    {
        $student = User::create([
            'name' => 'Report Siswa',
            'role' => 'siswa',
            'username' => 'siswa_report',
            'email' => 'siswa_report@example.com',
            'password' => bcrypt('password'),
            'nis' => '12345680',
        ]);

        $community = Community::create([
            'name' => 'Musik',
            'description' => 'Pencinta musik',
            'icon' => '🎸',
        ]);

        $author = User::create([
            'name' => 'Author Siswa',
            'role' => 'siswa',
            'username' => 'author_post',
            'email' => 'author@example.com',
            'password' => bcrypt('password'),
            'nis' => '12345689',
        ]);

        $post = Post::create([
            'user_id' => $author->id,
            'community_id' => $community->id,
            'content' => 'Spam content test',
        ]);

        $response = $this->actingAs($student)->post("/posts/{$post->id}/report", [
            'reason' => 'spam',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('reports', [
            'post_id' => $post->id,
            'reported_by' => $student->id,
            'reason' => 'spam',
            'status' => 'pending',
        ]);
    }

    public function test_student_can_create_post(): void
    {
        $student = User::create([
            'name' => 'Creator Siswa',
            'role' => 'siswa',
            'username' => 'siswa_creator',
            'email' => 'creator@example.com',
            'password' => bcrypt('password'),
            'nis' => '12345681',
        ]);

        $community = Community::create([
            'name' => 'Kuliner',
            'description' => 'Info jajanan kantin',
            'icon' => '🍜',
        ]);

        $student->communities()->attach($community->id);

        $response = $this->actingAs($student)->post("/communities/{$community->id}/posts", [
            'content' => 'Rekomendasi mie ayam kantin Bu Siti enak banget!',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('posts', [
            'user_id' => $student->id,
            'community_id' => $community->id,
            'content' => 'Rekomendasi mie ayam kantin Bu Siti enak banget!',
        ]);
    }

    public function test_student_can_filter_tabs(): void
    {
        $student = User::create([
            'name' => 'Tab Siswa',
            'role' => 'siswa',
            'username' => 'siswa_tab',
            'email' => 'tab@example.com',
            'password' => bcrypt('password'),
            'nis' => '12345682',
        ]);

        $responsePopuler = $this->actingAs($student)->get('/posts?tab=populer');
        $responsePopuler->assertStatus(200);

        $responseMengikuti = $this->actingAs($student)->get('/posts?tab=mengikuti');
        $responseMengikuti->assertStatus(200);

        $responseDiskusiSaya = $this->actingAs($student)->get('/posts?tab=diskusi_saya');
        $responseDiskusiSaya->assertStatus(200);
    }
}
