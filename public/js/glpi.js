$(document).ready(function () {
    $('#computers').select2({
        width: '100%'
    });

    const requestOptions = {
        method: "GET",
        redirect: "follow"
      };

    $('#computers').on('change', function () {
        var idComputer = $(this).val();
        console.log('Valor Selecionado: ' + idComputer);
        if(idComputer){
            fetch(`/computadores/${idComputer}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0){
                        const computer = data[0]
                        var ip = computer.remote_addr;
                        console.log(ip);
                        $.ajax
                        fetch(`https://api.ipgeolocation.io/ipgeo?apiKey=8a1634d67ef144e493cabf2bc2e79c2e&ip=${ip}`, requestOptions)
                            .then(response => response.json()) // Transforma a resposta em JSON
                            .then(result => {
                                const latitude = result.latitude;
                                const longitude = result.longitude;
                                const nome = computer.computer_name;
                                // console.log(`Latitude: ${latitude}`);
                                // console.log(`Longitude: ${longitude}`);
                                // console.log(nome);

                                updateMap(latitude, longitude, nome);
                                updateDescription(computer);
                            })
                    }
                })
        }
    });
    function updateMap(lat, long, nome){
        if (lat && long){
            var map = new google.maps.Map(document.getElementById('map'), {
                center: {lat: parseFloat(lat), lng: parseFloat(long)},
                zoom: 15
            });
            var marker = new google.maps.Marker({
                position: {lat: parseFloat(lat), lng: parseFloat(long)},
                map: map,
                title: nome
            });
        }
        else{
            document.getElementById('map').innerHTML = `
            <h3>Não é possível usar geolocalização nessa máquina</h3><br/>
            <span>Esse endereço pode ser um "IP Bogon" e a API não pode localizar IPs dessa origem.</span>`
        }
    }
    
    function updateDescription(computer) {
        const lastContact = new Date(computer.last_contact);

        const now = new Date();

        const diffInMs = now - lastContact;

        const diffInMinutes = Math.floor(diffInMs / (1000 * 60));
        const diffInHours = Math.floor(diffInMs / (1000 * 60 * 60));
        const diffInDays = Math.floor(diffInMs / (1000 * 60 * 60 * 24));
        const diffInMonths = Math.floor(diffInDays / 30);
        const diffInYears = Math.floor(diffInDays / 365);

        let timeAgo = '';
        if (diffInYears > 0) {
            timeAgo = `${diffInYears} ano${diffInYears > 1 ? 's' : ''}`;
        } else if (diffInMonths > 0) {
            timeAgo = `${diffInMonths} mês${diffInMonths > 1 ? 'es' : ''}`;
        } else if (diffInDays > 0) {
            timeAgo = `${diffInDays} dia${diffInDays > 1 ? 's' : ''}`;
        } else if (diffInHours > 0) {
            timeAgo = `${diffInHours} hora${diffInHours > 1 ? 's' : ''}`;
        } else if (diffInMinutes > 0) {
            timeAgo = `${diffInMinutes} minuto${diffInMinutes > 1 ? 's' : ''}`;
        } else {
            timeAgo = `agora mesmo`;
        }

        const formattedDate = 
        lastContact.toLocaleDateString('pt-BR') + ' ' + 
        lastContact.toLocaleTimeString('pt-BR', { hour12: false });

        document.getElementById('descricaoPc').innerHTML = `
            <span class="pull-right" style="border-radius: 5px; width: 100%; text-align: right;">
                <span style="font-weight: normal; color: #5c5c5c;">
                    <span style="font-style: 12px; font-weight: bold">${computer.computer_name}</span><br/> 
                    ${computer.computer_contact}<br/>
                    ${computer.remote_addr}<br/>
                    Último inventário: ${formattedDate} <strong>(${timeAgo})</strong>
                </span>
            </span>`;
    }
});
