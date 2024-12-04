{{-- resources/views/partials/notificacoes/form_notificacao.blade.php --}}

<div class="witr_section_title mt-4">
    <div class="witr_section_title_inner text-center">
        <h2>Criar notificação &nbsp; 
            <a type="button" data-bs-toggle="tooltip" data-bs-placement="bottom"
                data-bs-custom-class="custom-tooltip"
                data-bs-title="Depois de criado, a mensagem não poderá ser editada e nem deletada.">
                    <i class="fa-solid fa-circle-info"></i>
                </a>
        </h2>				
    </div>
</div>
<form action="{{ route('notificacao.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="mensagem" id="mensagem">
    <input type="hidden" name="sigla_cidade" id="sigla_cidade">
    <input type="hidden" name="siglas_unidade[]" id="siglas_unidade">    
    <input type="hidden" name="autor" value="{{ auth()->user()->name }}" id="autor">

    <h3 for="assunto">Assunto</h3>
    <input name="assunto" id="assunto" class="form-control" placeholder="Assunto da notificação">
    
    <br>

    <h3 for="editor">Mensagem</h3>
    <div id="editor" style="background-color:#fff;">
    </div>

    <br>

    <h3>Selecione os destinatários desta mensagem</h3>
    <div id="cidadesSelect"></div>
    <div id="unidadesSelect"></div>
    <div class="mt-4 text-end">
        <button type="submit" class="btn btn-primary">Criar notificação</button>
    </div>
</form>