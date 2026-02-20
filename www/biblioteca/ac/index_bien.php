<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>ACRODADAS Y RESOLUCIONES</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<!--<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>-->
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
    
</head>
<body>
<div id="cuerpo">
	<div id="header">ACORDADAS Y RESOLUCIONES</div>
	<div id="contenedor">
		<div id="izquierda">
		
			<div class="mbuttons"><p class="te">ACORDADAS</p><a href="acordadas.php?accion=consultar">Consultar</a><a href="acordadas.php?accion=verTo">Ver Todas</a>
			<p class="esHoy"><br><br>Jueves 05 de Abril de 2018<br><label id="hora">10:22:11 hs.</label><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br></p></div>
		
		</div><!--izquierda-->		
		<div id="derecha">&nbsp;</div><!--derecha-->
		<form action="" method="get" name="f1" id="f1"></form>
	</div><!--contenedor-->
	<div id="footer"></div>
</div><!--cuerpo-->

<script language="javascript" type="text/javascript">

mueveReloj();
//estado = leerCookie();//alert(estado);
 /*
var estado = true;
if(estado==true){
	menu();
}else{
	document.f1.action="loguin.php";
	document.f1.submit();
}

*/
//RELOJ
var now = new Date();
var year = now.getYear();
if (year < 2000) year = year + 1900;

//MENU - IZQUIERDA
/*function menu(){
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/menu.php";	
		ajax.open("GET",url,true);			
		ajax.onreadystatechange=eMenu;			
		ajax.send(null);		
	}else{alert("No se pudo crear la instancia");}
	
}

function eMenu(){ 
	if (ajax.readyState==4) { 
	 	resp = ajax.responseText;
		re = resp.split("*");
		var menu = re[0];
		var pie = re[1];
		var arriba = re[2];
		document.getElementById("header").innerHTML = arriba;//alert(arriba);
	   	document.getElementById("izquierda").innerHTML = menu;
		document.getElementById("footer").innerHTML = pie;				
		mueveReloj();
		//altura();
		//setTimeout("altura()",500);
	 } 
} 
*/
function mueveReloj(){
	var momentoActual = new Date();
    var hora = momentoActual.getHours(); //alert(hora);
    var minuto = momentoActual.getMinutes();
    var segundo = momentoActual.getSeconds();

    var str_segundo = new String (segundo)
    if (str_segundo.length == 1)
       segundo = "0" + segundo
	   str_minuto = new String (minuto)
    if (str_minuto.length == 1)
       minuto = "0" + minuto
       str_hora = new String (hora)
    if (str_hora.length == 1)
       hora = "0" + hora

   	var esHora = hora + ":" + minuto + ":" + segundo + " hs.";
	document.getElementById('hora').innerHTML = esHora; //alert(esHora);
 
   setTimeout("mueveReloj()",1000);
	
} 





</script>

</body>
</html>