{{-- resources/views/partials/news.blade.php --}}

<div class="witr_section_title_inner text-start">
    <h3>IMPRENSA</h3>
</div>

<div class="col-lg-12 col-md-12 col-sm-12">
    @if($contador > 0)
    @foreach($noticias as $noticia)
        <div class="card my-3">
            <div class="card-body">
                <div class="d-flex gap-5 align-items-center">
                    <h5 class="mb-0">{{strtoupper(strftime('%d/%b/%Y', strtotime($noticia->dtpublicacao)))}}</h5>
                    
                    @if($noticia->casa == 1)

                        <span>
                            <a href='http://portal.fiero.org.br/imprensa/noticia/{{strftime('%Y', strtotime($noticia->dtpublicacao))}}/{{strftime('%m', strtotime($noticia->dtpublicacao))}}/noticia-sistema-fiero/{{$noticia->codigo}}'>
                                {{$noticia->destaque}} 
                            </a>
                        </span>
                        <div class="ms-auto">
                            <a href='http://portal.fiero.org.br/imprensa/noticia/{{strftime('%Y', strtotime($noticia->dtpublicacao))}}/{{strftime('%m', strtotime($noticia->dtpublicacao))}}/noticia-sistema-fiero/{{$noticia->codigo}}'>
                                <i class="fa-solid fa-angles-right"></i>
                            </a>
                        </div>

                    @elseif($noticia->casa == 2)

                        <span>
                            <a href='http://portal.fiero.org.br/sesi/imprensa/noticia/{{strftime('%Y', strtotime($noticia->dtpublicacao))}}/{{strftime('%m', strtotime($noticia->dtpublicacao))}}/noticia-sesi/{{$noticia->codigo}}'>
                            {{$noticia->destaque}} 
                            </a>
                        </span>
                        <div class="ms-auto">
                            <a href='http://portal.fiero.org.br/sesi/imprensa/noticia/{{strftime('%Y', strtotime($noticia->dtpublicacao))}}/{{strftime('%m', strtotime($noticia->dtpublicacao))}}/noticia-sesi/{{$noticia->codigo}}'>
                                <i class="fa-solid fa-angles-right"></i>
                            </a>
                        </div>

                    @elseif($noticia->casa == 3)

                        <span>
                            <a href='http://portal.fiero.org.br/senai/imprensa/noticia/{{strftime('%Y', strtotime($noticia->dtpublicacao))}}/{{strftime('%m', strtotime($noticia->dtpublicacao))}}/noticia-senai/{{$noticia->codigo}}'>
                                {{$noticia->destaque}} 
                            </a>
                        </span>
                        <div class="ms-auto">
                            <a href='http://portal.fiero.org.br/senai/imprensa/noticia/{{strftime('%Y', strtotime($noticia->dtpublicacao))}}/{{strftime('%m', strtotime($noticia->dtpublicacao))}}/noticia-senai/{{$noticia->codigo}}'>
                                <i class="fa-solid fa-angles-right"></i>
                            </a>
                        </div>

                    @elseif($noticia->casa == 4)

                        <span>
                            <a href='http://portal.fiero.org.br/iel/imprensa/noticia/{{strftime('%Y', strtotime($noticia->dtpublicacao))}}/{{strftime('%m', strtotime($noticia->dtpublicacao))}}/noticia-iel/{{$noticia->codigo}}'>
                                {{$noticia->destaque}} 
                            </a>
                        </span>
                        <div class="ms-auto">
                            <a href='http://portal.fiero.org.br/iel/imprensa/noticia/{{strftime('%Y', strtotime($noticia->dtpublicacao))}}/{{strftime('%m', strtotime($noticia->dtpublicacao))}}/noticia-iel/{{$noticia->codigo}}'>
                                <i class="fa-solid fa-angles-right"></i>
                            </a>
                        </div>

                    @endif

                </div>
            </div>
        </div>
    @endforeach

    <div class="pagination d-flex justify-content-center">
        {{ $noticias->onEachSide(2)->links('pagination::bootstrap-4') }}
    </div>

    @else
    <center>
        <strong>NENHUM RESULTADO ENCONTRADO.</strong>
    </center>
    @endif
</div>