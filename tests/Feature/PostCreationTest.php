<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_a_post_with_valid_data(): void
    {
        Storage::fake('public');

        /** @var User $user */
        $user = User::factory()->create();

        $image = UploadedFile::fake()->image('meuble-tozeur.jpg', 800, 600);

        $response = $this->actingAs($user)->post(route('back.posts.store'), [
            'title' => 'Nouveau salon en bois naturel',
            'author' => 'Yassine',
            'description' => 'Description complète de plus de vingt caractères pour valider le formulaire.',
            'image' => $image,
        ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('back.posts.index'));

        $this->assertDatabaseHas('posts', [
            'title' => 'Nouveau salon en bois naturel',
            'author' => 'Yassine',
            'description' => 'Description complète de plus de vingt caractères pour valider le formulaire.',
        ]);

        $post = Post::where('title', 'Nouveau salon en bois naturel')->first();
        $this->assertNotNull($post);
        $this->assertNotNull($post->image);
        Storage::disk('public')->assertExists($post->image);
    }
}