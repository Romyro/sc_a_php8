<?php
/*echo "<H1>DISCULPE LAS MOLESTIAS<BR>La p&aacute;gina se encuentra fuera de servicio debido a la actualizaci&oacute;n de Servidores</H1>";
exit;*/
header ('Content-type: text/html; charset=utf-8');
include('funciones/ip.php');
$Vale = array();
$Vale = verificaIp($db); //print_r($Vale);
echo '<div style="background-color:#cccccc; padding:5px 10px 0px; font-size:11px; margin:0; text-align:right; ">';
if($Vale[1]===0){echo "ERROR!!<br>"; }
echo $Vale[0]."</div>";
if($Vale[1]===1){
?>

<!--<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>	
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">-->
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>PODER JUDICIAL DE MENDOZA | BIBLIOTECA</title>	
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fun.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/richtext.js" ></script>
	<script language="javascript" type="text/javascript" src="funciones/eventos.js" ></script>
	<script language="javascript" type="text/javascript" src="funciones/menuh.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menuv.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/diario.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tooltips.js"></script>	
	<script language="javascript" type="text/javascript">
		//VERSION DE INTERNET EXPLORER
		var ieVer=/*@cc_on function(){ switch(@_jscript_version){ case 1.0:return 3; case 3.0:return 4; case 5.0:return 5; case 5.1:return 5; case 5.5:return 5.5; case 5.6:return 6; case 5.7:return 7; case 5.8:return 8; }}()||@*/0;
		if(/MSIE 6.0/i.test(navigator.userAgent)) {ieVer=6;}
		var edit = 'Valores para fallos de Mendoza:<br>';
		edit+= '<b>MO</b>: Fallos proporcionados por el Tribunal de Origen.<br>';
		edit+= '<b>MJ</b>: Fallos proporcionados por Oficina de Jurisprudencia.<br>';
		edit+= '<b>ME</b>: Fallos publicados por Editoriales.<br>';
	</script>
	
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>		
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	
	<link rel="stylesheet" type="text/css" href="css/base.css">
	<link rel="stylesheet" type="text/css" href="css/tabla.css">
	<link rel="stylesheet" type="text/css" href="css/fuentes.css">
	<link rel="stylesheet" type="text/css" href="css/menuh.css">
	<link rel="stylesheet" type="text/css" href="css/menuv.css">
	<link rel="stylesheet" type="text/css" href="css/formatos.css">		
	<link rel="stylesheet" type="text/css" href="css/formulario.css">
	<link rel="stylesheet" type="text/css" href="css/diario.css">
	
	
	<style>
		#esIfr{width:98%; margin:0 auto; text-align:center; }
		#dDiv.rteDiv{width:100%; margin:0 auto; }
		#esIfr.row div#dDiv.rteDiv table#Buttons2_rte1.rteBack{width:99%; margin:0 auto; }
		#esIfr.row div#dDiv.rteDiv div#conFrm iframe#rte1{width:99%; margin:0 auto; height:250px; }
	</style>
</head>

<body>
<div id="tiplayer" style="position:absolute; visibility:hidden; z-index:10000;"></div>

<div id="contenedor"><a name="arriba" id="arriba"></a>
<div id="top" class="row"><h1>BOLET&Iacute;N VIRTUAL</h1></div><!--top-->

<div id="tipo">&nbsp;</div>

<div id="menuh">
	<ul><li><a href="/biblioteca/boletines2/index.php" target="_blank">Bolet&iacute;n Diario</a></li>
		<li><a id="lDoctrinas" href="#">Doctrina</a></li>
		<li><a id="lFallos" href="#">Fallos</a></li>
		<li><a id="lVer" href="#">Ver Bolet&iacute;n</a></li>
		<!--<li><a href="/index.html" target="_self">Salir</a></li>-->
	</ul>
</div>


<div id="esDiario">
	<div id="esFechaD">
		<label>Bolet&iacute;n Fecha: </label><input type="text" id="fecha2" readonly><input type="button" id="lanzador2" class="x" value="..">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		<input id="bAceptar" type="button" value="Aceptar" class="boton" onClick="verDiario()">	
	</div><!--esFechaD-->	
	<div id="contenidoD">
		<div id="esBotoneraD">
			<input id="bCorreo" type="button" value="Enviar Correo" class="boton" disabled>		
			<input id="bCancelarD" type="button" value="Cancelar" class="boton" onClick="cancela()">	
		</div><!--esBotoneraD-->
		<div id="esListadoD"></div><!--esListadoD-->
	</div><!--contenidoD-->				
</div><!--esDiario-->

<div id="contenido">
	<div id="izquierda">		
		<div id="menuv">
			<ul><li id="tipoenmenu">FALLOS</li>
				<li><a id="lCargar" href="#">Cargar</a></li>
				<li><a id="lModificar" href="#">Modificar</a></li>
				<li><a id="lEliminar" href="#">Eliminar</a></li>
				<li><a id="lConsultar" href="#">Consultar</a></li>		
			</ul>
		</div><!--menuv-->		
	</div><!--izquierda-->
		
	<div id="derecha">
		<h3 id="esTit"></h3>
		
		<!--<div id="esCargar">-->
		<div id="esCargar" class="container">	
		<form name="RTEDemo" action="index.php" method="post" onsubmit="return submitForm();">		
			<div class="row" id="dFec" >			
				<div class="c15"><div class="subcr"><label>Bolet&iacute;n Fecha:</label></div></div>
				<div class="c75"><div class="subc"><input type="text" id="fecha" readonly ></div></div>
				<div class="c10"><div class="subcl"><input type="button" id="lanzador" class="x" value=".."></div></div>
			</div>
			
			<!--DOCTRINA-->
			<div class="row" id="dTit" >
				<div class="c15"><div class="subcr"><label>T&iacute;tulo:</label></div></div>
				<div class="c75"><div class="subc">
					<textarea name="titulo" cols="" rows="3" id="titulo"></textarea>			
				</div></div>
				<div class="c10"><div class="subcl"><input type="button" onclick="borra('titulo')" class="x" value="X"></div></div>
			</div>
						
			<div class="row" id="dAut" >
				<div class="c15"><div class="subcr"><label>Autor:</label></div></div>
				<div class="c75"><div class="subc"><input type="text" id="autor"></div></div>
				<div class="c10"><div class="subcl"><input type="button" onclick="borra('autor')" class="x" value="X"></div></div>
			</div>
			<!--FIN DOCTRINA-->
			
			<!--FALLOS-->
			<div class="row" id="dNum" >
				<div class="c15"><div class="subcr"><label>N&uacute;mero:</label></div></div>
				<div class="c75"><div class="subc"><input type="text" id="numero"></div></div>
				<div class="c10"><div class="subcl"><input type="button" onclick="borra('numero')" class="x" value="X"></div></div>				
			</div>			
			
			<div class="row" id="dCar" >
				<div class="c15"><div class="subcr"><label>Car&aacute;tula:</label></div></div>
				<div class="c75"><div class="subc"><input type="text" id="caratula"></div></div>
				<div class="c10"><div class="subcl"><input type="button" onclick="borra('caratula')" class="x" value="X"></div></div>				
			</div>		
			
			
			
			<div class="row" id="dVocB">		
				<div class="c15"><div class="subcr">&nbsp;</div></div>
				<div class="c75"><div class="subc">					
						<input type="button" name="negrita" value="B" onClick="instag('b')" class="xx" style="font-weight:bold; ">	
  						<input type="button" name="subrayado" value="U" onClick="instag('u')" class="xx" style="text-decoration:underline; ">
						<input type="button" name="italica" value="I" onClick="instag('i')" class="xx" style="font-style:italic; ">
						<input type="button" name="link" value="Link" onClick="inslink()" class="xx">
				</div></div>
				<div class="c10"><div class="subcl">&nbsp;</div></div>				
			
			</div>
			
			<div class="row" id="dVoc" >				
				<div class="c15"><div class="subcr"><label>Voces:</label></div></div>
				<div class="c75"><div class="subc">
					<textarea name="voces" cols="" rows="3" id="voces"></textarea>
				</div></div>
				<div class="c10"><div class="subcl"><input type="button" onclick="borra('voces')" class="x" value="X"></div></div>				
			</div>	
			
			<div class="row" id="dOri" >
				<div class="c15"><div class="subcr"><label>Origen:</label></div></div>
				<div class="c75"><div class="subc"><input type="text" id="origen"></div></div>
				<div class="c10"><div class="subcl"><input type="button" onclick="borra('origen')" class="x" value="X">
				</div>
				</div>				
			</div>
			<!--FIN FALLOS-->
						
			<div class="row" id="dEdi" >
				<div class="c15"><div class="subcr"><label>Editorial:</label></div></div>
				<div class="c75">
				  <div class="subc">
				    <input type="text" id="editorial">
				  </div>
				</div>
				<div class="c10"><div class="subcl"><input type="button" onclick="borra('editorial')" class="x" value="X">  <a class="ayuda" onclick="return false;" onmouseout="return hideTip();" onmouseover="return tooltip(edit);" href="#">?</a></div></div>
			</div>
						
			<div class="row" id="dEnl" >
				<div class="c15"><div class="subcr"><label>Enlace:</label></div></div>
				<div class="c75"><div class="subc"><input type="text" id="enlace"></div></div>
				<div class="c10"><div class="subcl"><input type="button" onclick="borra('enlace')" class="x" value="X"></div></div>				
			</div>
			
			<div class="row" id="dTex" style="padding-left:30px;" ><label>Texto:</label></div>
		
			<div id="esIfr" class="row">
				
				<script language="JavaScript" type="text/javascript">
						initRTE("images/", "", "css/");//Usage: initRTE(imagesPath, includesPath, cssFile)
						//Usage: writeRichText(fieldname, html, width, height, buttons, readOnly)
						writeRichText('rte1', '', 500, 200, true, false);				
				</script>
			</div>		
			
			<div class="row" id="dBot" >
				<div class="subcc">
					<input type="button" id="bGrabar" class="boton" >
					<input type="button" id="bLimpiar" value="Limpiar" class="boton" onClick="limpiar()">
					<input type="button" id="bCancelar" value="Cancelar" class="boton" onClick="cancela()">	
				</div>
				<p>&nbsp;</p>				
			</div>			
		</form>
		</div><!--esCargar-->
		
		<div id="esListado">esListado</div><!--esListado-->	
		
	</div><!--derecha-->
	</div><!--contenido-->
	
	<div id="footer">BIBLIOTECA MART&Iacute;N ZAPATA</div>
	
	
</div><!--contenedor-->


<script language="javascript" type="text/javascript">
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

window.onload = function (){		
	cancela(); //fun.js	
	var titulo = document.getElementById('titulo');
	titulo.onkeypress = salto;
	var autor = document.getElementById('autor');
	autor.onkeypress = salto;
	var numero = document.getElementById('numero');
	//numero.onkeypress = soloNumeros;
	document.getElementById('caratula').onkeypress = salto;
	var voces = document.getElementById('voces');
	voces.onkeypress = salto;
	var origen = document.getElementById('origen');
	origen.onkeypress = salto;
	var editorial = document.getElementById('editorial');
	editorial.onkeypress = salto;
	var enlace = document.getElementById('enlace');
	enlace.onkeypress = salto;
	var correo = document.getElementById('bCorreo');
	correo.onclick = enviaCorreo; //más abajo
	
	var ff2 = document.getElementById('fecha2');
	ff2.onchange = cbiafecha2;//más abajo
	
	//menuh.js
	document.getElementById('lDoctrinas').onclick = function(){mhSeleccion("doc")}
	document.getElementById('lFallos').onclick = function(){mhSeleccion("fal")}
	document.getElementById('lVer').onclick = function(){mhSeleccion("ver")}
	
	//menuv.js
	document.getElementById('lCargar').onclick = carga;
	document.getElementById('lModificar').onclick = modifica;
	document.getElementById('lEliminar').onclick = elimina;	
	document.getElementById('lConsultar').onclick = consulta;
}();

function enviaCorreo(){ //método GET
    var parametros = "funcion=vaMail";
	var fecha = document.getElementById('fecha2').value;
	var ff = fecha.split("/");
	fecha = ff[2]+ff[1]+ff[0];
    parametros+= "&fecha=" + fecha; //alert(parametros); return;
    ajax = crearInstancia();   
    if(ajax){
    	ajax.abort();
        var url = "funciones/correo.php?" + parametros;
        ajax.onreadystatechange=eCorreo;
        ajax.open("GET",url,true);       
        ajax.send(null);       
    }else{alert("No se pudo crear la instancia");}       
}

function eCorreo(){//método GET
    if(ajax.readyState==4){
        if(ajax.status==200){
            resp= ajax.responseText;  
			re = resp.replace(/\n/g, "");
			if(re==1){alert("\nCORREO ENVIADO.\n"); }
			else{
				if(re==0){alert("\nERROR AL ENVIAR CORREO.\n"); }
				else{alert("\nERROR DESCONOCIDO AL ENVIAR CORREO.\n"); }
			}
			
          
           // re = re.split("@@");
        }
    }
}

function cbiafecha2(){
	var nodo = document.getElementById('esListadoD');
	borraHijos(nodo);
	document.getElementById('bCorreo').disabled= true;
}


//FUNCIONES PARA PODER SELECCIONAR NEGRITA, SUBRAYADO E ITALICA
function instag(tag){
	var input = document.getElementById('voces');
	if(tag=="e"){
		tag = 'br';
		var start = input.selectionStart;
		var end = input.selectionEnd;
		var insText = input.value.substring(start, end);
		input.value = input.value.substr(0, start) + '' + insText + '<'+tag+'>'+ input.value.substr(end);
		//input.focus();
		input.setSelectionRange(start+2+tag.length+insText.length+3+tag.length,start+2+tag.length+insText.length+3+tag.length);
		return;
	}
	if(typeof document.selection != 'undefined' && document.selection) {
		var str = document.selection.createRange().text;
		//input.focus();
		var sel = document.selection.createRange();
		sel.text = "<" + tag + ">" + str + "</" +tag+ ">";
		sel.select();
		return;
	}else if(typeof input.selectionStart != 'undefined'){
		var start = input.selectionStart;
		var end = input.selectionEnd;
		var insText = input.value.substring(start, end);
		input.value = input.value.substr(0, start) + '<'+tag+'>' + insText + '</'+tag+'>'+ input.value.substr(end);
		//input.focus();
		input.setSelectionRange(start+2+tag.length+insText.length+3+tag.length,start+2+tag.length+insText.length+3+tag.length);
		return;
	}else{
		input.value+=' <'+tag+'>Reemplace este texto</'+tag+'>';
		return;
	}
}

function inslink(){
	//var input = document.form1.contenido;
	var input = document.getElementById('voces');
	if(typeof document.selection != 'undefined' && document.selection) {
		var str = document.selection.createRange().text; alert(str); return;
		//input.focus();
		var my_link = prompt("Enter URL:","http://");
		if (my_link != null) {
			if(str.length==0){str=my_link; }
			var sel = document.selection.createRange();
			sel.text = "<a href=\'" + my_link + "\'>" + my_link + "</a>";
			sel.select();
		}
		return;
	}else if(typeof input.selectionStart != 'undefined'){
		var start = input.selectionStart;
		var end = input.selectionEnd;
		var insText = input.value.substring(start, end);
		var my_link = prompt("Enter URL:","http://");
		if (my_link != null) {
			if(insText.length==0){insText=my_link;}
			input.value = input.value.substr(0, start) +"<a href=\'" + my_link +"\'>" + my_link + "</a>"+ input.value.substr(end);
			//input.focus();
			input.setSelectionRange(start+11+my_link.length+insText.length+4,start+11+my_link.length+insText.length+4);
		}
		return;
	}else{
		var my_link = prompt("Ingresar URL:","http://");
		var my_text = prompt("Ingresar el texto del link:","");		
		input.value+=" <a href=\'" + my_link + "\'>" + my_text + "</a>";
		return;
	}
}



/*
document.getElementById('fecha').value = esHoy(); //fun.js
document.getElementById('fecha2').value = esHoy(); //fun.js

//VISUALIZACIÓN INICIAL
document.getElementById('esDiario').style.display = "none";
document.getElementById('esTit').style.display = "none";
document.getElementById('esCargar').style.display = "none";
document.getElementById('esListado').style.display = "none";
document.getElementById('menuv').style.display = "none";
/*document.getElementById('contenido').style.display = "none";*/

</script>


</body>
</html>
<?php } ?>