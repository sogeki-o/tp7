<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        return [
            'designation' => 'ARTICLE' . $this->faker->unique()->numberBetween(1, 100),
            'prix' => $this->faker->randomFloat(2, 1000, 10000),
            'quantite' => $this->faker->numberBetween(1, 100),
        ];
    }
}