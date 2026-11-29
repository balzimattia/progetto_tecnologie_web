<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nome_cognome' => 'Admin Admin',
            'ruolo' => '4',
            'username' => 'adminadmin',
            'password' => Hash::make('i8qMi8qM'),
        ]);

        User::create([
            'nome_cognome' => 'staff staff',
            'ruolo' => '3',
            'username' => 'staffstaff',
            'password' => Hash::make('i8qMi8qM'),
            'tipo_prodotto' => 'frigorifero',

        ]);

        User::create([
            'nome_cognome' => 'tecn tecn',
            'ruolo' => '2',
            'username' => 'tecntecn',
            'password' => Hash::make('i8qMi8qM'),
            'data_di_nascita' => '2001-03-16',
            'specializzazione' => 'elettricista',
            'centro_assistenza_id' => '1'
        ]);
    }
}
