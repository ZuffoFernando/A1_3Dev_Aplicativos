<?php

namespace Database\Seeders;

use App\Models\Perfil;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $perfilAdmin = Perfil::where('nome', 'Administrador')->first();
        $perfilVendedor = Perfil::where('nome', 'Vendedor')->first();

        if (! $perfilAdmin || ! $perfilVendedor) {
            return;
        }

        User::updateOrCreate([
            'email' => 'admin@stabilized.com',
        ], [
            'name' => 'Administrador do Sistema',
            'password' => '123456',
            'perfil_id' => $perfilAdmin->id,
        ]);

        User::updateOrCreate([
            'email' => 'vendedor@stabilized.com',
        ], [
            'name' => 'Vendedor Padrão',
            'password' => '123456',
            'perfil_id' => $perfilVendedor->id,
        ]);
    }
}
