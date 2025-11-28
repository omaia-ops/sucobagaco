<?php

?>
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
      padding: 40px 20px;
      display: flex;
      justify-content: center;
    }

    .container {
      width: 100%;
      max-width: 900px;
      background-color: #ffffff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    
    .container h1 {
      text-align: center;
      color: black;
      margin-bottom: 30px;
    }

   
    .actions {
      display: flex;
      justify-content: space-between; 
      align-items: center;
      flex-wrap: wrap; 
      margin-bottom: 20px; 
      gap: 15px; 
    }

    .btn.voltar {
      background: linear-gradient(135deg, #f86504ff, rgba(201, 3, 3, 1));
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      text-decoration: none;
      display: inline-block;
    }
    
 
    .search-bar {
      display: flex; 
    }

    .search-bar input[type="text"] {
      width: 100%;
      max-width: 400px;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-right: none; 
      border-radius: 5px 0 0 5px;
      font-size: 14px;
      outline: none;
    }

    .search-bar button {
      background-color: rgb(201, 3, 3, 1);
      color: #fff;
      border: 1px solid #000000ff; 
      padding: 10px 18px;
      border-radius: 0 5px 5px 0;
      cursor: pointer;
      font-size: 14px;
    }

    .search-bar button:hover {
      background-color: rgba(201, 3, 3, 1); 
    }

   
    table {
      width: 100%;
      border-collapse: collapse;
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
    }

    tbody tr:nth-child(even) {
      background-color: #f9f9f9;
    }

  
    .btn {
      padding: 6px 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      text-align: center;
      text-decoration: none;
      display: inline-block; 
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
  </style>
</head>

<body>
  <div class="container">
    <h1>📋 Listagem de Suporte</h1>

    <div class="actions">
      <a href="index.php" class="btn voltar">← Voltar</a>

      <div class="search-bar">
        <input type="text" name="campoBusca" id="campoBusca" placeholder="Buscar mensagem...">
        <button id="botaoBusca">🔎</button>
      </div>
    </div>


    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Mensagem</th>
          <th>Editar</th>
          <th>Excluir</th>
        </tr>
      </thead>
      <?php
        include_once("conecta.php");
        $dados = mysqli_query($conexao, "SELECT * FROM suporte");
        while ($item = mysqli_fetch_array($dados)) {
        ?>
      <tbody>
          <tr>
            <td data-label="ID"><?= $item['id'] ?></td>
            <td data-label="mensagem"><?= $item['mensagem'] ?></td>
            
            <td data-label="Editar">
              <a class="btn edit" href="editarsuporte.php?id=<?= $item['id']; ?>">✏️</a>
            </td>
            
            <td data-label="Excluir">
              <button class="btn delete" onclick="verifica('<?= $item['id']; ?>')">🗑️</button>
            </td>
          </tr>
      </tbody>
      <?php } ?>
    </table>
  </div>

  <script>
    function verifica(recid) {
      if (confirm("Você tem certeza que deseja excluir esse cadastro?")) {
        window.location = "excluirsuporte.php?id=" + recid;
      }
    }

 
    const campoBusca = document.getElementById('campoBusca');
    const botaoBusca = document.getElementById('botaoBusca');

    function buscar() {
      const termo = campoBusca.value.trim().toLowerCase();
      
   
      document.querySelectorAll('tbody tr').forEach(row => {
       
        const cell = row.querySelector('td[data-label="mensagem"]');
        if (cell) {
          const cellText = cell.textContent.toLowerCase();
         
          row.style.display = cellText.includes(termo) ? '' : 'none';
        }
      });
    }

    botaoBusca.addEventListener('click', buscar);
    campoBusca.addEventListener('keyup', buscar); 
  </script>
</body>

</html>