{{-- resources/views/partials/modals/add_service_modal.blade.php --}}

<div class="modal fade" id="newService" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Adicionar</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('servicos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-1">
                        <label for="nome_servico" class="form-label">Nome do serviço</label>
                        <input type="text" class="form-control" id="nome_servico" name="nome_servico" required autocomplete="off">
                    </div>
                    <div class="mb-1">
                        <label for="url_servico" class="form-label">URL do serviço</label>
                        <input type="url" class="form-control" id="url_servico" name="url_servico" required autocomplete="off">
                    </div>
                    <div class="mb-1 row">
                        <div class="col-auto">
                            <label for="cor_card_servico" class="form-label">Cor do card</label>
                            <input type="color" class="form-control form-control-color" id="cor_card_servico" name="cor_card_servico" value="#000" required>
                        </div>
                        <div class="col-auto">
                            <label for="img_servico" class="form-label">Imagem do card (SVG)</label>
                            <input class="form-control" type="file" id="img_servico" name="img_servico" accept=".svg" required>
                        </div>
                    </div>
                    <div class="mt-5 justify-content-center">
                        <h3><center>Atenção!</center></h3>
                        <small style="color:red;"><center>* É recomendado uma cor escura e não muito vibrante para o card.</center></small>
                        <small style="color:red;"><center>* É recomendado uma imagem em formato SVG de cor branca.</center></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button role="button" type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>