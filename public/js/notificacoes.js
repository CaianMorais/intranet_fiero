document.addEventListener('DOMContentLoaded', () => {
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

    VirtualSelect.init({
        ele: '#cidadesSelect',
        multiple: true,
        required: true,
        placeholder: 'Cidades',
        options: cidadesData.map(cidade => ({
            label: cidade.nome_cidade,
            value: cidade.sigla_cidade,
        })),
        allOptionsSelectedText: 'Todos',
        searchPlaceholderText: 'Buscar',
        noSearchResultsText: 'Nenhum resultado encontrado',
        optionsSelectedText: 'Selecionados',
        optionSelectedText: 'Selecionado',
    });

    VirtualSelect.init({
        ele: '#unidadesSelect',
        multiple: true,
        required: true,
        placeholder: 'Unidades',
        options: unidadesData.map(unidade => ({
            label: unidade.nome_unidade,
            value: unidade.sigla_unidade,
        })),
        allOptionsSelectedText: 'Todos',
        searchPlaceholderText: 'Buscar',
        noSearchResultsText: 'Nenhum resultado encontrado',
        optionsSelectedText: 'Selecionados',
        optionSelectedText: 'Selecionado',
    });

    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Escreva a mensagem aqui, abaixo defina para quais unidades e para quais cidades essa mensagem será distribuída.'
    });

    document.querySelector('form').addEventListener('submit', function (e) {
        document.querySelector('#mensagem').value = quill.root.innerHTML;
        const cidadesSelecionadas = document.querySelector('#cidadesSelect').getSelectedOptions();
        document.querySelector('#sigla_cidade').value = JSON.stringify(cidadesSelecionadas.map(c => c.value));
        const unidadesSelecionadas = document.querySelector('#unidadesSelect').getSelectedOptions();
        document.querySelector('#siglas_unidade').value = JSON.stringify(unidadesSelecionadas.map(u => u.value));

        if (!document.querySelector('#mensagem').value || 
            !document.querySelector('#sigla_cidade').value || 
            !document.querySelector('#siglas_unidade').value) {
            e.preventDefault();
            alert('Preencha todos os campos antes de enviar!');
        }
    });
});
