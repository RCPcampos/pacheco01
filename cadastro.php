<?php

if (isset($_POST['submit'])) {
    //print_r('Nome: ' . $_POST['nome']);
    //print_r('<br>');
    //print_r('Email: ' . $_POST['email']);
    //print_r('<br>');
    //print_r('Telefone: ' . $_POST['telefone']);
    //print_r('<br>');
    //print_r('Sexo: ' . $_POST['genero']);
    //print_r('<br>');
    //print_r('Data de Nascimento: ' . $_POST['data_nascimento']);
    //print_r('<br>');
    //print_r('Cidade: ' . $_POST['cidade']);
    //print_r('<br>');
    //print_r('Estado: ' . $_POST['estado']);
    //print_r('<br>');
    //print_r('Endereço: ' . $_POST['endereco']);

    include_once('config.php');

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $telefone = $_POST['telefone'];
    $sexo = $_POST['genero'];
    $data_nasc = $_POST['data_nascimento'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $endereco = $_POST['endereco'];

    $result = mysqli_query($conexao, "INSERT INTO usuarios(nome,email,senha,telefone,sexo,data_nasc,cidade,estado,endereco) VALUES ('$nome','$email','$senha','$telefone','$sexo','$data_nasc','$cidade','$estado','$endereco')");

    header('Location: index.html');
}

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="css/cadastro.css">
    <style>
    .inputSubmit {
            background-color: rgb(72,61,139);
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
        }

        .inputSubmit:hover {
            background-color: rgb(73, 50, 201);
            cursor: pointer;
        }
</style>
</head>

<body>
   
    <div class="box">
        <form action="cadastro.php" method="POST">
            <h1>Cadastre-se</h1>

            <div class="inputBox">
                <label for="nome">Nome Completo</label>
                <input type="text" name="nome" id="nome" class="inputUser" placeholder="Digite seu nome" required>
            </div>

            <div class="inputBox">
                <label for="senha">Senha</label>
                <input type="password" name="senha" id="senha" class="inputUser" placeholder="Digite sua senha" required>
            </div>

            <div class="inputBox">
                <label for="telefone">Telefone</label>
                <input type="tel" name="telefone" id="telefone" class="inputUser" placeholder="Digite seu telefone" required>
            </div>

            <label>Sexo:</label>
            <input type="radio" id="feminino" name="genero" value="feminino" required>
            <label for="feminino">Feminino</label>
            <input type="radio" id="masculino" name="genero" value="masculino" required>
            <label for="masculino">Masculino</label>
            <input type="radio" id="outro" name="genero" value="outro" required>
            <label for="outro">Outro</label>

            <div class="inputBox" style="margin-top: 15px;">
                <label for="data_nascimento">Data de Nascimento</label>
                <input type="date" name="data_nascimento" id="data_nascimento" required>
            </div>

            <div class="inputBox">
                <label for="cidade">Cidade</label>
                <input type="text" name="cidade" id="cidade" class="inputUser" placeholder="Digite sua cidade" required>
            </div>

            <div class="inputBox">
                <label for="estado">Estado</label>
                <input type="text" name="estado" id="estado" class="inputUser" placeholder="Digite seu estado" required>
            </div>

            <div class="inputBox">
                <label for="endereco">Endereço</label>
                <input type="text" name="endereco" id="endereco" class="inputUser" placeholder="Digite seu endereço" required>
            </div>

            <input class="inputSubmit" type="submit" name="submit" value="Cadastrar">
        </form>
    </div>
</body>

</html>