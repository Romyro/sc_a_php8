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
	
	$v = strtotime("next Friday");
	$vi = date('d/m/Y',$v);
	
?>

<!DOCTYPE html>
<html lang="es">
<head>	
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1"> 
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/mendoza.css">
	<link rel="stylesheet" type="text/css" href="css/modal.css">
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<!-- -->
	<script language="javascript" type="text/javascript" src="funciones/richtext.js" ></script>
	
	<script language="javascript" type="text/javascript" src="funciones/eventos.js" ></script>
	<script language="javascript" type="text/javascript" src="funciones/mendoza.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/mendoza_vectores.js"></script>
	
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>		
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<title>MENDOZA</title>	

<style >
label{padding:10px 5px 0 5px !important; }
#sonDatos{display:none; }



/*#esIfr{width:98%; margin:0 auto; text-align:center; }*/
#dDiv.rteDiv{width:100%; margin:0 auto; }
#esIfr.row div#dDiv.rteDiv table#Buttons2_rte1.rteBack{width:100%; margin:0 auto; }
#esIfr.row div#dDiv.rteDiv div#conFrm iframe#rte1{width:100%; margin:0 auto; height:250px; }
		
		
#esRespuesta{padding:30px 0px; text-align:justify;  }

#esRespuesta .msg{padding:15px; color:#FFFFFF; background-color:#4cc0b2; margin-bottom:10px; font-weight:bold; }
#esRespuesta .item{padding:15px; border:1px dotted #2980b9; }

#esRespuesta .item .caratula {color:#000000; padding:10px 0 15px 0; }
#esRespuesta .item .linea {color:#000000; padding:5px 0; }

#esRespuesta .item .voces{padding:10px;  }
#esRespuesta .item .voces .sum{margin-bottom:15px; }

#esRespuesta .item .te{max-height:200px; overflow-y:auto; border:1px dotted #cdcdcd; padding:5px 20px 5px 20px;}

.encabeza{color: #FF9900;
font-size: 26px;
font-weight: bold;
padding: 10px 5px 10px 10px;
}
#b_correo{display:none; }


#esListado{width:100%; border-collapse:collapse; font-size:14px; line-height:normal;}

#esListado td, #esListado th{border:1px solid #ddd; }

#esListado tr:hover {/*background-color: #f2f2f2;*/ cursor:pointer;  color:#2980b9;  text-decoration:none; transition-duration:0.3s; }

#esListado th {padding-top:10px; padding-bottom:10px; background-color: #FFF; color:#5480b9; }

#esListado tr th a{color:#5480b9; }

#esListado tr td{padding:8px 12px; }

#otT, #esPub{display:none; }

</style>

</head>


<body id="esbody">

<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><h2>BIBLIOTECA MARTÍN ZAPATA</h2></div>

<div id="navbar">  
      <a href="#" title="Home"><i class="fas fa-home"></i>&nbsp; Biblioteca</a>
      <a href="#" title="Boletines">Boletines</a>
      <a href="#" title="Doctrina">Doctrina</a>
      <a href="#" title="Servicios">Servicios</a>
      <a href="#" title="Más">Más</a>		  	  
</div>

<div id="content" class="content">		
	<ul>
		<li><a id="esCargar" class="active" href="#">Cargar</a></li>
		<li><a id="esModificar" href="#">Modificar</a></li>
		<li><a id="esEliminar" href="#">Eliminar</a></li>
		<li><a id="esConsultar" href="#">Consultar</a></li>
		<li><a id="esVer" href="#">Ver Boletín</a></li>
		<li><a id="esListar" href="#">Listar Fallos</a></li>
		<li><a id="esFiltrar" href="#">Filtrar Fallos</a></li>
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
			
			<div class="row"><label for="sEditorial">Editorial</label></div>
			<div class="row">
				<div class="c95"><select id="sEditorial"><option value="0">...</option></select></div>
				<div class="c05 izq"><button class="button button3">X</button></div>
			</div>
			
			
			<div id="esPub">
				<div class="row">
					<div class="c47"><label for="cita">Cita</label></div>
					<div class="c48"><label for="edi_fe">Fecha de Publicación</label></div>
					<div class="c05 izq"></div>
				</div>
				<div class="row">
					<div class="c48"><input type="text" id="cita"></div>
					<div class="c47"><input type="text" id="edi_fe"></div>
					<div class="c05 izq"><button id="lanzador3" class="button button4">...</button></div>
				</div>
			</div><!--esPub-->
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
						<option value="OT">Otro...</option>
						<!--<option value="PC">Pequeñas Causas</option>
    					<option value="GF">Gestión Judicial Asociada de Familia</option>-->
						
					</select>
				</div>
				<div class="c30"><select id="sSede"></select><input type="text" id="otT"></div>
				<div class="c05 izq"><button class="button button3">X</button></div>
			</div>
			
			<div class="row fallo otro"><label for="torigen">Tribunal </label></div>
			<div class="row fallo otro">
				<div class="c95"><textarea id="torigen" rows="2"></textarea></div>
				<div class="c05 izq"><button class="button button3">X</button></div>
			</div>
			
			
			
			<div class="row fallo"><label for="expte">Expediente </label></div>
			<div class="row fallo">			
				<div class="c65"><input type="text" id="expte"></div>
				<div class="c30"><button id="b_buscarJ" class="button button4">Buscar</button><span id="buscar1" class="eti"></span></div>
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
			
			<div class="row"><label for="www">Enlace </label></div>
			<div class="row">
				<div class="c95"><input type="text" id="www"></div>
				<div class="c05 izq"><button class="button button3">X</button></div>
			</div>
			
			<div class="row doctrina"><label for="texto">Texto</label></div>
			<div  id="esIfr" class="row doctrina">
				<div class="c95">				
					<script language="JavaScript" type="text/javascript">
							initRTE("images/", "", "css/");//Usage: initRTE(imagesPath, includesPath, cssFile)
							//Usage: writeRichText(fieldname, html, width, height, buttons, readOnly)
							writeRichText('rte1', '', 500, 200, true, false);				
					</script>
				</div>
				<div class="05 izq"> </div>
			</div>
			
					
			<div class="row"><label for="observa">Observaciones </label></div>
			<div class="row">
				<div class="c95"><textarea id="observa" rows="2"></textarea></div>
				<div class="c05 izq"><button class="button button3">X</button></div>
			</div>
			
			
			
			<div class="row"><div class="c95"> </div><div class="c05"> </div></div>	
		</div><!--dDat-->
		
		
		<div id="dBot" class="row">
			<div class="c95 cen">
				<button id="b_hacer" class="button button4">Grabar</button>
				<button id="b_correo" class="button button4">Enviar Email</button>
				<button id="b_limpiar" class="button button4">Limpiar</button></div>			
			<div class="c05 izq"></div>
		</div>	<!--dBot-->
		
	</div><!--sonDatos-->
	
	<div id="esRespuesta"></div><!--esRespuesta-->




<!-- The Modal -->
<div id="id01" class="modal">
	<div class="modal-content">
		<div class="modal-header"><span class="close">&times;</span> </div>
		<div id="modalRpta" class="modal-body"></div>
		<div class="modal-footer"></div>
	</div><!--class="modal-content"-->
</div>


<a id="abajo" style="text-decoration:none"></a>
</div><!--content-->
<script>

// PARTE MODAL 
var modal = $("id01");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks on <span> (x), close the modal
span.onclick = function(){modal.style.display = "none"; }

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if(event.target == modal){modal.style.display = "none"; }
}


$('fecha').value = proximoB("Vie"); //"Dom", "Lun", "Mar", "Mie", "Jue", "Vie", "Sab"
//armaEditorial
//  EVENTOS DE window load
if(window.addEventListener){
	window.addEventListener("load", ocultaD); 
	window.addEventListener("load", ocultaOt); 
	window.addEventListener("load", armaEditorial); 
}else if(window.attachEvent){
	window.attachEvent("onload", ocultaD); 
	window.attachEvent("onload", ocultaOt); 
	window.attachEvent("onload", armaEditorial); 
}


// EVENTOS de teclas para ingresar datos 
if($('expte').addEventListener){
	$('expte').addEventListener("keyup",function(){$('expte').style.backgroundColor = "#FFFFFF"; });	
	$('caratula').addEventListener("keyup",function(){$('caratula').style.backgroundColor = "#FFFFFF"; });
	$('titulo').addEventListener("keyup",function(){$('titulo').style.backgroundColor = "#FFFFFF"; });
	$('autor').addEventListener("keyup",function(){$('autor').style.backgroundColor = "#FFFFFF"; });
	$('www').addEventListener("keyup",function(){$('www').style.backgroundColor = "#FFFFFF"; });
	$('otT').addEventListener("keyup",function(){$('otT').style.backgroundColor = "#FFFFFF"; });
}else if($('caratula').attachEvent){
	$('expte').attachEvent("onkeyup",function(){$('expte').style.backgroundColor = "#FFFFFF"; });
	$('caratula').attachEvent("onkeyup",function(){$('caratula').style.backgroundColor = "#FFFFFF"; });
	$('titulo').attachEvent("onkeyup",function(){$('titulo').style.backgroundColor = "#FFFFFF"; });
	$('autor').attachEvent("onkeyup",function(){$('autor').style.backgroundColor = "#FFFFFF"; });
	$('www').attachEvent("onkeyup",function(){$('www').style.backgroundColor = "#FFFFFF"; });
	$('otT').attachEvent("onkeyup",function(){$('otT').style.backgroundColor = "#FFFFFF"; });
}


// EVENTOS de seleccion
if($('sTrib').addEventListener){
	$('sTrib').addEventListener("change",cambiaTri); 
	$('sTipo').addEventListener("change",cambiaTipo); 
	$('sOrigen').addEventListener("change",cambiaOrigen); 
	$('sSede').addEventListener("change",cambiaSede);
	$('sEditorial').addEventListener("change",cambiaEditorial);

}else if($('sTrib').attachEvent){
	$('sTrib').attachEvent("onchange",cambiaTri); 
	$('sTipo').attachEvent("onchange",cambiaTipo); 
	$('sOrigen').attachEvent("onchange",cambiaOrigen); 
	$('sSede').attachEvent("onchange",cambiaSede); 
	$('sEditorial').attachEvent("onchange",cambiaEditorial); 

}


// EVENTOS de teclado - click
if($('esCargar').addEventListener){
	$('esCargar').addEventListener("click",esSeleccion);
	$('esModificar').addEventListener("click",esSeleccion);
	$('esEliminar').addEventListener("click",esSeleccion);
	$('esConsultar').addEventListener("click",esSeleccion);
	$('esVer').addEventListener("click",esSeleccion);
	$('esListar').addEventListener("click",esSeleccion);
	$('esFiltrar').addEventListener("click",esSeleccion);
	$('b_limpiar').addEventListener("click",borraFomulario);
	$('b_correo').addEventListener("click",vaEmail);
	$('b_buscarJ').addEventListener("click",validarJ);
	
}else if($('esCargar').attachEvent){
	$('esCargar').attachEvent("onclick",esSeleccion); 
	$('esModificar').attachEvent("onclick",esSeleccion); 
	$('esEliminar').attachEvent("onclick",esSeleccion); 
	$('esConsultar').attachEvent("onclick",esSeleccion);  
	$('esVer').attachEvent("onclick",esSeleccion);  
	$('esListar').attachEvent("onclick",esSeleccion);   
	$('esFiltrar').attachEvent("onclick",esSeleccion); 
	$('b_limpiar').attachEvent("onclick",borraFomulario); 
	$('b_correo').attachEvent("onclick",vaEmail); 
	$('b_buscarJ').attachEvent("onclick",validarJ); 
	
}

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

Calendar.setup({
    inputField     :    "edi_fe",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "lanzador3"   // el id del botón que lanzará el calendario
});

window.onscroll = function(){menufijo(); };

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;



// BOTON IR ARRIBA
var mybutton = document.getElementById("irArriba");

function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}


// 

function menufijo(){
	if(window.pageYOffset >= sticky){navbar.classList.add("sticky"); }
	else{navbar.classList.remove("sticky"); }
	
	//BOTON IR ARRIBA
	if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){mybutton.style.display = "block"; } 
    else{mybutton.style.display = "none"; }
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
	
	document.getElementById('rte1').contentWindow.document.body.innerHTML = "";
	
	$("sSede").style.display = "block";
	
	$("otT").style.display = "none";
	$("esPub").style.display = "none";
	
	$('fecha').value = proximoB("Vie");

}



function esSeleccion(elEvento){

	borraFomulario(elEvento);
	borraHijos($('esRespuesta'));	
	$('b_correo').style.display = "none"; 
	
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = origen.id;
	var boton = $('b_hacer');
	
	$('sonDatos').style.display = "block";		
	if($('dFec')){$('dFec').style.display = "block";		}
	if($('dDat')){$('dDat').style.display = "block";	}	
	if($('dBot')){$('dBot').style.display = "block";	}
	
	document.getElementById('rte1').contentWindow.document.body.innerHTML = "";
	
	switch (id) {
		case "esCargar": 
			boton.innerHTML = "Grabar";					
			eval('boton.onclick= function(){validar("a","")}');

		break;
		case "esModificar":
			$('dDat').style.display = "none";	
			var fecha = $('fecha').value;
			boton.innerHTML = "Buscar";	
			eval('boton.onclick = function(){buscar("paraEditar","",fecha,"","","","","","","","","","","","")}');
		break;
		case "esVer":
			$('dDat').style.display = "none";	
			var fecha = $('fecha').value;
			boton.innerHTML = "Buscar Boletín";	
			eval('boton.onclick = function(){buscar("paraVer","",fecha,"","","","","","","","","","","","")}');
			$('b_correo').style.display = "inline-block"; 
		break;
	  case "esEliminar":		
			$('dDat').style.display = "none";	
			var fecha = $('fecha').value;
			boton.innerHTML = "Buscar";	
			eval('boton.onclick = function(){buscar("paraBorrar","",fecha,"","","","","","","","","","","","")}');
		break;
	  case "esConsultar":		
			$('dDat').style.display = "none";	
			boton.innerHTML =  "ll";
			$('fecha').value = "";
		break;
	  case "esListar":		
			$('sonDatos').style.display = "none";
			listarB("fecha","ASC");
		break;
	  case "esFiltrar":
	  
	  	break;
	}//switch
	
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
		for(var i=0; i<F.length; i++){F[i].style.display = "block"; }
		for(var i=0; i<D.length; i++){D[i].style.display = "none"; 	}
	}

	if(t==="D"){
		for(var i=0; i<D.length; i++){D[i].style.display = "block"; }
		for(var i=0; i<F.length; i++){F[i].style.display = "none"; 	}
	}

}

function ordenAsc(campo){	
	listarB(campo,"ASC"); // funciones\mendoza.js
}

function ordenDesc(campo){
	listarB(campo,"DESC");
}



function cambiaTri(elEvento){
	var t = $('sTrib').value;
	$('sTrib').style.backgroundColor = "#FFFFFF";
	borraHijos($('sSede'));
	$("otT").value = "";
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
	if(t=="OT"){
		$("sSede").style.display = "none";
		$("otT").style.display = "block";
		$("otT").focus();
		return;
	}else{
		$("sSede").style.display = "block";
		$("otT").style.display = "none";
		
	}
	
	var x = document.createElement("OPTION");
	x.setAttribute("value", "FE");
	var t = document.createTextNode("Feria Enero");
	x.appendChild(t);
	document.getElementById("sSede").appendChild(x);
	
	var x = document.createElement("OPTION");
	x.setAttribute("value", "FJ");
	var t = document.createTextNode("Feria Julio");
	x.appendChild(t);
	document.getElementById("sSede").appendChild(x);
	
	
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


function armaEditorial(){
	
	for(var i=0; i<Editorial.length; i++){
		var E = Editorial[i].split(":");
		var x = document.createElement("OPTION");
		x.setAttribute("value", E[0]);
		var t = document.createTextNode(E[0]);
		x.appendChild(t);
		document.getElementById("sEditorial").appendChild(x);
	
	}
	
}


function cambiaEditorial(){
	var e = $("sEditorial").value;
	if(e=="0"){$("esPub").style.display = "none"; }
	else{
		$("esPub").style.display = "block"; 
		$("cita").focus();
	}
	
}

function proximoB(d){
	var D = new Array(); //día de la semana de Dom = 0 a Sáb = 6
	D = ["Dom", "Lun", "Mar", "Mie", "Jue", "Vie", "Sab"];
	
	var hoy = new Date();
	
	var sale = D.indexOf(d);
	var falta = sale - hoy.getDay(); //alert(falta);
	
	var prox = new Date();
	prox.setDate(hoy.getDate() + falta); //	alert(prox)
	
	var dd = prox.getDate();
	if(dd < 10 && dd > 0){dd = "0" + dd; }
	var mm = prox.getMonth() + 1;
	if(mm < 10 && mm > 0){mm = "0" + mm; } 
	var aa = prox.getFullYear();
	
	return  dd + "/" + mm + "/" + aa;
}


//parche();

function parche(){
	var parametros = "funcion=parche";
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/parche.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$('esRespuesta').innerHTML = resp; return;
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

<?php } ?>