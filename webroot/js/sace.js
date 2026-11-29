function DateAndTime() 
{
 var dias = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
    var meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio',
                 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
    var ahora = new Date();
    var dia = dias[ahora.getDay()];
    var fecha = ahora.getDate() + ' de ' + meses[ahora.getMonth()] + ' de ' + ahora.getFullYear();
    var h = ahora.getHours();
    var ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    var hora = h.toString().padStart(2,'0') + ':' +
               ahora.getMinutes().toString().padStart(2,'0') + ':' +
               ahora.getSeconds().toString().padStart(2,'0') + ' ' + ampm;
    //return dia + ', ' + fecha + ' ' + hora;
    var currentDateTime = dia + ', ' + fecha + ' ' + hora;
	$('#time').html( "<strong><i class='fa fa-calendar'></i>&nbsp;" + currentDateTime + "</strong>");
	setTimeout(function() {
		DateAndTime()
	}, 500	);    
}