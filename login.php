<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Login</title>
    <link rel="stylesheet" href="css/login.css">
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
    
    
    <div class="tela-login">
        <h1>Faça seu login</h1>
        <form action="testeLogin.php" method="POST">
            <input type="text" name="email" placeholder="Coloque seu email">
            <br><br>
            <input type="password" name="senha" placeholder="Coloque sua senha">
            <br><br>
            <input class="inputSubmit" type="submit" name="Entrar" id="submit">
        </form>
    </div>
</body>

</html>