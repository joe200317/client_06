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
            ->assertSee('Build a Stronger Mindset')
            ->assertSee('Mindset and Self-Belief');
    }

    public function test_core_pages_are_reachable(): void
    {
        $this->seed(ContentSeeder::class);

        $this->get(route('about'))->assertOk()->assertSee('Anand Vinod Dhumal');
        $this->get(route('services'))->assertOk();
        $this->get(route('blogs'))->assertOk();
        $this->get(route('testimonials'))->assertOk();
        $this->get(route('gallery'))->assertOk();
        $this->get(route('books'))->assertOk()->assertSee('Let Your Mindset Upgrade Your Future');
        $this->get(route('mission-vision'))
            ->assertOk()
            ->assertSee('Anandvan Foundation')
            ->assertSee('Mission & Vision')
            ->assertSee('10,000 Indians');
        $this->get(route('contact'))->assertOk();
    }
}
