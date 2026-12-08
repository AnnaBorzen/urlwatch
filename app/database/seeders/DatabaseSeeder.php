<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Демо-пользователь для входа в интерфейс.
        // Идемпотентно: повторный запуск не создаёт дубликат и не меняет пароль.
        User::query()->firstOrCreate(
            ['email' => 'demo@collector.test'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password'),
            ],
        );
    }
}
