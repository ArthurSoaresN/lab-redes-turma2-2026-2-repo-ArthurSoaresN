<!DOCTYPE html>
<html class="no-js" lang="pt-BR" dir="ltr">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<title>{{ config('app.name', 'TerraDrop') }} — Portal de Acervo Digital e Solicitações Cartográficas</title>

		@if( config('app.debug') !== true )
			<meta http-equiv="Content-Security-Policy" content="base-uri 'self'; default-src 'self' 'nonce-{{ app( 'aimeos.context' )->get()->nonce() }}'; {{ config( 'shop.csp.frontend', 'style-src \'unsafe-inline\' \'self\'; img-src \'self\' data:; frame-src https://www.youtube.com https://player.vimeo.com' ) }}">
		@endif

		<link type="text/css" rel="stylesheet" href="{{ asset('vendor/shop/themes/default/app.css?v=' . config( 'shop.version', 1 ) ) }}">
		<link type="text/css" rel="stylesheet" href="{{ asset('vendor/shop/themes/default/aimeos.css?v=' . config( 'shop.version', 1 ) ) }}">

		@yield('aimeos_header')

		<style nonce="{{ app( 'aimeos.context' )->get()->nonce() }}">
			:root {
				@foreach( app( 'aimeos.context' )->get()->locale()->getSiteItem()->getConfigValue( 'theme/default', [] ) as $key => $value )
					{{ $key }}: {{ $value }};
				@endforeach
				--ai-bg: #ffffff;
				--ai-bg-alt: #f7f5ef;
				--ai-primary: #0f2537;
				--ai-primary-alt: #1f6f5b;
				--ai-secondary: #3a5164;
				--ai-success: #1f6f5b;
				--ai-radius: 10px;
			}
			.navbar-top {
				background: #0f2537 !important;
				border-bottom: 3px solid #1f6f5b;
				padding: 0.65rem 1.25rem;
			}
			.navbar-top .navbar-brand {
				display: inline-flex;
				align-items: center;
				gap: 0.65rem;
				color: #ffffff !important;
				font-weight: 800;
				font-size: 1.2rem;
				letter-spacing: -0.02em;
			}
			.navbar-top .nav-link,
			.navbar-top .catalog-filter-tree .cat-link,
			.navbar-top .basket-mini-main {
				color: #eef5f7 !important;
			}
			.btn-primary {
				background-color: #1f6f5b !important;
				border-color: #1f6f5b !important;
				color: #ffffff !important;
			}
			.btn-primary:hover {
				background-color: #155343 !important;
				border-color: #155343 !important;
			}
			footer {
				background: #0f2537 !important;
				color: #cad7e1 !important;
				border-top: 3px solid #1f6f5b;
			}
			footer h2, footer a, footer p {
				color: #eef5f7 !important;
			}
			footer a:hover {
				color: #7ee2c6 !important;
			}
			.td-hero {
				background: linear-gradient(135deg, #0f2537 0%, #173a4f 58%, #1f6f5b 100%);
				color: #ffffff;
				padding: 3rem 1.25rem;
				border-bottom: 1px solid #dfe5e8;
			}
			.td-hero-badge {
				display: inline-block;
				font-size: 0.78rem;
				font-weight: 700;
				text-transform: uppercase;
				letter-spacing: 0.08em;
				color: #7ee2c6;
				margin-bottom: 0.6rem;
			}
			.td-hero h1 {
				font-size: clamp(1.75rem, 3vw, 2.5rem);
				font-weight: 800;
				margin-bottom: 0.75rem;
				color: #ffffff;
			}
			.td-hero p {
				max-width: 720px;
				color: #dbe7ee;
				font-size: 1.05rem;
				margin-bottom: 1.4rem;
			}
			.td-hero-actions {
				display: flex;
				flex-wrap: wrap;
				gap: 0.75rem;
			}
			.td-btn-light {
				background: #ffffff;
				color: #0f2537 !important;
				font-weight: 700;
				padding: 0.65rem 1.2rem;
				border-radius: 8px;
				display: inline-block;
			}
			.td-btn-outline {
				border: 1.5px solid rgba(255,255,255,0.45);
				color: #ffffff !important;
				font-weight: 600;
				padding: 0.65rem 1.2rem;
				border-radius: 8px;
				display: inline-block;
			}
			.td-section-title {
				color: #0f2537;
				font-weight: 800;
				margin: 2rem 0 0.35rem;
			}
			.td-section-sub {
				color: #3a5164;
				margin-bottom: 1rem;
			}
			.td-band-alt {
				background: #f7f5ef;
				padding: 1.5rem 0 2.5rem;
				border-top: 1px solid #dfe5e8;
				border-bottom: 1px solid #dfe5e8;
			}
		</style>

		<link rel="icon" type="image/svg+xml" href="{{ asset('aimeos/terradrop/icon.svg') }}">

		<link rel="preload" href="{{ asset('vendor/shop/themes/default/assets/roboto-condensed-v19-latin-regular.woff2') }}" as="font" type="font/woff2" crossorigin>
		<link rel="preload" href="{{ asset('vendor/shop/themes/default/assets/roboto-condensed-v19-latin-700.woff2') }}" as="font" type="font/woff2" crossorigin>
		<link rel="preload" href="{{ asset('vendor/shop/themes/default/assets/bootstrap-icons.woff2') }}" as="font" type="font/woff2" crossorigin>
	</head>
	<body class="{{ $page ?? '' }}">
		<nav class="navbar navbar-expand-md navbar-top">
			<a class="navbar-brand" href="/" title="TerraDrop — Início">
				<img src="{{ asset('aimeos/terradrop/icon.svg') }}" height="32" width="32" alt="TerraDrop">
				<span>TerraDrop</span>
			</a>

			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-top" aria-controls="navbar-top" aria-expanded="false" aria-label="Alternar navegação">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbar-top">
				@yield('aimeos_head_nav')
			</div>

			@yield('aimeos_head_locale')
			@yield('aimeos_head_search')

			<ul class="navbar-nav">
				@if (Auth::guest() && config('app.shop_registration'))
					<li class="nav-item register"><a class="nav-link" href="{{ airoute( 'register' ) }}" title="Cadastrar"><span class="name">Cadastrar</span></a></li>
				@endif
				@if (Auth::guest())
					<li class="nav-item login"><a class="nav-link" href="{{ airoute( 'login' ) }}" title="Entrar"><span class="name">Entrar</span></a></li>
				@else
					<li class="nav-item login profile dropdown">
						<a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-expanded="false" title="Minha Conta"><span class="name">Minha Conta</span> <span class="caret"></span></a>
						<ul class="dropdown-menu dropdown-menu-end" role="menu">
							<li class="dropdown-item"><a class="nav-link" href="{{ airoute( 'aimeos_shop_account' ) }}"><span class="name">Perfil e Downloads</span></a></li>
							<li class="dropdown-item"><a class="nav-link" href="/admin"><span class="name">Painel de Gestão</span></a></li>
							<li class="dropdown-item"><form id="logout" action="{{ airoute( 'logout' ) }}" method="POST">{{ csrf_field() }}<button class="nav-link"><span class="name">Sair</span></button></form></li>
						</ul>
					</li>
				@endif
			</ul>

			@yield('aimeos_head_basket')
		</nav>

		<div class="content">
			@yield('aimeos_stage')
			<main>
				@yield('aimeos_body')
				@yield('content')
			</main>
		</div>

		<footer>
			<div class="container-fluid py-4">
				<div class="row">
					<div class="col-md-8">
						<div class="row">
							<div class="col-sm-6 footer-left">
								<div class="footer-block">
									<h2 class="pb-2">INFORMAÇÕES E NORMAS</h2>
									<p><a href="https://arthursoaresn.github.io/lab-redes-turma2-2026-2-repo-ArthurSoaresN/#solucao" target="_blank" rel="noopener noreferrer">Normas de Uso do Acervo</a></p>
									<p><a href="https://arthursoaresn.github.io/lab-redes-turma2-2026-2-repo-ArthurSoaresN/#implantacao" target="_blank" rel="noopener noreferrer">Política de Privacidade</a></p>
									<p><a href="https://arthursoaresn.github.io/lab-redes-turma2-2026-2-repo-ArthurSoaresN/#demonstracao" target="_blank" rel="noopener noreferrer">Cancelamento de Solicitações</a></p>
								</div>
							</div>
							<div class="col-sm-6 footer-center">
								<div class="footer-block">
									<h2 class="pb-2">LABORATÓRIO</h2>
									<p><a href="https://arthursoaresn.github.io/lab-redes-turma2-2026-2-repo-ArthurSoaresN/#treinamento" target="_blank" rel="noopener noreferrer">Contato e Atendimento</a></p>
									<p><a href="https://arthursoaresn.github.io/lab-redes-turma2-2026-2-repo-ArthurSoaresN/#solucao" target="_blank" rel="noopener noreferrer">Sobre o Laboratório</a></p>
									<p><a href="https://arthursoaresn.github.io/lab-redes-turma2-2026-2-repo-ArthurSoaresN/" target="_blank" rel="noopener noreferrer">Apresentação do Projeto</a></p>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-4 footer-right">
						<div class="footer-block">
							<a class="logo d-inline-flex align-items-center gap-2 mb-2" href="/" title="TerraDrop">
								<img src="{{ asset('aimeos/terradrop/icon.svg') }}" height="32" width="32" alt="TerraDrop">
								<strong style="font-size:1.15rem;color:#ffffff;">TerraDrop</strong>
							</a>
							<p style="font-size:0.9rem;opacity:0.9;">Portal Oficial de Acervo Digital e Solicitações Cartográficas e Táteis.<br>Campus Professor Alberto Carvalho · Arthur Soares Santana.</p>
						</div>
					</div>
				</div>
			</div>
		</footer>

		<a id="toTop" class="back-to-top" href="#" title="Voltar ao topo">
			<div class="top-icon"></div>
		</a>

		<script src="{{ asset('vendor/shop/themes/default/app.js?v=' . config( 'shop.version', 1 ) ) }}"></script>
		<script src="{{ asset('vendor/shop/themes/default/aimeos.js?v=' . config( 'shop.version', 1 ) ) }}"></script>
	</body>
</html>
