<?php
header("Location: https://partners.lejister.com/index.php"); exit; 
include("../funciones/ip.php");
$ip = getRealIpAddr();
if($ip==""){header('Location: ../usuario.php'); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	<title>JURISPRUDENCIA: MEN&Uacute; DE CARGA</title>
	
	<link href="/jurisprudencia/interno/jurisp/css/base.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="../funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="../funciones/fallosPI.js"></script>
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="/jurisprudencia/interno/calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="/jurisprudencia/interno/calendario/calendar.js"></script>
	<script type="text/javascript" src="/jurisprudencia/interno/calendario/calendar-es.js"></script>
	<script type="text/javascript" src="/jurisprudencia/interno/calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
    
</head>
<body>
<div id="cuerpo">
	<div id="titulo"><h1>Jurisprudencia De Primera Instancia</h1></div>
	<div id="contenedor">
		<form action="falloCarga.php" method="get" name="f1" id="f1">
			<table border="0" cellspacing="0" cellpadding="0">
			  <tr><td class="celTit">Fecha:</td>
				<td ><input name="fecha" type="text" id="fecha" readonly class="texto"/><img src="/jurisprudencia/interno/cargajus/images/calendar.gif" id="lanzador" alt="Seleccionar Fecha" class="calendario"></td>
			  </tr>
			  <tr><td class="celTit">Tribunal:</td>
				<td><input name="tribunal" type="text" id="tribunal" readonly class="texto"/></td>
			  </tr>
			  <tr><td class="celTit">N&uacute;mero:</td>
				<td><input name="numero" type="text" id="numero" readonly class="texto"/></td>
			  </tr>
			  <tr><td class="celTit">Caratula:</td>
				<td><input name="caratula" type="text" id="caratula" class="texto"></td>
			  </tr>
			  <tr><td class="celTit">Juez:</td>
				<td><input type="text" name="juez" id="juez" class="texto" /></td>
			  </tr>
			  <tr><td class="celTit">Tipo:</td>					
				<td><select name="tipo" id="tipo">
				      <option value="0" selected="selected">Seleccionar</option>
				      <option value="S">Sentencia</option>
				      <option value="A">Auto</option>
				    </select></td>
			  </tr>
			  <tr>
				<td class="celTit">Materia:</td>
				<td id="sonMaterias"><select class="materia" id="materia" name="materia">
				  <option value="0">Seleccionar</option>
				  <option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option>
				  <option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option>
				  <option value="DERECHO CIVIL">DERECHO CIVIL</option>
				  <option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option>
				  <option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option>
				  <option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option>
				  <option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option>
				  <option value="DERECHO MINERO">DERECHO MINERO</option>
				  <option value="DERECHO PENAL">DERECHO PENAL</option>
				  <option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option>
				  <option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option>
				  <option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option>
				  <option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option>
				  <option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option>
				  <option value="DERECHO PROCESAL DEL TRABAJO">DERECHO PROCESAL DEL TRABAJO</option>
				  <option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option>
				  <option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option>
				  <option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option>
				  <option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option>
				  <option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option>
			    </select></td>
			  </tr> 
			  <tr>
				<td class="celTit">Web:</td>
				<td><input type="text" name="web" id="web" class="texto"></td>
			  </tr>
			  <tr>
				<td class="celTit">Tesauro:</td>
				<td ><input type="text" onkeyup="busT()" id="tes" name="tes"  class="texto"></td>
			  </tr>
			  <tr>
				<td class="celTit">&nbsp;</td>
				<td id="elTe"></td>
			  </tr> 
			  
			  <tr><td colspan="2"><hr></td>
				<tr><td colspan="2" class="botones">
					<input name="bGrabar" type="button" class="boton" id="bGrabar" value="Grabar" onclick="valeFalGrab()" />
					<input name="bBorrar" type="submit" class="boton" id="bBorrar" value="Borrar"  />
					<input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" onclick="cancela()" /></td></tr>
			</table>
			
			<input name="tri" type="hidden" id="tri" />			
			<input name="id_fallo" type="hidden" id="id_fallo" />
			<input name="accion" type="hidden" id="accion" value="cargar" />
		</form><!--f1-->			
		
	</div><!--contenedor-->
</div><!--cuerpo-->

<div style="z-index: 3; position: absolute; padding: 5px; right: 0px; top: 49px; visibility: visible; width: 40%; background-color: rgb(102, 153, 204); height: 300px; max-height: 299px; display:none; margin-right: 0px;" id="sTe"></div>


<script language="javascript" type="text/javascript">

Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});
var estado = leerCookie();
//alert(estado);

if(estado==false){
	//$('f1').action="../index.php";
	//$('f1').submit();
}
var fecha = '<? echo $_GET[fecha]; ?>'
$('fecha').value = fecha;
var tribunal = '<? echo $_GET[tribunal]; ?>'
$('tribunal').value = tribunal;
var tri = '<? echo $_GET[sTribunal]; ?>'
$('tri').value = tri;
var numero = '<? echo $_GET[numero]; ?>'
$('numero').value = numero;
var estado = leerCookie();//alert(estado);
//menu();
//setTimeout('buscaMat()',250);
$('caratula').focus(); 

if(estado==false){
	$('f1').action="../index.php";
	$('f1').submit();
}

function borraFal(){
	$('fecha').value = "";
	$('numero').value = "";
	$('tribunal').value = "";
	$('sInstancia').value = "0";
	$('sonJuzgados').innerHTML = "";
	$('lanzador').focus(); 
}

function cancela(){
	document.f1.action="falloDatos.php";
	document.f1.submit();
}


/*////TESAURO

function busT(){//alert("si"); return;
	var tes = $('tes').value;
	tes = tes.trim();
	if(tes!=""){
		var long = tes.length;
		if(long>1){			
			$('sTe').style.display = "block";
			$('sTe').style.visibility = "visible";
			$('sTe').innerHTML = "...Buscando...";
			//$('tes').blur();
			var parametros = "funcion=busT";
			parametros+= "&voz=" + tes;
			abortarAjax();
			ajax = crearInstancia();	
			if(ajax){
				ajax.abort();
				var url = "../funciones/tesauro.php";	
				ajax.onreadystatechange=eBusT;	
				ajax.open("POST",url,true);			
				ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
				ajax.send(parametros);		
			}else{alert("No se pudo crear la instancia");}	
		}//(long>1)
			
	}else{//(tes!="")
		//$('sTe').style.backgroundColor = "fff";
		cierraT();
	}//(long>1)
			
	return;
}

function eBusT(){
	if(ajax.readyState==4 && ajax.status==200){
		var respuesta = ajax.responseText; 
		$('sTe').style.display = "block";
		$('sTe').innerHTML = respuesta;	
		posi();
	}
}

function posi(){/*
	//var topEsTesauro = $('esTesauro').offsetTop
	var topElTe = $('elTe').offsetTop;
	var top1 = topElTe + 5;
	$('sTe').style.top = top1 + "px";
	var top2 = $('celT').offsetTop; //alert("Top2="+top2);
	$('capaFondo').style.top = (top2 + 20) + "px";
	var heightContenedor = $('contenedor').offsetHeight; 
	$('capaFondo').style.height = heightContenedor + "px";
	var estado = $('sTe').style.display;
	if(estado=="block"){
		$('capaFondo').style.visibility = "visible";
		var ver = "hidden";
	}
	if(estado=="none"){
		$('capaFondo').style.visibility = "hidden";
		var ver = "visible";
	}	
	$('sTe').style.marginRight = "0";
	$('sTe').style.visibility = "visible";
	 
	return;*/
/*}

function eliT(t){
	//Verifica si no está agregado
	if($(t)){alert("Voz agregada");}
	else{
		//Agrega//
		var dato = '<div id="'+t+'" class="col1">&nbsp;&nbsp;' + t;
		dato+= '&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="noeliT(\''+ t +'\')" />|X|</a></span>';
		dato+= '</div>';
		
		var elTe = $('elTe').innerHTML; //alert(elTe);
		if(elTe=="" || elTe==" " || elTe=="&nbsp;"){$('elTe').innerHTML = dato;
		}else{	
			$('elTe').innerHTML = elTe + dato;
			posi();
		}
	}
}

function noeliT(t){// st=sumario y tabla
	 // Obtenemos el elemento
	 var el = $(t);
	 // Obtenemos el padre de dicho elemento
	 // con la propiedad "parentNode"
	 var padre = el.parentNode;
     // Eliminamos el hijo (el) del elemento padre
	 padre.removeChild(el);// remueve la voz
	 posi();
	 var contenido = $('elTe').innerHTML;
	 if(contenido==""){cierraT(); }
}


function elegidosT(){
	var t = "";
	// Obtener el elemento con id "elTe"
	var el = $('elTe');
	if(el.innerHTML !=""){
		// Obtener todos los elementos con tag div que hayan
		var divs= el.getElementsByTagName('div');		
		// Recorrer el array de elementos para tomar el valor de cada uno
		for (var i=0; i<divs.length; i++) {
			 var contenido = divs[i].innerHTML;
			 var v_ts = contenido.split("&nbsp;&nbsp;");
			 var ts = v_ts[1];
			 if(t==""){t = ts;				 
			 }else{t+= "-" + ts; }
		}//alert(t);
	}//(el.innerHTML !="")
	return t;
}

function cierraT(){	
	//$('capaFondo').style.visibility = "hidden";
	$('sTe').innerHTML = "";
	$('sTe').style.visibility = "hidden";
	$('sTe').style.display="none";
	//$('tabla').style.visibility = "visible";
	
	var contenido = $('elTe').innerHTML;
	if(contenido==""){$('elTe').innerHTML = "&nbsp;"; }
	$('tes').value = "";
	$('tes').focus();
	return;	
}


*/
</script>

</body>
</html>

