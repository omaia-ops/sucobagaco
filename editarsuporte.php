<?php

include('conecta.php'); 


if (!isset($conexao) || $conexao->connect_error) {
    die("Erro de conexão: " . ($conexao->connect_error ?? 'Variável $conexao não existe.'));
}

if (!isset($_GET['id'])) {
    header('Location: listasuporte.php');
    exit;
}
$id = intval($_GET['id']);
$erro = '';
$mensagem = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mensagem = trim($_POST['mensagem']);

    if (empty($mensagem)) {
        $erro = "Por favor, digite uma mensagem.";
    } else {
        
        $sql = "UPDATE suporte SET mensagem = ? WHERE id = ?";
        
        $stmt = $conexao->prepare($sql);
        
        if ($stmt) {
           
            $stmt->bind_param('si', $mensagem, $id);
            $sucesso = $stmt->execute();

            if ($sucesso) {
               
                header('Location: listasuporte.php');
                exit;
            } else {
                
                $erro = "Erro ao atualizar: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $erro = "Erro ao preparar a query: " . $conexao->error;
        }
    }
}


if (empty($mensagem)) { 
    
    $sql_fetch = "SELECT mensagem FROM suporte WHERE id = ?";
    $stmt_fetch = $conexao->prepare($sql_fetch);

    if ($stmt_fetch) {
        $stmt_fetch->bind_param('i', $id);
        $stmt_fetch->execute();
        $resultado = $stmt_fetch->get_result();
        $dados = $resultado->fetch_assoc();
        $stmt_fetch->close();

        if ($dados) {
            $mensagem = $dados['mensagem'];
        } else {
            die("Erro: Registro não encontrado.");
        }
    } else {
        die("Erro ao buscar dados: " . $conexao->error);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Editar Suporte - Gestão Escolar</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 600px;
        }

        .form-card {
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h1 {
            color: #1a237e;
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #666;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1a237e;
            font-size: 1rem;
        }

        .form-textarea {
            width: 100%;
            min-height: 200px;
            padding: 16px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-family: inherit;
            font-size: 16px;
            resize: vertical;
            transition: all 0.3s ease;
            background-color: #fafbfc;
            line-height: 1.5;
        }

        .form-textarea:focus {
            outline: none;
            border-color: #1a237e;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
            transform: translateY(-2px);
        }

        .form-textarea::placeholder {
            color: #9aa0a6;
        }

        .alert {
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-back,
        .btn-submit {
            flex: 1;
            padding: 10px 16px;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .btn-back {
            background: linear-gradient(135deg, #757575, #9e9e9e);
            color: white;
            border: none;
        }

        .btn-back:hover {
            background: linear-gradient(135deg, #9e9e9e, #757575);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-back:active {
            transform: translateY(0);
        }

        .btn-submit {
            background: linear-gradient(135deg, #1a237e, #303f9f);
            color: white;
            border: none;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #303f9f, #1a237e);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(26, 35, 126, 0.2);
        }

        .btn-submit:active {
            transform: translateY(0);
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h1>Editar Mensagem</h1>
                <p>Altere o texto da mensagem abaixo</p>
            </div>

            <?php if (!empty($erro)): ?>
                <div class="alert alert-error">❌ <?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="mensagem" class="form-label">Mensagem:</label>
                    <textarea
                        name="mensagem"
                        id="mensagem"
                        class="form-textarea"
                        rows="8"
                        placeholder="Digite detalhadamente sua dúvida, problema ou sugestão..."
                        required><?= htmlspecialchars($mensagem) ?></textarea> </div>

                <div classs="form-actions">
                    <button type="button" class="btn-back" onclick="location.href='listasuporte.php'">
                        🔙 Voltar
                    </button>
                    <button type="submit" class="btn-submit">
                        📨 Salvar Alterações
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('mensagem').focus();
        });
    </script>
</body>

</html>