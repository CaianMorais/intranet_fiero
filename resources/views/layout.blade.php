<!DOCTYPE html>
<html lang="pt-br" style="height: 100vh !important;">
<head>
		<meta charset="UTF-8">
		<meta http-equiv="x-ua-compatible" content="ie=edge">
		<title>Intranet FIERO</title>
		<meta name="description" content="">
		<meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon"  type="image/png" href="{{ asset('images/FIERO LOGO ICON.png') }}">		
        <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('venobox/venobox.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('css/plugin_theme_css.css') }}">       
		<link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
		<link rel="stylesheet" type="text/css" href="{{ asset('css/responsive.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('css/select2.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/virtual-select.min.css') }}">
        <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
<body class="d-flex flex-column" style="min-height: 100vh;">

    @if (session('toast_error'))
    <div class="toast-container position-fixed top-0 end-0 p-3 toast_delay">
        <div id="liveToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header border-danger">
                <strong class="me-auto text-danger">Erro</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                {{ session('toast_error') }}
            </div>
        </div>
    </div>
    @elseif (session('toast_success'))
    <div class="toast-container position-fixed top-0 end-0 p-3 toast_delay">
        <div id="liveToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header border-success">
                <strong class="me-auto text-success">Sucesso</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                {{ session('toast_success') }}
            </div>
        </div>
    </div>
    @endif

    {{-- CABEÇALHO --}}
    <div class="solutech-header-top" style="background-color: g;">
		<div class="container">
			<div class="row">
				<div class="col-xs-12 col-lg-12 col-xl-12 col-xxl-8 col-md-12 col-sm-12">
					<div class="top-address text-left">
						<p>
							<span><i class="fas fa-map-pin"></i>Coordenação de Tecnologia de Informação</span>
							<a href="mailto:coordenacao.ti@fiero.org.br"><i class="fas fa-envelope"></i>coordenacao.ti@fiero.org.br</a>
                            @if(auth()->check())
                            <span><i class="fa-solid fa-user"></i>{{ auth()->user()->name }}</span>
                            @endif
						</p>
					</div>
				</div>
				<!-- TOP RIGHT -->
				<div class="col-xs-12 col-lg-12 col-xl-12 col-xxl-4 col-md-12 col-sm-12">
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

    {{-- CONTEÚDO DA PÁGINA --}}
    <main class="flex-grow-1">
        @yield('content')
    </main>
    {{-- FIM CONTEÚDO DA PÁGINA --}}

    {{-- RODAPÉ --}}
    <footer style="margin-top: auto;">
        <div class="witrfm_area mt-5">
            <div class="footer-bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-9 col-md-9  col-sm-12">
                            <div class="copy-right-text">
                                <p>2024-2025 © Sistemas FIERO, desenvolvido por 
                                    @if (!auth()->check())
                                        <a href="{{route('intranet.admin')}}" style="text-decoration:none; color:#fff;">
                                            <strong>
                                                Coordenação de Tecnologia da Informação
                                            </strong>
                                        </a>
                                    @else
                                        <strong>
                                            Coordenação de Tecnologia da Informação
                                        </strong>
                                    @endif
                                    &nbsp;
                                    @if (auth()->check())
                                    <a style="text-decoration:none; color:#fff;" href="{{ route('intranet.logout') }}">
                                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                    </a>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3">				
                            <div class="footer-menu">
                                <ul class="text-right">
                                    <li><a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#aboutIntranet"><i title="Sobre o Intranet" class="fa-solid fa-circle-info"></i></a></li>
                                </ul> 				
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    {{-- FIM DO RODAPÉ --}}

    <!-- Modal -->
    <div class="modal fade" id="aboutIntranet" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Sobre o Intranet FIERO</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul>
                        <li><i class="fa-solid fa-network-wired"></i></i>&nbsp; Sistema interno da FIERO</li>
                        <li><i class="fa-brands fa-php"></i>&nbsp; Desenvolvido em Laravel com PHP 7.4.33</li>
                        <li><i class="fa-brands fa-html5"></i>&nbsp; Template gratuito <a target="_blank" href="https://www.templatemonster.com/pt-br/templates-de-site/189863.html">Solutech</a> </li>
                        <li><i class="fa-solid fa-terminal"></i>&nbsp; Dev: Caian Quirino</li>
                        <li><i class="fa-solid fa-pen-nib"></i>&nbsp; Intranet v.: 2.2.200625</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    {{-- Include All JS --}} 
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    {{-- popper.min.js importado antes do bootstrap.min.js --}}
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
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
    <script src="{{ asset('js/timer.js') }}"></script>
    <script src="{{ asset('js/select2.min.js') }}"></script>
    <script src="{{ asset('js/glpi.js') }}"></script>
    <script src="{{ asset('js/virtual-select.min.js') }}"></script>
    <script src="{{ asset('js/notificacoes.js') }}?v={{ filemtime(public_path('js/notificacoes.js')) }}"></script>
</body>
</html>