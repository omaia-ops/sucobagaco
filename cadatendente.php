<?php
require 'conecta.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);
    $telefone = trim($_POST['telefone']);
    $cpf = trim($_POST['cpf']);
    $idade = trim($_POST['idade']);
    $status = "Funcionario";

    
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

  
    $stmt = $conexao->prepare("INSERT INTO funcionario (nome, email, senha, telefone, cpf, idade, status_usuario) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)");

    
    if ($stmt === false) {
        die("Erro no prepare: " . $conexao->error);
    }


    $stmt->bind_param("sssssis", $nome, $email, $senhaHash, $telefone, $cpf, $idade, $status);

  
    if ($stmt->execute()) {
        header("Location: loginfuncionario.php?sucesso=1");
        exit;
    } else {
        $erro = "❌ Erro ao cadastrar: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cadastro de Atendentes</title>
    <link rel="stylesheet" href="cadastro.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f4f6f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        form h1 {
            text-align: center;
            margin-bottom: 30px;
            color: black;
        }

        form {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        form label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
            color: black;
        }

        form input[type="text"],
        form input[type="email"],
        form input[type="number"],
        form input[type="password"],
        form input[type="tel"],
        form input[type="date"],
        form input[type="url"],
        form select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        form input:focus,
        form select:focus {
            outline: none;
            border-color: #1a237e;
        }

        form select {
            background-color: #fff;
            appearance: none;
        }

        form input[type="submit"] {
            background: linear-gradient(135deg, #f86504ff, rgba(201, 3, 3, 1));
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form input[type="submit"]:hover {
            background: linear-gradient(135deg, #f86504ff, rgba(201, 3, 3, 1));
        }

        form center {
            margin-top: 10px;
        }

        .msg-login {
            font-size: 0.9em;
            color: #333;
        }

        .msg-login a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        .msg-login a:hover {
            text-decoration: underline;
        }

        .erro-msg {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-weight: 600;
        }
    </style>
</head>

<body>

<form method="POST" action="atendente.php" novalidate>
    <h1>✨ Cadastro de Atendentes</h1>

    <?php if (!empty($erro)): ?>
        <div class="erro-msg"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <label for="nome">Nome:</label>
    <input type="text" id="nome" name="nome" required value="<?= isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : '' ?>">

    <label for="email">E-mail:</label>
    <input type="email" id="email" name="email" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">

    <label for="senha">Senha:</label>
    <input type="password" id="senha" name="senha" required>

    <label for="telefone">Telefone:</label>
    <input type="text" id="telefone" name="telefone" required value="<?= isset($_POST['telefone']) ? htmlspecialchars($_POST['telefone']) : '' ?>">

    <label for="cpf">CPF:</label>
    <input type="text" id="cpf" name="cpf" required value="<?= isset($_POST['cpf']) ? htmlspecialchars($_POST['cpf']) : '' ?>">

    <label for="idade">Idade:</label>
    <input type="number" id="idade" name="idade" required min="0" value="<?= isset($_POST['idade']) ? htmlspecialchars($_POST['idade']) : '' ?>">

    <input type="hidden" name="status_usuario" value="Funcionario">

    <div class="form-actions" style="display:flex; flex-direction: column; align-items: center; gap: 15px;">
        <input type="submit" value="Registrar" name="Registrar" class="btn-registrar" style="width: 100%; max-width: 200px;">
        <span class="msg-login">Já tem uma conta? <a href="login.php">Faça login</a></span>
    </div>
</form>

</body>

</html>

<script>
 function login(){
   window.location = "login.php";
 }
  </script>