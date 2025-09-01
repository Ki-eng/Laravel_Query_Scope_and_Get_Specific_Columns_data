<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = collect([
            [
                'name' => 'kiran',
                'email' => 'kiran@gmail.com',
                'city' => 'karachi',
                'status' => 0
            ],[
                'name' => 'Aimun',
                'email' => 'Aimun@gmail.com',
                'city' => 'lahore',
                'status' => 0
            ],[
                'name' => 'waseem',
                'email' => 'waseem@gmail.com',
                'city' => 'multan',
                'status' => 0
            ],[
                'name' => 'sumbal',
                'email' => 'sumbal@gmail.com',
                'city' => 'karachi',
                
            ]
            ]);

            $users->each(function($user){
                User::insert($user);
            });
    }
}
