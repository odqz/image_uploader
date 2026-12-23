<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PictureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = fopen(database_path('./seeders/data/pictures.csv'), 'r');
        $headers = fgetcsv($file);

        while(($row = fgetcsv($file)) != false) {
            DB::table('pictures')->insert(array_combine($headers, $row));
        }
    }
}
