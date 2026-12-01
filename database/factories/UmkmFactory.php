<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UmkmFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'owner_name' => fake()->name(),
            'description' => fake()->paragraph(),
            'category_id' => Category::factory(),
            'address' => fake()->streetAddress(),
            'city' => 'Semarang',
            'province' => 'Jawa Tengah',
            'whatsapp' => '081234567890',
            'status' => 'draft',
        ];
    }

    public function published(): static
    {
        return $this->state(['status' => 'published']);
    }
}
