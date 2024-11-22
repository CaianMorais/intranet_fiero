function loadUnidade() {
    var unidadeId = document.getElementById('unidadeend').value;
    if (unidadeId){
        fetch(`/unidades/${unidadeId}`)
            .then(response => response.json())
            .then(data => {
                if (data.length > 0){
                    const unidade = data[0];
                    var lat = unidade.latitude;
                    var long = unidade.longitude;
                    var image = null;
                    var nome = unidade.razao;

                    console.log(unidade);

                    if (unidade.casa === 'SESI') {
                        image = 'http://portal.fiero.org.br/files/icons_mapa/maps_sesi.png';
                    } else if (unidade.casa === 'SENAI') {
                        image = 'http://portal.fiero.org.br/files/icons_mapa/maps_senai.png';
                    } else if (unidade.casa === 'IEL') {
                        image = 'http://portal.fiero.org.br/files/icons_mapa/maps_iel.png';
                    } else if (unidade.casa === 'FIERO') {
                        image = 'http://portal.fiero.org.br/files/icons_mapa/maps_fiero.png';
                    }

                    updateMap(lat, long, image, nome);
                    updateAddress(unidade);
                }
            })
            .catch(error => console.error('Erro:', error));
    }
}

function updateMap(lat, long, image, nome){
    var map = new google.maps.Map(document.getElementById('map'), {
        center: {lat: parseFloat(lat), lng: parseFloat(long)},
        zoom: 15
    });
    var marker = new google.maps.Marker({
        position: {lat: parseFloat(lat), lng: parseFloat(long)},
        map: map,
        icon: image,
        title: nome
    });
}

function updateAddress(unidade) {
    document.getElementById('enderecounidade').innerHTML = `
        <span class="pull-right" style="border-radius: 5px; width: 100%; text-align: right;">
            <span style="font-weight: normal; color: #5c5c5c;">
                <span style="font-style: 12px; font-weight: bold">${unidade.razao}</span><br/> 
                ${unidade.endereco}<br/>
                ${unidade.municipiouf}, CEP: ${unidade.cep}<br/>
                ${unidade.telefone}
            </span>
        </span>`;
}

window.onload = loadUnidade;
document.getElementById("unidadeend").addEventListener("change", loadUnidade);

//SOBRE O INTRANET MODAL


