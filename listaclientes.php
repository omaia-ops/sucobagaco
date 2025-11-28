<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Listagem de Pedidos</title>
  <style>

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f7fa;
      color: #333;
      padding: 20px;
    }

    .container {
      width: 100%;
      max-width: 1000px;
      margin: 0 auto;
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      overflow-x: auto;
    }

    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: black;
    }

    .btn.voltar {
      background: linear-gradient(135deg, #f86504ff, rgba(201, 3, 3, 1));
      color: #fff;
      padding: 10px 16px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      margin-bottom: 20px;
      display: inline-block;
      text-decoration: none;
    }

    .search-bar {
      display: flex;
      margin-bottom: 15px;
      gap: 5px;
    }

    .search-bar input[type="text"] {
      flex: 1;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
      outline: none;
    }

    .search-bar button {
      padding: 10px 15px;
      border: none;
      border-radius: 5px;
      background-color: rgba(201, 3, 3, 1);
      color: white;
      cursor: pointer;
    }

    .search-bar button:hover {
      background-color: rgba(201, 3, 3, 1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 800px;
    }

    thead th {
      background-color: black;
      color: white;
      padding: 12px 10px;
      font-size: 15px;
      text-align: left;
    }

    tbody td {
      padding: 12px 10px;
      border-bottom: 1px solid #ddd;
      vertical-align: top;
      word-break: break-word;
    }

    tbody tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .btn {
      padding: 6px 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      text-align: center;
      text-decoration: none;
    }

    .btn.edit {
      background-color: #2196f3;
      color: white;
    }

    .btn.edit:hover {
      background-color: #1565c0;
    }

    .btn.delete {
      background-color: #e53935;
      color: white;
    }

    .btn.delete:hover {
      background-color: #b71c1c;
    }

    @media (max-width: 768px) {
      table {
        font-size: 13px;
      }

      thead {
        display: none;
      }

      tbody td {
        display: block;
        width: 100%;
      }

      tbody tr {
        margin-bottom: 20px;
        display: block;
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 10px;
        background-color: #fff;
      }

      tbody td::before {
        content: attr(data-label);
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
        color: #1a237e;
      }

      .btn {
        display: inline-block;
        margin-top: 10px;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>📋 Listagem de Cadastros</h1>

    <a href="index.php" class="btn voltar">← Voltar</a>

    <div class="search-bar">
      <input type="text" id="campoBusca" placeholder="Pesquisar por qualquer campo...">
      <button id="botaoBusca">🔎</button>
    </div>

    <table id="tabelaCadastros">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Idade</th>
          <th>CPF</th>
          <th>E-mail</th>
          <th>Login</th>
          <th>Senha</th>
          <th colspan="2">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include_once("conecta.php");
        $dados = mysqli_query($conexao, "SELECT * FROM usuario");
        while ($item = mysqli_fetch_assoc($dados)) {
        ?>
          <tr>
            <td data-label="ID"><?= $item['id_usuario'] ?></td>
            <td data-label="Nome"><?= $item['nome'] ?></td>
            <td data-label="Idade"><?= $item['idade'] ?></td>
            <td data-label="CPF"><?= $item['cpf'] ?></td>
            <td data-label="E-mail"><?= $item['email'] ?></td>
            <td data-label="Login"><?= $item['login'] ?></td>
            <td data-label="Senha"><?= $item['senha'] ?></td>
            <td data-label="Editar">
              <a class="btn edit" href="editarclientes.php?id=<?= $item['id_usuario']; ?>">✏️</a>
            </td>
            <td data-label="Excluir">
              <button class="btn delete" onclick="verifica('<?= $item['id_usuario']; ?>')">🗑️</button>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <script>
 
    function verifica(recid) {
      if (confirm("Você tem certeza que deseja excluir esse cadastro?")) {
        window.location = "excluirclientes.php?id=" + recid;
      }
    }

    const campoBusca = document.getElementById('campoBusca');
    const botaoBusca = document.getElementById('botaoBusca');
    const tabela = document.getElementById('tabelaCadastros').getElementsByTagName('tbody')[0];

    function buscar() {
      const termo = campoBusca.value.toLowerCase();
      Array.from(tabela.getElementsByTagName('tr')).forEach(row => {
        const textoLinha = row.textContent.toLowerCase();
        row.style.display = textoLinha.includes(termo) ? '' : 'none';
      });
    }

    campoBusca.addEventListener('input', buscar);
    botaoBusca.addEventListener('click', buscar);
  </script>
</body>

</html>
