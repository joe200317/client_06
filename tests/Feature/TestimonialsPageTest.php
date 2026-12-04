<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestimonialsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_testimonials_page_does_not_slide_with_fewer_than_four_items(): void
    {
        Testimonial::factory()->count(3)->create();

        $this->get(route('testimonials'))
            ->assertOk()
            ->assertDontSee('id="testimonial-marquee"', false)
            ->assertSee('Featured participant feedback from Mind Training programmes.');
    }

    public function test_testimonials_page_slides_when_four_or_more_items_exist(): void
    {
        Testimonial::factory()->count(4)->create();

        $this->get(route('testimonials'))
            ->assertOk()
            ->assertSee('id="testimonial-marquee"', false)
            ->assertSee('Hover or click to pause.');
    }
}
