document.addEventListener('DOMContentLoaded', function () {
    const editServiceModal = new bootstrap.Modal(document.getElementById('editService'));

    document.querySelectorAll('.edit-service-btn').forEach(button => {
        button.addEventListener('click', function () {
            const serviceId = this.dataset.id;

            fetch(`/servicos/${serviceId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_servico_id').value= data.id;
                    document.getElementById('edit_nome_servico').value= data.nome_servico;
                    document.getElementById('edit_url_servico').value= data.url_servico;
                    document.getElementById('edit_cor_card_servico').value= data.cor_card_servico;
                    editServiceModal.show();
                })
        })
    });
    
    document.getElementById('deleteServiceButton').addEventListener('click', function () {
        if (confirm('Tem certeza que deseja excluir este serviço?')) {
            document.getElementById('deleteServiceForm').submit();
        }
    });
})