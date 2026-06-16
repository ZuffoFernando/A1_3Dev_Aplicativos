<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stabilized | Cadastrar Perfil</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h3 class="center-align">Cadastro de Perfil</h3>
        <hr>

        <form method="POST" action="/perfis/store">
            @csrf
            <div class="row">
                <div class="input-field col s12 l6">
                    <i class="material-icons prefix">badge</i>
                    <input type="text" name="nome" id="nome" value="{{ old('nome') }}" required>
                    <label for="nome">Nome do Perfil</label>
                </div>
                <div class="input-field col s12 l6">
                    <i class="material-icons prefix">description</i>
                    <input type="text" name="descricao" id="descricao" value="{{ old('descricao') }}">
                    <label for="descricao">Descrição</label>
                </div>
            </div>

            <div class="row">
                <div class="col s12 l6 center-align">
                    <button type="submit" class="waves-effect waves-light btn-large blue darken-4">
                        Salvar <i class="material-icons right">save</i>
                    </button>
                </div>
                <div class="col s12 l6 center-align">
                    <a class="waves-effect waves-light btn-large grey" href="/perfis">
                        Cancelar <i class="material-icons right">cancel</i>
                    </a>
                </div>
            </div>
        </form>

        @if ($errors->any())
            <div class="card-panel red lighten-4 red-text text-darken-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>

</html>
