function getDateTime() {
    var now     = new Date(); 
    var year    = now.getFullYear();
    var month   = now.getMonth()+1; 
    var day     = now.getDate();
    var hour    = now.getHours();
    var minute  = now.getMinutes();
    var second  = now.getSeconds();
    
    var alertaPonto = '';

    //Entre 7:15 e 8:15 e entre 17:30 e 18:05,
    //um lembrete de marcar ponto fica exibido ao lado do relógio.
    if ((hour === 7 && minute >= 15) || (hour === 8 && minute <= 15) ||
        (hour === 17 && minute >= 30) || (hour === 18 && minute <= 5))
    {
        alertaPonto = '<span style="color:#fc8803;"> &nbsp; <i class="fa-solid fa-right-long"></i> Lembrete: Marcar o ponto</span>';
    }
    //Entre 11:00 e 14:00, emite um alerta informando hora de almoço
    else if ((hour === 11 && minute >= 1) || (hour === 13 && minute <= 59))
    {
        alertaPonto = '<span style="color:#fc8803;"> &nbsp; <i class="fa-solid fa-right-long"></i> Horário de almoço</span>';
    }

    if(month.toString().length == 1) {
         month = '0'+month;
    }
    if(day.toString().length == 1) {
         day = '0'+day;
    }   
    if(hour.toString().length == 1) {
         hour = '0'+hour;
    }
    if(minute.toString().length == 1) {
         minute = '0'+minute;
    }
    if(second.toString().length == 1) {
         second = '0'+second;
    }   
    var dateTime = day+'/'+month+'/'+year+'  '+hour+':'+minute+':'+second;   
     return dateTime + alertaPonto;
}

setInterval(function(){
    currentTime = getDateTime();
    document.getElementById("datetime").innerHTML = currentTime;
}, 1000);