<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application>
 */
class ApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Основы алгоритмизации и программирования', 'Основы веб-дизайна','Основы проектирования баз данных']),
            'date_start_at' => fake()->dateTimeBetween('-1 years','now'),
            'user_id' => fake()->numberBetween(2,11),
            'payment' => fake()->randomElement(['наличными','переводом по номеру телефона'],1),
        ];
    }
}
