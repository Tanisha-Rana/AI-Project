<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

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
        $types = ['Full-time', 'Part-time', 'Contract', 'Internship', 'Remote'];
        $locations = ['Mumbai, India', 'Bangalore, India', 'Delhi, India', 'Remote', 'Pune, Maharashtra', 'Hyderabad, Telangana', 'Chennai, Tamil Nadu'];
        
        return [
            'title' => fake()->jobTitle(),
            'company' => fake()->company(),
            'location' => fake()->randomElement($locations),
            'salary' => fake()->randomElement(['$40k - $60k', '$80k - $100k', '₹10L - ₹15L', '₹20L - ₹30L', '₹5L - ₹8L']),
            'description' => fake()->paragraphs(3, true),
            'type' => fake()->randomElement($types),
            'status' => 'active',
        ];
    }
}
