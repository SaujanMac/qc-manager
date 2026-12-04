<?php

namespace Database\Factories;

use App\Models\TestCase;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TestCase>
 */
class TestCaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => fake()->unique()->bothify('TC-????-####'),
            'name' => fake()->unique()->sentence(3),
            'description' => fake()->paragraph(),
            'reference_id' => fake()->unique()->bothify('REF-####'),
            'test_type' => fake()->randomElement(['Functional', 'Regression', 'Smoke']),
            'steps_to_execute' => fake()->paragraphs(3, true),
            'expected_result' => fake()->sentence(),
            'build_version' => fake()->numerify('1.#.#'),
        ];
    }
}
