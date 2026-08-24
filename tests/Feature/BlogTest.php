<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_store_post_with_uploaded_image(): void
    {
        Storage::fake('public');
        $admin = User::query()->firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.artikel.store'), [
            'title' => 'Unggahan Uji Coba',
            'excerpt' => 'Ringkasan uji coba.',
            'content' => "Paragraf pertama.\n\nParagraf kedua.",
            'status' => 'published',
            'image_file' => UploadedFile::fake()->image('sampul.png'),
        ]);

        $response->assertRedirect(route('admin.artikel.index'));

        $post = Post::query()->where('slug', 'unggahan-uji-coba')->firstOrFail();
        $this->assertSame('published', $post->status);
        $this->assertNotNull($post->published_at);
        $this->assertStringStartsWith('posts/', $post->image);
        $this->assertArrayNotHasKey('image_file', $post->getAttributes());
        Storage::disk('public')->assertExists($post->image);
    }

    public function test_published_and_draft_posts_visibility(): void
    {
        $suffix = uniqid();
        $published = Post::query()->create([
            'title' => "Artikel Terbit {$suffix}",
            'slug' => "artikel-terbit-{$suffix}",
            'content' => 'Isi artikel terbit.',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);
        $draft = Post::query()->create([
            'title' => "Artikel Draft {$suffix}",
            'slug' => "artikel-draft-{$suffix}",
            'content' => 'Isi artikel draft.',
            'status' => 'draft',
        ]);

        $this->get(route('blog'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);

        $this->get(route('blog.show', $published))->assertOk();
        $this->get(route('blog.show', $draft))->assertNotFound();
    }
}
