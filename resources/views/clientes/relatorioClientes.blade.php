<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stabilized | Relatório de Clientes</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="css_relatorio_Professores.css">
    <link rel="stylesheet" href="/style.css">

</head>

<body>

    <div class="container">

        <h3 class="center-align">Relatório de Clientes</h3>
        <hr>

        @if (session('error'))
            <div class="card-panel red lighten-4 red-text text-darken-4">{{ session('error') }}</div>
        @endif

<!-- ------------------------------------------------------------------------------------------ -->
<!-- FORM com método GET dos clientes, cria um campo input e uma request para o Banco enviando o nome ou CPF da pessoa -->
    <div class="row">
    <form method="GET" action="/clientes">
        <div class="input-field col s12 l8">
            <i class="material-icons prefix">search</i>
            <input type="text" name="buscaCliente" id="buscaCliente" value="{{ request('buscaCliente') }}">
            <label for="buscaCliente">Digite o nome ou CPF do cliente</label>
        </div>
        <div class="input-field col s12 l4">
            <button type="submit" class="waves-effect waves-light btn blue darken-4">
                Filtrar <i class="material-icons right">filter_list</i>
            </button>
            <a href="/clientes" class="waves-effect waves-light btn grey">Limpar</a>
        </div>
    </form>
</div>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- HEADERS da tabela de relatório de clientes -->
        <table class="responsive-table">
            <thead>
                <th>Id</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>CPF</th>
                <th>Data de Nascimento</th>
                <th>Telefone</th>
                <th>Ações</th>
            </thead>

<tbody>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- FOREACH para buscar todos os objetos cadastrados no banco (SELECT) -->
<!-- Dentro do FORM um ícone apontando para a tela de edição passando o objeto como parâmetro -->
<!-- dentro do FORM um subFORM para deletar o objeto, este tem o method DELETE e passa o ID do objeto -->
    @foreach ($clientes as $cliente)
    <tr>
        <td>{{$cliente->id}}</td>
        <td>{{$cliente->name}}</td> 
        <td>{{$cliente->email}}</td>
        <td>{{$cliente->cpf}}</td>
        <td>{{$cliente->dataNascimento}}</td>
        <td>{{$cliente->telefone}}</td>
            <td><a href="/clientes/{{$cliente->id}}" class="blue-text">
                    <i class="material-icons">edit</i>
                </a>
            </td>
        <td>
            @if (auth()->user()->hasRole('Administrador'))
                <form action="/clientes/{{$cliente->id}}" method="POST">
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
                    href="/clientes/create">Cadastrar Cliente <i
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