<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titleId = $this->faker->jobTitle();
        $titleEn = $this->faker->jobTitle();
        $status = $this->faker->randomElement(['open', 'closed']);

        return [
            'slug' => Str::slug($titleEn).'-'.$this->faker->unique()->numberBetween(10, 9999),
            'title' => ['id' => $titleId, 'en' => $titleEn],
            'location' => $this->faker->city(),
            'employment_type' => $this->faker->randomElement(['Full-time', 'Contract', 'Internship']),
            'description' => [
                'id' => $this->faker->paragraphs(2, true),
                'en' => $this->faker->paragraphs(2, true),
            ],
            'requirements' => [
                'id' => $this->faker->paragraphs(2, true),
                'en' => $this->faker->paragraphs(2, true),
            ],
            'status' => $status,
            'published_at' => now()->subDays($this->faker->numberBetween(1, 30)),
            'closes_at' => $status === 'open' ? now()->addDays($this->faker->numberBetween(10, 45)) : now()->subDays($this->faker->numberBetween(1, 10)),
            'meta_title' => ['id' => $titleId, 'en' => $titleEn],
            'meta_description' => [
                'id' => $this->faker->sentence(18),
                'en' => $this->faker->sentence(18),
            ],
        ];
    }
}
