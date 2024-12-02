@extends('layout')

@section('content')

<div class="solutech_serivce_area serivce_bg pt-5">
    <div class="container">	
        <div class="row">
        <div class="col-lg-12">
                {{-- INICIO CABEÇALHO COM MENU --}}
                @include('partials.header')
                {{-- FIM DO CABEÇALHO COM MENU --}}
            </div>
        </div>
        <div class="witr_section_title mt-4">
            <div class="witr_section_title_inner text-center">
                <h2>Criar notificação</h2>				
            </div>
        </div>
        <form action="{{ route('notificacao.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="mensagem" id="mensagem">
            <input type="hidden" name="sigla_cidade" id="sigla_cidade">
            <input type="hidden" name="siglas_unidade[]" id="siglas_unidade">    
            <input type="hidden" name="autor" value="{{ auth()->user()->name }}" id="autor">

            <h3 for="assunto">Assunto</h3>
            <input name="assunto" id="assunto" class="form-control" placeholder="Assunto da notificação">
            
            <br>

            <h3 for="editor">Mensagem</h3>
            <div id="editor" style="background-color:#fff;">
            </div>

            <br>

            <h3>Selecione os destinatários desta mensagem</h3>
            <div id="cidadesSelect"></div>
            <div id="unidadesSelect"></div>
            <div class="mt-4 text-end">
                <button type="submit" class="btn btn-primary">Criar notificação</button>
            </div>
        </form>
    </div>
</div>

<div class="container mt-4">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12 col-xs-12">
        
    </div>
</div>

<div class="container mt-4">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12 col-xs-12">
        <div class="witr_section_title">
            <div class="witr_section_title_inner text-center">
                <h2>Gerenciar notificações &nbsp; 
                    <a type="button" data-bs-toggle="tooltip" data-bs-placement="top"
                    data-bs-custom-class="custom-tooltip"
                    data-bs-title="A tabela mostrará sempre os publicados acima e ordenados do mais recente para o mais antigo">
                        <i class="fa-solid fa-circle-info"></i>
                    </a>
                </h2>
            </div>
        </div>
            <table class="table table-bordered table-responsive table-striped" id="tabelaNotificacoes">
                <thead>
                    <tr>
                        <th class="text-center"><strong>ID</strong></th>
                        <th class="text-center"><strong>Criado em</strong></th>
                        <th class="text-center"><strong>Assunto</strong></th>
                        <th class="text-center"><strong>Autor</strong></th>
                        <th class="text-center"><strong>Alvo</strong></th>
                        <th class="text-center"><strong>Publicado?</strong></th>
                        <th class="text-center"><strong>Ação</strong></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($notificacoes as $notificacao)
                    <tr>
                        <th class="text-center"><a href="{{ route('notificacoes.view', $notificacao->id) }}">{{ $notificacao->id }}</a></th>
                        <th class="text-center">{{ date_format($notificacao->created_at,'d/m/y H:i:s') }}</th>
                        <th class="text-center"><a href="{{ route('notificacoes.view', $notificacao->id) }}">{{ $notificacao->assunto }}</a></th>
                        <th class="text-center">{{ $notificacao->autor }}</th>
                        <th class="text-center">
                            <ul>
                                @foreach ($notificacao->notificacoes_alvo as $alvo)
                                <li>{{ $alvo->alvo }}</li>
                                @endforeach
                            </ul>
                        </th>
                        @if($notificacao->publicado == true)
                        <th class="text-center">Sim</th>
                        <th class="text-center"><a href="{{ route('notificacao.atualizar', $notificacao->id) }}"><i title="Despublicar" class="fa-solid fa-eye-slash" style="color: #fe9595;"></i></a></th>
                        @else
                        <th class="text-center">Não</th>
                        <th class="text-center"><a href="{{ route('notificacao.atualizar', $notificacao->id) }}"><i title="Publicar" class="fa-solid fa-eye" style="color: #00b881;"></i></a></th>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination d-flex justify-content-center">
                {{ $notificacoes->onEachSide(2)->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('css/virtual-select.min.css') }}">
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
<script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
<script src="{{ asset('js/virtual-select.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<script>
    $(document).ready(function() {
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
        VirtualSelect.init({
            ele: '#cidadesSelect',
            multiple: false,
            required: true,
            placeholder: 'Cidade',
            options: [
                @foreach ($cidades as $cidade)
                { label: "{{ $cidade->nome_cidade }}", value: "{{ $cidade->sigla_cidade }}" },
                @endforeach
            ]
        });
        VirtualSelect.init({
            ele: '#unidadesSelect',
            multiple: true,
            required: true,
            placeholder: 'Unidade',
            options: [
                @foreach ($unidades as $unidade)
                { label: "{{ $unidade->nome_unidade }}", value: "{{ $unidade->sigla_unidade }}" },
                @endforeach
            ]
        });
        const quill = new Quill('#editor', {
            theme:'snow',
            placeholder: 'Escreva a mensagem aqui, abaixo defina para quais unidades e em qual cidade essa mensagem será distribuída.'
        });

        $('form').on('submit', function (e) {
            // e.preventDefault();

            $('#mensagem').val(quill.root.innerHTML);
            $('#sigla_cidade').val(document.querySelector('#cidadesSelect').value);
            const unidadesSelecionadas = document.querySelector('#unidadesSelect').getSelectedOptions();
            $('#siglas_unidade').val(JSON.stringify(unidadesSelecionadas.map(u => u.value)));
            $('#assunto').val(document.querySelector('#assunto').value);
            $('#autor').val(document.querySelector('#autor').value);

            // console.log($('#mensagem').val());
            // console.log($('#sigla_cidade').val());
            // console.log($('#siglas_unidade').val());
            

            // Verificar se os campos estão preenchidos corretamente
            if (!$('#mensagem').val() || !$('#sigla_cidade').val() || !$('#siglas_unidade').val()) {
                e.preventDefault();
                alert('Preencha todos os campos antes de enviar!');
            }
        });
    });
</script>

@endsection