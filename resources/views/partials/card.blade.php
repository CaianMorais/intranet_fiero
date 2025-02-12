{{-- resources/views/partials/card.blade.php --}}

<div class="col-lg-2 col-md-4 col-sm-8 px-0">
    <div class="all_feature_color single_feature2 text-center">
        <div class="witr_feature2 p-4" style="background-color: {{ $servico->cor_card_servico }};">
            <div class="witr_fea2_icon_top">
                @if(auth()->check())
                    <a href="javascript:void(0);" class="edit-service-btn" 
                       data-id="{{ $servico->id }}" data-bs-toggle="modal" data-bs-target="#editService">
                        <img src="{{ asset($servico->img_servico) }}" style="width:80px; height: 80px;">
                    </a>
                @else
                    <a href="{{ $servico->url_servico }}" target="_blank">
                        <img src="{{ asset($servico->img_servico) }}" style="width:80px; height: 80px;">
                    </a>
                @endif
            </div>
            <h3>
                @if(auth()->check())
                    <a href="javascript:void(0);" class="edit-service-btn text-break" 
                       data-id="{{ $servico->id }}" data-bs-toggle="modal" data-bs-target="#editService">
                        {{ $servico->nome_servico }}
                    </a>
                @else
                    <a class="text-break" href="{{ $servico->url_servico }}" target="_blank">{{ $servico->nome_servico }}</a>
                @endif
            </h3>
            <div class="witr_feature2_icon">
                <img src="{{ asset($servico->img_servico) }}" style="width:150px; height:150px;">
            </div>
        </div>
    </div>
</div>
