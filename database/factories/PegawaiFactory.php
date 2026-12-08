<?php

namespace Database\Factories;

use App\Models\jabatan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pegawai>
 */
class PegawaiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nip'          => fake()->unique()->numerify('199##########'), // Format NIP standar
            'nrp'          => fake()->unique()->numerify('##########'),    // Kolom baru NRP
            'nama_pegawai' => fake()->name(),
            'pangkat'      => fake()->randomElement(['Penata', 'Pengatur', 'Pembina', 'Juru']), // Kolom baru
            'gol'          => fake()->randomElement(['III/a', 'III/b', 'II/c', 'IV/a']),       // Kolom baru
            'alamat'       => fake()->address(),
            'gender'       => fake()->numberBetween(1, 2), // 1: Laki-laki, 2: Perempuan
            'tgl_lahir'    => fake()->date('Y-m-d', '2000-01-01'),
            'jabatan_id'   => jabatan::inRandomOrder()->first() ?? jabatan::factory(),
            'foto'         => null,
            'tanda_tangan' => null, // Kolom baru
            'telepon'      => fake()->phoneNumber(),
            'user_id'      => User::factory(), // Otomatis buat User baru saat membuat Pegawai
        ];
    }
}