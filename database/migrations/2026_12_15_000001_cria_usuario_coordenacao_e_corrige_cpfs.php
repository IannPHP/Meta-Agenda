<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * 1) Cria o usuário da COORDENAÇÃO (perfil administrador), que pode:
 *    - criar cursos e coordenadores (Painel Admin);
 *    - criar turmas de QUALQUER curso (menu Turmas).
 *    Login: CPF 11122233344 / senha 123456 (troque em "Perfil" depois do 1º acesso).
 *    Se o CPF já existir, nada é alterado.
 *
 * 2) Remove pontuação dos CPFs de professores (ex.: "111.111.111-11" -> "11111111111").
 *    A consulta do professor busca só por números, então CPFs com pontos
 *    nunca eram encontrados.
 */
return new class extends Migration
{
    public function up(): void
    {
        $cpf = '11122233344';

        if (!DB::table('coordenadores')->where('cpf', $cpf)->exists()) {
            DB::table('coordenadores')->insert([
                'nome'       => 'Coordenação',
                'cpf'        => $cpf,
                'password'   => Hash::make('123456'),
                'is_admin'   => true,
                'ativo'      => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach (DB::table('professores')->get(['id', 'cpf']) as $prof) {
            $limpo = preg_replace('/\D/', '', (string) $prof->cpf);
            if ($limpo !== $prof->cpf
                && !DB::table('professores')->where('cpf', $limpo)->where('id', '!=', $prof->id)->exists()) {
                DB::table('professores')->where('id', $prof->id)->update(['cpf' => $limpo]);
            }
        }

        // notificações antigas sem data (criadas pelo seeder) ganham a data de hoje
        DB::table('notificacoes')->whereNull('created_at')->update([
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('coordenadores')->where('cpf', '11122233344')->delete();
    }
};
