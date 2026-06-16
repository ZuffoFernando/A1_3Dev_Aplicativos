<?php

namespace App\Http\Controllers;

# Import dos MODELS de Cliente e Veículo para vínculo nas vendas, Foreign Key
use App\Models\Cliente;
use App\Models\Veiculo;
use App\Models\Venda;

# Protocolos de http para retornos de funções
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

// Criação do controller para cliente
class clienteController extends Controller
{
   // Função de índice para voltar ao menu
    public function index(): View
    {
            return view('index', [
            'vendas' => Venda::with(['cliente', 'veiculo'])->get()
        ]);
    }

    // Função para retornar a view de criar novo cliente
    public function createClientes(): View
    {
        if (! Auth::user()->hasRole('Administrador')) {
            return back()->with('error', 'Somente administrador pode criar clientes.');
        }

        return view('clientes.createClientes');
    }

    // Função para relatório de clientes, este recebe o buscaCliente como parâmetro e cria uma query com WHERE
    // comparando com as colunas da tabela CLIENTE sendo elas nome e/ou CPF, assim retornando o resultado desta query
    public function relatorioClientes(Request $request): View
    {

        $buscaCliente = $request->query('buscaCliente');
        $clientes = Cliente::when($buscaCliente, function($query, $buscaCliente){
            return $query->where('name', 'LIKE', "%{$buscaCliente}%")
                     ->orWhere('cpf', 'LIKE', "%{$buscaCliente}%");
            })->get();

        return view('clientes.relatorioClientes', [
            'clientes' => $clientes
        ]);
    }

    // Função para criar novo cliente e realizar o store pelo método ssave do Laravel no banco de dados
    public function storeClientes(Request $request): RedirectResponse
    { 
        if (! Auth::user()->hasRole('Administrador')) {
            return back()->with('error', 'Somente administrador pode criar clientes.');
        }

        // Validações para campos required e máximo de caracteres, além, para campos únicos como cpf, email e telefone
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:clientes',
            'cpf' => 'required|max:11|unique:clientes',
            'dataNascimento' => 'required',
            'telefone' => 'required|max:11|unique:clientes',
        ], [
            'name.required' => 'O campo nome é obrigatório',
            'email.unique' => 'Já existe um cadastro com este e-mail',
            'cpf.unique' => 'Já existe um cadastro com este cpf',
            'telefone.unique' => 'Este telefone já está cadastrado',
        ]);
 
        // Criação de novo objeto do tipo Cliente, com o Insert into dos itens da request do HTML para os itens do objeto no banco de dados
        $cliente = new Cliente;
 
        $cliente->name = $request->name;
        $cliente->email = $request->email;
        $cliente->cpf = $request->cpf;
        $cliente->dataNascimento = $request->dataNascimento;
        $cliente->telefone = $request->telefone;
 
        $cliente->save();
    
        return redirect('/clientes');
    }

    // Função para redirecionamento para a tela de edição de cadastro passando o ID do usuário a ser alterado
    public function editClientes(Request $request, Cliente $cliente): View
    {
         if (! Auth::user()->hasRole('Administrador')) {
                return back()->with('error', 'Somente administrador pode editar clientes.');
         }

         return view('clientes.editClientes', [
          'cliente' => $cliente
         ]);
    }

    // Função para atualizar cliente, diferente do POST ele utiliza PUT com o ID do usuário que será alterado
    // verificando os cadastros únicos vinculados ao objeto já existente
    public function updateClientes(Request $request, Cliente $cliente): RedirectResponse
    {
        if (! Auth::user()->hasRole('Administrador')) {
            return back()->with('error', 'Somente administrador pode editar clientes.');
        }

    $request->validate([
    'name' => 'required|max:255',
    'email' => 'required|email|unique:clientes,email,' . $cliente->id,
    'cpf' => 'required|max:11|unique:clientes,cpf,' . $cliente->id,
    'dataNascimento' => 'required',
    'telefone' => 'required|max:11|unique:clientes,telefone,' . $cliente->id,

    ], [
        'name.required' => 'O campo nome é obrigatório',
        'email.unique' => 'Já existe um cadastro com este e-mail',
        'cpf.unique' => 'Já existe um cadastro com este cpf',
        'telefone.unique' => 'Este telefone já está cadastrado',
    ]);
        
    $cliente->name = $request->name;
    $cliente->email = $request->email;
    $cliente->cpf = $request->cpf;
    $cliente->dataNascimento = $request->dataNascimento;
    $cliente->telefone = $request->telefone;

    $cliente->save();

       return redirect('/clientes');

    }

    // Função de exclusão de clientes passando o ID do cliente selecionado como parâmetro de procura e exclusão
     public function deleteClientes (Request $request, Cliente $cliente): RedirectResponse{
        if (! Auth::user()->hasRole('Administrador')) {
            return back()->with('error', 'Somente administrador pode excluir clientes.');
        }
        
        $cliente->delete();
        return redirect('/clientes');
    }

}
