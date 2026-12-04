<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\Community;
use App\Models\Like;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Database\Seeders\PointSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KarmaPointSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_comment_creation_gives_zero_points_and_post_creation_is_capped_at_3_per_day(): void
    {
        $community = Community::factory()->create();
        $author = User::factory()->create(['points' => 0]);
        $author->communities()->attach($community->id);

        for ($i = 1; $i <= 4; $i++) {
            $this->actingAs($author)->post(route('posts.store', $community), [
                'content' => "Post ke-{$i}",
            ])->assertSessionHasNoErrors();
        }

        $this->assertSame(3, $author->fresh()->points);

        $post = Post::first();
        $this->actingAs($author)->post(route('comments.store', $post), [
            'content' => 'Komentar tidak memberi poin langsung',
        ])->assertSessionHasNoErrors();

        $this->assertSame(3, $author->fresh()->points);
    }

    public function test_post_and_comment_likes_award_and_revoke_2_karma_points_except_self_likes(): void
    {
        $community = Community::factory()->create();
        $author = User::factory()->create(['points' => 0]);
        $other = User::factory()->create(['points' => 0]);

        $post = Post::factory()->create(['user_id' => $author->id, 'community_id' => $community->id]);
        $comment = Comment::factory()->create(['post_id' => $post->id, 'user_id' => $author->id]);

        $this->assertSame(1, $author->fresh()->points);

        $this->actingAs($author)->post(route('posts.like', $post));
        $this->actingAs($author)->post(route('comments.like', $comment));
        $this->assertSame(1, $author->fresh()->points);

        $this->actingAs($other)->post(route('posts.like', $post));
        $this->assertSame(3, $author->fresh()->points);

        $this->actingAs($other)->post(route('comments.like', $comment));
        $this->assertSame(5, $author->fresh()->points);

        $this->actingAs($other)->post(route('posts.like', $post));
        $this->assertSame(3, $author->fresh()->points);

        $this->actingAs($other)->post(route('comments.like', $comment));
        $this->assertSame(1, $author->fresh()->points);
    }

    public function test_moderator_takedown_on_post_claws_back_like_points_and_applies_penalty(): void
    {
        $community = Community::factory()->create();
        $author = User::factory()->create(['points' => 0]);
        $likers = User::factory()->count(5)->create();
        $mod = User::factory()->moderator()->create();

        $post = Post::factory()->create(['user_id' => $author->id, 'community_id' => $community->id]);
        foreach ($likers as $liker) {
            $this->actingAs($liker)->post(route('posts.like', $post));
        }

        $this->assertSame(11, $author->fresh()->points); // 1 + (5 * 2)

        $report = Report::create([
            'post_id' => $post->id,
            'reported_by' => $likers->first()->id,
            'reason' => 'spam',
            'status' => 'pending',
        ]);

        $this->actingAs($mod)->post(route('reports.resolve', $report), ['action' => 'takedown'])
            ->assertSessionHasNoErrors();

        $this->assertSame(-9, $author->fresh()->points); // 11 - 10 (like clawback) - 10 (penalti)
    }

    public function test_moderator_deleting_post_directly_also_claws_back_like_points_and_applies_penalty(): void
    {
        $community = Community::factory()->create();
        $author = User::factory()->create(['points' => 0]);
        $likers = User::factory()->count(3)->create();
        $mod = User::factory()->moderator()->create();

        $post = Post::factory()->create(['user_id' => $author->id, 'community_id' => $community->id]);
        foreach ($likers as $liker) {
            $this->actingAs($liker)->post(route('posts.like', $post));
        }

        $this->assertSame(7, $author->fresh()->points); // 1 + (3 * 2)

        $this->actingAs($mod)->delete(route('posts.destroy', $post))
            ->assertSessionHasNoErrors();

        $this->assertSame(-9, $author->fresh()->points); // 7 - 6 - 10
    }

    public function test_moderator_deleting_comment_claws_back_like_points_and_applies_penalty(): void
    {
        $community = Community::factory()->create();
        $postAuthor = User::factory()->create(['points' => 0]);
        $commentAuthor = User::factory()->create(['points' => 0]);
        $likers = User::factory()->count(4)->create();
        $mod = User::factory()->moderator()->create();

        $post = Post::factory()->create(['user_id' => $postAuthor->id, 'community_id' => $community->id]);
        $comment = Comment::factory()->create(['post_id' => $post->id, 'user_id' => $commentAuthor->id]);

        foreach ($likers as $liker) {
            $this->actingAs($liker)->post(route('comments.like', $comment));
        }

        $this->assertSame(8, $commentAuthor->fresh()->points); // 4 * 2

        $this->actingAs($mod)->delete(route('comments.destroy', [$post, $comment]))
            ->assertSessionHasNoErrors();

        $this->assertSame(-10, $commentAuthor->fresh()->points); // 8 - 8 - 10
    }

    public function test_owner_deleting_own_post_or_comment_does_not_apply_takedown_penalty(): void
    {
        $community = Community::factory()->create();
        $author = User::factory()->create(['points' => 0]);
        $post = Post::factory()->create(['user_id' => $author->id, 'community_id' => $community->id]);
        $comment = Comment::factory()->create(['post_id' => $post->id, 'user_id' => $author->id]);

        $this->actingAs($author)->delete(route('comments.destroy', [$post, $comment]))
            ->assertSessionHasNoErrors();
        $this->assertSame(1, $author->fresh()->points);

        $this->actingAs($author)->delete(route('posts.destroy', $post))
            ->assertSessionHasNoErrors();
        $this->assertSame(1, $author->fresh()->points);
    }

    public function test_csv_export_sanitizes_formula_injection(): void
    {
        $mod = User::factory()->moderator()->create();
        $reporter = User::factory()->create(['name' => '=CMD("calc")']);
        $post = Post::factory()->create();

        Report::create([
            'post_id' => $post->id,
            'reported_by' => $reporter->id,
            'reason' => 'other',
            'details' => '=HYPERLINK("http://evil.test","klik")',
            'status' => 'pending',
        ]);

        Report::create([
            'post_id' => $post->id,
            'reported_by' => User::factory()->create(['name' => '@evil'])->id,
            'reason' => 'other',
            'details' => '+SUM(A1:A2)',
            'status' => 'pending',
        ]);

        Report::create([
            'post_id' => $post->id,
            'reported_by' => User::factory()->create(['name' => '-bad'])->id,
            'reason' => 'other',
            'details' => '-1+1',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($mod)->get(route('reports.export.csv'));
        $response->assertStatus(200);
        $csv = $response->streamedContent();

        $this->assertStringContainsString("'=CMD(\"\"calc\"\")", $csv);
        $this->assertStringContainsString("'=HYPERLINK(\"\"http://evil.test\"\",\"\"klik\"\")", $csv);
        $this->assertStringContainsString("'+SUM(A1:A2)", $csv);
        $this->assertStringContainsString("'@evil", $csv);
        $this->assertStringContainsString("'-bad", $csv);
        $this->assertStringContainsString("'-1+1", $csv);
    }

    public function test_about_page_displays_karma_rules(): void
    {
        $this->get(route('about'))
            ->assertStatus(200)
            ->assertSee('+1 EXP')
            ->assertSee('0 EXP')
            ->assertSee('+2 EXP')
            ->assertSee('-2 EXP');
    }

    public function test_point_seeder_recalculates_karma_points_accurately(): void
    {
        $community = Community::factory()->create();
        $author = User::factory()->create(['points' => 999]);
        $liker = User::factory()->create(['points' => 999]);

        for ($i = 0; $i < 4; $i++) {
            $post = Post::factory()->create([
                'user_id' => $author->id,
                'community_id' => $community->id,
                'created_at' => now(),
            ]);
        }

        $comment = Comment::factory()->create([
            'post_id' => $post->id,
            'user_id' => $author->id,
        ]);

        Like::create(['post_id' => $post->id, 'user_id' => $liker->id]);
        CommentLike::create(['comment_id' => $comment->id, 'user_id' => $liker->id]);

        $this->seed(PointSeeder::class);

        // 3 post capped (+3) + 1 post like (+2) + 1 comment like (+2) = 7
        $this->assertSame(7, $author->fresh()->points);
        $this->assertSame(0, $liker->fresh()->points);
        $this->assertDatabaseMissing('point_logs', ['action' => 'comment_created']);
    }
}
