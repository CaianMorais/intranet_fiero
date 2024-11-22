{{-- resources/views/partials/modals/edit_del_service_modal.blade.php --}}

{{-- FORMULARIO DE EXCLUSAO --}}
<form action="{{ route("servicos.destroy", $servico->id ?? '') }}" id="deleteServiceForm" method="post" style="display: none;">
    @csrf
    @method('DELETE')
</form>

{{-- FORMULARIO DE EDIÇÃO --}}
<div class="modal fade" id="editService" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="editModalLabel">Editar Serviço</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('servicos.update', $servico->id ?? '') }}" method="POST" enctype="multipart/form-data" id="editServiceForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="edit_servico_id" name="id">
                    <div class="mb-1">
                        <label for="edit_nome_servico" class="form-label">Nome do serviço</label>
                        <input type="text" class="form-control" id="edit_nome_servico" name="nome_servico" required autocomplete="off">
                    </div>
                    <div class="mb-1">
                        <label for="edit_url_servico" class="form-label">URL do serviço</label>
                        <input type="url" class="form-control" id="edit_url_servico" name="url_servico" required autocomplete="off">
                    </div>
                    <div class="mb-1 row">
                        <div class="col-auto">
                            <label for="edit_cor_card_servico" class="form-label">Cor do card</label>
                            <input type="color" class="form-control form-control-color" id="edit_cor_card_servico" name="cor_card_servico" required>
                        </div>
                        <div class="col-auto">
                            <label for="edit_img_servico" class="form-label">Imagem do card (SVG)</label>
                            <input class="form-control" type="file" id="edit_img_servico" name="img_servico" accept=".svg">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a role="button" class="btn btn-info" href="" target="_blank" id="accessServiceButton"><i class="fa-solid fa-up-right-from-square"></i> Acessar</a>
                    <button type="button" id="deleteServiceButton" class="btn btn-danger"><i class="fa-solid fa-trash"></i> Excluir</button>
                    <button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i> Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>