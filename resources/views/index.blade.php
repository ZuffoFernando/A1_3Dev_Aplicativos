<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stabilized | Dashboard</title>
</head>

<body>
    <div class="container">
        <div class="row" style="margin-top: 20px; margin-bottom: 0;">
            <div class="col s12 l8">
                <p>
                    Usuário logado: <strong>{{ auth()->user()->name }}</strong>
                    ({{ auth()->user()->perfil->nome ?? 'Sem perfil' }})
                </p>
            </div>
            <div class="col s12 l4 right-align">
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="waves-effect waves-light btn red darken-2">
                        Sair <i class="material-icons right">logout</i>
                    </button>
                </form>
            </div>
        </div>

        @if (session('error'))
            <div class="card-panel red lighten-4 red-text text-darken-4">{{ session('error') }}</div>
        @endif

        @if (session('success'))
            <div class="card-panel green lighten-4 green-text text-darken-4">{{ session('success') }}</div>
        @endif

        <h3 class="center-align">Página Inicial | Dashboard</h3>

        <hr>

        @if (auth()->user()->hasRole('Administrador'))
            <h4 class="center-align">Qual operação deseja realizar?</h4>

            <div class="row">
                <div class="col s12 l6">
                    <h4 class="center-align">Cadastros</h4>
                    <hr>
                </div>

                <div class="col s12 l6">
                    <h4 class="center-align">Consultas</h4>
                    <hr>
                </div>

            </div>
            <div class="row">
                <div class="col s12 l6 center-align">
                    <a class="botoes waves-effect waves-light btn-large center-align blue darken-4"
                        href="/clientes/create"><i
                            class="material-icons right">account_circle</i>Clientes</a>
                </div>

                <div class="col s12 l6 center-align">
                    <a class="botoes waves-effect waves-light btn-large center-align blue darken-4"
                        href="/clientes"><i
                            class="material-icons right">account_circle</i>Clientes</a>
                </div>

            </div>

            <div class="row">

                <div class="col s12 l6 center-align">
                    <a class="botoes waves-effect waves-light btn-large center-align green darken-2"
                        href="/veiculos/create"><i
                            class="material-icons right">directions_car</i>Veículos</a>
                </div>

                <div class="col s12 l6 center-align">
                    <a class="botoes waves-effect waves-light btn-large center-align green darken-2"
                        href="/veiculos"><i
                            class="material-icons right">directions_car</i>Veículos</a>
                </div>

            </div>

            <div class="row">

                <div class="col s12 l6 center-align">
                    <a class="botoes waves-effect waves-light btn-large center-align light-blue darken-2"
                        href="/vendas/create"><i
                            class="material-icons right">sell</i>Vendas</a>
                </div>

                <div class="col s12 l6 center-align">
                    <a class="botoes waves-effect waves-light btn-large center-align light-blue darken-2"
                        href="/vendas"><i
                            class="material-icons right">sell</i>Vendas</a>
                </div>

            </div>

            <div class="row">
                <div class="col s12 l6 center-align">
                    <a class="botoes waves-effect waves-light btn-large center-align deep-orange darken-3"
                        href="/users"><i class="material-icons right">manage_accounts</i>Usuários</a>
                </div>
                <div class="col s12 l6 center-align">
                    <a class="botoes waves-effect waves-light btn-large center-align teal darken-2"
                        href="/perfis"><i class="material-icons right">badge</i>Perfis</a>
                </div>
            </div>

            <h3 class="center-align">Últimas Vendas</h3>
            <hr>

            <table class="responsive-table striped">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Cliente</th>
                        <th>Veículo (Placa)</th>
                        <th>Valor da Venda</th>
                        <th>Pagamento</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th>Responsável</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($vendas as $venda)
                    <tr>
                        <td>{{ $venda->id }}</td>
                        <td>{{ $venda->cliente->name ?? 'Cliente removido' }}</td>
                        <td>
                            {{$venda->veiculo->marca}} {{ $venda->veiculo->modelo }} 
                            ({{$venda->veiculo->placa}})
                        </td>
                        <td>R$ {{ number_format($venda->valorVenda, 2, ',', '.') }}</td>
                        <td>{{$venda->formaPagamento}}</td>
                        <td>{{$venda->dataVenda}}</td>
                        <td>{{ ucfirst($venda->status) }}</td>
                        <td>{{ $venda->user->name ?? 'Não definido' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="row">
                <div class="col s12 l4">
                    <h5 class="center-align">Veículos Disponíveis</h5>
                    <hr>
                    <div class="center-align" style="margin-bottom:10px;">
                        <a class="waves-effect waves-light btn green darken-2" href="/veiculos/create">
                            Anunciar Veículo <i class="material-icons right">directions_car</i>
                        </a>
                    </div>
                    @if(isset($veiculosDisponiveis) && $veiculosDisponiveis->count())
                        @foreach($veiculosDisponiveis as $veiculo)
                            <div class="card">
                                <div class="card-content">
                                    <span class="card-title">{{ $veiculo->marca }} {{ $veiculo->modelo }} ({{ $veiculo->ano }})</span>
                                    <p>Placa: {{ $veiculo->placa }}</p>
                                    <p>Preço: R$ {{ number_format($veiculo->preco, 2, ',', '.') }}</p>
                                </div>
                                <div class="card-action">
                                    <a href="/veiculos">Ver mais</a>
                                    <a class="waves-effect waves-light btn-small green darken-2 white-text" href="/vendas/create?veiculo_id={{ $veiculo->id }}">
                                        Comprar
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="center-align">Nenhum veículo disponível no momento.</p>
                    @endif
                </div>

                <div class="col s12 l4">
                    <h5 class="center-align">Vendedores</h5>
                    <hr>
                    <ul class="collection">
                        @foreach($vendedores as $vendedor)
                            <li class="collection-item avatar">
                                <i class="material-icons circle blue">person</i>
                                <span class="title">{{ $vendedor->name }}</span>
                                <p>{{ $vendedor->email }}<br>
                                   Perfil: {{ $vendedor->perfil->nome ?? 'Vendedor' }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col s12 l4">
                    <h5 class="center-align">Últimas Vendas</h5>
                    <hr>
                    <table class="responsive-table striped">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Veículo</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vendas as $venda)
                            <tr>
                                <td>{{ $venda->id }}</td>
                                <td>{{ $venda->veiculo->marca ?? '' }} {{ $venda->veiculo->modelo ?? '' }} ({{ $venda->veiculo->placa ?? '' }})</td>
                                <td>R$ {{ number_format($venda->valorVenda, 2, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="input-field center-align col s12 l12">
            <hr>
            <p>Desenvolvido por Stabilized</p>
            <p>Todos os Direitos Reservados</p>
            <hr>
        </div>
    </div>

    @if ($errors->any())
        <div class="container">
            <div class="card-panel red lighten-4 red-text text-darken-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>