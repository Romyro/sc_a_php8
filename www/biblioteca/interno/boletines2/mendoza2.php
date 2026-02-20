<?php
/*echo "<H1>DISCULPE LAS MOLESTIAS<BR>La p&aacute;gina se encuentra fuera de servicio debido a la actualizaci&oacute;n de Servidores</H1>";
exit;*/
header ('Content-type: text/html; charset=utf-8');
include('funciones/ip.php');
$Vale = array();
$Vale = verificaIp($db);
echo '<div style="background-color:#cccccc; padding:5px 10px 0px; font-size:11px; margin:0; text-align:right; ">';
if($Vale[1]===0){echo "ERROR!!<br>"; }
echo $Vale[0]."</div>";
if($Vale[1]===1){
?>

<!DOCTYPE html>
<html lang="es">
<head>	
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1"> 
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/mendoza.css">
	
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/richtext.js" ></script>
	<script language="javascript" type="text/javascript" src="funciones/eventos.js" ></script>
	<script language="javascript" type="text/javascript" src="funciones/mendoza.js"></script>
	
	
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>		
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<!--<link rel="stylesheet" type="text/css" href="css/tabla.css">
	<link rel="stylesheet" type="text/css" href="css/fuentes.css">
	<link rel="stylesheet" type="text/css" href="css/menuh.css">
	<link rel="stylesheet" type="text/css" href="css/menuv.css">
	<link rel="stylesheet" type="text/css" href="css/formatos.css">		
	<link rel="stylesheet" type="text/css" href="css/formulario.css">
	<link rel="stylesheet" type="text/css" href="css/diario.css">-->
	<title>PRUEBA</title>	

<style >
label{padding:10px 5px 0 5px !important; }
#sonDatos{display:none; }
#esRespuesta{padding:30px 20px; }
#esRespuesta .msg{padding:15px; color:#FFFFFF; background-color:#4cc0b2; margin-bottom:10px; font-weight:bold; }
#esRespuesta .item{padding:15px; border:1px dotted #2980b9; }

#esRespuesta .item .caratula, #esRespuesta .item .linea {color:#000000; padding:10px 0; }
#esRespuesta .item .voces{padding:10px;  }
#esRespuesta .item .voces .sum{margin-bottom:15px; }

</style>

</head>


<body id="esbody">

<a  id="arriba"></a>	
<div class="header row" ><h2>BIBLIOTECA MARTÍN ZAPATA</h2></div>

<div id="navbar">  
      <a href="#" title="Home"><i class="fas fa-home"></i>&nbsp; Biblioteca</a>
      <a href="#" title="Boletines">Boletines</a>
      <a href="#" title="Doctrina">Doctrina</a>
      <a href="#" title="Servicios">Servicios</a>
      <a href="#" title="Más">Más</a>		  	  
</div>

<div id="content" class="content">			  
	<!--<ul class="breadcrumb">
		<li><a href="#">Inicio</a></li>	 
		<li><a href="#">Biblioteca</a></li>
		<li><a href="#">Doctrina</a></li>
		<li>Laboral</a>
	</ul>-->
	<ul>
		<li><a id="esCargar" class="active" href="#">Cargar</a></li>
		<li><a id="esModificar" href="#">Modificar</a></li>
		<li><a id="esEliminar" href="#">Eliminar</a></li>
		<li><a id="esConsultar" href="#">Consultar</a></li>
	</ul>

	<div id="sonDatos" class="container">
		<h2>BOLETIN ESPECIAL</h2>		
		
		
		<div id="dFec">
			<div class="row"><div class="c95"></div><div class="c05"></div></div>
			<div class="row"><label for="fecha">Boletín Fecha</label></div>
			<div class="row">
				<div class="c95"><input type="text" id="fecha"></div>
				<div class="c05 izq"><button id="lanzador" class="button button4">...</button></div>
			</div>
		</div><!--dFec-->
		
		<div id="dDat">
			<div class="row"><label for="sTipo">Tipo </label></div>
			<div class="row">
				<div class="c95"><select id="sTipo"><option value="F">FALLO</option><option value="D">DOCTRINA</option></select></div>
				<div class="c05 izq"><button class="button button3">X</button></div>
			</div>
				
			<div class="row fallo"><label for="caratula">Carátula </label></div>
			<div class="row fallo">			
				<div class="c95"><textarea id="caratula" rows="2"></textarea></div>
				<div class="c05 izq"><button class="button button3">X</button></div>		
			</div>
					
			<div class="row fallo"><label for="fecha2">Fecha Resolución</label></div>
			<div class="row fallo">
				<div class="c95"><input type="text" id="fecha2"></div>
				<div class="c05 izq"><button id="lanzador2" class="button button4">...</button></div>
			</div>
					
			<div class="row fallo"><label for="origen">Origen</label></div>
			<div class="row fallo">
				<div class="c95"><select id="sOrigen"><option value="M">Mendoza</option><option value="OT">Otro</option></select></div>
				<div class="c05"><button class="button button3">X</button></div>
			</div>
		
			<div class="row fallo mza">
				<div class="c10"><label for="sCirc">Circunscripción</label></div><div class="c55"><label for="sTrib">Tribunal</label></div>
				<div class="c30"><label for="sede"> </label></div><div class="c05 izq"></div>
			</div>
			
			<div class="row fallo mza">
				<div class="c10">
					<select id="sCirc">
						<option value="1">Primera</option><option value="2">Segunda</option>
						<option value="3">Tercera</option><option value="4">Cuarta</option>
					</select>
				</div>
				<div class="c55">
					<select id="sTrib">
						<option value="0">Seleccionar</option>
						<option value="SC">Suprema Corte</option>
						<option value="CC">Cámara en lo Civil</option>
						<option value="CF">Cámara de Apelaciones de Familia</option>
						<option value="CT">Cámara del Trabajo</option>
						<option value="TP">Tribunal Penal Colegiado</option>
						<option value="JC">Juzgado en lo Civil</option>
						<option value="GC">Tribunal de Gestión Asociado Civil</option>
						<option value="JP">Juzgado de Paz</option>
						<option value="GP">Gestión Judicial Asociada de Paz</option>
						<option value="JT">Juzgado Tributario</option>
						<option value="GT">Gestión Judicial Asociada Tributaria</option>
						<option value="JF">Juzgado de Familia</option>
						<!--<option value="GF">Gestión Judicial Asociada de Familia</option>-->
						
					</select>
				</div>
				<div class="c30"><select id="sSede"></select></div>
				<div class="c05 izq"><button class="button button3">X</button></div>
			</div>
			
			<div class="row fallo otro"><label for="torigen">Tribunal </label></div>
			<div class="row fallo otro">
				<div class="c95"><textarea id="torigen" rows="2"></textarea></div>
				<div class="c05 izq"><button class="button button3">X</button></div>
			</div>
						
			<div class="row fallo"><label for="voces">Voces</label></div>
			<div class="row fallo">
				<div class="c95"><textarea id="voces" rows="6"></textarea></div>
				<div class="c05 izq"><button class="button button3">X</button></div>
			</div>
						
			<div class="row doctrina"><label for="titulo">Título </label></div>
			<div class="row doctrina">
				<div class="c95"><textarea id="titulo" rows="3"></textarea></div>
				<div class="c05 izq"><button class="button button3">X</button></div>
			</div>
					
			<div class="row doctrina"><label for="autor">Autor </label></div>
			<div class="row doctrina">
				<div class="c95"><input type="text" id="autor"></div>
				<div class="c05 izq"><button class="button button3">X</button></div>
			</div>
			
			<div class="row doctrina"><label for="editorial">Editorial </label></div>
			<div class="row doctrina">
				<div class="c95"><input type="text" id="editorial"></div>
				<div class="c05 izq"><button class="button button3">X</button></div>
			</div>			
			
			<div class="row"><label for="www">Enlace </label></div>
			<div class="row">
				<div class="c95"><input type="text" id="www"></div>
				<div class="c05 izq"><button class="button button3">X</button></div>
			</div>
			
			<div class="row"><div class="c95"> </div><div class="c05"> </div></div>	
		</div><!--dDat-->
		
		<div id="dBot" class="row">
			<div class="c95 cen"><button id="b_hacer" class="button button4">Grabar</button><button id="b_limpiar" class="button button4">Limpiar</button></div>			
			<div class="c05 izq"></div>
		</div>	<!--dBot-->
		
	</div><!--sonDatos-->
	
	<div id="esRespuesta"></div><!--esRespuesta-->

<a id="abajo" style="text-decoration:none"></a>
</div><!--content-->

<script>
$('fecha').value = esHoy();

if(window.addEventListener){
	window.addEventListener("load", ocultaD); 
	window.addEventListener("load", ocultaOt); 
}else if(window.attachEvent){
	window.attachEvent("onload", ocultaD); 
	window.attachEvent("onload", ocultaOt); 
}


if($('caratula').addEventListener){
	$('caratula').addEventListener("keyup",function(){$('caratula').style.backgroundColor = "#FFFFFF"; });
	$('titulo').addEventListener("keyup",function(){$('titulo').style.backgroundColor = "#FFFFFF"; });
	$('autor').addEventListener("keyup",function(){$('autor').style.backgroundColor = "#FFFFFF"; });
	$('editorial').addEventListener("keyup",function(){$('editorial').style.backgroundColor = "#FFFFFF"; });
	$('www').addEventListener("keyup",function(){$('www').style.backgroundColor = "#FFFFFF"; });
}else if($('caratula').attachEvent){
	$('caratula').attachEvent("onkeyup",function(){$('caratula').style.backgroundColor = "#FFFFFF"; });
	$('titulo').attachEvent("onkeyup",function(){$('titulo').style.backgroundColor = "#FFFFFF"; });
	$('autor').attachEvent("onkeyup",function(){$('autor').style.backgroundColor = "#FFFFFF"; });
	$('editorial').attachEvent("onkeyup",function(){$('editorial').style.backgroundColor = "#FFFFFF"; });
	$('www').attachEvent("onkeyup",function(){$('www').style.backgroundColor = "#FFFFFF"; });
}




if($('sTrib').addEventListener){
	$('sTrib').addEventListener("change",cambiaTri); 
	$('sTipo').addEventListener("change",cambiaTipo); 
	$('sOrigen').addEventListener("change",cambiaOrigen); 
	$('sSede').addEventListener("change",cambiaSede);

}else if($('sTrib').attachEvent){
	$('sTrib').attachEvent("onchange",cambiaTri); 
	$('sTipo').attachEvent("onchange",cambiaTipo); 
	$('sOrigen').attachEvent("onchange",cambiaOrigen); 
	$('sSede').attachEvent("onchange",cambiaSede); 

}


if($('esCargar').addEventListener){
	$('esCargar').addEventListener("click",esSeleccion);
	$('esModificar').addEventListener("click",esSeleccion);
	$('esEliminar').addEventListener("click",esSeleccion);
	$('esConsultar').addEventListener("click",esSeleccion);
	$('b_limpiar').addEventListener("click",borraFomulario);
	
}else if($('esCargar').attachEvent){
	$('esCargar').attachEvent("onclick",esSeleccion); 
	$('esModificar').attachEvent("onclick",esSeleccion); 
	$('esEliminar').attachEvent("onclick",esSeleccion); 
	$('esConsultar').attachEvent("onclick",esSeleccion);  
	$('b_limpiar').attachEvent("onclick",borraFomulario); 
	
}

/**/
/**/
Calendar.setup({
    inputField     :    "fecha",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "lanzador"   // el id del botón que lanzará el calendario
});

Calendar.setup({
    inputField     :    "fecha2",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "lanzador2"   // el id del botón que lanzará el calendario
});

window.onscroll = function() {menufijo()};

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

function menufijo() {
  if (window.pageYOffset >= sticky) {
    navbar.classList.add("sticky")
  } else {
    navbar.classList.remove("sticky");
  }
}


function borraFomulario(elEvento){
	/*var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = origen.id;
	alert(id);*/
	var p = $('sonDatos');
	var A = p.getElementsByTagName("textarea");
	var T = p.getElementsByTagName("input");
	var S = p.getElementsByTagName("select");
	
		
	for(var i=0;i<A.length; i++){A[i].value=""; A[i].style.backgroundColor = "#FFFFFF"; }
		
	for(var i=0; i<T.length; i++){
		if(T[i].type==="text"){T[i].value = ""; T[i].style.backgroundColor = "#FFFFFF"; }
	}
	for(var i=0; i<S.length; i++){
		S[i].style.backgroundColor = "#FFFFFF"; 
		var O = S[i].querySelectorAll("option");
		if(O[0]){S[i].value = O[0].value; }
	}
	cambiaTipo(event);
	cambiaOrigen(event);
	$('fecha').value = esHoy();

}



function esSeleccion(elEvento){

	borraFomulario(elEvento);
	borraHijos($('esRespuesta'));	
	
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = origen.id;
	var boton = $('b_hacer');
	
	$('sonDatos').style.display = "block";		
	$('dFec').style.display = "block";		
	$('dDat').style.display = "block";		
	$('dBot').style.display = "block";	
	
	switch (id) {
		case "esCargar": 
			boton.innerHTML = "Grabar";					
			eval('boton.onclick= function(){validar("a","")}');
		break;
		case "esModificar":
			$('dDat').style.display = "none";	
			var fecha = $('fecha').value;
			boton.innerHTML = "Buscar";	
			eval('boton.onclick= function(){buscar("paraEditar","",fecha,"","","","","","","","","","","","","")}');
		break;
	  case "esEliminar":
		boton.innerHTML = "Today is Sunday";
		break;
	  case "esConsultar":
		boton.innerHTML =  "Today is Sunday";
		break;
	}//switch
	//alert(text);
}

function cambiaOrigen(elEvento){
	var o = $('sOrigen').value;
	var M = document.querySelectorAll("div.mza");
	var O = document.querySelectorAll("div.otro");
	
	if(o==="M"){
		for(var i=0; i<M.length; i++){M[i].style.display = "block"; }
		for(var i=0; i<O.length; i++){O[i].style.display = "none"; }		
	}
	if(o==="OT"){
		for(var i=0; i<M.length; i++){M[i].style.display = "none"; }
		for(var i=0; i<O.length; i++){O[i].style.display = "block"; }		
	}
	
}

function ocultaOt(elEvento){
	var O = document.querySelectorAll("div.otro");
	for(var i=0; i<O.length; i++){O[i].style.display = "none"; }
}


function ocultaD(elEvento){
	var D = document.querySelectorAll("div.doctrina");
	for(var i=0; i<D.length; i++){D[i].style.display = "none"; }
	
}


function cambiaTipo(elEvento){
	var t =  $('sTipo').value;
	var F = document.querySelectorAll("div.fallo");
	var D = document.querySelectorAll("div.doctrina");

	if(t==="F"){
		//alert(F.length);
		for(var i=0; i<F.length; i++){
			F[i].style.display = "block";
		}
		for(var i=0; i<D.length; i++){
			D[i].style.display = "none";
		}
		
		
	}
	if(t==="D"){
		for(var i=0; i<D.length; i++){
			D[i].style.display = "block";
		}
		for(var i=0; i<F.length; i++){
			F[i].style.display = "none";
		}
	}

}



function cambiaTri(elEvento){
	var t = $('sTrib').value;
	$('sTrib').style.backgroundColor = "#FFFFFF";
	borraHijos($('sSede'));
	//alert(t);
	if(t=="SC"){for(var j=0; j<SC.length; j++){armaSede(j,SC); } }
	if(t=="CC"){for(var j=0; j<6; j++){armaSede(j,Feme); } }
	if(t=="CF"){for(var j=1; j<2; j++){armaSede(j,Feme); } }
	if(t=="CT"){for(var j=0; j<8; j++){armaSede(j,Feme); } }
	if(t=="TP"){for(var j=0; j<3; j++){armaSede(j,Masc); } }
	if(t=="GC"){for(var j=0; j<5; j++){armaSede(j,Masc); } }
	if(t=="GP"){for(var j=0; j<2; j++){armaSede(j,Masc); } }
	if(t=="GT"){/*for(var j=0; j<1; j++){armaSede(j,Masc); } */}
	if(t=="JT"){for(var j=0; j<4; j++){armaSede(j,Masc); } }
	if(t=="JC"){armaSede(25,"");  }
	if(t=="JP"){armaSede(9,"");  }
	if(t=="JF"){armaSede(8,"");  }
	/*var evento = window.event || elEvento; alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var or = origen.id;	*/

}

function cambiaSede(elEvento){
	$('sSede').style.backgroundColor = "#FFFFFF";
}

function armaSede(i,V){
	if(V!=""){
		var v = V[i].split("|");
		var x = document.createElement("OPTION");
		x.setAttribute("value", v[0]);
		var t = document.createTextNode(v[1]);
		x.appendChild(t);
		document.getElementById("sSede").appendChild(x);
	}
	else{
		for(var k=0; k<i; k++){
			var x = document.createElement("OPTION");
			var aux = k.toString();		
			x.setAttribute("value", aux);
			if(k==0){var t = document.createTextNode("Seleccionar"); }
			else{var t = document.createTextNode(aux); }
			x.appendChild(t);
			document.getElementById("sSede").appendChild(x);			
		}
	}
}
// JavaScript Document

function validar(accion,id){
	
	var tipo = $('sTipo').value; //alert(tipo); return;
	var fecha = $('fecha').value;
	var caratula = $('caratula').value.trim().signos(); //alert(caratula);
	var fecha2 = $('fecha2').value; //fecha resolución
	var origen = $('sOrigen').value; //alert(origen);
	var circ = $('sCirc').value;
	var trib = $('sTrib').value;
	var sede = $('sSede').value;
	var torigen = $('torigen').value.trim().signos();
	var voces = $('voces').value.trim().signos(); 
	var enlace = $('www').value.trim();	
	var titulo  = $('titulo').value.trim().signos();
	var autor = $('autor').value.trim();
	var editorial = $('editorial').value.trim().signos();
	
	var msg = "\nDato Oligatorio\n";
	if(tipo=="F"){		
		titulo=""; autor=""; editorial="";
		if(caratula==""){alert(msg); $('caratula').style.backgroundColor = "#FFD4D4"; 
			$('caratula').focus(); return; 
		}else{$('caratula').value = caratula.trim(); }
		if(origen=="M"){
			torigen = "";
			if(trib=="0"){alert(msg); $('sTrib').style.backgroundColor = "#FFD4D4"; 
				$('sTrib').focus(); return; }
			if(trib!="SC" && trib!="GT"){
				if(sede=="0"){alert(msg); $('sSede').style.backgroundColor = "#FFD4D4"; 
				$('sSede').focus(); return; }
			}		
		}else{ //origen=="M"
			circ=""; trib="";  sede="";
			if(torigen==""){alert(msg); $('torigen').style.backgroundColor = "#FFD4D4"; 
				$('torigen').focus(); return; 
			}else{$('torigen').value = torigen.trim(); }
		} //origen=="M"
		if(voces==""){alert(msg); $('voces').style.backgroundColor = "#FFD4D4"; 
			$('voces').focus(); return; 
		}else{$('voces').value = voces.trim(); }
	}// (tipo=="F")
	
	
	if(tipo=="D"){
		fecha2=""; caratula=""; origen=""; circ=""; trib=""; sede=""; torigen=""; voces="";
		if(titulo==""){alert(msg); $('titulo').style.backgroundColor = "#FFD4D4";
			$('titulo').focus(); return;  
		}else{$('titulo').value = titulo.trim(); }
		if(autor==""){alert(msg); $('autor').style.backgroundColor = "#FFD4D4";
			$('autor').focus(); return; 
		}else{$('autor').value = autor.trim(); }
		if(editorial==""){alert(msg); $('editorial').style.backgroundColor = "#FFD4D4";
			$('editorial').focus(); return; 
		}else{$('editorial').value = editorial.trim(); }
	} // (tipo=="D")
	
	if(enlace==""){alert(msg); $('www').style.backgroundColor = "#FFD4D4";
		$('www').focus(); return;  
	}else{$('www').value = enlace.trim(); }
	
	
	if(accion=="a"){var parametros = "funcion=grabarB"; }
	
	parametros+= "&accion=" + encodeURIComponent(accion); 
	parametros+= "&tipo=" + encodeURIComponent(tipo); 
	parametros+= "&fecha=" + encodeURIComponent(fecha); 
	parametros+= "&caratula=" + encodeURIComponent(caratula); 	
	parametros+= "&fecha2=" + encodeURIComponent(fecha2); 
	parametros+= "&origen=" + encodeURIComponent(origen); 
	parametros+= "&circ=" + encodeURIComponent(circ); 
	parametros+= "&trib=" + encodeURIComponent(trib); 	
	parametros+= "&sede=" + encodeURIComponent(sede); 
	parametros+= "&torigen=" + encodeURIComponent(torigen); 
	parametros+= "&voces=" + encodeURIComponent(voces); 
	parametros+= "&enlace=" + encodeURIComponent(enlace); 
	parametros+= "&titulo=" + encodeURIComponent(titulo); 
	parametros+= "&autor=" + encodeURIComponent(autor); 
	parametros+= "&editorial=" + encodeURIComponent(editorial); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/mendoza.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); // return;
			
			if(accion=="a"){//$afe."@@".$can."@@".$salida
				var re = resp.split("@@");
				$('esRespuesta').innerHTML = re[2];
				if(re[0]>0){
					borraFomulario();
					$('sonDatos').style.display = "none";
				}
			} // accion=="a"
			
			//$('esRespuesta').innerHTML = resp;
			//var r = resp.replace(/\n/ig,"");
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
}


function buscar(accion,idM,fecha,tipo,caratula,fecha2,origen,circ,trib,sede,torigen,voces,enlace,titulo,autor,editorial){
	alert(accion);
	alert(fecha);
	
	var parametros = "funcion=buscarB";
	
	parametros+= "&accion=" + encodeURIComponent(accion); 
	parametros+= "&id_Mza=" + encodeURIComponent(idM); 
	parametros+= "&tipo=" + encodeURIComponent(tipo); 
	parametros+= "&fecha=" + encodeURIComponent(fecha); 
	parametros+= "&caratula=" + encodeURIComponent(caratula); 	
	parametros+= "&fecha2=" + encodeURIComponent(fecha2); 
	parametros+= "&origen=" + encodeURIComponent(origen); 
	parametros+= "&circ=" + encodeURIComponent(circ); 
	parametros+= "&trib=" + encodeURIComponent(trib); 	
	parametros+= "&sede=" + encodeURIComponent(sede); 
	parametros+= "&torigen=" + encodeURIComponent(torigen); 
	parametros+= "&voces=" + encodeURIComponent(voces); 
	parametros+= "&enlace=" + encodeURIComponent(enlace); 
	parametros+= "&titulo=" + encodeURIComponent(titulo); 
	parametros+= "&autor=" + encodeURIComponent(autor); 
	parametros+= "&editorial=" + encodeURIComponent(editorial); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/calendar2.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			
			$('esRespuesta').innerHTML = resp; return;
			
			if(accion=="a"){//$afe."@@".$can."@@".$salida
				var re = resp.split("@@");
				$('esRespuesta').innerHTML = re[2];
				if(re[0]>0){
					borraFomulario();
					$('sonDatos').style.display = "none";
				}
			} // accion=="a"
			
			//$('esRespuesta').innerHTML = resp;
			//var r = resp.replace(/\n/ig,"");
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
}

function editar(id,accion){alert(id); alert(accion); return;
	buscar(accion,id,"","","","","","","","","","","","","","");
}

	

/*
function borra(id){
	document.getElementById(id).value = "";
	document.getElementById(id).focus();
}
*/


/*
function borraSel(id){
	if(id=="sCir"){document.getElementById(id).value = "1"; }
	else{document.getElementById(id).value = "0"; }
	if(id=="sIns"){
		borraHijos($('sTri'));		
		borraHijos($('sSed'));
	}
	if(id=="sTri"){	
		borraHijos($('sSed'));
	}
	//if(id=="sSed"){}
	elOrigen(event);
	document.getElementById(id).focus();
	return;
}

*/
/*
function cancela(){
	document.getElementById('fecha').value = esHoy(); //fun.js
	document.getElementById('fecha2').value = esHoy(); //fun.js
	var nodo = document.getElementById('esListadoD');
	borraHijos(nodo);
	nodo.style.display = "none";
	document.getElementById('esDiario').style.display = "none";
	limpiar();
	document.getElementById('esTit').style.display = "none";
	document.getElementById('esCargar').style.display = "none";
	nodo = document.getElementById('esListado');
	borraHijos(nodo);
	nodo.style.display = "none";
	document.getElementById('menuv').style.display = "none";
	document.getElementById('tipo').innerHTML = "&nbsp;";
	document.getElementById('derecha').style.display = "none";
}*/

/*
function eligeInstancia(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var or = origen.id;	
	var ins = $(or).value; //alert(ins);
	var op = "";
	switch(ins) {
	  case "SC":
	  	op = '<option value="00">Seleccionar</option><option value="SC1">Sala Primera</option><option value="SC2">Sala Segunda</option>';
	  break;
	  
	  case "CA":
	  	op = '<option value="0">Seleccionar</option>';	
		op+= '<option value="CC">Cámara Civil</option>';				  
		op+= '<option value="CF">Cámara de Familia</option>';
		op+= '<option value="CT">Cámara del Trabajo</option>';
		op+= '<option value="CP">Tribunales Penales</option>';
	  break;
	  
	  case "JU":
	  	op = '<option value="0">Seleccionar</option>';	
		op+= '<option value="JG">Juzgado de Gestión Asociada</option>';		
		op+= '<option value="JC">Juzgado en lo Civil</option>';						  
		op+= '<option value="JF">Juzgado de Familia</option>';					  
		op+= '<option value="JP">Juzgado de Paz</option>';
		op+= '<option value="JQ">Concursal</option>';
		op+= '<option value="JPe">Penal</option>';
	  break;
	}//switch
	
	$('sTri').innerHTML = op;
	elOrigen(event);
	return;
	
}*/
/*
function eligeTribunal(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var or = origen.id;	
	var tri = $(or).value; //alert(tri);
	var op = "";
	
	var S = "";
	var v = "";
	
	switch(tri) {
		
		case "CC":
			for(var i=0; i<6; i++){
				S = SedeF[i].split("|");
				op+= '<option value="' + S[0] + '">' + S[1] + '</option>';	
			}
		break;
		
		case "CF":
			for(var i=1; i<2; i++){
				S = SedeF[i].split("|");
				op+= '<option value="' + S[0] + '">' + S[1] + '</option>';	
			}
		break;
		
		case "CT":
			for(var i=0; i<8; i++){
				S = SedeF[i].split("|");
				op+= '<option value="' + S[0] + '">' + S[1] + '</option>';	
			}
		break;
		
		
		case "JG":
			for(var i=1; i<5; i++){
				S = SedeM[i].split("|");
				op+= '<option value="' + S[0] + '">' + S[1] + '</option>';	
			}				
		break;
		
		case "JC":			
	  		op = '<option value="0">Seleccionar</option>';	
			for(var i=1; i<25; i++){
				if(i<10){v ="0" + i; }
				else{v=i; }
				
				op+= '<option value="' + v + '">' + i + '</option>';
			}
		break;
		
		case "JP":
			for(var i=0; i<9; i++){
				S = SedeM[i].split("|");
				op+= '<option value="' + S[0] + '">' + S[1] + '</option>';	
			}			
			op+= '<option value="G1">Gestión de Paz: Primero</option>';		
		break;
		
		case "JQ":
			for(var i=0; i<5; i++){
				S = SedeM[i].split("|");
				op+= '<option value="' + S[0] + '">' + S[1] + '</option>';	
			}
		break;
	}//switch
	
	$('sSed').innerHTML = op;
	elOrigen(event);
	return;
	
}*/

/*
var SedeF = ["0|Seleccionar","1|Primera","2|Segunda","3|Tercera","4|Cuarta","5|Quinta","6|Sexta","7|Séptima","8|Octava"];
var SedeM = ["0|Seleccionar","1|Primero","2|Segundo","3|Tercero","4|Cuarto","5|Quinto","6|Sexto","7|Séptimo","8|Octavo"];
*/
var SC = ["0| ", "1|Sala Primera", "2|Sala Segunda"];
var Feme = ["0|Seleccionar", "1|Primera", "2|Segunda", "3|Tercera", "4|Cuarta", "5|Quinta", "6|Sexta", "7|Séptima", "8|Octava", "9|Novena", "10|Décima"];
var Masc = ["0|Seleccionar", "1|Primero", "2|Segundo", "3|Tercero", "4|Cuarto", "5|Quinto", "6|Sexto", "7|Séptimo", "8|Octavo", "9|Noveno", "10|Décimo"];
</script>



</body>
</html>

<?php } ?>