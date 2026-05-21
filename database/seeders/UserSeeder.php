<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        DB::table('users')->insert([
//            [
//                'name'=>'Alami Said',
//                'email'=>'alami.said@gmail.com',
//                'age'=>30,
//                'note'=>18.5,
//
//            ]
//        ]);
        User::create([
            'name'=>'Alami Said',
                'email'=>'alami.said@gmail.com',
                'age'=>30,
                'note'=>18.5,
        ]);
    }
}
