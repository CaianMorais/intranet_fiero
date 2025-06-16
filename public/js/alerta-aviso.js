document.addEventListener('DOMContentLoaded', function () {
    const notificacoes = window.notificacoesAtivas || [];
    let novasNotificacoes = [];

    notificacoes.forEach(id => {
        if (!localStorage.getItem('notificacao_' + id)) {
            novasNotificacoes.push(id);
        }
    });

    if (novasNotificacoes.length > 0) {
        Swal.fire({
            title: "Novo Aviso!",
            text: "Há um novo aviso disponível. Acesse a aba 'Avisos' para mais detalhes.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Visualizar Avisos",
            cancelButtonText: "Fechar"
        }).then((result) => {
            novasNotificacoes.forEach(id => {
                localStorage.setItem('notificacao_' + id, 'exibido');
            });

            if (result.isConfirmed) {
                window.location.href = "/notificacoes/lista";
            }
        })
    } else {
        const toastHtml = `
            <div class="toast-container position-fixed top-0 end-0 p-3 toast_delay" style="z-index: 9999">
                <div id="liveToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header border-success">
                        <strong class="me-auto text-success">Nova mensagem</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                        Você tem mensagens novas, acesse a aba "Avisos" para saber mais
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', toastHtml);
    }
});