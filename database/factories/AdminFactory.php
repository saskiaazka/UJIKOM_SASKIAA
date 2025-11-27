<?php

namespace Database\Factories;

use App\Models\Admin;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminFactory extends Factory
{
    protected $model = Admin::class;

    public function definition(): array
    {
        return [
            'nama' => fake()->name(), // PERHATIKAN: pakai 'nama' bukan 'name'
            'email' => fake()->unique()->safeEmail(),
            // HAPUS baris email_verified_at
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }
}
