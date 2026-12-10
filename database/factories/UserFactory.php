<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => 'password',
            'remember_token' => Str::random(10),
            'role' => 'siswa',
            'nip' => null,
            'nis' => fake()->unique()->numerify('######'),
            'phone' => fake()->phoneNumber(),
            'avatar' => null,
            'is_active' => true,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn() => [
            'role' => 'admin',
            'nip' => null,
            'nis' => null,
        ]);
    }

    public function guru(): static
    {
        return $this->state(fn() => [
            'role' => 'guru',
            'nip' => fake()->unique()->numerify('################'),
            'nis' => null,
        ]);
    }

    public function siswa(): static
    {
        return $this->state(fn() => [
            'role' => 'siswa',
            'nis' => fake()->unique()->numerify('######'),
            'nip' => null,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn() => ['is_active' => false]);
    }
}