<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titleId = $this->faker->sentence(6);
        $titleEn = $this->faker->sentence(6);
        $status = $this->faker->randomElement(['draft', 'published']);

        return [
            'slug' => Str::slug($titleEn).'-'.$this->faker->unique()->numberBetween(10, 9999),
            'title' => ['id' => $titleId, 'en' => $titleEn],
            'excerpt' => [
                'id' => $this->faker->sentence(12),
                'en' => $this->faker->sentence(12),
            ],
            'content' => [
                'id' => $this->faker->paragraphs(3, true),
                'en' => $this->faker->paragraphs(3, true),
            ],
            'thumbnail_path' => null,
            'status' => $status,
            'published_at' => $status === 'published' ? now()->subDays($this->faker->numberBetween(1, 60)) : null,
            'meta_title' => [
                'id' => $titleId,
                'en' => $titleEn,
            ],
            'meta_description' => [
                'id' => $this->faker->sentence(18),
                'en' => $this->faker->sentence(18),
            ],
        ];
    }
}
