<?php

$servidor = "localhost";
$usuario  = "root";
$senha    = "";
$banco    = "suco";

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conexao->connect_error);
}

$ticket_encontrado = null;
$mensagem_status = "";


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['buscar_ticket'])) {
    $id_ticket = (int)$_POST['id_ticket'];
    
    $stmt = $conexao->prepare("SELECT id, nome_cliente, email_cliente, assunto, mensagem, status, data_criacao FROM tickets WHERE id = ?");
    $stmt->bind_param("i", $id_ticket); 
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $ticket_encontrado = $resultado->fetch_assoc();
    } else {
        $mensagem_status = "<p style='color: red; font-weight: bold;'>Ticket #{$id_ticket} não foi encontrado ou ID inválido.</p>";
    }
    
    $stmt->close();
}

$conexao->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acompanhar Ticket</title>
    <link rel="stylesheet" href="acompanhar.css"> </head>
<body>

    <header class="navbar">
        <a href="index.php" class="logo">SUCO BAGAÇO</a>

        <div class="nav-links">
            <a href="loja.php"><i class="fas fa-shopping-bag"></i> Loja</a>
            <a href="servicos.php"><i class="fas fa-concierge-bell"></i> Serviços Zynk</a>
            <a href="atendimentos.php" style="border-color: #f86504ff;"><i class="fas fa-question-circle"></i>Atendimentos</a>
        </div>

        <div class="search-container">
            <input type="text" placeholder="Buscar página...">
        </div>

        <div class="nav-icons">
            <a href="conta.php" title="Minha Conta"><i class="fas fa-user-circle"></i></a>
        </div>
    </header>

    <div class="container">
        <h1>Acompanhar Status do Seu Chamado</h1>
        
        <div class="form-ticket" style="text-align: center;">
            <h2>Buscar Ticket por ID</h2>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" style="max-width: 400px; margin: 0 auto;">
                <div class="form-group">
                    <label for="id_ticket">Insira o ID do Ticket:</label>
                    <input type="number" id="id_ticket" name="id_ticket" required value="<?php echo isset($_POST['id_ticket']) ? htmlspecialchars($_POST['id_ticket']) : ''; ?>">
                </div>
                <button type="submit" name="buscar_ticket" class="btn-submit" style="background-color: red;">Buscar Status</button>
            </form>
        </div>
        
        <?php echo $mensagem_status; ?>

        <?php if ($ticket_encontrado): ?>
            <div class="lista-tickets" style="margin-top: 30px;">
                <h2>Detalhes do Ticket #<?php echo htmlspecialchars($ticket_encontrado['id']); ?></h2>
                
                <?php 
              
                    $classe_status = 'status-aberto';
                    if ($ticket_encontrado['status'] == 'Em Atendimento') {
                        $classe_status = 'status-atendimento';
                    } elseif ($ticket_encontrado['status'] == 'Fechado') {
                        $classe_status = 'status-fechado';
                    }
                ?>
                
                <div class="detalhes-ticket" style="padding: 20px; border: 1px solid #DDD;">
                    <p><strong>Nome do Cliente:</strong> <?php echo htmlspecialchars($ticket_encontrado['nome_cliente']); ?></p>
                    <p><strong>E-mail:</strong> <?php echo htmlspecialchars($ticket_encontrado['email_cliente']); ?></p>
                    <p><strong>Aberto em:</strong> <?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($ticket_encontrado['data_criacao']))); ?></p>
                    <p>
                        <strong>Status Atual:</strong> 
                        <span class="<?php echo $classe_status; ?>"><?php echo htmlspecialchars($ticket_encontrado['status']); ?></span>
                    </p>
                    
                    <hr style="border-top: 1px solid #EEE; margin: 15px 0;">
                    
                    <p><strong>Assunto:</strong> <?php echo htmlspecialchars($ticket_encontrado['assunto']); ?></p>
                    <p><strong>Mensagem Original:</strong></p>
                    <blockquote style="border-left: 5px solid var(--cor-secundaria); padding-left: 15px; margin: 10px 0; background-color: #F0F8FF;">
                        <?php echo nl2br(htmlspecialchars($ticket_encontrado['mensagem'])); ?>
                    </blockquote>
                    
                    </div>
            </div>
        <?php endif; ?>

    </div>

    <script>
     
        document.querySelectorAll('.dropdown-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const menu = this.nextElementSibling;
                
                document.querySelectorAll('.dropdown-content').forEach(otherMenu => {
                    if (otherMenu !== menu) {
                        otherMenu.style.display = 'none';
                        otherMenu.parentElement.querySelector('.dropdown-btn').setAttribute('aria-expanded', 'false');
                    }
                });
                
       
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                menu.style.display = isExpanded ? 'none' : 'flex';
                this.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
            });
        });

        
        document.addEventListener('click', function(event) {
            document.querySelectorAll('.dropdown-content').forEach(menu => {
                if (!menu.parentElement.contains(event.target)) {
                    menu.style.display = 'none';
                    menu.parentElement.querySelector('.dropdown-btn').setAttribute('aria-expanded', 'false');
                }
            });
        });
        
      
        document.querySelectorAll('.submenu').forEach(submenu => {
            submenu.addEventListener('mouseover', function() {
                this.querySelector('.submenu-content').style.display = 'block';
            });
            submenu.addEventListener('mouseout', function() {
                this.querySelector('.submenu-content').style.display = 'none';
            });
        });

        document.querySelector('.product-card:nth-child(1) img').src = 'https://via.placeholder.com/280x200/003366/FFFFFF?text=Notebook+X10';
        document.querySelector('.product-card:nth-child(2) img').src = 'https://via.placeholder.com/280x200/007bff/FFFFFF?text=Smartphone+Pro';
        document.querySelector('.product-card:nth-child(3) img').src = 'https://via.placeholder.com/280x200/28a745/FFFFFF?text=Headset+Gamer';
        document.querySelector('.product-card:nth-child(4) img').src = 'https://via.placeholder.com/280x200/d9534f/FFFFFF?text=Smartwatch+V3';
        </script>

</body>
</html>