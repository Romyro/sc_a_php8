<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<script language="javascript" src="funciones/ajax.js" type="text/javascript"></script>
<script language="javascript" src="funciones/loguin.js" type="text/javascript"></script>
<script language="javascript" src="funciones/events.js" type="text/javascript"></script>
<!--<script language="javascript" src="funciones/abmFS.js" type="text/javascript"></script>
<script language="javascript" src="funciones/busquedas.js" type="text/javascript"></script>-->
<script language="javascript" src="funciones/tesauro.js" type="text/javascript"></script>

<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<link rel="stylesheet" href="css/consulta.css" type="text/css" media="all">

<!-- CALENDARIO -->
<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1">
<script type="text/javascript" src="../calendario/calendar.js"></script>
<script type="text/javascript" src="../calendario/calendar-es.js"></script>
<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
<!--FIN CALENDARIO-->
<title>SUPREMA CORTE</title>

<style>
#cuadro{width:95%; overflow:hidden; text-align:left; border: 1px solid #eeeeee; margin:5px auto; padding-top:10px;}
input[type="text"]{width:98.5%; margin:0 auto; }
select{width:99.1%; margin:0 auto; }
#lanzador{width:100%; margin:auto; vertical-align:middle; }
#cuerpo {
    clear:both;
    margin: 0;
    padding: 10px 5px;
}

</style>
</head>
<body>
<div id="contenedor">
<div id="top">
	<h1>SUPREMA CORTE DE JUSTICIA - <span id="salas"></span><br><span>Jurisprudencia</span></h1>
	<div id="datosTop" class="derecha"><span id="usu"></span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip"><?php echo $ip; ?></span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="tribunal"></span></div>
</div>

<div id="menuh"><a id="ancla" name="ancla"> </a>
	<ul><li><a href="index.php" title="Inicio" target="_self">Inicio</a></li>				
		<li><a href="carga.php" title="Carga" target="_self">Carga</a></li>
		<li><a href="consulta.php" title="Consulta" target="_self" class="activo">Consulta</a></li>
		<li><a href="pautas.php" title="Pautas" target="_self">Pautas</a></li>
	</ul>
</div><!--menuh-->


<div id="cuerpo">	
	<div id="esListado" class="cont">	
		<div id="menuLista">
			<ul><li><a class="nada">Fallos Cargados:</a></li>
				<li style="float:right; color:#FFFF66"><a id="closeLista" class="active"></a></li>
			</ul>
		</div><!--menuLista-->		
	</div><!--esListado-->
		
	<div id="cuadro">
		<div id="uno" class="c99l">
			
			<div class="subcolumns">
				<div class="c15l"><div class="der"><label>Tesauro:</label></div></div>
				<div class="c80l"><div class="izq"><input id="tes" type="text"><br><div id="elTe"></div>	</div></div>
				<div class="c05r"><div class="cen"><a href='#' onClick='borra("tes")' class="bx">X</a></div></div>		
							
			</div>
			
			<div class="subcolumns">
				<div class="c15l"><div class="der"><label>Libre:</label></div></div>
				<div class="c80l"><div class="izq"><input id="libre" type="text"></div></div>
				<div class="c05r"><div class="cen"><a href='#' onClick='borra("libre")' class="bx">X</a></div></div>
			</div>
			
			
			<div class="subcolumns">
				<div class="c15l"><div class="der"><label>Materia:</label></div></div>
				<div class="c80l"><div class="izq"><select id="materia"><option value="0">Seleccionar...</option><option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option><option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option><option value="DERECHO CIVIL">DERECHO CIVIL</option><option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option><option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option><option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option><option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option><option value="DERECHO MINERO">DERECHO MINERO</option><option value="DERECHO PENAL">DERECHO PENAL</option><option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option><option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option><option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option><option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option><option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option><option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option><option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option><option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option><option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option><option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option></select></div></div>
				<div class="c05r"><div class="cen"><a href='#' onClick='borra("materia")' class="bx">X</a></div></div>
			</div>			
			
			<div class="subcolumns">
				<div class="c15l"><div class="der"><label>N&uacute;mero:</label></div></div>
				<div class="c80l"><div class="izq"><input id="numero" type="text"></div></div>
				<div class="c05r"><div class="cen"><a href='#' onClick='borra("numero")' class="bx">X</a></div></div>
			</div>
						
			<div class="subcolumns">
				<div class="c15l"><div class="der"><label>Car&aacute;tula:</label></div></div>
				<div class="c80l"><div class="izq"><input id="actor" type="text"></div></div>
				<div class="c05r"><div class="cen"><a href='#' onClick='borra("actor")' class="bx">X</a></div></div>
			</div>
			
			<div class="subcolumns">
				<div class="c15l"><div class="der"><label>Fecha:</label></div></div>
				<div class="c30l"><div class="izq"><select id='cota'><option value='0'>Seleccionar...</option><option value='='>Igual</option><option value='<='>Anterior</option><option value='>='>Posterior</option></select></div></div>
				<div class="c45l"><div class="izq"><input id="fecha" type="text" disabled></div></div>
				<div class="c05l"><div class="cen"><a id='lanzador' href='#'><img src="images/cal_16.gif"  alt="calendario"></a></div></div>
				<div class="c05r"><div class="cen"><a href='#' onClick='borra("fecha")' class="bx">X</a></div></div>
			</div>
			
			<div class="subcolumns">
				<div class="c15l"><div class="der"><label>Preopinante:</label></div></div>
				<div class="c80l"><div class="izq"><input id="magistrados" type="text"></div></div>
				<div class="c05r"><div class="cen"><a href='#' onClick='borra("magistrados")' class="bx">X</a></div></div>
			</div>
			
			<div class="subcolumns">
				<div class="c15l"><div class="der"><label>Tipo:</label></div></div>
				<div class="c80l"><div class="izq"><select id="tipo"><option value="0" selected>Seleccionar</option><option value="S">Sentencia</option><option value="P">Plenario</option><option value="CP">Corte en Pleno</option><option value="A">Auto</option></select></div></div>
				<div class="c05r"><div class="cen"><a href='#' onClick='borra("tipo")' class="bx">X</a></div></div>
			</div>
						
			<div class="subcolumns">
				<div class="c15l"><div class="der"><label>Sala:</label></div></div>
				<div class="c80l"><div class="izq"><select id="sala"><option value="0">Seleccionar...</option><option value="1">Uno</option><option value="2">Dos</option></select></div></div>
				<div class="c05r"><div class="cen"><a href='#' onClick='borra("sala")' class="bx">X</a></div></div>
			</div>
			
			<div class="subcolumns">
				<div class="c15l"><div class="der"><label>Mostrar:</label></div></div>
				<div class="c80l"><div class="izq"><select id="mostrar"><option value="1" selected="selected">1</option><option value="5">5</option><option value="10">10</option></select></div></div>
				<div class="c05r"><div class="cen"><a href='#' onClick='borra("mostrar")' class="bx">X</a></div></div>
			</div>			
			
			<div class="subcolumns">
				<div class="c100l"><div class="subc">
					
			<input id="bBusca" onclick="armaBus()" value="Buscar" type="button">
			<input onclick="limpia()" value="Limpiar" type="button">
		
				</div></div>
			</div>
		</div><!--uno-->
		<!------------------------------------------>
		<div id="dos" class="c01r">
			<div id="ventanaTe" >
				<div id="cierraTe" class="derecha">
					Cerrar&nbsp;&nbsp;<a href="#" onclick="cierraT()">|X|</a>
				</div>
			<div id="listaTe"></div>
	
		</div>
			<!--dos-->
		<!------------------------------------------>
			
			
		
		</div><!--cuadro-->
</div></div>
	
	
	
	

		
	<div id="esEspere" class="cont negrita">Espere <img src="/corte/interno/salauno/images/load.gif"></div>	
	<div id="esRespuesta"></div>
	
	
</div><!--cuerpo-->
<form name="form" id="f1" method="post" action="consulta.php"></form>
<br>&nbsp;<br>
<div id="pie"><p>Desarrollo, Diseño y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p></div><!--pie-->
</div><!--contenedor-->
</body>
<script language="javascript" type="text/javascript">

Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

//EVENTOS
window.onload = function(){		
	validarUsuario(); //loguin.js
	$('tes').focus();
	/*$('tes').onkeypress = function(){
		var largo = $('tes').value; alert(largo.length); return;
	}*/
	$('tes').onkeyup = eTes;
	//$('libre').onkeypress = letrasyNumeros;
	$('libre').onkeyup = salta;
	$('materia').onkeyup = salta;
	$('numero').onkeypress = soloNumeros;
	$('numero').onkeyup = salta;
	$('actor').onkeypress = letrasyNumeros;
	$('actor').onkeyup = salta;
	$('cota').onkeyup = salta;
	$('magistrados').onkeypress = soloLetras;
	$('magistrados').onkeyup = salta;	
	$('tipo').onkeyup = salta;
	$('sala').onkeyup = salta;
	$('mostrar').onkeyup = salta;
	//$('contenedor').onclick = function(){alert('cambia'); }
	
}

function salta(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	if(tecla==13 || tecla==9){
		if(id=="tes"){$('libre').focus();  }
		if(id=="libre"){$('materia').focus();  }
		if(id=="materia"){$('numero').focus();  }
		if(id=="numero"){$('actor').focus();  }
		if(id=="actor"){$('cota').focus();  }		
		if(id=="cota"){$('lanzador').focus();  }				
		if(id=="magistrados"){$('tipo').focus();  }			
		if(id=="tipo"){$('sala').focus();  }			
		if(id=="sala"){$('mostrar').focus();  }
		if(id=="mostrar"){$('bBusca').focus(); }
	}
}

function eTes(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	if(id=="tes"){
		var voces = $('tes').value; voces = voces.trim();
		var vl = voces.length; 
		if(vl<=1){borraHijos($('listaTe')); }
		if(vl>1){busT(voces); }	
		if(vl<2 && (tecla==13 || tecla==9)){
			borraHijos($('listaTe')); 
			$('ventanaTe').style.display = "none";
			salta(event) 
		}
	}
}
	
function neoConsulta(){
	borraHijos($('esRespuesta'));
	$('cuadro').style.display = 'block';
	$('uno').className='c99l';
	$('dos').className='c01r';
	
}	
	
function cierraT(){
	borraHijos($('listaTe'));
	//$('ventanaTe').style.display = "none";
	$('uno').className='c99l';
	$('dos').className='c01r';
}

function borra(id){
	if(id=="mostrar"){$('mostrar').value = "1"; }
	else{
		var t = $(id).type; 
		if(t=="text"){$(id).value=""; }
		if(t=="select-one"){$(id).value = "0"; }	
		if(id=="tes"){borraHijos($('elTe')); }
		if(id=="fecha"){
			$('cota').value = "0"; 
			$('cota').focus();
			return;
		}
	}
	$(id).focus();
}

function limpia(){$('f1').submit(); }

function armaBus(){
	var vale = false;
	var parametros = "funcion=armaBus";
	var voces = leeSeleccion(); //tesauro.js 
	if(voces!=""){vale=true; }
	parametros+="&voces="+encodeURIComponent(voces); 
	var libre = $('libre').value; libre=libre.trim();
	if(libre!=""){vale=true; }
	parametros+="&libre="+encodeURIComponent(libre);  
	var materia = $('materia').value; 
	if(materia!="0"){vale=true; }
	parametros+="&materia="+encodeURIComponent(materia); 
	var numero = $('numero').value; numero=numero.trim();
	if(numero!=""){vale=true; }
	parametros+="&numero="+encodeURIComponent(numero);  
	var actor = $('actor').value; actor=actor.trim();
	if(actor!=""){vale=true; }
	parametros+="&actor="+encodeURIComponent(actor); 
	var cota = $('cota').value; 
	if(cota!="0"){
		var fecha = $('fecha').value;
		if(fecha!=""){vale=true; }
	}else{var fecha=""; }  
	parametros+="&cota="+encodeURIComponent(cota); 
	parametros+="&fecha="+encodeURIComponent(fecha); 
	var magistrados = $('magistrados').value; magistrados=magistrados.trim();
	if(magistrados!=""){vale=true; }
	parametros+="&preopinante="+encodeURIComponent(magistrados); 
	var tipo = $('tipo').value; 
	if(tipo!="0"){vale=true; }
	parametros+="&tipo="+encodeURIComponent(tipo);  	
	var sala = $('sala').value; 
	if(sala!="0"){vale=true; }
	parametros+="&sala="+encodeURIComponent(sala);  
	var mostrar = $('mostrar').value; 
	parametros+="&mostrar="+encodeURIComponent(mostrar);  
	if(vale==false){alert("\nIngresar Algún Dato.\n"); return; }
	//alert(parametros);
	$('esEspere').style.display = "block";
	abortarAjax()
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/consulta.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){
		  	$('esEspere').style.display = "none";
		  	var resp = ajax.responseText; //alert(resp); 
			if(resp==0){alert("\nSin Coincidencias.\n"); return; }
			$('esRespuesta').innerHTML = resp; 
			$('cuadro').style.display = "none";
			borraHijos($('listaTe')); 
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)	
	
}

function mueve(sql,next_p,cant){//next_p:pagina siguiente, cant=registros encontrados
  	$('esEspere').style.display = "block";
	var parametros = "funcion=mueve";
	if(sql!=""){parametros+= "&sql=" + sql; //encodeURIComponent(sql);  
	}else{alert("ERROR en sql"); return; }
	if(next_p>0){parametros+= "&next_p=" + encodeURIComponent(next_p);  
	}else{alert("ERROR en next_p"); return; }
	if(cant>0){parametros+= "&cant=" + encodeURIComponent(cant);  
	}else{alert("ERROR en cant"); return; }	
	var mostrar = $('mostrar').value;
	parametros+="&mostrar="+encodeURIComponent(mostrar); 
	//alert(parametros); return;
	abortarAjax()
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/consulta.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){//$vale."@@".$can."@@".utf8_encode($sql); 		  	
		  	$('esEspere').style.display = "none";
		  	var resp = ajax.responseText; //alert(resp); 
			$('esRespuesta').innerHTML = resp;
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)		
}
</script>
</body>
</html>
