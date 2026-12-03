<?php

namespace Tests\Feature;

use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_stores_submission(): void
    {
        $payload = [
            'name' => 'Asha Verma',
            'email' => 'asha@example.com',
            'mobile' => '9876543210',
            'organization' => 'ABC College',
            'program' => 'Student and Youth Development',
            'message' => 'Please share details for a student workshop.',
        ];

        $this->post(route('contact.store'), $payload)
            ->assertRedirect(route('contact'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_submissions', [
            'email' => 'asha@example.com',
            'organization' => 'ABC College',
            'program' => 'Student and Youth Development',
        ]);

        $this->assertSame(1, ContactSubmission::count());
    }
}
