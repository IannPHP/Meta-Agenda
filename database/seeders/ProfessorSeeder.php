<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfessorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        \App\Models\Professor::insert([
            ['nome' => 'Ricardo Almeida' , 'cpf' => '11111111111'],
            ['nome' => 'Helena Costa', 'cpf' => '22222222222'],
            ['nome' => 'Marcos Silveira',  'cpf' => '33333333333'],
        ]);
    }
}
