<?php

namespace Database\Factories;

use App\Models\Warga;
use App\Models\KartuKeluarga;
use Illuminate\Database\Eloquent\Factories\Factory;

class WargaFactory extends Factory
{
    protected $model = Warga::class;

    public function definition(): array
    {
        return [
            'kartu_keluarga_id' => KartuKeluarga::factory(),
            'nik' => $this->faker->unique()->numerify('################'),
            'nama_depan' => $this->faker->firstName(),
            'nama_belakang' => $this->faker->lastName(),
            'nama' => function (array $attributes) {
                return $attributes['nama_depan'] . ' ' . $attributes['nama_belakang'];
            },
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'tempat_lahir' => $this->faker->city(),
            'tanggal_lahir' => $this->faker->date('Y-m-d', '-18 years'),
            'no_hp' => $this->faker->numerify('08##########'),
            'alamat' => $this->faker->streetAddress(),
            'status_tinggal' => $this->faker->randomElement(['tetap', 'kontrak']),
            'status_kawin' => $this->faker->randomElement(['belum_kawin', 'kawin', 'cerai_hidup', 'cerai_mati']),
            'is_kepala_keluarga' => false,
            'hubungan_keluarga' => $this->faker->randomElement(['kepala', 'istri', 'anak', 'lainnya']),
            'pekerjaan' => $this->faker->jobTitle(),
            'status_pekerjaan' => $this->faker->randomElement(['tetap', 'tidak_tetap', 'pengangguran']),
            'penghasilan' => $this->faker->randomElement(['<500000', '500000-1000000', '1000000-2500000', '>2500000']),
            'status_rumah' => $this->faker->randomElement(['milik_sendiri', 'sewa', 'dinas', 'menumpang']),
            'kendaraan' => $this->faker->randomElement(['tidak_ada', 'motor', 'mobil', 'motor_mobil']),
            'jumlah_tanggungan' => $this->faker->numberBetween(0, 5),
            'is_disabilitas' => false,
            'is_janda_duda' => false,
            'kondisi_khusus' => 'sehat',
            'agama' => $this->faker->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']),
        ];
    }

    public function kepalaKeluarga(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_kepala_keluarga' => true,
            'hubungan_keluarga' => 'kepala',
        ]);
    }

    public function lansia(): static
    {
        return $this->state(fn(array $attributes) => [
            'tanggal_lahir' => now()->subYears(65)->format('Y-m-d'),
        ]);
    }

    public function balita(): static
    {
        return $this->state(fn(array $attributes) => [
            'tanggal_lahir' => now()->subYears(3)->format('Y-m-d'),
        ]);
    }

    public function miskin(): static
    {
        return $this->state(fn(array $attributes) => [
            'penghasilan' => '<500000',
            'status_pekerjaan' => 'pengangguran',
            'status_rumah' => 'menumpang',
            'kendaraan' => 'tidak_ada',
            'jumlah_tanggungan' => 5,
        ]);
    }
}
