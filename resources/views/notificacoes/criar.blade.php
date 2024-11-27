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
    </div>
</div>

<div class="container">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12 col-xs-12">
        <form action="{{ route('notificacao.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="mensagem" id="mensagem">
            <input type="hidden" name="sigla_cidade" id="sigla_cidade">
            <input type="hidden" name="siglas_unidade[]" id="siglas_unidade">    
        <h3 for="editor">Mensagem</h3>
            <div id="editor">
                <p><strong>Escreva aqui mensagem da notificação para as unidades selecionadas</strong></p>
                <p><br /></p>
            </div>
            <div class="row mt-2">
                <span>Selecione os destinatários dessa mensagem</span>
            </div>
            <div id="cidadesSelect"></div>
            <div id="unidadesSelect"></div>
            <div class="mt-4 text-end">
                <button type="submit" class="btn btn-primary">Criar notificação</button>
            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('css/virtual-select.min.css') }}">
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
<script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
<script src="{{ asset('js/virtual-select.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>


<script>
    $(document).ready(function() {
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
            theme:'snow'
        });

        $('form').on('submit', function (e) {
            // Preencher os campos ocultos
            //e.preventDefault();
            $('#mensagem').val(quill.root.innerHTML);
            $('#sigla_cidade').val(document.querySelector('#cidadesSelect').value);
            const unidadesSelecionadas = document.querySelector('#unidadesSelect').value;
            $('#siglas_unidade').val(JSON.stringify(unidadesSelecionadas));
            console.log($('#mensagem').val());
            console.log($('#sigla_cidade').val());
            console.log(unidadesSelecionadas);
            

            // Verificar se os campos estão preenchidos corretamente
            if (!$('#mensagem').val() || !$('#sigla_cidade').val() || !$('#siglas_unidade').val()) {
                e.preventDefault();
                alert('Preencha todos os campos antes de enviar!');
            }
        });
    });
</script>

@endsection