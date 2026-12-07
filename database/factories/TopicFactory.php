<?php

namespace Database\Factories;

use App\Models\Topic;
use Illuminate\Database\Eloquent\Factories\Factory;

class TopicFactory extends Factory
{
    protected $model = Topic::class;

    public function definition()
    {
        $sentence = fake()->sentence();

        return [
            'title' => $sentence,
            'body' => fake()->text(),
            'excerpt' => $sentence,
            'user_id' => fake()->randomElement(range(1, 10)),
            'category_id' => fake()->randomElement(range(1, 4)),
        ];
    }
}
