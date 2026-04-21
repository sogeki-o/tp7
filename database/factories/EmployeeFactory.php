<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use app\Models\Employee;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
     protected $model = Employee::class;

    public function definition(): array
    {
        return [
            'matricule' => 'EMP' . str_pad($this->faker->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'cin' => $this->faker->unique()->numerify('########'),
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'email' => $this->faker->unique()->safeEmail(),
            'date_embauche' => $this->faker->dateTimeBetween('2020-01-01', 'now')->format('Y-m-d'),
            'salaire' => $this->faker->randomFloat(2, 3000, 12000),
        ];
    }
}
