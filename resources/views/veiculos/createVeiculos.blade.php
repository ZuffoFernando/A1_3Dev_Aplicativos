<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stabilized | Cadastro De Veículos</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

</head>

<body>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- Form com método POST para cadastrar novo veículo -->
<form method="POST" action="/veiculos/store">
    @csrf
    <div class="container">

        <h3 class="center-align">Cadastro de Veículos</h3>
        <hr>


<!-- ------------------------------------------------------------------------------------------ -->
<!-- ROW para informar a marca e o modelo do veículo -->
        <div class="row">

            <div class="input-field col s12 l6">
                <i class="material-icons prefix">car_crash</i>
                <input placeholder="Marca do Veículo:" type="text" name="marca">
                <label for="marca">Marca do Veículo:</label>
            </div>

            <div class="input-field col s12 l6">
                <i class="material-icons prefix">car_rental</i>
                <input placeholder="Modelo do Veículo:" type="text" name="modelo">
                <label for="modelo">Modelo do Veículo:</label>
            </div>


        </div>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- ROW para cadastro de placa e ano do veículo -->
        <div class="row">

            <div class="input-field col s12 l6">
                <i class="material-icons prefix">garage</i>
                <input placeholder="Placa do Veículo:" type="text" name="placa">
                <label for="placa">Placa do Veículo:</label>
            </div>

            <div class="input-field col s12 l6">
                <i class="material-icons prefix">calendar_today</i>
                <input placeholder="Ano:" type="number" name="ano">
                <label for="ano">Ano:</label>
            </div>

        </div>


<!-- ------------------------------------------------------------------------------------------ -->
<!-- ROW para cadastrar o preço do veículo -->
        <div class="row">

            <div class="input-field col s12 l6">
                <i class="material-icons prefix">credit_card</i>
                <input placeholder="Preço do Veículo" type="tel" name="preco">
                <label for="preco">Preço do Veículo:</label>
            </div>

        </div>

        <!-- ------------------------------------------------------------------------------------------ -->
        <!-- Define os Botões de Envio de Cadastro e de Cancelar o Cadastro  -->
        <!-- Quando clicar no Botão Cadastrar, puxa uma função que envia o cadastro para a API -->
        <!-- Quando clicar no Botão de Cancelar o Cadastro, direciona para a Tela de Relatórios -->
        <div class="row">
            <div class="input-field left-align col s12 l6 center-align">
               <button type="submit" class="waves-effect waves-light btn-large blue darken-4">Enviar
                    <i
                        class="material-icons right">send
                    </i> 
               </button>
            </div>

</form>

            <div class="input-field right-align col s12 l6 center-align">
                <a class="waves-effect waves-light btn-large red accent-4"
                    href="/veiculos">Cancelar Cadastro <i
                        class="material-icons right">delete</i> </a>
            </div>
        </div>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- Tratamento de erros do Laravel, com objeto errors -->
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