<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stabilized | Edição de Cliente</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="/style.css">

</head>

<body>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- Formulário com método POST para criar novo cliente, porém, com submétodo PUT e route para método editar cliente  -->
<form method="POST" action="/clientes/{{$cliente->id}}">
    @csrf
    @method('PUT')
    <div class="container">

        <h3 class="center-align">Editar Cliente</h3>
        <hr>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- Campos pré-preenchidos do Nome e Data de Nascimento  -->

        <div class="row">

            <div class="input-field col s12 l6">
                <i class="material-icons prefix">person</i>
                <input placeholder="Nome Completo do Cliente:" type="text" name="name" value="{{$cliente->name}}">
                <label for="nome">Nome Completo do Cliente:</label>
            </div>

            <div class="input-field col s12 l6">
                <i class="material-icons prefix">cake</i>
                <input placeholder="Data de Nascimento:" type="date" name="dataNascimento" value="{{$cliente->dataNascimento}}">
                <label for="dataNascimento">Data De Nascimento:</label>
            </div>


        </div>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- Campos pré-preenchidos do CPF  -->
        <div class="row">

            <div class="input-field col s12 l6">
                <i class="material-icons prefix">badge</i>
                <input placeholder="CPF:" type="text" name="cpf" value="{{$cliente->cpf}}">
                <label for="cpf">CPF:</label>
            </div>


        </div>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- Campos pré-preenchidos do Email e Telefone  -->
        <div class="row">

            <div class="input-field col s12 l6">
                <i class="material-icons prefix">local_post_office</i>
                <input placeholder="E-mail:" type="email" name="email" value="{{$cliente->email}}">
                <label for="email">E-mail:</label>
            </div>

            <div class="input-field col s12 l6">
                <i class="material-icons prefix">phone</i>
                <input placeholder="Telefone:" type="tel" name="telefone" value="{{$cliente->telefone}}">
                <label for="telefone">Telefone:</label>
            </div>

        </div>

        <!-- ------------------------------------------------------------------------------------------ -->
        <!-- Define os Botões de Envio de Cadastro e de Cancelar o Cadastro  -->
        <!-- Quando clicar no Botão Cadastrar, puxa uma função que envia o cadastro para a API -->
        <!-- Quando clicar no Botão de Cancelar o Cadastro, direciona para a Tela de Relatórios -->
        <div class="row">
            <div class="input-field left-align col s12 l6 center-align">
               <button type="submit">Enviar</button>
            </div>

</form>

            <div class="input-field right-align col s12 l6 center-align">
                <a class="waves-effect waves-light btn-large red accent-4"
                    href="/clientes">Cancelar Cadastro <i
                        class="material-icons right">delete</i> </a>
            </div>
        </div>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- Catch de erros do Laravel, detectando um objeto de erro  -->
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


        <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

        <!-- ------------------------------------------------------------------------------------------ -->
        <!-- Definição De Rodapé indicando o nome da Empresa. -->
        <div class="row">
            <div class="input-field center-align col s12 l12">
                <hr>
                <p>Desenvolvido por Stabilized</p>
                <p>Todos os Direitos Reservados</p>
                <hr>
            </div>
        </div>

    </div>
</body>

</html>