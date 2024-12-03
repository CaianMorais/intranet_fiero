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
    <div class="witr_section_title mt-4 mb-4">
            <div class="witr_section_title_inner text-center">
                <h2>Notificações</h2>
                @if (auth()->check())
                <div class="text-end">
                    <a role="button" href="{{ route('notificacao.home') }}" class="btn btn-primary">Gerenciar</a>
                </div>
                @endif			
            </div>
        </div>
        @foreach ($notificacoes_ativas as $notificacao)
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="wblog-content blog-content-2 all_blog_color">
                <span><a href="javascript:void(0);" title="Autor da mensagem"><i class="fas fa-user"></i> {{ $notificacao->autor }} </a></span>
                <span><i class="icofont-calendar"></i><a title="Data de criação" href="javascript:void(0);">{{ date_format($notificacao->created_at,'d/m/y H:i:s') }}</a></span>
                <h5><a href="{{ route('notificacoes.view', $notificacao->id) }}">{{ $notificacao->assunto }}</a></h5>
                <p>
                {!! \Illuminate\Support\Str::limit(strip_tags($notificacao->mensagem), 80, '...') !!}
                </p>
                <a class="btn2" href="{{ route('notificacoes.view', $notificacao->id) }}">Ler mensagem completa</a>
            </div>
        </div>
        @endforeach
    </div>
</div>


@endsection