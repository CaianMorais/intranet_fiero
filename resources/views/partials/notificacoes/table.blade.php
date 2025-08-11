{{-- resources/views/partials/notificacoes/table.blade.php --}}


<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12 col-xs-12">
    <div class="witr_section_title">
        <div class="witr_section_title_inner text-center">
            <h2>Gerenciar notificações &nbsp; 
                <a type="button" data-bs-toggle="tooltip" data-bs-placement="top"
                data-bs-custom-class="custom-tooltip"
                data-bs-title="A tabela mostrará sempre os publicados acima e ordenados do mais recente para o mais antigo">
                    <i class="fa-solid fa-circle-info"></i>
                </a>
            </h2>
        </div>
    </div>
        <table class="table table-bordered table-responsive table-striped" id="tabelaNotificacoes">
            <thead>
                <tr>
                    <th class="text-center"><strong>ID</strong></th>
                    <th class="text-center"><strong>Criado em</strong></th>
                    <th class="text-center"><strong>Assunto</strong></th>
                    <th class="text-center"><strong>Views</strong></th>
                    <th class="text-center"><strong>Autor</strong></th>
                    <th class="text-center"><strong>Alvo</strong></th>
                    <th class="text-center"><strong>Publicado?</strong></th>
                    <th class="text-center"><strong>Ação</strong></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($notificacoes as $notificacao)
                <tr>
                    <th class="text-center"><a href="{{ route('notificacoes.view', $notificacao->id) }}">{{ $notificacao->id }}</a></th>
                    <th class="text-center">{{ date_format($notificacao->created_at,'d/m/y H:i:s') }}</th>
                    <th class="text-center"><a href="{{ route('notificacoes.view', $notificacao->id) }}" title="{{ $notificacao->assunto }}">{!! \Illuminate\Support\Str::limit(strip_tags($notificacao->assunto), 30, '...') !!} &nbsp; <i class="fa-solid fa-arrow-pointer"></i></a></th>
                    <th class="text-center">{{ $notificacao->visualizacoes }}</th>
                    <th class="text-center">{{ $notificacao->autor }}</th>
                    <th class="text-center">
                        <span 
                            title="{{ implode(', ', $notificacao->notificacoes_alvo->pluck('alvo')->toArray()) }}" 
                            data-bs-toggle="tooltip"
                            data-bs-placement="top">
                            {{ $notificacao->notificacoes_alvo->count() }} destino(s)
                        </span>
                    </th>
                    @if($notificacao->publicado == true)
                    <th class="text-center">Sim</th>
                    <th class="text-center"><a href="{{ route('notificacao.atualizar', $notificacao->id) }}"><i title="Despublicar" class="fa-solid fa-eye-slash" style="color: #fe9595;"></i></a></th>
                    @else
                    <th class="text-center">Não</th>
                    <th class="text-center"><a href="{{ route('notificacao.atualizar', $notificacao->id) }}"><i title="Publicar" class="fa-solid fa-eye" style="color: #00b881;"></i></a></th>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="pagination d-flex justify-content-center">
            {{ $notificacoes->onEachSide(2)->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>