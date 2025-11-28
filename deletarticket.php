<?php

$host = "localhost";
$user  = "root";
$pass  = "";
$db    = "zynk";

$conexao = new mysqli($host, $user, $pass, $db);

if ($conexao->connect_error) {
    die("Erro de conexão: " . $conexao->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conexao->prepare("DELETE FROM tickets WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: atendimentos.php?msg=Ticket+excluido+com+sucesso");
        exit;
    } else {
        echo "<p style='color:red;'>Erro ao excluir o ticket. Tente novamente.</p>";
    }

    $stmt->close();
} else {
    echo "<p style='color:red;'>ID inválido ou não fornecido.</p>";
}

$conexao->close();
?>
