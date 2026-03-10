<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Faculty;
use App\Models\Alumno;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Alumno>
 */
class AlumnoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //

            'nombres' => $this->faker->name(),
            'facultad' => $this->faker->randomElement([
                
                'Civil', 
                'ICC', 
                'Arquitectura', 
                'Medicina', 
                'Enfermeria']),
            
            'telefono' => $this->faker->phoneNumber(),
            'correo' => $this->faker->email(),
            'edad' => $this->faker->numberBetween(1, 100),
            'faculties_id' =>Faculty::factory(),

        ];
    }
}
