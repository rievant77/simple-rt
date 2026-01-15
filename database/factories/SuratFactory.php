<?php

namespace Database\Factories;

use App\Models\Surat;
use App\Models\Warga;
use Illuminate\Database\Eloquent\Factories\Factory;

class SuratFactory extends Factory
{
    protected $model = Surat::class;

    public function definition(): array
    {
        return [
            'nomor_surat' => $this->faker->unique()->numerify('###/RT05/###/####'),
            'tipe' => $this->faker->randomElement(['personal', 'publik']),
            'warga_id' => Warga::factory(),
            'jenis' => $this->faker->randomElement(['Surat Keterangan Domisili', 'Surat Pengantar', 'Surat Keterangan Tidak Mampu']),
            'keperluan' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['menunggu_approval', 'approved']),
            'tanggal_surat' => $this->faker->date(),
        ];
    }

    public function personal(): static
    {
        return $this->state(fn(array $attributes) => [
            'tipe' => 'personal',
        ]);
    }

    public function publik(): static
    {
        return $this->state(fn(array $attributes) => [
            'tipe' => 'publik',
            'subjek' => $this->faker->sentence(),
            'warga_id' => null,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'approved',
        ]);
    }
}
