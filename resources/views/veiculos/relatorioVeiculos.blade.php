<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stabilized | Relatório de Veículos</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="css_relatorio_Professores.css">
    <link rel="stylesheet" href="/style.css">

</head>

<body>

    <div class="container">

        <h3 class="center-align">Relatório de Veículos</h3>
        <hr>

        @if (session('error'))
            <div class="card-panel red lighten-4 red-text text-darken-4">{{ session('error') }}</div>
        @endif

<!-- ------------------------------------------------------------------------------------------ -->
<!-- HEADERS de tabela de Veículos -->

        <table class="responsive-table">
            <thead>
                <th>Id</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Placa</th>
                <th>Ano</th>
                <th>Preco</th>
                <th>Ações</th>
            </thead>

<tbody>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- FOREACH para cada veículo cadastrado no banco de dados -->
<!-- Formatação campo preço para trocar ponto por vírgula em formato de número -->
<!-- Incluído campo edit e delete com método e parâmetro de request -->
    @foreach ($veiculos as $veiculo)
    <tr>
        <td>{{$veiculo->id}}</td>
        <td>{{$veiculo->marca}}</td> 
        <td>{{$veiculo->modelo}}</td>
        <td>{{$veiculo->placa}}</td>
        <td>{{$veiculo->ano}}</td>
        <td>R${{number_format($veiculo->preco, 2, ',', '.')}}</td>
        <td>
            @if (auth()->user()->hasRole('Administrador') || auth()->id() === $veiculo->user_id)
                <a href="/veiculos/{{$veiculo->id}}" class="blue-text">
                    <i class="material-icons">edit</i>
                </a>
            @else
                <i class="material-icons grey-text">lock</i>
            @endif
        </td>
        <td>
            @if (auth()->user()->hasRole('Administrador'))
                <form action="/veiculos/{{$veiculo->id}}" method="POST">
                @csrf
                @method('delete')
                <button type="submit" style="background:none; border:none; cursor:pointer;" class="red-text">
                    <i class="material-icons">delete</i>
                </button>
                </form>
            @else
                <i class="material-icons grey-text">lock</i>
            @endif
        </td>
    </tr>
    @endforeach
</tbody>
        </table>

        <!-- ------------------------------------------------------------------------------------------ -->
        <!-- Define os Botões de Cadastrar e de Voltar ao Menu  -->
        <!-- Quando clicar no Botão Cadastrar, direciona para a Tela de Cadastro -->
        <!-- Quando clicar no Botão deVoltar ao Menu, direciona para a Tela Index -->
        <div class="row">

            <div class="input-field left-align col s12 l6 center-align">
                <a class="waves-effect waves-light btn-large blue darken-4"
                    href="/veiculos/create">Cadastrar Veículo <i
                        class="material-icons right">add</i> </a>
            </div>

            <div class="input-field center-align col s12 l6 ">
                <a class="waves-effect waves-light btn-large red accent-4"
                    href="/">Voltar Ao Menu <i class="material-icons right">menu_open</i>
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

        <!-- ------------------------------------------------------------------------------------------ -->
        <!-- Define os Sources de onde o Cadastro puxará as informações JS necessárias. -->
        <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

    </div>
</body>

</html>