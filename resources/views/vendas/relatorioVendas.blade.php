<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stabilized | Relatório de Vendas</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="/style.css">
</head>

<body>

    <div class="container">

        <h3 class="center-align">Relatório de Vendas</h3>
        <hr>

        @if (session('error'))
            <div class="card-panel red lighten-4 red-text text-darken-4">{{ session('error') }}</div>
        @endif

        @if (session('success'))
            <div class="card-panel green lighten-4 green-text text-darken-4">{{ session('success') }}</div>
        @endif

<!-- ------------------------------------------------------------------------------------------ -->
<!-- HEADERS da tabela de relatório de Vendas. -->
        <table class="responsive-table striped">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Veículo (Placa)</th>
                    <th>Vendedor</th>
                    <th>Novo Dono</th>
                    <th>Valor da Venda</th>
                    <th>Pagamento</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- Body indicando um FOREACH para pegar todas as vendas cadastradas e formatar em base monetária R$ -->
<!-- E dados dos veículos e clientes por foreign key -->
<!-- Ícones para edição e delete de vendas *validar se é necessário* -->
            <tbody>
                @foreach ($vendas as $venda)
                <tr>
                    <td>{{$venda->id}}</td>
                    <td>
                        {{$venda->veiculo->marca}} {{$venda->veiculo->modelo}} 
                        ({{$venda->veiculo->placa}})
                    </td>
                    <td>{{ $venda->vendedor->name ?? 'Não definido' }}</td>
                    <td>{{ $venda->user->name ?? 'Não definido' }}</td>
                    <td>R$ {{ number_format($venda->valorVenda, 2, ',', '.') }}</td>
                    <td>{{$venda->formaPagamento}}</td>
                    <td>{{$venda->dataVenda}}</td>
                    <td>{{ ucfirst($venda->status) }}</td>

                    <td>
                        <div style="display: flex; gap: 10px;">
                            @if (auth()->user()->hasRole('Administrador') || auth()->id() === $venda->user_id)
                                <a href="/vendas/{{$venda->id}}" class="blue-text">
                                <i class="material-icons">edit</i>
                                </a>
                            @else
                                <i class="material-icons grey-text">lock</i>
                            @endif

                            @if (auth()->user()->hasRole('Administrador'))
                                <form action="/vendas/{{ $venda->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:none; border:none; cursor:pointer;" class="red-text">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            @endif
                        </div>

                        @if (auth()->user()->hasRole('Administrador'))
                            <form action="/vendas/{{ $venda->id }}/status" method="POST" style="margin-top: 10px;">
                                @csrf
                                @method('PUT')
                                <div class="input-field" style="margin: 0;">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="pendente" {{ $venda->status === 'pendente' ? 'selected' : '' }}>Pendente</option>
                                        <option value="aprovada" {{ $venda->status === 'aprovada' ? 'selected' : '' }}>Aprovada</option>
                                        <option value="cancelada" {{ $venda->status === 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                                    </select>
                                </div>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
<!-- ------------------------------------------------------------------------------------------ -->
<!-- Botões para voltar ao menu e criar nova venda a partir do relatório. -->
        <div class="row" style="margin-top: 40px;">
            <div class="input-field left-align col s12 l6 center-align">
                <a class="waves-effect waves-light btn-large blue darken-4" href="/vendas/create">
                    Cadastrar Venda <i class="material-icons right">add_shopping_cart</i>
                </a>
            </div>

            <div class="input-field center-align col s12 l6 ">
                <a class="waves-effect waves-light btn-large red accent-4" href="/">
                    Voltar Ao Menu <i class="material-icons right">menu_open</i>
                </a>
            </div>
        </div>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- Definição De Rodapé indicando o nome da Empresa. -->
        <div class="row">
            <div class="input-field center-align col s12">
                <hr>
                <p>Desenvolvido por Stabilized</p>
                <p>Todos os Direitos Reservados</p>
                <hr>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
        <script>
            $(document).ready(function() {
                $('select').formSelect();
            });
        </script>

    </div>
</body>
</html>