<?php

namespace Database\Seeders;

use App\Models\Perfil;
use Illuminate\Database\Seeder;

class PerfilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Perfil::updateOrCreate([
            'nome' => 'Administrador',
        ], [
            'descricao' => 'Acesso total ao sistema',
        ]);

        Perfil::updateOrCreate([
            'nome' => 'Vendedor',
        ], [
            'descricao' => 'Gerencia vendas próprias e consulta cadastros',
        ]);
    }
}
