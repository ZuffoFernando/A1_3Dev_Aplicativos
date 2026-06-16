<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stabilized | Cadastrar uma Venda</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="/style.css">

</head>

<body>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- Método POST em vendas para criar uma nova vendo no FORM -->
<form method="POST" action="/vendas/store"> @csrf
    <div class="container">

        <h3 class="center-align">Cadastrar uma Venda</h3>
        <hr>

<!-- ------------------------------------------------------------------------------------------ -->
<!-- ROW para selecionar o veículo e mostrar comprador/vendedor automaticamente -->
        <div class="row">
            <div class="col s12 l6">
                <div class="row">
                    <div class="input-field col s12">
                        <i class="material-icons prefix">person</i>
                        <input type="text" value="{{ auth()->user()->name }}" disabled>
                        <label>Comprador:</label>
                    </div>
                </div>
                <div class="row">
                    <div class="input-field col s12">
                        <i class="material-icons prefix">person</i>
                        <select name="cliente_id" id="cliente_id">
                            <option value="" disabled selected>Selecione o Cliente</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}">{{ $cliente->name }}</option>
                            @endforeach
                        </select>
                        <label>Cliente:</label>
                    </div>
                </div>
                <div class="row">
                    <div class="input-field col s12">
                        <i class="material-icons prefix">person_pin</i>
                        <input type="text" id="seller_name" disabled>
                        <label>Vendedor:</label>
                        <input type="hidden" name="vendedor_id" id="vendedor_id">
                    </div>
                </div>
                <div class="row">
                    <div class="input-field col s12">
                        <i class="material-icons prefix">attach_money</i>
                        <input placeholder="Ex: 50000.00" type="number" step="0.01" name="valorVenda">
                        <label for="valorVenda">Valor da Venda (R$):</label>
                    </div>
                </div>
            </div>

            <div class="col s12 l6">
                <div class="row">
                    <div class="input-field col s12">
                        <i class="material-icons prefix">directions_car</i>
                        <select name="veiculo_id" id="veiculo_id">
                            <option value="" disabled selected>Selecione o Veículo</option>
                            @foreach($veiculos as $veiculo)
                                <option value="{{ $veiculo->id }}"
                                    data-seller-id="{{ $veiculo->user_id }}"
                                    data-seller-name="{{ $veiculo->user->name ?? 'Sem dono' }}"
                                    @if(isset($selectedVeiculo) && $selectedVeiculo == $veiculo->id) selected @endif>
                                    {{ $veiculo->marca }} {{ $veiculo->modelo }} - {{ $veiculo->placa }}
                                </option>
                            @endforeach
                        </select>
                        <label>Veículo:</label>
                    </div>
                </div>
                <div class="row">
                    <div class="input-field col s12">
                        <i class="material-icons prefix">credit_card</i>
                        <input placeholder="Ex: À vista, Financiado" type="text" name="formaPagamento">
                        <label for="formaPagamento">Forma de Pagamento:</label>
                    </div>
                </div>
                <div class="row">
                    <div class="input-field col s12">
                        <i class="material-icons prefix">date_range</i>
                        <input type="date" name="dataVenda">
                        <label for="dataVenda">Data da Venda:</label>
                    </div>
                </div>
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
                    href="/">Cancelar Cadastro <i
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
            $(document).ready(function(){
                $('select').formSelect();

                function updateSeller() {
                    var selected = $('#veiculo_id').find(':selected');
                    var sellerName = selected.data('seller-name') || 'Sem dono';
                    var sellerId = selected.data('seller-id') || '';

                    $('#seller_name').val(sellerName);
                    $('#vendedor_id').val(sellerId);
                    M.updateTextFields();
                }

                $('#veiculo_id').on('change', function() {
                    updateSeller();
                });

                updateSeller();
            });
        </script>

</body>

</html>