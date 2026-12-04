<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_another_admin(): void
    {
        $this->seed(ContentSeeder::class);
        $admin = User::where('email', 'admin@mindtraining.in')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.admins.store'), [
                'name' => 'Second Admin',
                'email' => 'second@mindtraining.in',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('admin.admins.create'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'second@mindtraining.in',
            'name' => 'Second Admin',
        ]);
    }

    public function test_admin_can_change_password(): void
    {
        $this->seed(ContentSeeder::class);
        $admin = User::where('email', 'admin@mindtraining.in')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.password.update'), [
                'current_password' => 'password',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])
            ->assertRedirect(route('admin.password.edit'))
            ->assertSessionHas('success');

        $this->post(route('admin.logout'));

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@mindtraining.in',
            'password' => 'new-password-123',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_delete_another_admin(): void
    {
        $this->seed(ContentSeeder::class);
        $admin = User::where('email', 'admin@mindtraining.in')->firstOrFail();
        $other = User::factory()->create([
            'name' => 'Other Admin',
            'email' => 'other@mindtraining.in',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.admins.destroy', $other))
            ->assertRedirect(route('admin.admins.create'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $other->id]);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $this->seed(ContentSeeder::class);
        $admin = User::where('email', 'admin@mindtraining.in')->firstOrFail();
        User::factory()->create([
            'email' => 'other@mindtraining.in',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.admins.destroy', $admin))
            ->assertRedirect(route('admin.admins.create'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_last_admin_cannot_be_deleted(): void
    {
        $admin = User::factory()->create([
            'email' => 'solo@mindtraining.in',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.admins.destroy', $admin))
            ->assertRedirect(route('admin.admins.create'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
