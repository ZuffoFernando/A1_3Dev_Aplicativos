<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stabilized | Editar uma Venda</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="/style.css">
</head>

<body>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- FORM com método POST e submétodo PUT para atualizar uma venda *verificar se é plausível em questões de regra de negócio*. -->
<!-- Para Veículo e Cliente, realizado um foreach para buscar os cadastrados no banco de dados -->
    <form method="POST" action="/vendas/{{ $venda->id }}"> 
        @csrf
        @method('PUT') <div class="container">
            <h3 class="center-align">Editar uma Venda</h3>
            <hr>

            <div class="row">
                <div class="input-field col s12 l6">
                    <i class="material-icons prefix">person</i>
                    <select name="cliente_id" id="cliente_id">
                        <option value="" disabled>Selecione o Cliente</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" {{ $venda->cliente_id == $cliente->id ? 'selected' : '' }}>
                                {{ $cliente->name }}
                            </option>
                        @endforeach
                    </select>
                    <label>Cliente:</label>
                </div>

                <div class="input-field col s12 l6">
                    <i class="material-icons prefix">directions_car</i>
                    <select name="veiculo_id" id="veiculo_id">
                        <option value="" disabled>Selecione o Veículo</option>
                        @foreach($veiculos as $veiculo)
                            <option value="{{ $veiculo->id }}" {{ $venda->veiculo_id == $veiculo->id ? 'selected' : '' }}>
                                {{ $veiculo->marca }} {{ $veiculo->modelo }} - {{ $veiculo->placa }}
                            </option>
                        @endforeach
                    </select>
                    <label>Veículo:</label>
                </div>
            </div>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- ROW para pré-preenchidos de Valor de Venda e forma de pagamento. -->
            <div class="row">
                <div class="input-field col s12 l6">
                    <i class="material-icons prefix">attach_money</i>
                    <input type="number" step="0.01" name="valorVenda" value="{{ $venda->valorVenda }}">
                    <label for="valorVenda">Valor da Venda (R$):</label>
                </div>
                
                <div class="input-field col s12 l6">
                    <i class="material-icons prefix">credit_card</i>
                    <input type="text" name="formaPagamento" value="{{ $venda->formaPagamento }}">
                    <label for="formaPagamento">Forma de Pagamento:</label>
                </div>
            </div>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- ROW para pré-preenchidos de data da venda. -->
            <div class="row">
                <div class="input-field col s12 l6">
                    <i class="material-icons prefix">date_range</i>
                    <input type="date" name="dataVenda" value="{{ $venda->dataVenda }}">
                    <label for="dataVenda">Data da Venda:</label>
                </div>
            </div>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- ROW para botões de salvar e cancelar alteração de cadastro de vendas -->
            <div class="row">
                <div class="input-field left-align col s12 l6 center-align">
                   <button class="waves-effect waves-light btn-large blue darken-4" type="submit">
                       Salvar Alterações <i class="material-icons right">save</i>
                   </button>
                </div>

                <div class="input-field right-align col s12 l6 center-align">
                    <a class="waves-effect waves-light btn-large grey" href="/vendas">
                        Cancelar <i class="material-icons right">cancel</i>
                    </a>
                </div>
            </div>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- Tratamento de erros do Laravel, com objeto errors -->
            @if ($errors->any())
                <div class="card-panel red lighten-4 red-text text-darken-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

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
        </div>
    </form>

    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script>
        $(document).ready(function(){
            $('select').formSelect();
        });
    </script>
</body>
</html>