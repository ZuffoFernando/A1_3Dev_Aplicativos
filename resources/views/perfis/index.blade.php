<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stabilized | Perfis</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h3 class="center-align">Perfis de Acesso</h3>
        <hr>

        @if (session('success'))
            <div class="card-panel green lighten-4 green-text text-darken-4">{{ session('success') }}</div>
        @endif

        <table class="responsive-table striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Perfil</th>
                    <th>Descrição</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($perfis as $perfil)
                    <tr>
                        <td>{{ $perfil->id }}</td>
                        <td>{{ $perfil->nome }}</td>
                        <td>{{ $perfil->descricao }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="row" style="margin-top: 40px;">
            <div class="col s12 l6 center-align">
                <a class="waves-effect waves-light btn-large blue darken-4" href="/perfis/create">
                    Cadastrar Perfil <i class="material-icons right">add</i>
                </a>
            </div>
            <div class="col s12 l6 center-align">
                <a class="waves-effect waves-light btn-large red accent-4" href="/">
                    Voltar ao Menu <i class="material-icons right">menu_open</i>
                </a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>

</html>
