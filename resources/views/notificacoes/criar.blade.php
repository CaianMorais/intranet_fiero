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
            {{-- INICIO CRIAR NOTIFICACAO --}}
            @include('partials.notificacoes.form_notificacao')
            {{-- FIM CRIAR NOTIFICACAO --}}
    </div>
</div>

<div class="container mt-4">
        {{-- INICIO DA TABELA DE NOTIFICACOES --}}
        @include('partials.notificacoes.table', ['notificacoes' => $notificacoes])
        {{-- FIM DA TABELA DE NOTIFICACOES --}}
</div>

{{-- CRIANDO VARIAVEIS GLOBAIS PRO notificacoes.js --}}
<script>
    const cidadesData = @json($cidades);
    const unidadesData = @json($unidades);
</script>

@endsection