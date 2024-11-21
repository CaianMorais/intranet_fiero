document.addEventListener('DOMContentLoaded', function () {
    const editServiceModal = new bootstrap.Modal(document.getElementById('editService'));
    const editForm = document.getElementById('editServiceForm');
    const deleteForm = document.getElementById('deleteServiceForm');
    const accessButton = document.getElementById('accessServiceButton');

    document.querySelectorAll('.edit-service-btn').forEach(button => {
        button.addEventListener('click', function () {
            const serviceId = this.dataset.id;

            fetch(`/servicos/${serviceId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Erro ao buscar dados do serviço.');
                    }
                    return response.json();
                })
                .then(data => {
                    document.getElementById('edit_servico_id').value = data.id;
                    document.getElementById('edit_nome_servico').value = data.nome_servico;
                    document.getElementById('edit_url_servico').value = data.url_servico;
                    document.getElementById('edit_cor_card_servico').value = data.cor_card_servico;

                    editForm.action = `/servicos/${data.id}`;
                    deleteForm.action = `/servicos/${data.id}`;
                    accessButton.href = `${data.url_servico}`;

                    editServiceModal.show();
                })
                .catch(error => {
                    console.error('Erro:', error);
                    alert('Não foi possível carregar os dados do serviço.');
                });
        });
    });
    
    document.getElementById('deleteServiceButton').addEventListener('click', function () {
        if (confirm('Tem certeza que deseja excluir este serviço?')) {
            document.getElementById('deleteServiceForm').submit();
        }
    });
})