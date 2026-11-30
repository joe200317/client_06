<?php

namespace Tests\Feature;

use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_successfully(): void
    {
        $this->seed(ContentSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Mind Training for Leadership Excellence')
            ->assertSee('1-to-1 Mind Training');
    }

    public function test_core_pages_are_reachable(): void
    {
        $this->seed(ContentSeeder::class);

        $this->get(route('about'))->assertOk()->assertSee('About Mind Training');
        $this->get(route('services'))->assertOk();
        $this->get(route('blogs'))->assertOk();
        $this->get(route('testimonials'))->assertOk();
        $this->get(route('gallery'))->assertOk();
        $this->get(route('books'))->assertOk();
        $this->get(route('mission-vision'))->assertOk();
        $this->get(route('contact'))->assertOk();
    }
}
