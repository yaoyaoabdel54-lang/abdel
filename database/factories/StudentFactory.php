<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'last_name' => fake()->lastName(),
            'first_names' => fake()->firstName().' '.fake()->firstName(),
            'sex' => fake()->randomElement(['Femme', 'Homme']),
            'date_of_birth' => fake()->dateTimeBetween('-22 years', '-6 years')->format('Y-m-d'),
            'birth_place' => fake()->city(),
            'nationality' => fake()->country(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->address(),
            'academic_year' => now()->format('Y').'/'.now()->addYear()->format('Y'),
            'establishment' => fake()->company(),
            'program' => fake()->randomElement(['Informatique', 'Gestion', 'Lettres modernes']),
            'level' => fake()->randomElement(['Licence 1', 'Licence 2', 'Master 1']),
            'class_name' => 'Groupe '.fake()->randomElement(['A', 'B', 'C']),
            'status' => fake()->randomElement(['Actif', 'En attente', 'Suspendu']),
            'guardian_name' => fake()->name(),
            'guardian_phone' => fake()->phoneNumber(),
            'guardian_profession' => fake()->jobTitle(),
            'guardian_address' => fake()->address(),
            'photo_path' => null,
            'administrative_documents' => [],
        ];
    }
}
