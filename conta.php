<?php
session_start();
require 'conecta.php';


if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$tipo = $_SESSION['tipo'];
$id = $_SESSION['usuario_id'];

if ($tipo === 'funcionario') {
    $stmt = $conexao->prepare("SELECT id_funcionario AS id, nome, email, status_usuario FROM funcionario WHERE id_funcionario = ?");
} else {
    $stmt = $conexao->prepare("SELECT id_usuario AS id, nome, login AS email, status_usuario FROM usuario WHERE id_usuario = ?");
}
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    die("<div style='text-align:center;margin-top:50px;'>Usuário não encontrado!</div>");
}

$usuario = $resultado->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Conta</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="conta.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
            <h2>👤 Minha Conta</h2>
        </div>
        <div class="card-body">
            <h4 class="mb-3">Olá, <?= htmlspecialchars($usuario['nome']) ?>!</h4>
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th scope="row">Tipo de Conta</th>
                        <td><?= ucfirst($tipo) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Status</th>
                        <td><?= htmlspecialchars($usuario['status_usuario']) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">E-mail/Login</th>
                        <td><?= htmlspecialchars($usuario['email']) ?></td>
                    </tr>
                    <?php if (!empty($usuario['telefone'])): ?>
                    <tr>
                        <th scope="row">Telefone</th>
                        <td><?= htmlspecialchars($usuario['telefone']) ?></td>
                    </tr>
                    <?php endif; ?>

                    <?php if ($tipo === 'funcionario' && !empty($usuario['cargo'])): ?>
                    <tr>
                        <th scope="row">Cargo</th>
                        <td><?= htmlspecialchars($usuario['cargo']) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Data de Admissão</th>
                        <td><?= htmlspecialchars($usuario['data_admissao']) ?></td>
                    </tr>
                    <?php endif; ?>

                    <?php if ($tipo === 'cliente' && !empty($usuario['data_cadastro'])): ?>
                    <tr>
                        <th scope="row">Data de Cadastro</th>
                        <td><?= htmlspecialchars($usuario['data_cadastro']) ?></td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="text-center mt-4">
                <a href="index.php" class="btn btn-secondary">Voltar</a>
                <a href="logout.php" class="btn btn-danger">Sair</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
