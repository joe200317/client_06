<?php

namespace Database\Factories;

use App\Enums\SessionBookingCategory;
use App\Models\Service;
use App\Models\SessionBooking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SessionBooking>
 */
class SessionBookingFactory extends Factory
{
    protected $model = SessionBooking::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'category' => fake()->randomElement(SessionBookingCategory::cases()),
            'service_id' => Service::factory(),
            'program' => fake()->sentence(3),
            'message' => fake()->paragraph(),
            'is_read' => false,
        ];
    }
}
