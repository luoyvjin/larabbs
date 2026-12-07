<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        // 用内联 SVG 生成随机彩色头像，避免依赖会 403 的 CDN 外链
        $avatar = 'data:image/svg+xml;base64,' . base64_encode(sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200">'
            . '<rect width="200" height="200" fill="%s"/>'
            . '<text x="50%%" y="52%%" font-size="100" text-anchor="middle" dominant-baseline="middle" fill="#ffffff" font-family="Arial">%s</text>'
            . '</svg>',
            fake()->hexColor(),
            strtoupper(fake()->randomLetter())
        ));

        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'remember_token' => Str::random(10),
            'introduction' => fake()->sentence(),
            'avatar' => $avatar,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return static
     */
    public function unverified()
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
