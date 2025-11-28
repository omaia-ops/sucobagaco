<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabalhe Conosco</title>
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
            max-width: 1100px;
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
            background-color: transparent;
            border-radius: 5px;
            padding: 8px 12px;
            margin-left: 10px;
        }
        
        .nav-links .btn-register {
            background-color: #28a745;
            color: white;
        }
        
        .nav-links .btn-register:hover {
            background-color: #1e7e34;
            color: white;
            border-color: transparent;
        }

        .nav-links .btn-login {
            background-color: #ff0000ff;
            color: white;
        }
        
        .nav-links .btn-login:hover {
            background-color: #b30000ff;
            color: white;
            border-color: transparent;
        }
        

        .search-container {
            display: none;
        }
        
        .nav-icons {
            display: flex;
            align-items: center;
            gap: 20px;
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
            font-size: 3em;
            margin-bottom: 10px;
        }
        
        .page-hero p {
            font-size: 1.2em;
            opacity: 0.9;
        }

        .section-header {
            text-align: center;
            color: black;
            font-size: 2em;
            margin-bottom: 30px;
        }
        
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .benefit-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
            border-bottom: 4px solid #f86504ff;
        }
        
        .benefit-card i {
            font-size: 2.5em;
            color: #007bff;
            margin-bottom: 15px;
        }

        .benefit-card h4 {
            color: black;
            margin-top: 0;
            font-weight: 600;
        }
        
        .opportunities {
            background-color: #eaf4ff;
            padding: 40px;
            border-radius: 10px;
            margin-bottom: 50px;
        }

        .opportunity-list {
            list-style: none;
            padding: 0;
        }

        .opportunity-list li {
            background: white;
            margin-bottom: 10px;
            padding: 15px 20px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid #f86504ff;
            font-weight: 500;
        }

        .opportunity-list a {
            background-color: #28a745;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9em;
        }
        
        .opportunity-list a:hover {
            background-color: #1e7e34;
            color: white;
        }

        .application-form {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
        }

        .application-form label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #222;
        }

        .application-form input[type="text"],
        .application-form input[type="email"],
        .application-form input[type="file"],
        .application-form select {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            box-sizing: border-box;
        }

        .application-form input[type="file"] {
            padding: 5px;
        }
        
        .application-form button {
            margin-top: 25px;
            background-color: #f86504ff;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

        .application-form button:hover {
            background-color: #f86504ff;
        }

        .footer {
            background-color: #f86504ff;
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

        .footer-section h4 {
            font-size: 1.2em;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        .footer-section a {
            color: #ccc;
        }
    </style>
</head>

<body>
    <header class="navbar">
        <a href="index.php" class="logo">SUCO BAGAÇO</a>

        <div class="nav-links">
            <a href="loja.php"><i class="fas fa-shopping-bag"></i> Loja</a>
            <a href="atendimentos.php"><i class="fas fa-concierge-bell"></i> Atendimentos</a>
            <a href="faq.php"><i class="fas fa-question-circle"></i> Ajuda</a>
            
            <a href="cadatendente.php" class="btn-register"><i class="fas fa-user-plus"></i> Registrar Atendente</a>
            <a href="login.php" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login Atendente</a>
        </div>

        <div class="nav-icons">
            <a href="conta.php" title="Minha Conta"><i class="fas fa-user-circle"></i></a>
        </div>
    </header>

    <section class="page-hero">
        <h1>Faça Parte da Nossa Equipe</h1>
        <p>Junte-se à Zynk e construa sua carreira em um ambiente de inovação e crescimento.</p>
    </section>

    <div class="container">

        <section style="text-align: center; margin-bottom: 50px;">
            <h2 class="section-header">Cultura Focada em Resultados e Pessoas</h2>
            <p style="font-size: 1.1em; max-width: 800px; margin: 0 auto;">Valorizamos a colaboração, a busca incessante por aprendizado e a diversidade. Aqui, sua ideia move o negócio.</p>
        </section>

        <section>
            <h2 class="section-header">Benefícios para Nossos Colaboradores</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <i class="fas fa-laptop-code"></i>
                    <h4>Desenvolvimento Contínuo</h4>
                    <p>Acesso a cursos, workshops e certificações pagas pela empresa.</p>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-calendar-check"></i>
                    <h4>Horários Flexíveis</h4>
                    <p>Opções de trabalho híbrido ou remoto, promovendo o equilíbrio entre vida e trabalho.</p>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-heartbeat"></i>
                    <h4>Saúde Completa</h4>
                    <p>Plano de saúde e odontológico de primeira linha, além de programas de bem-estar.</p>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-money-check-alt"></i>
                    <h4>Remuneração Competitiva</h4>
                    <p>Salários acima da média do mercado e bônus por performance anual.</p>
                </div>
            </div>
        </section>
        
        <section class="opportunities">
            <h2 class="section-header" style="color: black; border-bottom: 3px solid #f86504ff; display: inline-block;">Oportunidades Disponíveis</h2>
            <ul class="opportunity-list">
                <li>
                    <span>Fornecedor Primário</span>
                    <a href="#application-form">Candidatar-se</a>
                </li>
                <li>
                    <span>Fornecedor Secundário</span>
                    <a href="#application-form">Candidatar-se</a>
                </li>
                <li>
                    <span>Fornecedor Terciário</span>
                    <a href="#application-form">Candidatar-se</a>
                </li>
                <li>
                    <span>Fornecedor Master</span>
                    <a href="#application-form">Candidatar-se</a>
                </li>
            </ul>
        </section>

    </div>
</body>
</html>