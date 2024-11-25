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
    <div class="row">
        <div class="witr_section_title_inner text-start">
            <h3>Geolocalização das máquinas</h3>
        </div>
        <div class="col-md-6 col-lg-6 col-xl-6">
            <select class="js-example-basic-single" id="computers" name="computer">
                <option value="">
                    Selecione um computador
                </option>
                @foreach ($computadores as $computador)
            
                <option value="{{ $computador->items_id}}">
                    {{ $computador->computer_name }} - {{ $computador->remote_addr }}
                </option>
            
                @endforeach
            </select>
        </div>
        <div class="col-md-6 col-lg-6 col-xl-6 text-end" id="descricaoPc">
            <h3>Selecione uma máquina para ver a descrição aqui</h3>
        </div>
    </div>
</div>

<div class="container mt-4">
    <div id="map" style="height: 500px; width: 100%;"></div>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCgGvhjvPUnqs-DcoaGbBcQSXMRsJm7Tf8&callback=initMap" async defer></script>
</div>
    

@endsection