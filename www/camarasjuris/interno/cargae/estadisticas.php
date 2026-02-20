<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="expires" content="0" >
<meta http-equiv="Pragma" content="no-cache" >
<meta http-equiv="Cache-control" content="no-cache">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<script language="javascript" src="funciones/ajax.js" type="text/javascript"></script>

<script language="javascript" type="text/javascript">
var R="";
var S="";
</script>

<title>CAMARAS EN LO CIVIL</title></head>
<body>
<div id="contenedor">
<div id="top">
	<h1>SEXTA CAMARA EN LO CIVIL<br><span>Jurisprudencia</span></h1>
	<!--<div id="datosTop" class="derecha"><span id="tribunal">1CC6</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip"><?php echo $ip ?></span></div>-->
	
</div>

<div id="menuh"><a id="ancla" name="ancla"> </a>
	<ul><li><a href="index.php" title="Inicio"target="_self">Inicio</a></li>				
		<li><a href="carga.php" title="Carga" target="_self">Carga</a></li>
		<li><a href="consulta.php" title="Consultas" target="_self">Consultas</a></li>
		<li><a href="estadisticas.php" title="Estadisticas" class="activo" target="_self">Estad&iacute;sticas</a></li>
	</ul>
</div><!--menuh-->

<div id="cuerpo">
	<div id="esTitulo" class="cont"><h5>ESTAD&Iacute;STICAS</h5></div>	
	<div id="aux"></div>
</div><!--cuerpo-->


<br>&nbsp;<br>
<div id="pie"><p>Desarrollo, Diseño y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p></div><!--pie-->

</div><!--contenedor-->
<script language="javascript" type="text/javascript">
estadVoces();
function estadVoces(){
	var parametros = "funcion=estadVoces";
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/estadis.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); return;
			var msg = "";
//			 $d."@@".$R."@@".$S;
			$('aux').innerHTML = resp;
			var r = resp.split("@@");
			R = r[1].split("-");
			S = r[1].split("-");
			alert(R);			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
}

</script>

</body>
</html>
