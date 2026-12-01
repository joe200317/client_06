<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use App\Support\ImageUpload;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_service_with_external_image_url(): void
    {
        $this->seed(ContentSeeder::class);

        $admin = User::where('email', 'admin@mindtraining.in')->firstOrFail();
        $service = Service::factory()->create([
            'title' => 'Temporary Focus Program',
            'slug' => 'temporary-focus-program',
            'image' => '/images/static/meditation.jpg',
        ]);

        $this->assertFalse(ImageUpload::isManaged($service->image));

        $this->actingAs($admin)
            ->delete(route('admin.services.destroy', $service))
            ->assertRedirect(route('admin.services.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('services', [
            'id' => $service->id,
        ]);
    }

    public function test_services_index_shows_empty_state_when_no_services_exist(): void
    {
        $this->seed(ContentSeeder::class);

        $admin = User::where('email', 'admin@mindtraining.in')->firstOrFail();
        Service::query()->delete();

        $this->actingAs($admin)
            ->get(route('admin.services.index'))
            ->assertOk()
            ->assertSee('No services yet');
    }
}
