<?php

namespace Database\Factories;

use App\Modules\Common\Models\Category;
use App\Modules\Common\TaxonomyType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'type' => TaxonomyType::BLOG,
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
        ];
    }

    public function knowledgeBase(): static
    {
        return $this->state(fn (): array => [
            'type' => TaxonomyType::KNOWLEDGE_BASE,
        ]);
    }
}
