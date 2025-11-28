<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nós & Termos de Uso</title>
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
            display: none;
        }
        
        .nav-icons i {
            font-size: 20px;
            color: #f86504ff;
            cursor: pointer;
        }
        
 
        .nav-links .btn-register {
            background-color: #28a745; 
            color: white;
            border-radius: 5px;
            padding: 8px 12px;
            margin-left: 10px;
        }
        .nav-links .btn-login {
            background-color: #f80404ff; 
            color: white;
            border-radius: 5px;
            padding: 8px 12px;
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
            margin-bottom: 10px;
        }
        
        .page-hero p {
            font-size: 1.1em;
            opacity: 0.9;
        }
        
*/
        .internal-nav {
            text-align: center;
            margin-bottom: 40px;
            background: #ffffff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .internal-nav a {
            font-size: 1.1em;
            font-weight: 600;
            padding: 10px 20px;
            margin: 0 10px;
            border-bottom: 3px solid transparent;
        }
        
        .internal-nav a:hover, .internal-nav a.active {
            border-color: #f86504ff;
            color: #f86504ff;
        }

 
        .about-section {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 50px;
        }
        
        .about-section h2 {
            color: black;
            border-bottom: 3px solid #f86504ff;
            display: inline-block;
            padding-bottom: 5px;
            margin-bottom: 25px;
        }
        
        .about-section p {
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .mission-vision {
            display: flex;
            gap: 30px;
            margin-top: 30px;
        }
        
        .mission-vision div {
            flex: 1;
            padding: 20px;
            background: #eaf4ff;
            border-radius: 8px;
            border-left: 5px solid #f86504ff;
        }

        .mission-vision h4 {
            color: black;
            margin-top: 0;
        }

       
        .terms-section {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .terms-section h2 {
            color: black;
            border-bottom: 3px solid #f86504ff;
            display: inline-block;
            padding-bottom: 5px;
            margin-bottom: 25px;
        }
        
        .terms-section h3 {
            color: black;
            margin-top: 30px;
            border-left: 4px solid #f86504ff;
            padding-left: 10px;
        }
        
        .terms-section p, .terms-section li {
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .terms-section ul {
            padding-left: 25px;
        }
        
        .terms-section strong {
            color: #f86504ff;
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

        .footer-section h4 {
            font-size: 1.2em;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        .footer-section a {
            color: #ccc;
        }

      
        @media (max-width: 768px) {
            .mission-vision {
                flex-direction: column;
            }
        }
        
    </style>
</head>

<body>
    <header class="navbar">
        <a href="index.php" class="logo">SUCO BAGAÇO</a>

        <div class="nav-links">
            <a href="index.php"><i class="fas fa-shopping-bag"></i> Loja</a>
            <a href="atendimentos.php"><i class="fas fa-concierge-bell"></i> Atendimentos</a>
            <a href="trabaconos.php"><i class="fas fa-briefcase"></i> Carreira</a>
            
            <a href="cadatendente.php" class="btn-register"><i class="fas fa-user-plus"></i> Registrar Atendente</a>
            <a href="login.php" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login Atendente</a>
        </div>

        <div class="nav-icons">
            <a href="conta.php" title="Minha Conta"><i class="fas fa-user-circle"></i></a>
        </div>
    </header>

    <section class="page-hero">
        <h1>Transparência e Inovação</h1>
        <p>Conheça nossa história, valores e as regras que regem a nossa plataforma.</p>
    </section>

    <div class="container">
        <div class="internal-nav">
            <a href="#sobre-nos" class="active"><i class="fas fa-info-circle"></i> Sobre Nós</a>
            <a href="#termos-uso"><i class="fas fa-file-contract"></i> Termos de Uso</a>
        </div>

        <section class="about-section" id="sobre-nos">
            <h2><i class="fas fa-building"></i> Nossa História</h2>
            <p>
                A Zynk nasceu da fusão de duas visões: a excelência no comércio eletrônico e a vanguarda em soluções digitais. Desde 2018, nosso objetivo é oferecer uma experiência de compra segura e intuitiva, aliada a serviços de tecnologia de ponta para empresas que buscam a transformação digital.
            </p>
            <p> 
                Somos movidos pela inovação e pela satisfação do cliente, investindo continuamente em in rsegurança e no desenvolvimento de nossa equipe. Acreditamos que a tecnologia deve ser acessível e impulsionar o sucesso de todos.
            </p>

            <div class="mission-vision">
                <div>
                    <h4>Nossa Missão</h4>
                    <p>Facilitar a vida de nossos clientes oferecendo produtos de qualidade com a melhor experiência de compra e fornecendo soluções tecnológicas que garantam eficiência e crescimento empresarial.</p>
                </div>
                <div>
                    <h4>Nossa Visão</h4>
                    <p>Ser reconhecida como a plataforma líder que harmoniza e-commerce e serviços de tecnologia, definindo o padrão de excelência e confiabilidade no mercado digital.</p>
                </div>
            </div>
            
            <p style="margin-top: 30px; text-align: right;">Zynk: Inovação em cada clique.</p>
        </section>

        <section class="terms-section" id="termos-uso">
            <h2><i class="fas fa-gavel"></i> Termos e Condições de Uso</h2>
            <p style="font-style: italic;">
                Última atualização: Outubro de 2025. Ao acessar e utilizar este site, você concorda com os termos aqui estabelecidos.
            </p>

            <h3>1. Aceitação dos Termos</h3>
            <p>
                O acesso e o uso dos serviços oferecidos pela Zynk estão sujeitos à sua aceitação e conformidade com estes Termos de Uso. Caso não concorde com qualquer disposição destes termos, você não deve utilizar o site ou seus serviços.
            </p>

            <h3>2. Uso da Plataforma (E-commerce e Serviços)</h3>
            <ul>
                <li>O usuário deve ter **idade mínima de 18 anos** ou ser emancipado para realizar compras ou contratar serviços.</li>
                <li>É proibido o uso da plataforma para fins ilícitos, fraudulentos ou que violem os direitos de terceiros.</li>
                <li>A Zynk se reserva o direito de suspender ou encerrar o acesso de usuários que violem estes termos.</li>
            </ul>

            <h3>3. Propriedade Intelectual</h3>
            <p>
                Todo o conteúdo do site, incluindo textos, gráficos, logotipos, ícones, imagens e software, é de propriedade da Zynk ou de seus fornecedores de conteúdo, e é protegido por leis de direitos autorais e propriedade intelectual.
            </p>

            <h3>4. Limitação de Responsabilidade</h3>
            <p>
                A Zynknão se responsabiliza por perdas ou danos decorrentes do uso inadequado ou da incapacidade de uso do site e de seus serviços. Nossa responsabilidade está limitada ao valor pago pelo produto ou serviço adquirido.
            </p>

            <h3>5. Disposições Finais</h3>
            <p>
                Estes Termos de Uso são regidos pelas leis da República Federativa do Brasil. O foro eleito para dirimir quaisquer conflitos é o da Comarca de Curitiba, PR.
            </p>
        </section>

    </div>

</body>
</html>