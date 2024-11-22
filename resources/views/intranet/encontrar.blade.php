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

<div class="container mt-4">

    @include('partials.encontrar.home_encontrar', ['unidade' => $unidade])

    <div id="map" style="height: 500px; width: 100%;"></div>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCgGvhjvPUnqs-DcoaGbBcQSXMRsJm7Tf8&callback=initMap" async defer></script>

</div>


@endsection