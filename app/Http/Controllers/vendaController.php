<?php

namespace App\Http\Controllers;

// Import dos Models para FOREIGN KEYS
use App\Models\Venda;
use App\Models\Cliente;
use App\Models\Veiculo;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

// Criação do controller para vendas
class vendaController extends Controller
{
   
    // Função de índice
    public function index(): View
    {
            return view('index', [
            'vendas' => Venda::with(['cliente', 'veiculo'])->get()
        ]);
    }

    // Função de retorno para o index, passando objeto vendas, dos created_at mais recente, buscando 10 registros do banco de dados para
    // exibição no dashboard no menu do sistema
    public function dashboard() {
        // Últimas vendas (10)
        $vendas = Venda::with(['cliente', 'veiculo', 'user'])->latest()->take(10)->get();

        // Veículos disponíveis: aqueles que ainda não estão em uma venda
        $vendidosIds = Venda::pluck('veiculo_id')->toArray();
        $veiculosDisponiveis = Veiculo::whereNotIn('id', $vendidosIds)->get();

        // Vendedores: usuários com perfil Vendedor
        $vendedores = User::with('perfil')
            ->whereHas('perfil', function ($query) {
                $query->where('nome', 'Vendedor');
            })
            ->get();

        return view('index', compact('vendas', 'veiculosDisponiveis', 'vendedores'));
    }

    // Função para direcionamento para página de cadastro de nova venda, passando cliente e veículo como segundo parâmetro
    // assim, para vínculo com os dropdowns de select no cadastro
    public function createVendas(Request $request): View
    {
        $selectedVeiculo = $request->query('selectedVeiculo', $request->query('veiculo_id'));
        $veiculos = Veiculo::with('user')->get();
        $clientes = Cliente::all();

        return view('vendas.createVendas', compact('veiculos', 'clientes', 'selectedVeiculo'));
    }

    // Função de redirecionamento para página de relatório de vendas passando método GET de vendas vinculado com veículos e clientes
    // para exibição dos cadastros criados por foreign keys
    public function relatorioVendas(): View
    {
        $query = Venda::with(['cliente', 'veiculo', 'user', 'vendedor']);

        if (Auth::user()->hasRole('Vendedor')) {
            $query->where('user_id', Auth::id());
        }

        return view('vendas.relatorioVendas', [
            'vendas' => $query->get()
        ]);
    }

    // Função de cadastro de nova venda por método save()
    public function storeVendas(Request $request): RedirectResponse
    { 
        // Validação de campos existentes para veículos e clientes, além de campos obrigatórios
        $request->validate([
            'veiculo_id'      => 'required|unique:vendas,veiculo_id|exists:veiculos,id',
            'valorVenda'     => 'required|numeric',
            'formaPagamento' => 'required|max:255',
            'dataVenda'      => 'required|date',
            'vendedor_id'    => 'nullable|exists:users,id',
        ], [
            'veiculo_id.required'      => 'Selecione um veículo!',
            'veiculo_id.unique'        => 'Este veículo já foi vendido!',
            'valorVenda.required'     => 'Informe o valor final da venda!',
            'formaPagamento.required' => 'Informe a forma de pagamento!',
            'dataVenda.required'      => 'Informe a data da venda!',
            'vendedor_id.exists'      => 'Vendedor inválido.',
        ]);
 
        $veiculo = Veiculo::findOrFail($request->veiculo_id);

        $venda = new Venda;
        // Tenta mapear o usuário autenticado para um registro em clientes (pelo email).
        // Se existir, usa o id; caso contrário, deixa cliente_id nulo (campo agora é nullable).
        $clienteModel = Cliente::where('email', Auth::user()->email)->first();
        $venda->cliente_id = $clienteModel ? $clienteModel->id : null;
        $venda->veiculo_id = $request->veiculo_id;
        $venda->user_id = Auth::id();
        $venda->vendedor_id = $request->vendedor_id ?? $veiculo->user_id;
        $venda->valorVenda = $request->valorVenda;
        $venda->formaPagamento = $request->formaPagamento;
        $venda->dataVenda = $request->dataVenda;
        $venda->status = 'pendente';
        $venda->save();
 
        // Transferência de propriedade do veículo para o comprador
        $veiculo->user_id = Auth::id();
        $veiculo->save();
 
        return redirect('/vendas');
    }

    // Função para acesso na pagina de editar vendas, passando o id por parâmetro junto a objetos de clientes, veículos e venda atual
    public function editVendas(Request $request, Venda $venda): View
    {
        if (Auth::user()->hasRole('Vendedor') && $venda->user_id !== Auth::id()) {
            abort(403, 'Você não pode editar vendas de outro usuário.');
        }

        $veiculos = Veiculo::all();
        $clientes = Cliente::all();

       return view('vendas.editVendas', compact('venda', 'veiculos', 'clientes'));
    }

    // Função para atualizar as informações de uma venda, recebendo por parâmetro o ID de uma Venda
    public function updateVendas(Request $request, Venda $venda): RedirectResponse
    {
        if (Auth::user()->hasRole('Vendedor') && $venda->user_id !== Auth::id()) {
            return back()->with('error', 'Você só pode editar suas próprias vendas.');
        }

        // Validação de campos para update, em campos obrigatórios e vínculo por IDs
        $request->validate([
            'cliente_id'     => 'required|exists:clientes,id',
            'veiculo_id'     => 'required|exists:veiculos,id|unique:vendas,veiculo_id,' . $venda->id,
            'valorVenda'     => 'required|numeric',
            'formaPagamento' => 'required|max:255',
            'dataVenda'      => 'required|date',
        ]);
        
        $venda->cliente_id = $request->cliente_id;
        $venda->veiculo_id = $request->veiculo_id;
        $venda->valorVenda = $request->valorVenda;
        $venda->formaPagamento = $request->formaPagamento;
        $venda->dataVenda = $request->dataVenda;

        $venda->save();

       return redirect('/vendas');

    }

    // Função para excluir uma venda
    // Como o model está com on delete cascade, ele exclui independente dos vínculos de foreign key
     public function deleteVendas (Request $request, Venda $venda): RedirectResponse{
        if (! Auth::user()->hasRole('Administrador')) {
            return back()->with('error', 'Somente administrador pode excluir vendas.');
        }
        
        $venda->delete();
        return redirect('/vendas');
    }

    public function updateStatusVendas(Request $request, Venda $venda): RedirectResponse
    {
        if (! Auth::user()->hasRole('Administrador')) {
            return back()->with('error', 'Somente administrador pode alterar status da venda.');
        }

        $request->validate([
            'status' => 'required|in:pendente,aprovada,cancelada',
        ]);

        $venda->status = $request->status;
        $venda->save();

        return back()->with('success', 'Status da venda atualizado com sucesso.');
    }

}
