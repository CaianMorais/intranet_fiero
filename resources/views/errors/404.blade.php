{{--resources/views/partials/errors/404.blade.php--}}

@extends('layout')

@section("content")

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
    <div class="col-lg-12">
        <div class="witr_section_title">
            <div class="witr_section_title_inner text-center">
                <h3>Erro 404</h3>		
                <p>A página que você tentou acessar não existe </p>
                <img src="{{ asset('images/web-error.svg') }}" alt="Not Found" style="width: 256px; height: 256px;">	
            </div>
            <div class="text-center">
                <a role="button" class="btn btn-primary btn-lg" onclick="history.back()">Voltar</a>
            </div>
        </div>
    </div>
</div>

@endsection