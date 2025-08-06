<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = new User();
        $user->name = 'Anderson Santos';
        $user->email = 'anderson@hot.com';
        $user->password = bcrypt('12345679');
        $user->save();
    }
}
