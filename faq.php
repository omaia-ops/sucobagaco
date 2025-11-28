<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perguntas Frequentes | Minha Loja & Zynk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }

        a {
            text-decoration: none;
            color: #f86504ff;
            transition: color 0.3s, opacity 0.3s;
        }

        a:hover {
            color: #f86504ff;
            opacity: 0.9;
        }

        .container {
            padding: 40px 4%;
            max-width: 1000px;
            margin: 0 auto;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
            padding: 10px 4%;
            border-bottom: 1px solid #e0e0e0;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: #f86504ff;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            font-size: 15px;
            font-weight: 500;
            padding: 10px 0;
            border-bottom: 2px solid transparent;
        }

        .nav-links a:hover {
            border-color: #f86504ff;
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

        .nav-icons i {
            font-size: 20px;
            color: #f86504ff;
            cursor: pointer;
        }

        .page-hero {
            background: linear-gradient(135deg, #ffe5cc, #ffe5cc);
            padding: 80px 4%;
            text-align: center;
            color: black;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 40px;
        }

        .page-hero h1 {
            font-size: 2.8em;
            margin-bottom: 5px;
        }

        .page-hero p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .faq-section {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .faq-section h2 {
            text-align: center;
            color: black;
            margin-bottom: 30px;
            border-bottom: 3px solid #f86504ff;
            display: inline-block;
            padding-bottom: 5px;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }

        .accordion-item {
            border-bottom: 1px solid #eee;
        }

        .accordion-button {
            background-color: #f9f9f9;
            color: black;
            cursor: pointer;
            padding: 18px;
            width: 100%;
            text-align: left;
            border: none;
            outline: none;
            font-size: 18px;
            font-weight: 600;
            transition: background-color 0.3s;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .accordion-button:hover {
            background-color: #eaf4ff;
        }

        .accordion-button .icon {
            font-size: 1.2em;
            transition: transform 0.3s;
        }

        .accordion-button.active .icon {
            transform: rotate(180deg);
            color: #f86504ff;
        }

        .accordion-content {
            padding: 0 18px;
            background-color: white;
            overflow: hidden;
            max-height: 0;
            transition: max-height 0.3s ease-out;
            border-left: 5px solid #f86504ff;
            border-right: 1px solid #eee;
        }

        .accordion-content p {
            padding: 10px 0 20px 0;
            line-height: 1.6;
        }

        .footer {
            background-color: #003366;
            color: #ffffff;
            padding: 40px 4%;
            border-top: 5px solid #007bff;
            margin-top: 50px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            gap: 40px;
            flex-wrap: wrap;
        }

        .footer-section {
            min-width: 200px;
        }

        .footer-section h4 {
            font-size: 1.2em;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        .footer-section p,
        .footer-section ul {
            font-size: 0.95em;
            margin: 0 0 10px 0;
            padding: 0;
            list-style: none;
        }

        .footer-section a {
            color: #ccc;
        }

        .footer-section a:hover {
            color: #ffffff;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body>
    <header class="navbar">
        <a href="index.php" class="logo">SUCO BAGAÇO</a>

        <div class="nav-links">
            <a href="index.php"><i class="fas fa-shopping-bag"></i> Loja</a>
            <a href="atendimentos.php"><i class="fas fa-concierge-bell"></i> Atendimentos</a>
            <a href="#" style="border-color: #f86504ff;"><i class="fas fa-question-circle"></i> Ajuda (FAQ)</a>
        </div>

        <div class="search-container">
            <input type="text" placeholder="Buscar pergunta...">
        </div>

        <div class="nav-icons">
            <a href="conta.php" title="Minha Conta"><i class="fas fa-user-circle"></i></a>
        </div>
    </header>

    <section class="page-hero">
        <h1>Central de Ajuda: Perguntas Frequentes</h1>
        <p>Encontre rapidamente respostas para suas dúvidas sobre compras, serviços e suporte.</p>
    </section>

    <div class="container">
        <section class="faq-section">
            <h2>Dúvidas Mais Comuns</h2>

            <div class="category-header" style="color: #f86504ff; font-size: 1.4em; font-weight: 700; margin-top: 30px; padding: 10px 0;">
                <i class="fas fa-shopping-cart" style="margin-right: 10px;"></i> Compras e Pedidos
            </div>

            <div class="accordion-item">
                <button class="accordion-button" aria-expanded="false">
                    Os sucos são naturais?
                    <span class="icon"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="accordion-content">
                    <p>Sim! Todos os nossos sucos são 100% naturais, feitos com frutas frescas e sem conservantes artificiais.</p>
                </div>
            </div>

            <div class="accordion-item">
                <button class="accordion-button" aria-expanded="false">
                    De onde vêm as frutas usadas nos sucos?
                    <span class="icon"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="accordion-content">
                    <p>Nosso estoque é abastecido por produtores locais certificados, garantindo qualidade e frescor.</p>
                </div>
            </div>

            <div class="accordion-item">
                <button class="accordion-button" aria-expanded="false">
                    Quais formas de pagamento são aceitas?
                    <span class="icon"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="accordion-content">
                    <p>Aceitamos Pix, Boleto Bancário e Cartões de Crédito (em até 12x sem juros em produtos selecionados) das bandeiras Visa, Mastercard, Elo e Amex.</p>
                </div>
            </div>

            <div class="category-header" style="color: #f86504ff; font-size: 1.4em; font-weight: 700; margin-top: 30px; padding: 10px 0;">
                <i class="fas fa-cogs" style="margin-right: 10px;"></i> Soluções Avançadas
            </div>

            <div class="accordion-item">
                <button class="accordion-button" aria-expanded="false">
                    Vocês entregam em todo o Brasil?
                    <span class="icon"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="accordion-content">
                    <p>Sim! Entregamos para todas as regiões do Brasil através de transportadoras e Correios.</p>
                </div>
            </div>

            <div class="accordion-item">
                <button class="accordion-button" aria-expanded="false">
                    Qual é o prazo de entrega?
                    <span class="icon"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="accordion-content">
                    <p>O prazo varia conforme sua região. Normalmente:

                        Sul/Sudeste: 2 a 5 dias úteis

                        , Centro-Oeste: 4 a 7 dias úteis

                        , Norte/Nordeste: 5 a 10 dias úteis</p>
                </div>
            </div>

            <div class="accordion-item">
                <button class="accordion-button" aria-expanded="false">
                    Como os sucos são transportados?
                    <span class="icon"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="accordion-content">
                    <p>Eles são embalados em caixas térmicas ou embalagens protegidas para evitar danos e manter a qualidade.</p>
                </div>
            </div>
        </section>

        <section style="text-align: center; margin-top: 50px; background: #ffe5cc; padding: 30px; border-radius: 10px; border: 1px solid #f86504ff;">
            <h3 style="color: black;">Não encontrou sua resposta?</h3>
            <p>Entre em contato diretamente com a nossa equipe de suporte para atendimento personalizado.</p>
            <a href="suporte.php" style="display: inline-block; background-color: #f86504ff; color: white; padding: 12px 30px; border-radius: 30px; font-weight: 600; margin-top: 15px;">
                Falar com Suporte <i class="fas fa-headset"></i>
            </a>
        </section>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const accordionButtons = document.querySelectorAll('.accordion-button');

            accordionButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const content = button.nextElementSibling;
                    const isActive = button.classList.contains('active');

                    accordionButtons.forEach(otherButton => {
                        if (otherButton !== button && otherButton.classList.contains('active')) {
                            otherButton.classList.remove('active');
                            otherButton.setAttribute('aria-expanded', 'false');
                            otherButton.nextElementSibling.style.maxHeight = null;
                        }
                    });

                    if (!isActive) {
                        button.classList.add('active');
                        button.setAttribute('aria-expanded', 'true');
                        content.style.maxHeight = content.scrollHeight + "px";
                    } else {
                        button.classList.remove('active');
                        button.setAttribute('aria-expanded', 'false');
                        content.style.maxHeight = null;
                    }
                });
            });
        });
    </script>

</body>

</html>