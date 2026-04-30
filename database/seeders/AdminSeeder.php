<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@floressen.com',
            'password' => Hash::make('admin123'),
        ]);

        $this->command->info('Usuario administrador creado:');
        $this->command->info('Email: admin@floressen.com');
        $this->command->info('Password: admin123');
    }
}
