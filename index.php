<?php
// Não inclui o config.php ou a conexão aqui, apenas no salvar-livro.php
?>
<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Leitura</title>

	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<style>
		/* 1. Estilos de Fundo e Layout */
		body {
			background-image: url('imagens/fundo-biblioteca.jpg');
			background-size: cover;
			background-repeat: no-repeat;
			background-attachment: fixed;
			background-color: #f0f0f0;
			padding-top: 56px;
		}

		/* 2. Estilo para a Navbar: Fundo semi-transparente (Grafite Moderno) */
		.navbar.bg-dark-custom {
			background-color: rgba(33, 37, 41, 0.9) !important;
		}

		/* 3. Estilo para o Dropdown (Opacidade total para melhor leitura) */
		.dropdown-menu {
			background-color: #212529;
		}

		/* 4. Estilo para o Jumbotron/Hero (para a página inicial) */
		.hero-section {
			background-color: rgba(255, 255, 255, 0.85);
			border-radius: .5rem;

			/* NOVO: Ajuste de altura para diminuir a Hero Section e mostrar mais o fundo */
			max-height: 400px;
			overflow: hidden;
		}

		/* 5. Cor primária para botões de destaque (Azul Elétrico) */
		.btn-primary-custom,
		.btn-gallery-custom {
			background-color: #00A9FF;
			border-color: #00A9FF;
			font-weight: bold;
		}

		.btn-primary-custom:hover,
		.btn-gallery-custom:hover {
			background-color: #007bff;
			border-color: #007bff;
		}

		/* 6. Estilos do Carousel (Para a Galeria) */
		.carousel-item {
			height: 70vh;
			min-height: 400px;
			background: no-repeat center center scroll;
			-webkit-background-size: cover;
			-moz-background-size: cover;
			-o-background-size: cover;
			background-size: cover;
		}

		.carousel-caption {
			bottom: 20px;
			background-color: rgba(0, 0, 0, 0.7);
			padding: 10px 20px;
			border-radius: 5px;
			color: #fff;
		}
	</style>
</head>

<body>

	<nav class="navbar navbar-expand-lg bg-dark-custom fixed-top" data-bs-theme="dark">
		<div class="container-fluid">
			<a class="navbar-brand fw-bold" href="index.php"> 📚Leitura</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="navbarSupportedContent">

				<ul class="navbar-nav me-auto mb-2 mb-lg-0">
					<li class="nav-item">
						<a class="nav-link active" aria-current="page" href="index.php">Início</a>
					</li>

					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
							Livros
						</a>
						<ul class="dropdown-menu">
							<li><a class="dropdown-item" href="?page=listar-todos">📚Catálago Completo</a></li>
							<li>
								<hr class="dropdown-divider">
							</li>
							<li>
								<h6 class="dropdown-header">SUSPENSE</h6>
							</li>
							<li><a class="dropdown-item" href="?page=listar-ficcao">Explorar</a></li>
							<li>
								<hr class="dropdown-divider">
							</li>
							<li>
								<h6 class="dropdown-header">TERROR</h6>
							</li>
							<li><a class="dropdown-item" href="?page=listar-nao-ficcao">Explorar</a></li>
						</ul>
					</li>

					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
							Vendas
						</a>
						<ul class="dropdown-menu">
							<li><a class="dropdown-item" href="?page=cadastrar-venda">Cadastrar Venda</a></li>
							<li><a class="dropdown-item" href="?page=listar-venda">Listar Vendas</a></li>
						</ul>
					</li>

					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
							Administração
						</a>
						<ul class="dropdown-menu">
							<li>
								<h6 class="dropdown-header">Funcionários</h6>
							</li>
							<li><a class="dropdown-item" href="?page=cadastrar-funcionario">Cadastrar</a></li>
							<li><a class="dropdown-item" href="?page=listar-funcionario">Listar</a></li>
							<li>
								<hr class="dropdown-divider">
							</li>
							<li>
								<h6 class="dropdown-header">Clientes</h6>
							</li>
							<li><a class="dropdown-item" href="?page=cadastrar-cliente">Cadastrar</a></li>
							<li><a class="dropdown-item" href="?page=listar-cliente">Listar</a></li>
							<li>
								<hr class="dropdown-divider">
							</li>
							<li>
								<h6 class="dropdown-header">Livros (Gestão)</h6>
							</li>
							<li><a class="dropdown-item" href="?page=cadastrar-livro">Cadastrar</a></li>
							<li><a class="dropdown-item" href="?page=listar-livro">Listar</a></li>
						</ul>
					</li>

				</ul>

				<form class="d-flex" role="search" method="GET" action="index.php">
					<input type="hidden" name="page" value="buscar-livro">
					<input class="form-control me-2" type="search" name="busca" placeholder="Buscar Livro" aria-label="Search" />
					<button class="btn btn-outline-light" type="submit">Procurar</button>
				</form>
			</div>
		</div>
	</nav>

	<div class="container">
		<div class="row">
			<div class="col mt-4">
				<?php
				// Lógica de roteamento PHP
				switch (@$_REQUEST['page']) {

					//-- FUNCIONÁRIO --//
					case 'cadastrar-funcionario':
						include('cadastrar-funcionario.php');
						break;
					case 'listar-funcionario':
						include('listar-funcionario.php');
						break;
					case 'editar-funcionario':
						include('editar-funcionario.php');
						break;
					case 'salvar-funcionario':
						include('salvar-funcionario.php');
						break;


					//-- CLIENTE --//
					case 'cadastrar-cliente':
						include('cadastrar-cliente.php');
						break;
					case 'listar-cliente':
						include('listar-cliente.php');
						break;
					case 'editar-cliente':
						include('editar-cliente.php');
						break;
					case 'salvar-cliente':
						include('salvar-cliente.php');
						break;


					//-- LIVRO (GESTÃO) --//
					case 'cadastrar-livro':
						include('cadastrar-livro.php');
						break;
					case 'listar-livro':
						include('listar-livro.php');
						break;
					case 'editar-livro':
						include('editar-livro.php');
						break;
					case 'salvar-livro':
						include('salvar-livro.php');
						break;


					//-- BUSCA / CATÁLOGO --//
					case 'buscar-livro':
						$termo_busca = htmlspecialchars(@$_REQUEST['busca']);

						print "<div class='hero-section p-5 shadow-lg'>";
						print "<h2>Resultados da Busca por: '{$termo_busca}'</h2>";
						print "<p>Abaixo estão os livros encontrados em nosso catálogo.</p>";
						print "<hr>";
						print "<p><i>(Aqui você deve adicionar a lógica PHP para buscar no banco de dados e exibir os resultados reais)</i></p>";
						print "</div>";
						break;

					case 'listar-todos':
					case 'listar-ficcao':
					case 'listar-nao-ficcao':
						// Estas páginas compartilham a mesma estrutura de carrossel no seu código
				?>
						<h2 class="text-center mb-4 mt-1 fw-bold" style="color: #343a40;">
							<?php
							// Muda o título baseado na página
							if (@$_REQUEST['page'] == 'listar-todos') {
								echo "📚 Catálogo Completo";
							} elseif (@$_REQUEST['page'] == 'listar-ficcao') {
								echo "SUSPENSE";
							} else {
								echo "SUSPENSE";
							}
							?>
						</h2>
						<hr>
						<div id="modelosCarousel" class="carousel slide shadow-lg" data-bs-ride="carousel">

							<div class="carousel-indicators">
								<button type="button" data-bs-target="#modelosCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
								<button type="button" data-bs-target="#modelosCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
								<button type="button" data-bs-target="#modelosCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
								<button type="button" data-bs-target="#modelosCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
							</div>

							<div class="carousel-inner">
								<div class="carousel-item active" style="background-image: url('imagens/menina.png');">
									<div class="carousel-caption d-none d-md-block">
										<h5 class="display-5 fw-bold">A bruxa da colina</h5>
										<p>Uma obra de Tiago Miranda, reconhecido por seu trabalho marcante...</p>
										<a href="?page=detalhes-livro&id=feliz" class="btn btn-sm btn-gallery-custom">Ver Detalhes</a>
									</div>
								</div>
								<div class="carousel-item" style="background-image: url('imagens/zumbi.png');">
									<div class="carousel-caption d-none d-md-block">
										<h5 class="display-5 fw-bold">Plantas vs zumbi</h5>
										<p>uma obra de Tiago Miranda, reconhecido por seu trabalho marcante na literatura...</p>
										<a href="?page=detalhes-livro&id=omelhor" class="btn btn-sm btn-gallery-custom">Ver Detalhes</a>
									</div>
								</div>
								<div class="carousel-item" style="background-image: url('imagens/carro.png');">
									<div class="carousel-caption d-none d-md-block">
										<h5 class="display-5 fw-bold">Carro fantasma</h5>
										<p>Uma obra de Tiago Miranda, reconhecido por seu trabalho marcante na literatura...</p>
										<a href="?page=detalhes-livro&id=proativo" class="btn btn-sm btn-gallery-custom">Ver Detalhes</a>
									</div>
								</div>
							</div>
							<button class="carousel-control-prev" type="button" data-bs-target="#modelosCarousel" data-bs-slide="prev">
								<span class="carousel-control-prev-icon" aria-hidden="true"></span>
								<span class="visually-hidden">Anterior</span>
							</button>
							<button class="carousel-control-next" type="button" data-bs-target="#modelosCarousel" data-bs-slide="next">
								<span class="carousel-control-next-icon" aria-hidden="true"></span>
								<span class="visually-hidden">Próximo</span>
							</button>
						</div>
						<div class="mt-4 text-center">
							<p class="text-muted">Deslize para explorar mais livros. Clique em "Ver Detalhes" para mais informações.</p>
						</div>

				<?php
						break;


					case 'detalhes-livro':
						print "<h1 class='text-center mt-5 p-5' style='background-color: rgba(15, 14, 14, 0.8); border-radius: 5px;'>Página de Detalhes do Livro em Construção</h1>";
						break;


					//-- VENDA --//
					case 'cadastrar-venda':
						include('cadastrar-venda.php');
						break;
					case 'listar-venda':
						include('listar-venda.php');
						break;
					case 'editar-venda':
						include('editar-venda.php');
						break;
					case 'salvar-venda':
						include('salvar-venda.php');
						break;

					// Página Inicial (Hero Section)
					default:
						// ALTERAÇÃO: Diminuindo o padding (p-5 para p-3 e py-5 para py-3)
						print "<div class='p-3 mb-4 hero-section shadow-lg text-center'>";
						print "<div class='container-fluid py-3'>";
						print "<h1 class='display-4 fw-bold'>Sejam bem-vindos a sua biblioteca online</h1>";
						print "<p class='col-md-10 fs-5 mx-auto'>Um ambiente onde os livros transcendem letras e parágrafos, despertam a imaginação e escancaram as portas para um universo infinito de conhecimento. </p>";
						print "<a href='?page=listar-todos' class='btn btn-lg btn-primary-custom' type='button'>Ver Estoque</a>";
						print "</div>";
						print "</div>";
				}
				?>
			</div>
		</div>
	</div>

	<script type="text/javascript" src="js/bootstrap.bundle.min.js"></script>

	<script>
		document.addEventListener('DOMContentLoaded', function() {
			const togglePassword = document.getElementById('togglePassword');
			const senhaInput = document.getElementById('senha');
			const eyeIcon = document.getElementById('eyeIcon');

			if (togglePassword && senhaInput && eyeIcon) {
				togglePassword.addEventListener('click', function(e) {
					// Alterna o tipo de 'password' para 'text' e vice-versa
					const type = senhaInput.getAttribute('type') === 'password' ? 'text' : 'password';
					senhaInput.setAttribute('type', type);

					// Alterna o ícone do olho (de aberto para fechado e vice-versa)
					if (type === 'text') {
						eyeIcon.classList.remove('fa-eye');
						eyeIcon.classList.add('fa-eye-slash');
					} else {
						eyeIcon.classList.remove('fa-eye-slash');
						eyeIcon.classList.add('fa-eye');
					}
				});
			}
		});
	</script>

</body>

</html>