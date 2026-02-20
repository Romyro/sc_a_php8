<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>ACORDADAS Y RESOLUCIONES</title>
	
	<!--<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/acordadas.js"></script>
	<!--	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>

	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
-->
    
<style>
*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; font-size:16px; box-sizing:border-box; }
body{width:100%; margin:0 auto; background-color:#6699CC; }
#cuerpo{}
#header{padding:1.5em; background-color:#2C709B; text-align:center; color:#FBFBEA; font-weight:bold; font-size:110%; }
#contenedor{width:100%; overflow:hidden; text-align:left; padding:0; margin:0;}

#izq{float:left; width:20%; background-color:#2C709B; height:600px; margin:0; padding:0; }
#der{float:right; margin:0; padding:0; margin-left:-5px; width:80%; background-color:#FFFFFF; height:600px; overflow:auto;}
#sonDatos{margin:1em auto; background-color:#FFFFCC; padding-left:2% 0;  width:95% }

#sonDatos > label{display:block; font-size:12px; font-weight:bold; color:#666666; width:100%; padding:10px 0 1px 0; 
margin:0 auto; padding-left:2%; }
#tipo, #tema, #aaaa, #numero{margin-left:2%;}
#tipo, #tema, #aaaa{width:90%; margin:0 auto 5px 2%; }
#numero{width:79.9%; margin:0 0 5px 2%; }
#sNum{width:9.9%; margin:0 auto 5px 0; }

#numero{padding:0; margin-right:0; }
/*input.boton:nth-child(1), input.boton:nth-child(2)*/
.bot{background-image:url(../ac/images/borrar.png); background-repeat:no-repeat; height:23px; width:22px; background-color:#FFFFFF; 
background-position:center; margin-left:-2px; text-align:center; }
.boton{width:20%; }
/*
/*
#izq p{display:block;  border-bottom:1px solid #FBFBEA; margin-bottom:1px; color:#FBFBEA; 
font-weight:bold; padding:8px 16px 8px 31px; text-align:left; width:99% }


#izq ul{list-style-type:none; margin-top:0px;
}
#izq ul li{}
#izq ul li a{display:block; padding:3px 0 3px 1em; color:#FBFBEA; text-decoration:none; text-decoration:none;
text-align:left; border-left:0.8em solid #66FFCC; border-bottom:1px solid #FBFBEA; margin-bottom:1px; }

#izq ul li a:hover {border-left:0.8em solid #FFFF00; }

*/
#esProceso{display:none; }
</style>	
</head>
<body>
<div id="cuerpo">	
	<div id="header">ACORDADAS Y RESOLUCIONES</div>
	<div id="contenedor">
		<div id="izq">
			<p>ACORDADAS</p>
			<ul>				
				<li><a href="index.php?accion=consultar">Consultar</a></li>
				<li><a href="#">Ver Todas</a></li>
			</ul>
		
			
			<p class="esHoy"><br><br>Jueves 05 de Abril de 2018<br><label id="hora">10:22:11 hs.</label><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br></p>
		
		</div><!--izquierda-->		
		<div id="der">	
			<form action="loguin.php" method="get" name="loguin" id="loguin"></form>			
			<input name="id_acordada" type="hidden" id="id_acordada" disabled readonly="" />
			<div id="esTitulo"></div>
			<div id="esProceso" align="center">
				<br><br><img src="images/ajax-loader.gif" /><br>Procesando...
			</div><!--esProceso-->
						
			<div id="esConsulta">
			
				<div id="sonDatos">
					<label>Tipo</label>
					<select name="tipo" id="tipo">
					  <option value="0">Todo</option>
					  <option value="acordada">Acordada</option>
					  <option value="gcivil">Gesti&oacute;n Civil</option>
					  <option value="gpenal">Gesti&oacute;n Penal</option>
					  <option value="mpd">Ministerio P&uacute;blico Defensa</option>
					  <option value="mpf">Ministerio P&uacute;blico Fiscal</option>
					  <option value="rpresidencia">Resoluci&oacute;n de Presidencia</option>
					</select>
					<input class="bot" onclick="borraDato('tipo')" type="button">
					
					<label>N&uacute;mero</label>
					<input name="numero" type="text" id="numero" class="txtmenor">
					<select name="sNum" class="txtbis" id="sNum">
						<option value="0" selected="selected">&nbsp;</option>
						<option value="bis">bis</option>
						<option value="ter">ter</option>
						<option value="cuar">cuar</option>
					</select>
					<input class="bot" onclick="borraDato('numero')" type="button">
					
					<label>Tema</label><input name="tema" type="text" id="tema" /> <input class="bot" onclick="borraDato('tema')" type="button">
					<label>A&ntilde;o</label><input name="aaaa" type="text" id="aaaa" > <input class="bot" onclick="borraDato('aaaa')" type="button">
					<p>&nbsp;</p>
					<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla" >
						<tr><td align="center">
							  <input type="button" class="boton" value="Consultar" onclick="validaConsulta()" >						
							  <input type="button" class="boton" value="Limpiar" id="limpiaDatos" >
						</td></tr>
					</table>
				
				</div><!--sonDatos-->
			</div><!--esConsulta-->
			
			<div id="resCantidad">resCantidad</div><!--resCantidad-->
			<div id="resConsulta">resConsulta</div><!--resConsulta-->
			<!--<div id="esVerTo">esVerTo</div>esVerTo-->
		

			<div id="esBorrar"></div><!--esBorrar-->						
			<div id="esModificar"></div><!--esModificar-->		
			<div id="resBorra"></div><!--resBorra-->
			<div id="esEditar"></div><!--esEditar-->
			<div id="resEditar"></div><!--resEditar-->
			<div id="resModificado"></div><!--resModificado-->
			<form action="" method="get" name="f1" id="f1"></form>
		
		<!--
<input name="nombre" type="file" />-->
		
		
		</div><!--derecha-->
	</div><!--contenedor-->
	<div id="footer"></div>
</div><!--cuerpo-->

<script language="javascript" type="text/javascript">
window.onload = function(){
	document.getElementById('sNum').disabled = true; 
	
	document.getElementById('limpiaDatos').onclick = limpiarD;
	
	document.getElementById('tipo').onchange = function(){
		var t = document.getElementById('tipo').value;
		if(t=="acordada"){
			document.getElementById('sNum').disabled = false; 
			document.getElementById('sNum').value = "0";
		}else{document.getElementById('sNum').disabled = true; }
		document.getElementById('numero').focus();
	};
		
	document.getElementById('numero').onkeypress = soloNumeros;	
	document.getElementById('numero').onkeyup = noMas;
	
	//document.getElementById('aaaa').onblur = esAaaa;
	//document.getElementById('aaaa').onkeyup = noMas;	
		
	
	document.getElementById('numero').focus();
}


function limpiarD(){
	var c = document.getElementById('sonDatos').childNodes;
    var i;
    for(i= 0; i < c.length; i++) {        
		if(c[i].type == "select-one"){c[i].value="0"; }	
		if(c[i].type == "text"){c[i].value=""; }	
    }
	document.getElementById('sNum').disabled = true; 
	document.getElementById('numero').focus();
	return;
}

function borraDato(n){
	var o = document.getElementById(n);
	
	if(o.type=="select-one"){o.value = "0"; }	
	if(n=="numero"){document.getElementById('sNum').value = "0"; }
	if(o.type=="text"){
		o.value=""; 
		o.focus();
	}	
	return;
}

mueveReloj();
//estado = leerCookie();//alert(estado); 
var estado = true;
if(estado==true){
	//menu();
	var accion = '<? echo $_GET[accion]; ?>'
	ocultaDivs();
	
	switch(accion){
		case "consultar":
			document.getElementById('esTitulo').innerHTML = "CONSULTAR";
			document.getElementById('esConsulta').style.display = "block";
			document.getElementById('esConsulta').style.visibility = "visible";		
			document.getElementById('numero').focus();	
			break;			
		case "verTo":
			document.getElementById('esTitulo').innerHTML = "ACORDADAS - VER TODAS";		
			setTimeout("buscarAco(accion)",500);//buscarAco('verTo')
			break;	
	}

	
}







function limpiaConsulta(){	 
}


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

function soloNumeros(event){
// teclas: 
// 8=Borra Uno Hacia Atrás; 9=Tabulador; 13=Enter;
// 32=Espacio; 35=Fin; 36=Inicio; 37=Flecha Atrás; 38=Flecha Arriba; 39=Flecha Adelante; 40=Flecha Abajo;
// 46=Supr 47=Barra / 
// if(tecla==8 || tecla==9 || tecla==13 || tecla==32 || tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==46){return true; }	

	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	patron = /^[0123456789]+$/;
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==13 || tecla==9 || tecla==8){return true; }
	return patron.test(te);
}

function esAaaa(event){//desde 1900 a 2029
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	patron = /^19[0-9]{2}|2{1}0{1}[0-2][0-9]$/;
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==13 || tecla==9 || tecla==8){return true; }
	return patron.test(te);
}

function noMas(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); //return;
	
	var nodo = document.getElementById(id);
	var largo = nodo.value.length; //alert(largo);
	
	if((id=="numero" && largo>6) || (id=="aaaa" && largo>4)){
		nodo.value = nodo.value.substr(0, nodo.value.length-1);
	}
	/*if){
		nodo.value = nodo.value.substr(0, nodo.value.length-1);
	}*/
	/*patron = /^[0123456789]+$/;
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==13 || tecla==9 || tecla==8){return true; }
	return patron.test(te);*/
}
</script>
<?php


/*
$dir = "../interno/ac/textos/";
$dir = "../interno/ac/textos/ac08544.pdf";
foreach (glob($dir) as $pdf) {
    echo $pdf." - Tamaño: " . filesize($pdf) . "<br>";
}
*/
?>
</body>
</html>