<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Для локальной разработки. Для хостинга используйте database/chess_tournament.sql */
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@chess.local'], [
            'name' => 'Администратор', 'password' => 'Admin12345', 'role' => 'admin',
        ]);
    }
}
