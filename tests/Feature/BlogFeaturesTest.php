<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BlogFeaturesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (config('database.default') === 'sqlite' && ! extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('The PDO SQLite extension is required for these tests.');
        }

        Schema::dropIfExists('comments');
        Schema::dropIfExists('blog_tag');
        Schema::dropIfExists('blogs');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->unsignedBigInteger('status_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('description')->nullable();
            $table->string('category')->nullable();
            $table->text('body');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('blog_tag', function (Blueprint $table) {
            $table->foreignId('blog_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('tag_id');
            $table->primary(['blog_id', 'tag_id']);
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('body', 1000);
            $table->timestamps();
        });
    }

    public function test_comments_can_be_posted_and_deleted_from_blog_detail(): void
    {
        $author = $this->createUser('Author');
        $commenter = $this->createUser('Commenter');
        $blog = $this->createBlog($author);

        $this->post(route('blogs.comments.store', $blog), [
            'user_id' => $commenter->id,
            'body' => 'A useful comment',
        ])->assertRedirect(route('blogs.show', $blog));

        $comment = Comment::firstOrFail();
        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'blog_id' => $blog->id,
            'user_id' => $commenter->id,
            'body' => 'A useful comment',
        ]);

        $this->get(route('blogs.show', $blog))
            ->assertOk()
            ->assertSee('Comments (1)')
            ->assertSee('Commenter')
            ->assertSee('A useful comment');

        $this->delete(route('blogs.comments.destroy', [$blog, $comment]))
            ->assertRedirect(route('blogs.show', $blog));

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_blog_tags_link_to_a_filtered_blog_list(): void
    {
        $author = $this->createUser('Author');
        $taggedBlog = $this->createBlog($author, ['title' => 'Tagged post']);
        $untaggedBlog = $this->createBlog($author, ['title' => 'Other post']);

        DB::table('blog_tag')->insert([
            'blog_id' => $taggedBlog->id,
            'tag_id' => 3,
        ]);

        $this->get(route('blogs.show', $taggedBlog))
            ->assertOk()
            ->assertSee(route('blogs.index', ['tag' => 3]));

        $this->get(route('blogs.index', ['tag' => 3]))
            ->assertOk()
            ->assertSee('Tagged post')
            ->assertDontSee('Other post');

        $this->assertDatabaseHas('blogs', ['id' => $untaggedBlog->id]);
    }

    public function test_trash_supports_restore_and_permanent_user_deletion(): void
    {
        $user = $this->createUser('Trashed user');
        $blog = $this->createBlog($user);
        $commenter = $this->createUser('Commenter');
        $comment = $blog->comments()->create([
            'user_id' => $commenter->id,
            'body' => 'Will be removed with the blog',
        ]);

        $user->delete();

        $this->get(route('trash.index'))
            ->assertOk()
            ->assertSee('Trashed user')
            ->assertSee($blog->title);

        $this->post(route('trash.users.restore', $user->id))
            ->assertRedirect(route('trash.index'));

        $this->assertNotSoftDeleted('users', ['id' => $user->id]);

        $blog->delete();
        $this->post(route('trash.blogs.restore', $blog->id))
            ->assertRedirect(route('trash.index'));
        $this->assertNotSoftDeleted('blogs', ['id' => $blog->id]);

        $user->delete();
        $this->delete(route('trash.users.force', $user->id))
            ->assertRedirect(route('trash.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    private function createUser(string $name): User
    {
        return User::create([
            'name' => $name,
            'email' => strtolower(str_replace(' ', '.', $name)).'@example.test',
        ]);
    }

    private function createBlog(User $user, array $attributes = []): Blog
    {
        return Blog::create(array_merge([
            'user_id' => $user->id,
            'title' => 'Example post',
            'body' => '<p>Blog body</p>',
        ], $attributes));
    }
}
