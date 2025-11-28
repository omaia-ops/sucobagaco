<?php

$host = "localhost";
$user  = "root";
$pass  = "";
$db    = "suco";


$conexao = new mysqli($host, $user, $pass, $db);


if ($conexao->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conexao->connect_error);
}

$mensagem_status = "";


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['abrir_ticket'])) {
    // Coleta e sanitiza os dados do formulário
    $nome = $conexao->real_escape_string(trim($_POST['nome_cliente']));
    $email = $conexao->real_escape_string(trim($_POST['email_cliente']));
    $assunto = $conexao->real_escape_string(trim($_POST['assunto']));
    $mensagem = $conexao->real_escape_string(trim($_POST['mensagem']));

  
    $sql_inserir = "INSERT INTO tickets (nome_cliente, email_cliente, assunto, mensagem) 
                    VALUES ('$nome', '$email', '$assunto', '$mensagem')";

    if ($conexao->query($sql_inserir) === TRUE) {
        $mensagem_status = "<p style='color: var(--cor-destaque); font-weight: bold;'>✅ Ticket aberto com sucesso! Número: " . $conexao->insert_id . "</p>";
    } else {
        $mensagem_status = "<p style='color: red; font-weight: bold;'>❌ Erro ao abrir ticket: " . $conexao->error . "</p>";
    }
}


$tickets = [];
$sql_selecionar = "SELECT id, nome_cliente, assunto, status, data_criacao FROM tickets ORDER BY data_criacao DESC LIMIT 5";
$resultado = $conexao->query($sql_selecionar);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $tickets[] = $row;
    }
}


$conexao->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Central de Atendimento</title>
    <link rel="stylesheet" href="atendimentos.css">

    <style>
        :root {
    --cor-primaria: #f86504ff;      
    --cor-secundaria: #ffe5cc;   
    --cor-destaque: #28A745;      
    --cor-perigo: #DC3545;       
    --cor-texto-claro: #FFFFFF;
    --cor-texto-secundario: #CCCCCC;
    --cor-fundo-claro: #F8F9FA;  
    --fonte-padrao: 'Arial', sans-serif;
}

body {
    font-family: var(--fonte-padrao);
    margin: 0;
    padding: 0;
    background-color: var(--cor-fundo-claro);
    color: #333;
}

.container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 20px;
}

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #fff;
    padding: 10px 4%;
    border-bottom: 1px solid #e0e0e0;
    box-shadow: 0 1px 5px rgba(0, 0, 0, 0.08);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.navbar .logo {
    font-size: 24px;
    font-weight: 700;
    color: var(--cor-primaria);
    text-transform: uppercase;
    text-decoration: none;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 25px;
}

.nav-links a {
    font-size: 15px;
    font-weight: 500;
    color: #333;
    text-decoration: none;
    padding: 10px 0;
    border-bottom: 2px solid transparent;
    transition: border-color 0.3s;
}

.nav-links a:hover {
    border-color: var(--cor-secundaria);
}

.nav-links i {
    margin-right: 6px;
    color: var(--cor-primaria);
}

.search-container {
    max-width: 250px;
    margin: 0 40px;
}

.search-container input {
    width: 100%;
    padding: 8px 15px;
    border: 1px solid #ccc;
    border-radius: 25px;
    font-size: 14px;
}

.nav-icons {
    display: flex;
    gap: 20px;
}

.nav-icons i {
    font-size: 20px;
    color: var(--cor-primaria);
}

h1 {
    color: var(--cor-primaria);
    text-align: center;
    margin-bottom: 30px;
    font-size: 2.2em;
}

.form-ticket, 
.lista-tickets {
    background-color: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 51, 102, 0.1);
    margin-bottom: 30px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: black;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #CCC;
    border-radius: 4px;
    box-sizing: border-box;
}

.btn-submit {
    background-color: var(--cor-destaque);
    color: var(--cor-texto-claro);
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    font-size: 1.1em;
    cursor: pointer;
    transition: background-color 0.3s;
}

.btn-submit:hover {
    background-color: #1e7e34;
}

.lista-tickets h2 {
    color: black;
    border-bottom: 2px solid #EEE;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

.ticket-item {
    background-color: var(--cor-fundo-claro);
    border: 1px solid #DDD;
    padding: 15px;
    margin-bottom: 12px;
    border-radius: 6px;
    text-align: left;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.ticket-item:hover {
    transform: scale(1.01);
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
}

.ticket-item strong {
    color: var(--cor-primaria);
}

.status-aberto { 
    color: #E53935; 
    font-weight: bold; 
}

.status-atendimento { 
    color: var(--cor-secundaria); 
    font-weight: bold; 
}

.status-fechado { 
    color: var(--cor-destaque); 
    font-weight: bold; 
}


.btn.delete {
    background-color: var(--cor-perigo);
    color: #fff;
    border: none;
    padding: 8px 15px;
    border-radius: 5px;
    font-size: 0.95em;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.1s ease;
}

.btn.delete:hover {
    background-color: #b52a37;
    transform: scale(1.05);
}


.footer-zynk {
    background-color: var(--cor-primaria);
    color: var(--cor-texto-secundario);
    padding: 40px 40px 20px;
    margin-top: 50px;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    max-width: 1100px;
    margin: 0 auto 30px;
    gap: 30px;
    text-align: left;
}

.footer-col {
    flex: 1;
}

.footer-col h4 {
    color: var(--cor-texto-claro);
    font-size: 1.1em;
    padding-bottom: 5px;
    border-bottom: 2px solid var(--cor-secundaria);
    margin-bottom: 15px;
}

.footer-col ul {
    list-style: none;
    padding: 0;
}

.footer-col ul li {
    margin-bottom: 8px;
}

.footer-col a,
.footer-col p {
    color: var(--cor-texto-secundario);
    text-decoration: none;
    font-size: 0.9em;
}

.footer-col a:hover {
    text-decoration: underline;
}

.footer-copy {
    text-align: center;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding-top: 15px;
    font-size: 0.8em;
}
</style>
</head>

<body>

<header class="navbar">
    <a href="index.php" class="logo">SUCO BAGAÇO</a>

    <div class="nav-links">
        <a href="loja.php"><i class="fas fa-shopping-bag"></i> Loja</a>
        <a href="faq.php"><i class="fas fa-concierge-bell"></i> Ajuda (FAQ)</a>
        <a href="acompanhar.php" style="border-color: var(--cor-secundaria);">
            <i class="fas fa-question-circle"></i> Acompanhar Ticket
        </a>
    </div>

    <div class="search-container">
        <input type="text" placeholder="Buscar página...">
    </div>

    <div class="nav-icons">
        <a href="conta.php" title="Minha Conta"><i class="fas fa-user-circle"></i></a>
    </div>
</header>

<div class="container">
    <h1>Central de Atendimento ao Cliente</h1>

    <div class="form-ticket">
        <h2>Abrir Novo Chamado de Suporte</h2>
        <?php echo $mensagem_status; ?>

        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-group">
                <label for="nome_cliente">Seu Nome:</label>
                <input type="text" id="nome_cliente" name="nome_cliente" required>
            </div>
            <div class="form-group">
                <label for="email_cliente">Seu E-mail:</label>
                <input type="email" id="email_cliente" name="email_cliente" required>
            </div>
            <div class="form-group">
                <label for="assunto">Assunto do Chamado:</label>
                <input type="text" id="assunto" name="assunto" required>
            </div>
            <div class="form-group">
                <label for="mensagem">Descrição do Problema:</label>
                <textarea id="mensagem" name="mensagem" rows="5" required></textarea>
            </div>
            <button type="submit" name="abrir_ticket" class="btn-submit">Enviar Ticket</button>
        </form>
    </div>

    <div class="lista-tickets">
        <h2>Status dos Últimos Tickets Abertos</h2>
        <?php if (!empty($tickets)): ?>
            <?php foreach ($tickets as $ticket): ?>
                <?php
                $classe_status = 'status-aberto';
                if ($ticket['status'] == 'Em Atendimento') {
                    $classe_status = 'status-atendimento';
                } elseif ($ticket['status'] == 'Fechado') {
                    $classe_status = 'status-fechado';
                }
                ?>
                <div class="ticket-item">
                    <strong>Ticket #<?php echo htmlspecialchars($ticket['id']); ?></strong>
                    (<?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($ticket['data_criacao']))); ?>)
                    <br>Assunto: <?php echo htmlspecialchars($ticket['assunto']); ?>
                    <br>Status:
                    <span class="<?php echo $classe_status; ?>">
                        <?php echo htmlspecialchars($ticket['status']); ?>
                    </span>
                    <br>
                    <button class="btn delete"
                        style="background-color:#d9534f;color:#fff;border:none;padding:8px 12px;margin-top:5px;border-radius:4px;cursor:pointer;"
                        onclick="verifica(<?= htmlspecialchars($ticket['id']); ?>)">
                        🗑️ Excluir Ticket
                    </button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhum ticket encontrado. Seja o primeiro a abrir um chamado!</p>
        <?php endif; ?>
    </div>

    <script>
        function verifica(id) {
            if (confirm("Tem certeza que deseja excluir o ticket #" + id + "? Esta ação não poderá ser desfeita.")) {
                window.location.href = "deletarticket.php?id=" + encodeURIComponent(id);
            }
        }
    </script>

</body>
</html>
