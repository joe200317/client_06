<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $this->seed(ContentSeeder::class);

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@mindtraining.in',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard');
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_contact_submissions(): void
    {
        $this->seed(ContentSeeder::class);

        $admin = User::where('email', 'admin@mindtraining.in')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.contacts.index'))
            ->assertOk();
    }
}
