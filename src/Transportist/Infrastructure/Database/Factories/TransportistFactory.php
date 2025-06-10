<?php

namespace Src\Transportist\Infrastructure\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Transportist\Infrastructure\Eloquent\Models\Transportist;

class TransportistFactory extends Factory
{
    protected $model = Transportist::class;

    public function definition()
    {
        return [
            'codigo' => $this->faker->unique()->numerify('###'),
            'cedula' => $this->faker->numerify('##########'),
            'nombre' => $this->faker->name,
            'celular' => $this->faker->phoneNumber,
            'vehiculo' => $this->faker->word,
            'placa_vehiculo' => $this->faker->regexify('[A-Z]{3}[0-9]{3,4}'),
            'transporte' => $this->faker->company,
            'destino' => $this->faker->city,
            'observaciones' => $this->faker->sentence,
            'foto' => null
        ];
    }
}