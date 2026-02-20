<?php
$hoy = getdate();
print_r($hoy);
echo "<br>".$hoy[wday];
$dif = 5 - $hoy[wday];
$di = '+$dif day';
echo "<br>".$dif;
echo "<br>". strtotime ("next Thursday");
echo "<hr>";

    $fecha = date('Y-m-j');
	//$fecha = date('j/m/Y');
    $nuevafecha = strtotime ( '+2 day' , strtotime ( $fecha ) ) ;
	//$nuevafecha = strtotime ( '\"'.$di.'\"', strtotime ( $fecha ) ) ;
    $nuevafecha = date ( 'Y-m-j' , $nuevafecha );
    echo $nuevafecha.'<hr>';
// Sunday: Domingo. Monday: Lunes. Tuesday: Martes. Wednesday: Miércoles. Thursday: Jueves. Friday: Viernes. Saturday: Sábado.
$d=strtotime("next Friday");
echo date("Y-m-d h:i:sa", $d) . "<br>";
echo "<hr>". date('d/m/Y',$d);

?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<hr>
<br>
<a href="https://blog.trescomatres.com/2017/04/javascript-sumar-dias-o-meses-a-una-fecha/" target="_blank">https://blog.trescomatres.com/2017/04/javascript-sumar-dias-o-meses-a-una-fecha/</a><br>
<script language="javascript">

/**

 * Funcion que devuelve la fecha actual y la fecha modificada n dias

 * Tiene que recibir el numero de dias en positivo o negativo para sumar o 

 * restar a la fecha actual.

 * Ejemplo:

 *  mostrarFecha(-10) => restara 10 dias a la fecha actual

 *  mostrarFecha(30) => añadira 30 dias a la fecha actual

 */

const mostrarFecha = days => {

    fecha=new Date();

    document.write("Fecha actual: "+devolverFechaFormateada(fecha));

 

    fecha.setDate(fecha.getDate()+days);

    document.write(" - Fecha "+(days>0?"+"+days:days)+" dias : "+devolverFechaFormateada(fecha));

}

 

const devolverFechaFormateada = fecha => {

    const day=fecha.getDate();

    // el mes es devuelto entre 0 y 11

    const month=fecha.getMonth()+1;

    const year=fecha.getFullYear();

    return day+"/"+month+"/"+year;

}

 

mostrarFecha(-5);

document.write("<br>");

mostrarFecha(-10);

document.write("<br>");

mostrarFecha(+30);

</script>


<div id="demo"></div>

<script type="text/javascript">
// Fecha de hoy
hoy=new Date();
// Milisegundos de 3 días mas
suma3dias= 3*24*60*60*1000; //(días * 24 horas * 60 minutos * 60 segundos * 1000 milésimas de segundo)
// Sumamos a la fecha de hoy en milisegundos, los 3 días más en milisegundos
// Tendremos una nueva variable en milisegundos de la fecha actual + 3 días
fechacontresdiasmas=hoy.getTime()+(3*24*60*60*1000);
// Si la queremos en formato fecha
fechacontresdiasmasformatada= new Date(fechacontresdiasmas);
alert(fechacontresdiasmasformatada)
</script>

<script type="text/javascript">
myFunction();
function myFunction() {
  var d = new Date();
  var weekday = new Array(7);
  weekday[0] = "Sunday";
  weekday[1] = "Monday";
  weekday[2] = "Tuesday";
  weekday[3] = "Wednesday";
  weekday[4] = "Thursday";
  weekday[5] = "Friday";
  weekday[6] = "Saturday";

  var n = weekday[d.getDay()];
  document.getElementById("demo").innerHTML = n;
  
  var d = new Date();
d.setDate(d.getDate() + 4);
document.getElementById("demo").innerHTML = d;
  
}


</script>

<script type="text/javascript">

var hoy = new Date();
var d = hoy.getDay();
alert(d)
var diferencia = 5 - d; alert(diferencia);
hoy.setDate(hoy.getDate() + diferencia);

 const day=hoy.getDate();

    // el mes es devuelto entre 0 y 11

    const month=hoy.getMonth()+1;

    const year=hoy.getFullYear();


alert(day+"/"+month+"/"+year);
</script>

<input type="text" id="fecha">




<script type="text/javascript">
proximoB();
function proximoB(){
	var weekday = new Array(7); //día de la semana de Dom = 0 a Sáb = 6
	weekday[0] = "Domingo";
	weekday[1] = "Lunes";
	weekday[2] = "Martes";
	weekday[3] = "Miércoles";
	weekday[4] = "Jueves";
	weekday[5] = "Viernes";
	weekday[6] = "Sábado";
	
	var hoy = new Date();
	var falta = 5 - hoy.getDay(); //alert(falta);
	
	var prox = new Date();
	prox.setDate(hoy.getDate() - falta); //	alert(prox)
	
	var dd = prox.getDate();
	if(dd < 10 && dd > 0){dd = "0" + dd; }
	var mm = prox.getMonth() + 1;
	if(mm < 10 && mm > 0){mm = "0" + mm; } 
	var aa = prox.getFullYear();
	
	document.getElementById("fecha").value = dd + "/" + mm + "/" + aa;
	
}




</script>




</body>
</html>
