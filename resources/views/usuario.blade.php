<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* BODY */
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #1884ca;
        }

        /* CONTAINER */
        .container {
            max-width: 350px;
            margin: 50px auto;
            
        }

        /* FORM */
        .form {
            background-color: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 20px;
        }

        /* TÍTULO */
        .form h2 {
            text-align: center;
            margin-bottom: 15px;
            color: #333;
        }

        /* INPUT */
        .form input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        /* FOCO */
        .form input:focus {
            border-color: #666;
            outline: none;
        }

        /* PLACEHOLDER */
        .form input::placeholder {
            color: #999;
        }

        /* BOTÃO */
        .form button {
            width: 100%;
            margin-top: 10px;
            padding: 10px;
            background-color: #333;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        /* HOVER */
        .form button:hover {
            background-color: #555;
        }
    </style>

</head>
<body> 

<!-- Container principal para centralizar o formulário -->
<div class="container">

    <!-- Formulário que envia os dados via POST para salvar usuário -->
    <form method="POST" action="/usuario/salvar" class="form">
        
        <!-- Token de segurança do Laravel (proteção contra CSRF) -->
        @csrf

        <!-- Título do formulário -->
        <h2>Cadastro</h2>

        <!-- Campo para digitar o nome -->
        <input type="text" name="nome" placeholder="Digite seu nome"><br><br>

        <!-- Campo para digitar o email -->
        <input type="text" name="email" placeholder="Digite seu email"><br><br>

        <!-- Campo de CEP (usado para buscar endereço automático) -->
        <input type="text" id="cep" name="cep" placeholder="Digite seu CEP"><br><br>

        <!-- Campo da rua (preenchido automaticamente) -->
        <input type="text" id="rua" name="rua" placeholder="Digite sua Rua"><br><br>

        <!-- Campo do bairro (preenchido automaticamente) -->
        <input type="text" id="bairro" name="bairro" placeholder="Digite seu Bairro"><br><br>

        <!-- Campo da cidade (preenchido automaticamente) -->
        <input type="text" id="cidade" name="cidade" placeholder="Digite sua Cidade"><br><br>

        <!-- Campo do estado (preenchido automaticamente) -->
        <input type="text" id="estado" name="estado" placeholder="Digite seu Estado"><br><br>

        <!-- Botão para enviar o formulário -->
        <button type="submit">Salvar</button>
    </form>
</div>

<script>
    // Quando o usuário sair do campo CEP (evento "blur")
    document.getElementById('cep').addEventListener('blur', function() {

        // Remove tudo que não for número do CEP
        let cep = this.value.replace(/\D/g, '');

        // Verifica se o CEP tem 8 dígitos (formato válido)
        if (cep.length == 8) {

            // Faz requisição para a API ViaCEP
            fetch(`https://viacep.com.br/ws/${cep}/json/`)

            // Converte a resposta para JSON
            .then(r => r.json())

            // Trabalha com os dados retornados
            .then(d => {

                // Se a API retornar erro, mostra alerta
                if (d.erro) {
                    alert('CEP inválido');
                    return;
                }

                // Preenche automaticamente os campos com os dados da API
                document.getElementById('rua').value    = d.logradouro;
                document.getElementById('bairro').value = d.bairro;
                document.getElementById('cidade').value = d.localidade;
                document.getElementById('estado').value = d.uf;
            })
        }
    });
</script>

</body>
</html>