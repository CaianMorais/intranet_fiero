@extends('layout')

@section('content')

<div class="solutech_serivce_area serivce_bg pt-5">
    <div class="container">	
        <div class="row">
            <div class="col-lg-12">
                <div class="witr_section_title">
                    <div class="witr_section_title_inner text-start">
                        <h3>INTRANET</h3>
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
    </div>
</div>

<div class="container mt-4">
    <div class="witr_section_title_inner text-start">
        <h3>Onde Encontrar</h3>
    </div>
    <div class="row align-items-end mb-4">
        <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6">
            <div class="form-group">
                <select name="unidadeend" id="unidadeend" class="form-control" required style="width: 70%">
                    <option value="" >Selecione a unidade</option>
                    @foreach ($unidade as $unidades) 
                        @if($unidades->casa == 'FIERO')
                        <option selected  value="{{$unidades->id}}" >{{$unidades->razao}}</option>
                        @else
                        <option  value="{{$unidades->id}}" >{{$unidades->razao}}</option>
                        @endif
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-xs-6 col-md-6 col-sm-6 col-lg-6" id="enderecounidade">
            <span class="pull-right" style=" border-radius: 5px; width: 100%;text-align: right " >
                <span style="font-weight: normal; color: #5c5c5c; ">
                    <span style="font-style: 12px; font-weight: bold"></span>
                </span>
            </span>
        </div>
    </div>
    <div id="map" style="height: 500px; width: 100%;"></div>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCgGvhjvPUnqs-DcoaGbBcQSXMRsJm7Tf8&callback=initMap" async defer></script>

    <!--<script async defer
            src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCgGvhjvPUnqs-DcoaGbBcQSXMRsJm7Tf8&callback=initMap">

    </script>-->

</div>


@endsection