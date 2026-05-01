<?php

use App\UserModel;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        UserModel::create([
            'name' => 'aldmic',
            'username' => 'aldmic',
            'email' => 'aldmic@example.com',
            'password' => bcrypt('123abc123'),
        ]);
    }
}
