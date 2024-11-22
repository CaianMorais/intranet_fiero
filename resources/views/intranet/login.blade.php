@extends("layout")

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

    {{-- INICIO DA TELA E FORM DE LOGIN --}}

    @include('partials.login.home_login')

    {{-- FIM DA TELA E FORM DE LOGIN --}}
    
</div>

@endsection