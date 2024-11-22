{{-- resources/views/partials/encontrar/home_encontrar.blade.php --}}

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
