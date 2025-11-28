<?php
include("conecta.php");

$dados = mysqli_query($conexao, "SELECT * FROM produtos");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f7f9fc;
            color: #333;
            min-height: 100vh;
        }

     
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 15px;
        }

 
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

  
        .logo {
            font-size: 2rem;
            font-weight: 700;
            color: #f86504ff;
            user-select: none;
        }

   
        .logo {
            font-size: 2rem;
            font-weight: 800;
            text-decoration: none;
            color: #f86504ff;
            letter-spacing: 1px;
            position: relative;
            transition: color 0.3s ease, transform 0.2s ease;
        }


        .logo::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0%;
            height: 3px;
            background-color: #f86504ff;
            transition: width 0.3s ease;
            border-radius: 2px;
        }

 
        .logo:hover {
            color: #f86504ff;
            transform: scale(1.03);
        }

        .logo:hover::after {
            width: 100%;
        }

        
        header .busca.container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex: 1 1 300px;
            max-width: 600px;
            flex-wrap: nowrap;
        }

        header .busca.container input[type="text"] {
            flex: 1;
            padding: 10px 15px;
            font-size: 1rem;
            border: 2px solid #f86504ff;
            border-radius: 5px;
            outline: none;
            transition: border-color 0.3s;
        }

        header .busca.container input[type="text"]:focus {
            border-color: #f86504ff;
        }

       
        .botão-busca {
            background-color: #ffe5cc;
            color: white;
            border: 2px solid #f86504ff;
            padding: 10px 18px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 1.1rem;
            transition: background-color 0.3s;
        }

        .botão-busca:hover {
            background-color: #ffffffff;
        }

        
        #filtroCategoria {
            padding: 10px 14px;
            font-size: 1rem;
            border: 2px solid #f86504ff;
            background-color: #f1f5ff;
            color: #f86504ff;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            height: 42px;
        }

        #filtroCategoria:hover {
            background-color: #e0ecff;
        }

        #filtroCategoria:focus {
            outline: none;
            border-color: #f86504ff;
            box-shadow: 0 0 5px rgba(0, 86, 179, 0.4);
        }

        
        .ícone-carrinho {
            background-color: #f86504ff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            position: relative;
            transition: background-color 0.3s;
        }

        .ícone-carrinho:hover {
            background-color: #f86504ff;
        }

      
        .contador-carrinho {
            background: #ff3b3b;
            color: white;
            font-weight: 700;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 0.85rem;
            position: absolute;
            top: -8px;
            right: -10px;
        }

        .grade-produto {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

 
        .cartao-produto {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 8px rgb(0 0 0 / 0.1);
            padding: 15px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s;
        }

        .cartao-produto:hover {
            transform: translateY(-5px);
        }

        .titulo-produto {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: black;
            user-select: none;
        }

       
        .descricao-produto {
            font-size: 0.9rem;
            color: #555;
            flex-grow: 1;
            margin-bottom: 12px;
            white-space: pre-line;
        }

        
        .preco-produto {
            font-size: 1.1rem;
            font-weight: 700;
            color: black;
            margin-bottom: 12px;
        }

        
        .adicionar-carrinho-btn {
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .adicionar-carrinho-btn:hover {
            background-color: #218838;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
            z-index: 998;
        }

        .overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

    
        .barra-lateral-carrinho {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100vh;
            background-color: #fff;
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.15);
            padding: 20px;
            display: flex;
            flex-direction: column;
            transition: right 0.3s;
            z-index: 999;
        }

        .barra-lateral-carrinho.open {
            right: 0;
        }

       
        .cabecalho-carrinho {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .titulo-carrinho {
            font-size: 1.6rem;
            font-weight: 700;
            color: #f86504ff;
        }

        .fechar-carrinho {
            background: none;
            border: none;
            font-size: 1.4rem;
            font-weight: 700;
            cursor: pointer;
            color: #555;
            transition: color 0.3s;
        }

        .fechar-carrinho:hover {
            color: #000;
        }

        #itensCarrinho {
            flex-grow: 1;
            overflow-y: auto;
            padding-right: 5px;
        }

        
        .item-carrinho {
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
            margin-bottom: 10px;
            display: flex;
            flex-direction: column;
        }

        .detalhes-item-carrinho {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .titulo-item-carrinho {
            font-weight: 600;
            flex: 2 1 140px;
            color: black;
        }

        .preco-item-carrinho {
            flex: 1 1 80px;
            font-weight: 700;
            color: #f86504ff;
        }

  
        .quantidade-item-carrinho {
            display: flex;
            align-items: center;
            gap: 5px;
            flex: 1 1 100px;
        }

        .botao-quantidade {
            background-color: #f86504ff;
            border: none;
            color: black;
            padding: 3px 9px;
            cursor: pointer;
            border-radius: 5px;
            font-weight: 700;
            user-select: none;
            transition: background-color 0.3s;
        }

        .botao-quantidade:hover {
            background-color: #f86504ff;
        }

        .exibicao-quantidade {
            min-width: 20px;
            text-align: center;
            font-weight: 600;
        }


        .remover-item {
            background-color: #dc3545;
            border: none;
            color: white;
            padding: 6px 10px;
            cursor: pointer;
            border-radius: 6px;
            font-weight: 600;
            align-self: flex-start;
            transition: background-color 0.3s;
        }

        .remover-item:hover {
            background-color: #a71d2a;
        }

        
        .carrinho-vazio p {
            text-align: center;
            color: #777;
            font-style: italic;
            margin-top: 20px;
        }

       
        .total-carrinho {
            border-top: 2px solid #ddd;
            padding-top: 15px;
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .valor-total {
            font-weight: 700;
            font-size: 1.3rem;
            color: #28a745;
            flex: 1 1 auto;
        }

       
        .finalizar-compra-btn {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            font-weight: 700;
            cursor: pointer;
            border-radius: 8px;
            flex: 1 1 auto;
            transition: background-color 0.3s;
        }

        .finalizar-compra-btn:hover {
            background-color: #218838;
        }

   
        .notificacao {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #007bff;
            color: white;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 600;
            box-shadow: 0 0 12px rgba(0, 123, 255, 0.5);
            display: none;
            z-index: 1000;
            user-select: none;
        }

      
        @media (max-width: 700px) {
            header .busca.container {
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            #filtroCategoria {
                width: 100%;
            }
        }

        @media (max-width: 600px) {
            .barra-lateral-carrinho {
                width: 100%;
                right: -100%;
            }

            .barra-lateral-carrinho.open {
                right: 0;
            }

            header {
                justify-content: center;
            }
        }
    </style>
    <title>Loja</title>
</head>

<body>
    <div class="container">
        <header>
            <a href="index.php"><div class="logo">SUCO BAGAÇO</div></a>
            <div class="busca container">
                <input type="text" name="campoBusca" id="campoBusca" placeholder="Buscar produto..">

                <select id="filtroCategoria">
                    <option value="">Filtro</option>
                    <option value="laranja">Laranja</option>
                    <option value="uva">Uva</option>
                    <option value="maca">Maçã</option>
                    <option value="abacaxi">Abacaxi</option>
                    <option value="manga">Manga</option>
                    <option value="outros">Outros</option>
                </select>

                <button class="botão-busca" id="botaoBusca">🔎</button>
            </div>
            <button class="ícone-carrinho" id="abrirCarrinhoBtn">🛒 Carrinho
                <span class="contador-carrinho" id="contadorCarrinho">0</span>
            </button>
        </header>

        <div class="grade-produto" id="gradeProduto">
            <?php
            while ($item = mysqli_fetch_array($dados)) {
                $imagem = htmlspecialchars($item['imagem'] ?? '');
                $descricao = nl2br(htmlspecialchars($item['descricao'] ?? ''));
                $produto = htmlspecialchars($item['produto']);
                $id = (int)($item['id'] ?? $item['id_produto'] ?? 0);
                $preco = (float)$item['preco'];
                $estoque = (int)($item['qtd'] ?? $item['estoque'] ?? 0);

          
                $categoria = htmlspecialchars($item['categoria'] ?? 'outros');
            ?>
                <div class="cartao-produto"
                    data-produto="<?= strtolower($produto) ?>"
                    data-categoria="<?= strtolower($categoria) ?>">

                    <h4 class="titulo-produto"><?= $produto ?></h4>

                    <?php if (!empty($imagem)): ?>
                        <div style="width: 100%; height: 200px; overflow: hidden; display: flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                            <img src="<?= $imagem ?>" alt="Imagem de <?= $produto ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        </div>
                    <?php endif; ?>

                    <p class="descricao-produto"><?= $descricao ?></p>

                    <div class="preco-produto">
                        R$ <?= number_format($preco, 2, ',', '.') ?>
                    </div>

                    <div style="margin-top:10px;">
                        <button class="adicionar-carrinho-btn"
                            data-id="<?= (int)($item['id'] ?? $item['id_produto'] ?? 0) ?>"
                            data-produto="<?= htmlspecialchars($item['produto'], ENT_QUOTES) ?>"
                            data-preco="<?= (float)$item['preco'] ?>"
                            data-estoque="<?= (int)($item['qtd'] ?? $item['estoque'] ?? 0) ?>"
                            data-imagem="<?= htmlspecialchars($item['imagem'] ?? '', ENT_QUOTES) ?>"
                            data-descricao="<?= htmlspecialchars($item['descricao'] ?? '', ENT_QUOTES) ?>">
                            Adicionar ao Carrinho
                        </button>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>

        <div class="overlay" id="overlay"></div>

        <div class="barra-lateral-carrinho" id="barraLateralCarrinho">
            <div class="cabecalho-carrinho">
                <h2 class="titulo-carrinho">Seu Carrinho</h2>
                <button class="fechar-carrinho" id="fecharCarrinhoBtn">X</button>
            </div>
            <div id="itensCarrinho">
                <div class="carrinho-vazio">
                    <p>Seu Carrinho está Vazio</p>
                </div>
            </div>
            <div class="total-carrinho" id="totalCarrinho" style="display:none">
                <div class="valor-total" id="valorTotal">R$ 0,00</div>
                <button class="finalizar-compra-btn" id="finalizarCompraBtn">Finalizar Compra</button>
            </div>
        </div>

        <div class="notificacao" id="notificacao">Produto Adicionado ao Carrinho!</div>

        <script>
            let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];

            function formatBR(valor) {
                return 'R$ ' + valor.toFixed(2).replace('.', ',');
            }

            function salvarCarrinho() {
                localStorage.setItem('carrinho', JSON.stringify(carrinho));
            }

            function renderizarCarrinho() {
                const itensCarrinho = document.getElementById('itensCarrinho');
                const totalCarrinho = document.getElementById('totalCarrinho');
                const valorTotal = document.getElementById('valorTotal');
                const contadorCarrinho = document.getElementById('contadorCarrinho');

                if (carrinho.length === 0) {
                    itensCarrinho.innerHTML = '<div class="carrinho-vazio"><p>Seu Carrinho está Vazio</p></div>';
                    totalCarrinho.style.display = 'none';
                    contadorCarrinho.textContent = '0';
                    return;
                }

                itensCarrinho.innerHTML = '';
                let total = 0;

                carrinho.forEach(item => {
                    const subtotal = item.preco * item.qtd;
                    total += subtotal;

                    const div = document.createElement('div');
                    div.className = 'item-carrinho';
                    div.innerHTML = `
                    <div class="detalhes-item-carrinho">
                        <div class="titulo-item-carrinho">${item.produto}</div>
                        <div class="preco-item-carrinho">${formatBR(item.preco)}</div>
                        <div class="quantidade-item-carrinho">
                            <button class="botao-quantidade" data-id="${item.id}" data-action="minus">-</button>
                            <span class="exibicao-quantidade">${item.qtd}</span>
                            <button class="botao-quantidade" data-id="${item.id}" data-action="plus">+</button>
                        </div>
                        <button class="remover-item" data-id="${item.id}">Remover</button>
                    </div>
                `;
                    itensCarrinho.appendChild(div);
                });

                valorTotal.textContent = formatBR(total);
                totalCarrinho.style.display = 'block';
                contadorCarrinho.textContent = carrinho.reduce((s, i) => s + i.qtd, 0);

                itensCarrinho.querySelectorAll('.botao-quantidade').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const id = parseInt(btn.dataset.id);
                        const acao = btn.dataset.action;
                        alterarQtd(id, acao === 'plus' ? 1 : -1);
                    });
                });

                itensCarrinho.querySelectorAll('.remover-item').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const id = parseInt(btn.dataset.id);
                        removerItem(id);
                    });
                });
            }

            function adicionarAoCarrinho(btn) {
                const id = parseInt(btn.dataset.id);
                const produto = btn.dataset.produto;
                const preco = parseFloat(btn.dataset.preco);
                const estoque = parseInt(btn.dataset.estoque);

                if (!id || isNaN(id)) {
                    mostrarNotificacao('Produto inválido!');
                    return;
                }

                const existente = carrinho.find(i => i.id === id);
                const quantidadeAtual = existente ? existente.qtd : 0;

                if (quantidadeAtual + 1 > estoque) {
                    mostrarNotificacao('Estoque insuficiente para "' + produto + '"');
                    return;
                }

                if (existente) existente.qtd++;
                else carrinho.push({
                    id,
                    produto,
                    preco,
                    qtd: 1
                });

                salvarCarrinho();
                renderizarCarrinho();
                mostrarNotificacao('Produto Adicionado ao Carrinho!');
            }

            function alterarQtd(id, delta) {
                const item = carrinho.find(i => i.id === id);
                if (!item) return;
                item.qtd += delta;
                if (item.qtd <= 0) {
                    carrinho = carrinho.filter(i => i.id !== id);
                }
                salvarCarrinho();
                renderizarCarrinho();
            }

            function removerItem(id) {
                carrinho = carrinho.filter(i => i.id !== id);
                salvarCarrinho();
                renderizarCarrinho();
            }

            function mostrarNotificacao(mensagem = 'Produto Adicionado ao Carrinho!') {
                const notificacao = document.getElementById('notificacao');
                notificacao.textContent = mensagem;
                notificacao.style.display = 'block';
                setTimeout(() => {
                    notificacao.style.display = 'none';
                }, 3000);
            }

            async function finalizarCompra() {
                if (carrinho.length === 0) {
                    alert('Carrinho vazio!');
                    return;
                }

                try {
                    const resp = await fetch('checkout.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            itens: carrinho
                        })
                    });

                    if (!resp.ok) {
                        const txt = await resp.text();
                        alert('Erro no servidor:\n' + txt);
                        return;
                    }

                    const html = await resp.text();
                    carrinho = [];
                    salvarCarrinho();
                    document.open();
                    document.write(html);
                    document.close();
                } catch (err) {
                    alert('Erro de conexão: ' + err.message);
                }
            }

          
            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('.adicionar-carrinho-btn').forEach(btn => {
                    btn.addEventListener('click', () => adicionarAoCarrinho(btn));
                });

                const campoBusca = document.getElementById('campoBusca');
                const botaoBusca = document.getElementById('botaoBusca');
                const filtroCategoria = document.getElementById('filtroCategoria');

                function buscar() {
                    const termo = campoBusca.value.trim().toLowerCase();
                    const categoria = filtroCategoria.value.trim().toLowerCase();

                    document.querySelectorAll('.cartao-produto').forEach(card => {
                        const produto = card.dataset.produto.toLowerCase();
                        const cat = card.dataset.categoria.toLowerCase();

                        const combinaBusca = produto.includes(termo);
                        const combinaCategoria = categoria === '' || cat === categoria;

                        card.style.display = (combinaBusca && combinaCategoria) ? '' : 'none';
                    });
                }

                botaoBusca.addEventListener('click', buscar);
                campoBusca.addEventListener('keyup', buscar);
                filtroCategoria.addEventListener('change', buscar);

        
                document.getElementById('abrirCarrinhoBtn').addEventListener('click', () => {
                    document.getElementById('barraLateralCarrinho').classList.add('open');
                    document.getElementById('overlay').classList.add('active');
                });

                document.getElementById('fecharCarrinhoBtn').addEventListener('click', () => {
                    document.getElementById('barraLateralCarrinho').classList.remove('open');
                    document.getElementById('overlay').classList.remove('active');
                });

                document.getElementById('overlay').addEventListener('click', () => {
                    document.getElementById('barraLateralCarrinho').classList.remove('open');
                    document.getElementById('overlay').classList.remove('active');
                });

                document.getElementById('finalizarCompraBtn').addEventListener('click', finalizarCompra);

                renderizarCarrinho();
            });
        </script>
</body>

</html>