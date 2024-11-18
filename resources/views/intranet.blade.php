@extends('layout')

@section('content')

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
	<div class="solutech_serivce_area serivce_bg pt-5">
		<div class="container">	
			<div class="row">
				<div class="col-lg-12">
					<div class="witr_section_title">
						<div class="witr_section_title_inner text-start">
							<h3>INTRANET</h3>
							<div class="top-right-menu">
								<ul class="social-icons text-right text_m_center">
									<li><a style="color:gray" href="{{route('intranet.home')}}"><i class="fa-solid fa-house"></i> Início</a></li>
									<li><a style="color:gray" href="https://portal.fiero.org.br" target="_blank"><i class="fa-regular fa-newspaper"></i> Portal</a></li>
									<li><a style="color:gray" href="https://outlook.office.com/owa/fiero.org.br" target="_blank"><i class="fa-solid fa-envelope"></i> Webmail</a></li>
									<li><a style="color:gray" href="http://suporte.fiero.org.br/ramal/" target="_blank"><i class="fa-solid fa-address-card"></i> Ramais</a></li>
									<li><a style="color:gray" href="{{route('intranet.encontrar')}}"><i class="fa-solid fa-location-dot"></i> Endereço Unidades</a></li>
								</ul>
							</div>
						</div>
					</div>
				</div>							
			</div>
			<div class="row service_top">
				{{-- CARD SERVICOS --}}

				@foreach ($servicos as $servico)
					<div class="col-lg-2 col-md-4 col-sm-8 px-0">
						<div class="all_feature_color single_feature2 text-center">           
							<div class="witr_feature2 p-4" style="background-color: {{ $servico->cor_card_servico }};">					
								<div class="witr_fea2_icon_top">
								<a href="{{ $servico->url_servico }}" target="_blank"><img src="{{ asset($servico->img_servico) }}" style="width:80px; height: 80px;"></a>	
								</div>
								<h3>
									<a href="{{ $servico->url_servico }}" target="_blank">{{ $servico->nome_servico }}</a>
								</h3>
								<div class="witr_feature2_icon">					
									<img src="{{ asset($servico->img_servico) }}" style="width:150px; height:150px;">
								</div>	
							</div>
						</div>
					</div>
				@endforeach
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row">
			<div class="witr_section_title_inner text-start">
				<h3>IMPRENSA</h3>
			</div>
			
			<div class="col-lg-12 col-md-12 col-sm-12">
				@if($contador > 0)
				@foreach($noticias as $noticia)
				@if($noticia->casa == 1)

					<div class="card my-3">
						<div class="card-body">
							<div class="d-flex gap-5">
								<h5>{{strtoupper(strftime('%d/%b/%Y', strtotime($noticia->dtpublicacao)))}}</h5>
								<span><a href='http://portal.fiero.org.br/imprensa/noticia/{{strftime('%Y', strtotime($noticia->dtpublicacao))}}/{{strftime('%m', strtotime($noticia->dtpublicacao))}}/noticia-sistema-fiero/{{$noticia->codigo}}'>
									{{$noticia->destaque}} 
								</a></span>
							</div>
						</div>
					</div>

				@elseif($noticia->casa == 2)

					<div class="card my-3">
						<div class="card-body">
							<div class="d-flex gap-5">
								<h5>{{strtoupper(strftime('%d/%b/%Y', strtotime($noticia->dtpublicacao)))}}</h5>
								<span><a href='http://portal.fiero.org.br/sesi/imprensa/noticia/{{strftime('%Y', strtotime($noticia->dtpublicacao))}}/{{strftime('%m', strtotime($noticia->dtpublicacao))}}/noticia-sesi/{{$noticia->codigo}}'>
									{{$noticia->destaque}} 
								</a></span>
							</div>
						</div>
					</div>

				@elseif($noticia->casa == 3)

					<div class="card my-3">
						<div class="card-body">
							<div class="d-flex gap-5">
								<h5>{{strtoupper(strftime('%d/%b/%Y', strtotime($noticia->dtpublicacao)))}}</h5>
								<span><a href='http://portal.fiero.org.br/senai/imprensa/noticia/{{strftime('%Y', strtotime($noticia->dtpublicacao))}}/{{strftime('%m', strtotime($noticia->dtpublicacao))}}/noticia-senai/{{$noticia->codigo}}'>
									{{$noticia->destaque}} 
								</a></span>
							</div>
						</div>
					</div>

				@elseif($noticia->casa == 4)

					<div class="card my-3">
						<div class="card-body">
							<div class="d-flex gap-5">
								<h5>{{strtoupper(strftime('%d/%b/%Y', strtotime($noticia->dtpublicacao)))}}</h5>
								<span><a href='http://portal.fiero.org.br/iel/imprensa/noticia/{{strftime('%Y', strtotime($noticia->dtpublicacao))}}/{{strftime('%m', strtotime($noticia->dtpublicacao))}}/noticia-iel/{{$noticia->codigo}}'>
									{{$noticia->destaque}} 
								</a></span>
							</div>
						</div>
					</div>

				@endif
				@endforeach

				<div class="pagination d-flex justify-content-center">
					{{ $noticias->onEachSide(2)->links('pagination::bootstrap-4') }}
                </div>

				@else
				<center>
					<strong>NENHUM RESULTADO ENCONTRADO.</strong>
				</center>
				@endif

			</div>
		</div>
	</div>
		
@endsection