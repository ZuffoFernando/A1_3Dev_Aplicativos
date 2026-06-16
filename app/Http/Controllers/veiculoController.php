<?php

namespace App\Http\Controllers;
use App\Models\Veiculo;
use App\Models\Venda;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;


// Criação de controller para veículo
class veiculoController extends Controller
{
    // Função de retorno para o Índice
    public function index(): View
    {
        return view('index', [
            'vendas' => Venda::with(['cliente', 'veiculo'])->get()
        ]);
    }

    // Função com response de para acessar página de cadastro de veículos
    public function createVeiculos(): View
    {
        return view('veiculos.createVeiculos');
    }

    // Função para acessar relatório de veículos passando o objeto do banco de dados Veiculos para consulta
    public function relatorioVeiculos(): View
    {
        return view('veiculos.relatorioVeiculos', [
            'veiculos' => Veiculo::all()
        ]);
    }

    // Função para armazenar um novo veículo utilizando o método save() Laravel
    public function storeVeiculos(Request $request): RedirectResponse
    { 
        // Validações do veículo em campos únicos, obrigatórios e com máximo de caracteres
        $request->validate([
            'marca' => 'required|max:255',
            'modelo' => 'required|max:255',
            'placa' => 'required|unique:veiculos',
            'ano' => 'required',
            'preco' => 'required',
        ], [
            'marca.required' => 'Informe o nome da marca!',
            'placa.unique' => 'Esta placa já está cadastrada!',
            'modelo.required' => 'Informe o nome do modelo!',
            'ano.required' => 'Informe o ano do veículo!',
            'preco.required' => 'Informe o preço do veículo!',
        ]);
 
        // Criação de novo objeto Veículo
        $veiculo = new Veiculo;
 
        $veiculo->marca = $request->marca;
        $veiculo->modelo = $request->modelo;
        $veiculo->placa = $request->placa;
        $veiculo->ano = $request->ano;
        $veiculo->preco = $request->preco;
        $veiculo->user_id = Auth::id();
 
        $veiculo->save();
 
        return redirect('/veiculos');
    }

    // Função para redirecionar para a view de edição de cadastro de veículo passando o ID do veículo por parâmetro
    public function editVeiculos(Request $request, Veiculo $veiculo): View
    {
       if (! Auth::user()->hasRole('Administrador') && $veiculo->user_id !== Auth::id()) {
           return back()->with('error', 'Você só pode editar seus próprios veículos.');
       }

       return view('veiculos.editVeiculos', [
        'veiculo' => $veiculo
       ]);
    }

    // Função para atualizar veículo utilizando save(), recebe por parâmetro o id de um veículo
    // Validations vinculam o id já cadastrado para campos únicos
    public function updateVeiculos(Request $request, Veiculo $veiculo): RedirectResponse
    {
        if (! Auth::user()->hasRole('Administrador') && $veiculo->user_id !== Auth::id()) {
            return back()->with('error', 'Você só pode editar seus próprios veículos.');
        }

    $request->validate([
    'marca' => 'required|max:255',
    'modelo' => 'required|max:255',
    'placa' => 'required|unique:veiculos,placa,' . $veiculo->id,
    'ano' => 'required',
    'preco' => 'required',
    

    ], [
        'marca.required' => 'Informe o nome da marca!',
        'placa.unique' => 'Esta placa já está cadastrada!',
        'modelo.required' => 'Informe o nome do modelo!',
        'ano.required' => 'Informe o ano do veículo!',
        'preco.required' => 'Informe o preço do veículo!',
    ]);
        
    // Preenchimento das variáveis no banco de dados com os valores da request
        $veiculo->marca = $request->marca;
        $veiculo->modelo = $request->modelo;
        $veiculo->placa = $request->placa;
        $veiculo->ano = $request->ano;
        $veiculo->preco = $request->preco;

    $veiculo->save();

       return redirect('/veiculos');

    }

    // Função para excluir um veículo que recebe por parâmetro o id de um veículo
     public function deleteVeiculos (Request $request, Veiculo $veiculo): RedirectResponse{
        if (! Auth::user()->hasRole('Administrador')) {
            return back()->with('error', 'Somente administrador pode excluir veículos.');
        }
        
        $veiculo->delete();
        return redirect('/veiculos');
    }

}
