<?php
session_start();
require 'conecta.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tipo = $_POST['tipo']; // 
    $login = trim($_POST['usuario']);
    $senha = trim($_POST['senha']);

    if ($tipo === 'funcionario') {

        $stmt = $conexao->prepare("SELECT id_funcionario AS id, nome, status_usuario, senha FROM funcionario WHERE email = ?");
    } else {

        $stmt = $conexao->prepare("SELECT id_usuario AS id, nome, status_usuario, senha FROM usuario WHERE login = ?");
    }

    $stmt->bind_param("s", $login);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();


        if (password_verify($senha, $usuario['senha']) || $senha === $usuario['senha']) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_status'] = $usuario['status_usuario'];
            $_SESSION['tipo'] = $tipo;

            header("Location: index.php");
            exit;
        } else {
            $erro = "Senha incorreta!";
        }
    } else {
        $erro = ucfirst($tipo) . " não encontrado!";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="login.css" />
    <style>
        .card-header h1 {
            color: black;
            font-weight: bold;
        }

        .container {
            background-color: #ffffff;
            border-radius: 8px;
        }

        form label {
            font-weight: 600;
            color: black;
        }

        form input[type="text"],
        form input[type="password"] {
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: border-color 0.3s ease;
            padding: 10px;
        }

        form input[type="text"]:focus,
        form input[type="password"]:focus {
            outline: none;
            border-color: #f86504ff;
        }

        form input[type="submit"] {
            background: linear-gradient(135deg, #f86504ff, rgba(201, 3, 3, 1));
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            padding: 10px;
        }

        form input[type="submit"]:hover {
            background: linear-gradient(135deg, #f86504ff, rgba(201, 3, 3, 1));
        }

        .msg-login {
            font-size: 0.9em;
            color: #333;
        }

        .msg-login a {
            color: #f86504ff;
            text-decoration: none;
            font-weight: bold;
        }

        .msg-login a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container" style="margin-top: 10%;">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header text-center">
                        <h1>🔐 Login do Sistema</h1>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($erro)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?= htmlspecialchars($erro) ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="post" novalidate>
                            <div class="form-group">
                                <label for="tipo">Entrar como:</label>
                                <select name="tipo" id="tipo" class="form-control" required>
                                    <option value="">Selecione...</option>
                                    <option value="cliente" <?= (isset($_POST['tipo']) && $_POST['tipo'] === 'cliente') ? 'selected' : '' ?>>Cliente</option>
                                    <option value="funcionario" <?= (isset($_POST['tipo']) && $_POST['tipo'] === 'funcionario') ? 'selected' : '' ?>>Funcionário</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="usuario">Usuário (login ou email)</label>
                                <input type="text" id="usuario" name="usuario" required class="form-control"
                                    value="<?= isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : '' ?>" />
                            </div>

                            <div class="form-group">
                                <label for="senha">Senha</label>
                                <input type="password" id="senha" name="senha" required class="form-control" />
                            </div>

                            <input type="submit" value="Entrar" class="btn btn-primary btn-block" />
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <a href="cadatendente.php" style="display: block; margin-bottom: 8px;">Cadastrar-se como Funcionário</a>
                        <a href="cadastro.php" style="display: block;">Cadastrar-se como Cliente</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>

</html>