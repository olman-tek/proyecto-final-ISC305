<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'admin@hotelvistamar.test')->first();

        if (!$user) {
            $user = new User();
        }

        $user->name = 'Administrador';
        $user->email = 'admin@hotelvistamar.test';
        $user->username = 'admin';
        $user->password = Hash::make('12345678');
        $user->save();
    }
}