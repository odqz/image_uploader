<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = fopen(database_path('./seeders/data/users.csv'), 'r');
        $headers = fgetcsv($file);

        while(($row = fgetcsv($file)) != false) {
            $row[3] = Hash::make($row[3]);
            DB::table('users')->insert(array_combine($headers, $row));
        }
    }
}
