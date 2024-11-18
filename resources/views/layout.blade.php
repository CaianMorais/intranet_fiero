<!DOCTYPE html>
<html lang="pt-br">
<head>
		<meta charset="UTF-8">
		<meta http-equiv="x-ua-compatible" content="ie=edge">
		<title>Intranet FIERO</title>
		<meta name="description" content="">
		<meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon"  type="image/png" href="{{ asset('images/favicon.png') }}">		
        <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('venobox/venobox.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('css/plugin_theme_css.css') }}">       
		<link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
		<link rel="stylesheet" type="text/css" href="{{ asset('css/responsive.css') }}">
    </head>
<body>
    {{-- CABEÇALHO --}}
    <div class="solutech-header-top" style="background-color: g;">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-xl-8 col-md-8">
					<div class="top-address text-left">
						<p>
							<span><i class="fas fa-map-pin"></i>Coordenação de Tecnologia de Informação</span>
							<a href="#"><i class="fas fa-envelope"></i>supervisao.ti@fiero.org.br</a>
						</p>
					</div>
				</div>
				<!-- TOP RIGHT -->
				<div class="col-xs-12 col-lg-4 col-xl-4 col-md-4 col-sm-12 ">
					<div class="top-right-menu">
						<ul class="social-icons text-right text_m_center">
							<li><a href="https://portal.fiero.org.br" target="_blank"><img src="{{ asset('images/FIERO_sem_assinatura_negativa.svg') }}" style="width:60px; height: 15px;"></a></li>
							<li><a href="https://portal.fiero.org.br/sesi" target="_blank"><img src="{{ asset('images/SESI_sem_assinatura_negativa.svg') }}" style="width:60px; height: 15px;"></a></li>
							<li><a href="https://portal.fiero.org.br/senai" target="_blank"><img src="{{ asset('images/SENAI_sem_assinatura_negativa.svg') }}" style="width:60px; height: 15px;"></a></li>
							<li><a href="https://portal.fiero.org.br/iel" target="_blank"><img src="{{ asset('images/IEL_sem_assinatura_negativa.svg') }}" style="width:60px; height: 15px;"></a></li>
						</ul>
					</div>
				</div>	
			</div>		
		</div>
	</div>

    {{-- FIM DO CABEÇALHO --}}
    @yield('content')
    {{-- CONTEÚDO DA PÁGINA --}}

    {{-- RODAPÉ --}}
    <div class="witrfm_area mt-5">
        <div class="footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9 col-md-9  col-sm-12">
                        <div class="copy-right-text">
                            <p>2024-2025 © Sistemas FIERO, desenvolvido por <strong>Coordenação de Tecnologia da Informação</strong>.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3">				
                        <div class="footer-menu">
                            <ul class="text-right">
                                <li><a href="#">Open Source</a></li>
                            </ul> 				
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- FIM DO RODAPÉ --}}

    {{-- Include All JS --}} 
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('js/slick.min.js') }}"></script>
    <script src="{{ asset('js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('venobox/venobox.js') }}"></script>
    <script src="{{ asset('js/theme-pluginjs.js') }}"></script>
    <script src="{{ asset('js/jquery.meanmenu.js') }}"></script>
    <script src="{{ asset('js/ajax-mail.js') }}"></script>		
    <script src="{{ asset('js/map.js') }}"></script>		
    <script src="{{ asset('js/theme.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>