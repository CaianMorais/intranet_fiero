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
							<i class="fa-solid fa-clock fa-spin"></i> &nbsp;<span id="datetime"></span>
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

				{{-- SE NÃO TIVER LOGADO!! (É USUÁRIO) --}}
				@if (!auth()->check())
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
				{{-- SE TIVER LOGADO!! (É ADM) --}}
				@else
					@if($servicos)
						@foreach ($servicos as $servico)
							<div class="col-lg-2 col-md-4 col-sm-8 px-0">
								<div class="all_feature_color single_feature2 text-center">           
									<div class="witr_feature2 p-4" style="background-color: {{ $servico->cor_card_servico }};">					
										<div class="witr_fea2_icon_top">
										<a href="javascript:void()" class="edit-service-btn" data-id="{{ $servico->id }}" data-bs-toggle="modal" data-bs-target="#editService"><img src="{{ asset($servico->img_servico) }}" style="width:80px; height: 80px;"></a>	
										</div>
										<h3>
											<a href="javascript:void()" class="edit-service-btn" data-id="{{ $servico->id }}" data-bs-toggle="modal" data-bs-target="#editService">{{ $servico->nome_servico }}</a>
										</h3>
										<div class="witr_feature2_icon">					
											<img src="{{ asset($servico->img_servico) }}" style="width:150px; height:150px;">
										</div>
									</div>
								</div>
							</div>
						@endforeach
					@endif
				@endif

				{{-- BOTÃO DE ADICIONAR CASO ESTEJA LOGADO --}}
				@if(auth()->check())
				<div class="col-lg-2 col-md-4 col-sm-8 px-0">
					<div class="all_feature_color single_feature2 text-center">           
						<div class="witr_feature2 p-4" style="background-color:#616A6B;">					
							<div class="witr_fea2_icon_top">
							<a href="#" target="_blank" data-bs-toggle="modal" data-bs-target="#newService"><img src="{{ asset('images/plus.svg') }}" style="width:80px; height: 80px;"></a>	
							</div>
							<h3>
								<a href="#" target="_blank" data-bs-toggle="modal" data-bs-target="#newService">Adicionar</a>
							</h3>
							<div class="witr_feature2_icon">					
								<img src="{{ asset('images/plus.svg') }}" style="width:150px; height:150px;">
							</div>	
						</div>
					</div>
				</div>
				@endif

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

	@if (auth()->check())
	<!-- Modal de Adicionar-->
	<div class="modal fade" id="newService" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h1 class="modal-title fs-5" id="exampleModalLabel">Adicionar</h1>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form action="{{ route('servicos.store') }}" method="POST" enctype="multipart/form-data">
					@csrf
					<div class="modal-body">
						<div class="mb-1">
							<label for="nome_servico" class="form-label">Nome do serviço</label>
							<input type="text" class="form-control" id="nome_servico" name="nome_servico" required autocomplete="off">
						</div>
						<div class="mb-1">
							<label for="url_servico" class="form-label">URL do serviço</label>
							<input type="url" class="form-control" id="url_servico" name="url_servico" required autocomplete="off">
						</div>
						<div class="mb-1 row">
							<div class="col-auto">
								<label for="cor_card_servico" class="form-label">Cor do card</label>
								<input type="color" class="form-control form-control-color" id="cor_card_servico" name="cor_card_servico" value="#000" required>
							</div>
							<div class="col-auto">
								<label for="img_servico" class="form-label">Imagem do card (SVG)</label>
								<input class="form-control" type="file" id="img_servico" name="img_servico" accept=".svg" required>
							</div>
						</div>
						<div class="mt-5 justify-content-center">
							<h3><center>Atenção!</center></h3>
							<small style="color:red;"><center>* É recomendado uma cor escura e não muito vibrante para o card.</center></small>
							<small style="color:red;"><center>* É recomendado uma imagem em formato SVG de cor branca.</center></small>
						</div>
					</div>
					<div class="modal-footer">
						<button role="button" type="submit" class="btn btn-primary">Salvar</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	@endif
		
	@if (auth()->check() && isset($servico))
	<!-- Formulário de Exclusão -->
	<form action="{{ route("servicos.destroy", $servico->id ?? '') }}" id="deleteServiceForm" method="post" style="display: none;">
		@csrf
		@method('DELETE')
	</form>
	<!-- Modal de Edição -->
	<div class="modal fade" id="editService" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h1 class="modal-title fs-5" id="editModalLabel">Editar Serviço</h1>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form action="{{ route('servicos.update', $servico->id ?? '') }}" method="POST" enctype="multipart/form-data" id="editServiceForm">
					@csrf
					@method('PUT')
					<div class="modal-body">
						<input type="hidden" id="edit_servico_id" name="id">
						<div class="mb-1">
							<label for="edit_nome_servico" class="form-label">Nome do serviço</label>
							<input type="text" class="form-control" id="edit_nome_servico" name="nome_servico" required autocomplete="off">
						</div>
						<div class="mb-1">
							<label for="edit_url_servico" class="form-label">URL do serviço</label>
							<input type="url" class="form-control" id="edit_url_servico" name="url_servico" required autocomplete="off">
						</div>
						<div class="mb-1 row">
							<div class="col-auto">
								<label for="edit_cor_card_servico" class="form-label">Cor do card</label>
								<input type="color" class="form-control form-control-color" id="edit_cor_card_servico" name="cor_card_servico" required>
							</div>
							<div class="col-auto">
								<label for="edit_img_servico" class="form-label">Imagem do card (SVG)</label>
								<input class="form-control" type="file" id="edit_img_servico" name="img_servico" accept=".svg">
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<a role="button" class="btn btn-info" href="" target="_blank" id="accessServiceButton"><i class="fa-solid fa-up-right-from-square"></i> Acessar</a>
						<button type="button" id="deleteServiceButton" class="btn btn-danger"><i class="fa-solid fa-trash"></i> Excluir</button>
						<button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i> Salvar</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	@endif
	
	@if(auth()->check())
		<script src="{{ asset('js/servicos.js') }}"></script>
	@endif
	<script src="{{ asset('js/timer.js') }}"></script>
@endsection