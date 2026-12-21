<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PostApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_post(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/posts', [
            'title' => 'Testing Laravel API',
            'description' => 'This is a test post.',
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('posts', [
            'title' => 'Testing Laravel API',
            'description' => 'This is a test post.',
            'user_id' => $user->id,
        ]);
    }

    public function test_authenticated_user_can_delete_post(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $post = Post::create([
            'title' => 'Post to Delete',
            'description' => 'This post will be deleted.',
            'user_id' => $user->id,
        ]);

        $response = $this->deleteJson('/api/posts/' . $post->id);

        $response->assertStatus(200);

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }
}
