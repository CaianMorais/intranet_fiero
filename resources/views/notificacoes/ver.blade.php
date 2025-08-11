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
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12 col-xs-12">
            <div class="witr_section_title mt-4 mb-4">
                <div class="witr_section_title_inner text-center">
                    <h2>Visualização - #{{ $notificacao->id }}</h2>				
                </div>
            </div>
            {{-- AUTOR --}}
            <h3>Detalhes</h3>
            <div>
                <span><i class="fa-solid fa-user"></i> Publicado por: Coordenação de Tecnologia da Informação</span>
            </div>
            {{-- DATA DE CRIAÇÃO --}}
            <div>
                <span><i class="fa-solid fa-calendar-days"></i> Criado em: {{ date_format($notificacao->created_at,'d/m/y H:i:s') }}</span>
            </div>
            {{-- ASSUNTO --}}
            <div>
                <span><i class="fa-solid fa-quote-left"></i> Assunto: <strong>{{ $notificacao->assunto }}</strong></span>
            </div>
            {{-- CONTAGEM DE VISUALIZAÇÕES --}}
            @if(auth()->check())
            <div>
                <span><i class="fa-solid fa-eye"></i> Visualizações: <strong>{{ $notificacao->visualizacoes }}</strong></span>
            </div>
            @endif

            {{-- MENSAGEM --}}
            <h3 class="mt-4">Mensagem</h3>
            <div>
                {!! $notificacao->mensagem !!}
            </div>

            {{-- VOLTAR --}}
            <div class="text-end">
                <a role="button" href="javascript:void(0);" onClick="history.back()" class="btn btn-primary">Voltar</a>
            </div>
        </div>
        
    </div>
</div>

@endsection