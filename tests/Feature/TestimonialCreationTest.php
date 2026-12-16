<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TestimonialCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_a_testimonial_with_valid_data(): void
    {
        Storage::fake('public');

        /** @var User $user */
        $user = User::factory()->create();

        $image = UploadedFile::fake()->image('client-tozeur.jpg', 600, 600);

        $response = $this->actingAs($user)->post(route('back.testimonials.store'), [
            'name' => 'Client Tozeur',
            'role' => 'Client',
            'description' => 'Service rapide et meubles de très bonne qualité à Tozeur.',
            'image' => $image,
        ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('back.testimonials.index'));

        $this->assertDatabaseHas('testimonials', [
            'name' => 'Client Tozeur',
            'role' => 'Client',
            'description' => 'Service rapide et meubles de très bonne qualité à Tozeur.',
        ]);

        $testimonial = Testimonial::where('name', 'Client Tozeur')->first();
        $this->assertNotNull($testimonial);
        $this->assertNotNull($testimonial->image);
        Storage::disk('public')->assertExists($testimonial->image);
    }
}