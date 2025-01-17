@extends('layout')

@section('content')
	@if ($notificacoes_ativas->isNotEmpty())
    <div class="toast-container position-fixed top-0 end-0 p-3 toast_delay">
        <div id="liveToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header border-success">
                <strong class="me-auto text-success">Nova mensagem</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                Você tem mensagens não lidas, acesse a aba "Avisos" para saber mais
            </div>
        </div>
    </div>
    @endif

	<style>
		.pagination svg.w-5, .pagination a[rel="prev"] svg, .pagination a[rel="next"] svg {
			width: 16px;
			height: 16px;
		}

		.pagination .relative.inline-flex.items-center {
			padding: 0.25rem 0.5rem;
			font-size: 0.875rem;
		}
	</style>

	<!-- solutech_serivce_bg_area -->
	<div class="solutech_serivce_area serivce_bg pt-2">
		<div class="container">	
			<div class="row">
				<div class="col-lg-12">
					{{-- INICIO CABEÇALHO COM MENU --}}
					@include('partials.header')
                	{{-- FIM DO CABEÇALHO COM MENU --}}
				</div>							
			</div>
			<div class="row service_top" style="margin-top: 28px !important;">
				{{-- INICIO CARD SERVICOS --}}

				{{-- SE NÃO TIVER LOGADO!! (É USUÁRIO) --}}
				@if (!auth()->check())
					@foreach ($servicos as $servico)
						@include('partials.card', ['servico' => $servico])
					@endforeach

				{{-- SE TIVER LOGADO!! (É ADM) --}}
				@else
					@foreach ($servicos as $servico)
						@include('partials.card', ['servico' => $servico])
					@endforeach
					
					{{-- CARD DE ADICIONAR (CASO LOGADO) --}}
					@include('partials.add_card')

				@endif

				{{-- FIM DO CARD SERVICOS --}}

			</div>
		</div>
	</div>

	{{-- INICIO DA ABA IMPRENSA --}}

	<div class="container">
		<div class="row">
			@include('partials.news', ['contador' => $contador, 'noticias' => $noticias])
		</div>
	</div>

	{{-- FIM DA ABA IMPRENSA--}}

	{{-- INICIO DOS MODALS --}}

	{{-- CASO LOGADO, RENDERIZA O MODAL DE ADICIONAR SERVIÇO --}}
	@if (auth()->check())
		@include('partials.modals.add_service_modal')

		{{-- PREPARA O MODAL DE EDIÇÃO PARA CONSULTA DE SERVIÇO NO BANCO --}}
		@if (isset($servico))
			@include('partials.modals.edit_del_service_modal', ['servico' => $servico])
		@endif
	@endif

	{{-- FIM DOS MODALS --}}
	
	{{-- CASO LOGADO, INICIA SCRIPTS PARA CONSULTA DOS MODALS --}}
	@if(auth()->check())
		<script src="{{ asset('js/servicos.js') }}"></script>
	@endif
	
@endsection