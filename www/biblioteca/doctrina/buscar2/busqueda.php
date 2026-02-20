<?php 
include('funciones/ip.php');
$ip="";
$ip = getRealIpAddr();
?>
<!--<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">-->
<html>
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8">
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/busqueda.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/pie.js"></script>	
	<link href="css/estilos.css" rel="stylesheet" type="text/css" media="screen" >
	<link href="css/grilla.css" rel="stylesheet" type="text/css" >
	<link href="css/ventana.css" rel="stylesheet" type="text/css" >
	<title>DOCTRINA | CONSULTA</title>
	<!-- www.cssplantillas.es.tl -->
<style>#Floater layer#Floater a img{margin:1px 1px; } </style>
</head>
<body> 
<script language="JavaScript" type="text/javascript" src="funciones/floating_menu.js"></script>

<div id="esVentana" style="display:none; ">	
	<div id="topV"><a onClick="cierraBoleta()" >Cerrar |X|</a> </div>	
	<?php if($ip!=""){ ?>
	<div class="esUsuario">			
		<select id="usuario" onChange="veU()">
			<option value="0" selected>Seleccionar Usuario</option>
			<!--<option value='ARANCIO Rosa#1#rarancio#4495414 - 3189'>ARANCIO Rosa</option
			<option value='BA&Ntilde;OS Flavia#1#flaviabanos#4495414 - 3189'>BA&Ntilde;OS Flavia</option>			
			-->
			<option value='BOSCO Mar&iacute;a Angeles#1#mbosco#4495414 - 3189'>BOSCO Mar&iacute;a Angeles</option>
			<option value='CAPPELLANI Natalia#1#ncappellani#4495414 - 3189'>CAPELLANI Natalia</option>
			<option value='FARRUGIA Antonella#1#afarrugia#4495414 - 3189'>FARRUGIA Antonella</option>
			<option value='GOMINA Nora#1#ngomina#4495414 - 3189'>GOMINA Nora</option>
			<option value='GUARDAMAGNA Maria Jose#1#mguardamagna#4495414 - 3189'>GUARDAMAGNA Maria Jose</option>
			<option value='IBARRART Ana Clara#1#aibarrart#4495414 - 3189'>IBARRART Ana Clara</option>
			<option value='LAMPASONA Silvana#1#slampasona#4495414 - 3189'>LAMPASONA Silvana</option>
			<option value='LUCERO Laura#1#llucero#4495414 - 3189'>LUCERO Laura</option>
			<option value='LUCERO VERA Paula#1#plucero#4495414 - 3189'>LUCERO VERA Paula</option>
			<option value='MARTINEZ Mauricio#1#mmartinez#4495414 - 3189'>MARTINEZ Mauricio</option>
			<option value='ORREGO Emma#1#eorrego#4495414 - 3189'>ORREGO Emma</option>
			<option value='SALDI Emanuel#1#esaldi#4495414 - 3189'>SALDI Emanuel</option>
			<option value='RETA Mar&iacute;a Mercedes#1#mreta#4495414 - 3189'>RETA Mar&iacute; Mercedes</option>
			<option value='SALINAS Cecilia#1#cesalinas#4495414 - 3189'>SALINAS Cecilia</option>
			<option value='VI&Ntilde;AS Laura#1#lvinas#4495414 - 3189'>VI&Ntilde;AS Laura</option>
		</select>
	</div><!--esUsuario-->	
	<?php } ?>
	
	<div id="boLi" class="esBoleta">	
		<?php if($ip!=""){ ?><div class="logo"><img src="images/logo_98x82.gif"><p class="bib">Biblioteca Jur&iacute;dica Poder Judicial</p><p class="subt">En las condiciones establecidas en la acordada 21088 de la Suprema Corte de Justicia, recib&iacute; en calidad de pr&eacute;stamo las siguientes obras:</p></div><h1>PRESTAMOS DE LIBROS</h1><?php } ?>
	
		<div class="encabezado sublista">
			<div class="c15l"><label>Inv.</label></div>
			<div class="c15l"><label>Ubi.</label></div>
			<div class="c70r"><label>Unidad</label></div>			
		</div><!--encabezado-->
		<div id="sonElegidosL"></div>			
		<div class="sublista"><div class="c100l"><br>Total: <span id="esCantL">0</span> Libro/s.</div></div>
		<div id="usuarioL"></div>
		<?php echo '<div class="ip"><label>Ip:'.$ip.'</label></div>'; ?>
		<div id="esFechaL"></div>
		<div id="esFirmaL"><label>Firma</label></div>
	</div><!--boLi-->		
	
	<div id="boRe" class="esBoleta">	
		<?php if($ip!=""){ ?><div class="logo">	<img src="images/logo_98x82.gif"><p class="bib">Biblioteca Jur&iacute;dica Poder Judicial</p><p class="subt">En las condiciones establecidas en la acordada 21088 de la Suprema Corte de Justicia, recib&iacute; en calidad de pr&eacute;stamo las siguientes obras:</p></div><h1>PRESTAMOS DE REVISTAS</h1><?php } ?>
		<div class="encabezado sublista">
			<div class="c15l"><label>Inv.</label></div>
			<div class="c15l"><label>Ubi.</label></div>
			<div class="c70r"><label>Unidad</label></div>			
		</div><!--encabezado-->
		<div id="sonElegidosR"></div>			
		<div class="sublista"><div class="c100l"><br>Total: <span id="esCantR">0</span> Revista/s.</div></div>
	
		<div id="usuarioR"></div>
		<?php echo '<div class="ip"><label>Ip:'.$ip.'</label></div>'; ?>
		<div id="esFechaR"></div>
		<div id="esFirmaR"><label>Firma</label></div>		
	</div><!--esBoleta-->	
</div><!--esVentana-->


<div id="contenedor">
	<div id="top">
		<div class="subcolumns">
			<div class="c20l">
				<img alt="Escudo Mendoza" src="/biblioteca/boletines2/images/escudo.gif">
		    </div>
			<div class="c80r"><div id="letralogo"><span id="bib">BIBLIOTECA MART&Iacute;N ZAPATA</span><br><span id="pod">PODER JUDICIAL DE MENDOZA</span></div>				
				<div id="menuh" style=" "><ul id="navlist"><li><a href="http://www2.jus.mendoza.gov.ar">Ir a P&aacute;gina Principal</a></li><li><a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php">Jurisprudencia</a></li><li><a href="/biblioteca/boletines2/index.php">Biblioteca</a></li><li style="clear:both; "> </li></ul></div><!--menuh-->
			
			</div><!--class="c80r"-->
		</div><!--subcolumns-->		
	</div><!--top-->
	
<!--<a name="navigation"></a>		-->

<div id="content">	
	<div id="sonDatos">
		<div class="subcolumns">
			<div class="c20l"><div class="subcr">Buscar Por:</div></div><!--c20l-->
			<div class="c80r"><div class="subcl">
				<select name="sBusqueda" id="sBusqueda" onChange="cbiaBusqueda()">
					<option value="todo">Autor, T&iacute;tulo, Tema</option>
					<option value="sala">Autor, T&iacute;tulo, Tema - Sala</option>
					<option value="bibli">Autor, T&iacute;tulo, Tema - Biblioteca</option>
					<option value="autor">Autor</option>
					<option value="titulo">T&iacute;tulo</option>
					<option value="tema">Tema</option>		
					<option value="inventario">Inventario</option>
					<option value="ubicacion">Ubicaci&oacute;n</option>
				</select>
			</div></div><!--c80r-->
		</div><!--subcolumns-->
		<!--dato-->
		<div class="subcolumns">
			<div class="c20l"><div class="subcr">Dato a Buscar:</div></div><!--c20l-->
			<div class="c80r"><div class="subcl"><input type="text" id="dato"></div></div>
		</div><!--subcolumns-->          
		<!--ano--> 	 
		<div class="subcolumns" id="divAno">
			<div class="c20l"><div class="subcr">Desde:</div></div>
			<div class="c80r"><div class="subcl" id="ano"></div></div>
		</div><!--subcolumns-->      
		<!--busquedas anteriores-->
		<div class="subcolumns" id="divSusBus">
			<div class="c20l"><div class="subcr">Sus B&uacute;quedas:</div></div><!--c20l-->
			<div class="c80r"><div class="subcl" id="busHechas">
				<div id="listaBus" ></div></div>
			</div><!--c80r-->
		</div><!--subcolumns--> 
		<div class="subcolumnsB" >              
			<input type="button" id="botBus" value="Buscar" class="boton" onClick="validar()">
			<input type="button" id="botLimp" value="Limpiar" class="boton" onClick="limpiar()">
		 </div><!--subcolumnsB-->        
	</div><!--sonDatos-->             
	   
	<div id="esRespuesta">
		<div id="esListado"></div>                      
    </div>
		
	<div id="esEspera" class="verde" >&nbsp;</div>	
</div><!--content-->
			
<div id="pie">			
	<div id="mas">Desarrollo, Dise&ntilde;o y Programaci&oacute;n: Ing. Amira Eluani</div>
</div> <!--pie--> 	
    
</div><!--contenedor-->


<script language="javascript" type="text/javascript">
<!--
window.onload = function(){	
	busAntes(); //cookies.js
	var ip = '<?php echo $ip; ?>'; //valor ip	
	$('dato').onkeypress = salto; 
	$('sBusqueda').value = "todo";
	ano();
	esPie();
	$('dato').focus();	
	esHoy()
}

function salto(event){
	var evento = window.event || event;
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen); return;	
	if(tecla==13){validar(); }
	else{return true; }
}

function cbiaBusqueda(){
	var campo = $('sBusqueda').value;
	campo = campo.toLowerCase();
	if(campo=="inventario" || campo=="ubicacion"){$('divAno').style.display = "none"; }
	else{$('divAno').style.display = "block"; }
	$('dato').focus();	
	return;	
}

function cierraBoleta(){
	$('esVentana').style.display = "none";
	$('contenedor').style.display = "block";
	$('Floater').style.display = "block";	
}

function XR(umfn,revista,tomo){
	var o_umfn = $(umfn);
	var padre = o_umfn.parentNode;
	var id_padre = padre.id; //alert(id_padre);		
	var umfn = umfn.slice(4); //alert(umfn);	
	var inventario = id_padre.slice(4); //alert(inventario);
	o_umfn.parentNode.removeChild(o_umfn);
	var hijos = padre.hasChildNodes(); //alert(hijos);
	if(hijos==false){
		var id = "s" + inventario;
		var o_inventario = $(id);
		o_inventario.parentNode.removeChild(o_inventario);	
		var cR = $('esCantR').innerHTML;
		cR = cR - 1;
		$('esCantR').innerHTML = cR;
	}
	var enlace = "a" + umfn + "_" + revista + "_" + tomo;
	$(enlace).innerHTML = "Seleccionar";
	comportamiento();
	return;
}


function X(inventario){
	var n = "s" + inventario;
	var p = $(n).parentNode;
	$(n).parentNode.removeChild($(n));
	
	var aa = "a"+inventario;
	var cL = $('esCantL').innerHTML
	var cR = $('esCantR').innerHTML
	
	if(p.id=="sonElegidosL"){
		cL = cL - 1;
		$('esCantL').innerHTML = cL;
	}	
	if(p.id=="sonElegidosR"){
		cR = cR - 1;
		$('esCantR').innerHTML = cR;
	}	
	//if($(aa)){$(aa).innerHTML = "Seleccionar"; } 
	var As = getElementsByClass(document,aa,'a');	
	for(i=0; i< As.length; i++){
		As[i].innerHTML = 'Seleccionar';	
	}
	comportamiento();
}

function elegir(inventario,titulo,ubicacion,autor,tomo,editorial,obs){
	var n = "a" + inventario;
	var antesL = $("sonElegidosL").innerHTML;	
	var antesR = $("sonElegidosR").innerHTML;	
	var o = "s" + inventario;
	var cL = 0;
	var cR = 0;
	var li = "";
	if(!$(o)){
		li = '<div id="s' + inventario + '" class="sublista">';
		li+= '<div class="c15l">' + inventario + '</div>';
		li+= '<div class="c15l">' + ubicacion + '</div>';
		li+= '<div class="c60l">' + titulo + '<br>';
		li+= '<div class="masdatos"><label>Autor:</label> '+autor+' | <label>Tomo:</label> ' +tomo+ ' | ';
		li+= '<label>Editorial:</label> ' + editorial + '';
		if(obs!=""){
			li+= '<br><label>Obs.:</label>' + obs;
		}
		li+= '</div></div>';
		li+= '<div class="c10r">' + '<a title="Eliminar Unidad" onclick="X(\''+ inventario +'\')">X</a>' + '</div>';
		li+= '</div>';
		if(ubicacion>=0){
			$("sonElegidosL").innerHTML = antesL + li;
			cL = $('esCantL').innerHTML
			cL++;
			$('esCantL').innerHTML = cL;
		}else{
			$("sonElegidosR").innerHTML = antesR + li;
			cR = $('esCantR').innerHTML
			cR++;
			$('esCantR').innerHTML = cR;
		}//(ubicacion>=0)
	}//(!$(o))
	//	$(n).innerHTML = '<span class="seleccionado">Seleccionado</span>';	
	//$('bselec').innerHTML = '<img src="picts/seleccion.gif" border="0" vspace="1">';
	//comportamiento();
	//return;
	
	var As = getElementsByClass(document,n,'a');	
	for(i=0; i< As.length; i++){
		As[i].innerHTML = '<span class="seleccionado">Seleccionado</span>';	
	}
		$('bselec').innerHTML = '<img src="picts/seleccion.gif" border="0" vspace="1">';
	comportamiento();
	return;
}

function veU(event){
	 var u = $('usuario').value; //alert(u);	
	 var salida = "";
	 if(u!="0"){
	 	var U = u.split("#");
		salida+= U[0]+ '<br>' + 'SUPREMA CORTE - SALA ' + U[1] + '<br>';
		salida+= '<label>Tél.:</label> ' + U[3] + ' - <label>Email:</label> ' + U[2] + "@jus.mendoza.gov.ar";		
	 }
	 $('usuarioR').innerHTML = salida;
	 $('usuarioL').innerHTML = salida;
}

function esHoy(){
	var d = new Date();
	var h = d.getDate() + '/' + (d.getMonth() + 1) + '/' + d.getFullYear();
	$('esFechaL').innerHTML = h;
	$('esFechaR').innerHTML = h;
}

function veSeleccion(){
	$('Floater').style.display = "none";		
	$('contenedor').style.display = "none";
	$('esVentana').style.display = "block";
	comportamiento();	
}

function comportamiento(){
	var cL = $('esCantL').innerHTML; // libros seleccionados en la boleta
	var cR = $('esCantR').innerHTML; // revistas seleccionadas en la boleta
	
	if(cL>0){$('boLi').style.display = "block"; }
	if(cL==0){$('boLi').style.display = "none"; }
	if(cR>0){$('boRe').style.display = "block"; }
	if(cR==0){$('boRe').style.display = "none"; }
	
	if(cL>0 && cR>0){$('boLi').style.pageBreakAfter = "always"; }
	if(cL>0 && cR==0){$('boLi').style.pageBreakAfter = ""; }
	if(cL==0 && cR>0){$('boLi').style.pageBreakAfter = ""; }
	if(cL==0 && cR==0){
		$('boLi').style.pageBreakAfter = "";
		$('bselec').innerHTML = '<img src="picts/seleccion2.gif" border="0" vspace="1">'; 
		cierraBoleta(); 
	}	
	return;
}

function elegirR(inventario,titulo,autor,revista,tomo,editorial,observacion,umfn,utitulo,utema,uautor,upagina,uobservaciones,aaaa){
	//*** Link Seleccionar en el listado
	var n = "a" + umfn + "_" + revista + "_" + tomo;
	var o_n = $(n); //objeto con id = a + umfn
	//*** Boleta para revistas
	var o_r = $("sonElegidosR"); // div padre
	//*** Encabezado de la revista en la boleta
	var s = "s" + inventario;
	var o_s = $(s); //objeto con id = s+inventario
	//*** Contenedor de los subtemas (fasciculos) de la revista
	var subt = "subt" + inventario;
	var o_subt = $(subt); //objeto con id = subt+inventario
	//*** Subtema (fasciculo de la revista) elegido
	var umfn = "umfn" + umfn;
	var o_umfn = $(umfn); //objeto con id = umfn + umfn
		
	if(!o_s){//Encabezado de la revista
		//Crear objeto
		var div = document.createElement("div");
		div.id = "s" + inventario;
		var o_s = o_r.appendChild(div);				
		var li = "<div class=sublistaR>";
		li+= '<div class="c15l">&nbsp;</div>';
		li+= '<div class="c15l">&nbsp;</div>';
		li+= '<div class="c70r">' + titulo + '<br>';
		li+= '<div class="masdatos">'+ autor + ' <label>A&ntilde;o: </label>' + aaaa;
		if(editorial!=""){li+= '<label> Editorial:</label> ' + editorial; }
		if(observacion!=""){li+= '<br><label>Obs.:</label>' + observacion; }		
		li+= '</div>';		
		li+= '</div>';		
		li+= '</div>';
		o_s.innerHTML = li;
	}//(!o_s)	
	if(!o_subt){
		//Crear objeto
		var div = document.createElement("div");
		div.id = "subt" + inventario;
		var o_subt = o_s.appendChild(div);		
	}//(!o_subt){
	
	if(!o_umfn){
		//Crear objeto
		var div = document.createElement("div");
		div.id = umfn;
		div.className = "sublista";
		var o_umfn = o_subt.appendChild(div);	
		var irt = ""; //inventario_revista
		ir = inventario + "_" + revista + "_" +  tomo;
		if(revista!=""){ir = inventario + "_" + revista; }
		else{
			if(tomo!=""){ir = inventario + "_" + tomo; }	
			else{ir=inventario; }
		}		
		o_ir = $(ir);
		var c = '<div class="c15l">' + inventario + '</div>';
		c+= '<div class="c15l"><div class="masdatos">';		
		if(revista!=""){c+= '<label id="' + inventario + "_" + revista + '">Revista: </label>' + revista; 		}else{
			if(tomo!=""){c+= '<label id="' + inventario + "_" + tomo + '">Tomo: </label>' + tomo; }
			else{c+= '<label id="' + inventario + '">Revista</label>'; }
		}
		c+= '</div></div>';
		c+= '<div class="c60l">' + '<div class="masdatos">'; //contenido
		c+= utitulo;
		if(uautor!=""){c+= " | <label>Autor: </label>" + uautor; }
		if(utema!=""){c+= " | <label>Tema: </label>" + utema; }
		if(upagina!=""){c+= " | <label>P&aacute;g.: </label>" + upagina; }
		if(uobservaciones!=""){c+= " | " + uobservaciones; }
		c+= " | " + aaaa;
		c+= '</div></div>';
		c+= '<div class="c10r">';
		c+= '<a title="Eliminar" onclick="XR(\'' + umfn + '\',\'' + revista + '\',\'' + tomo + '\')">X</a></div>';
		o_umfn.innerHTML = c;		
		if(!o_ir){
			var cR = $('esCantR').innerHTML
			cR++;
			$('esCantR').innerHTML = cR;			
		}//(!o_ir)					
		o_n.innerHTML = '<span class="seleccionado">Seleccionado</span>';	
		$('bselec').innerHTML = '<img src="picts/seleccion.gif" border="0" vspace="1">';		
	}else{//(!o_umfn)
		o_n.innerHTML = '<span class="seleccionado">Seleccionado</span>';	
		$('bselec').innerHTML = '<img src="picts/seleccion.gif" border="0" vspace="1">';
	}//(!o_umfn)
	comportamiento();
	return;
}


-->
</script>

</body>
</html>

