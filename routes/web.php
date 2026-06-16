<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\clienteController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\veiculoController;
use App\Http\Controllers\vendaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('guest')->group(function () {
  Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
  Route::post('/login', [AuthController::class, 'login']);
  // Registro público para novos usuários (perfil padrão: Vendedor)
  Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
  Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
  Route::post('/logout', [AuthController::class, 'logout']);

  // -------------------------------------------------------------------------------
  // Rota GET para o novo índice com dashboard de vendas
  Route::get('/', [vendaController::class, 'dashboard']);

  // -------------------------------------------------------------------------------
  // Rotas e seus métodos para clientes
  // Apenas listagem/consulta de clientes para usuários autenticados
  Route::get('/clientes', [clienteController::class, 'relatorioClientes']);


  // -------------------------------------------------------------------------------
  // Rotas e seus métodos para veículos
  Route::get('/veiculos', [veiculoController::class, 'relatorioVeiculos']);
  Route::get('/veiculos/create', [veiculoController::class, 'createVeiculos']);
  Route::post('/veiculos/store', [veiculoController::class, 'storeVeiculos']);
  Route::get('/veiculos/{veiculo}', [veiculoController::class, 'editVeiculos']);
  Route::put('/veiculos/{veiculo}', [veiculoController::class, 'updateVeiculos']);
  Route::delete('/veiculos/{veiculo}', [veiculoController::class, 'deleteVeiculos']);

  // -------------------------------------------------------------------------------
  // Rotas e seus métodos para vendas
  Route::get('/vendas', [vendaController::class, 'relatorioVendas']);
  Route::get('/vendas/create', [vendaController::class, 'createVendas']);
  Route::post('/vendas/store', [vendaController::class, 'storeVendas']);
  Route::get('/vendas/{venda}', [vendaController::class, 'editVendas']);
  Route::put('/vendas/{venda}', [vendaController::class, 'updateVendas']);
  Route::delete('/vendas/{venda}', [vendaController::class, 'deleteVendas']);
  Route::put('/vendas/{venda}/status', [vendaController::class, 'updateStatusVendas']);

  Route::middleware('role:Administrador')->group(function () {
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/create', [UserController::class, 'create']);
    Route::post('/users/store', [UserController::class, 'store']);

    // Rotas administrativas para gerenciamento de clientes
    Route::get('/clientes/create', [clienteController::class, 'createClientes']);
    Route::post('/clientes/store', [clienteController::class, 'storeClientes']);
    Route::get('/clientes/{cliente}', [clienteController::class, 'editClientes']);
    Route::put('/clientes/{cliente}', [clienteController::class, 'updateClientes']);
    Route::delete('/clientes/{cliente}', [clienteController::class, 'deleteClientes']);

    Route::get('/perfis', [PerfilController::class, 'index']);
    Route::get('/perfis/create', [PerfilController::class, 'create']);
    Route::post('/perfis/store', [PerfilController::class, 'store']);
  });
});