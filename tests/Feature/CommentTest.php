<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use DatabaseTransactions;

    private array $humanTiming = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->humanTiming = [
            'website' => '',
            'opened_at' => encrypt(now()->subSeconds(10)->timestamp),
        ];
    }

    private function publishedPost(): Post
    {
        return Post::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->firstOrFail();
    }

    public function test_comment_stored_as_pending_and_hidden_until_approved(): void
    {
        $post = $this->publishedPost();

        $this->post(route('blog.comments.store', $post->slug), $this->humanTiming + [
            'name' => 'Pengunjung Uji',
            'body' => 'Komentar uji moderasi',
        ])->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'name' => 'Pengunjung Uji',
            'status' => 'pending',
        ]);

        $this->get("/blog/{$post->slug}")
            ->assertOk()
            ->assertDontSee('Komentar uji moderasi');

        $comment = Comment::query()->latest('id')->firstOrFail();
        $admin = User::query()->where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.comments.approve', $comment))
            ->assertRedirect();

        $this->get("/blog/{$post->slug}")
            ->assertOk()
            ->assertSee('Komentar uji moderasi');
    }

    public function test_reply_is_nested_under_parent(): void
    {
        $post = $this->publishedPost();
        $parent = $post->comments()->create([
            'name' => 'Orang Tua',
            'body' => 'Pertanyaan dari pengunjung',
            'status' => 'approved',
        ]);

        $this->post(route('blog.comments.store', $post->slug), $this->humanTiming + [
            'name' => 'Penjawab',
            'body' => 'Ini balasannya',
            'parent_id' => $parent->id,
        ])->assertRedirect();

        $reply = Comment::query()->where('body', 'Ini balasannya')->firstOrFail();
        $this->assertSame($parent->id, $reply->parent_id);
        $this->assertSame('pending', $reply->status);

        // Balasan juga melewati moderasi sebelum tampil.
        $reply->update(['status' => Comment::STATUS_APPROVED]);

        $this->get("/blog/{$post->slug}")
            ->assertOk()
            ->assertSee('Pertanyaan dari pengunjung')
            ->assertSee('Ini balasannya');
    }

    public function test_bot_submission_is_silently_dropped(): void
    {
        $post = $this->publishedPost();
        $before = Comment::count();

        $this->post(route('blog.comments.store', $post->slug), [
            'website' => 'http://spam.example',
            'name' => 'Bot Spam',
            'body' => 'Spam harusnya tidak masuk',
        ])->assertRedirect();

        $this->assertSame($before, Comment::count());
    }

    public function test_unapproved_reply_cannot_be_attached(): void
    {
        $post = $this->publishedPost();
        $pendingParent = $post->comments()->create([
            'name' => 'Menunggu Moderasi',
            'body' => 'komentar pending',
            'status' => 'pending',
        ]);

        $this->post(route('blog.comments.store', $post->slug), $this->humanTiming + [
            'name' => 'Anak',
            'body' => 'balasan ke pending',
            'parent_id' => $pendingParent->id,
        ])->assertRedirect();

        $reply = Comment::query()->where('body', 'balasan ke pending')->firstOrFail();
        $this->assertNull($reply->parent_id);
    }
}
