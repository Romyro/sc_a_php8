<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html;  charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>FALLO: CARGA - MODIFICACI&Oacute;N</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/sumarios.js"></script>
	    
</head>
<body>
<div id="cuerpo">
	<div id="titulo">FALLO: CARGA - MODIFICACI&Oacute;N</div>
	<div id="contenedor">
		<form action="" method="get" name="f1" id="f1">
			<input name="accionF" type="hidden" id="accionF"  />
			<input name="accionS" type="hidden" id="accionS" />
			<input name="fallo" type="hidden" id="fallo" />		
			<input name="sTribunal" type="hidden" id="sTribunal" readonly="" />		
		</form><!--f1-->
        	
        <ul class="menu1">
            <li><a href="#" onclick="irModi()" ><b>Modificar Fallo</b></a></li>
            <li><a href="#" onclick="borraFal()" ><b>Eliminar Fallo</b></a></li>
            <li><a href="#" onclick="cancela()" ><b>Volver al Inicio</b></a></li>
        </ul>
		
		<div id="esFallo" class="capa" >...Cargando Fallo</div>
		
        <div id="elframe" class="capa" style="display:none;">
        	<iframe frameborder="0" src="" id="ifrm" name="ifrm" scrolling="auto" width="100%">
           	 Su navegador no soporta iframes.
            </iframe>
        </div><!--iframe-->

        
        
		<div id="botoneraS">			
          <input name="bNeoSum" type="button" id="bNeoSum" value="Cargar Nuevo Sumario" onclick="cargaSum()" class="boton3" />			
          <input name="bEnlSum" type="button" id="bEnlSum" value="Enlazar Sumario Existente" onclick="enlazaSum()" class="boton3" />
		  		
	    </div><!--botoneraS-->
		
		<div id="cantSumarios" >...Cargando</div>	
		
		<div id="sonSumarios" >...Cargando</div>
		
	</div><!--contenedor-->
	
	<!--<div id="footer">- Inform&aacute;tica Documental -	</div>-->

</div><!--cuerpo-->
</body>
</html>

<script language="javascript" type="text/javascript">


var estado = leerCookie();
//alert(estado);
if(estado==false){
//	document.f1.action="../index.php";
//	document.f1.submit();
}else{
	var accionF = '<?php echo $_GET["accionF"]; ?>';
	document.getElementById('accionF').value = "buscarFS";	
	document.getElementById('accionS').value = "cargarS";
	var fallo = '<?php echo $_GET["fallo"]; ?>';
	document.getElementById('fallo').value = fallo;	
	var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
	document.getElementById('sTribunal').value = sTribunal;	
	buscaF(); //fallos.js
}

function cargaSum(){
	document.getElementById('accionS').value = "cargarS";
	document.f1.action="datosSum.php";
	document.f1.submit();
}

function enlazaSum(){
	document.f1.action="enlaceSum.php";
	document.f1.submit();
}

function irModi(){
	document.f1.action="modificaFal.php";
	document.f1.submit();
}

function cancela(){
	document.f1.action="menu.php";
	document.f1.submit();		
}

function grabResolu(){
	document.f1.action="cargaTex.php";
	document.f1.submit();	
}


/*
function veTexto(url) {
	if(url){
	document.getElementById('elframe').style.display = "block";	
	document.getElementById('elframe').innerHTML ="";
	document.getElementById('elframe').innerHTML = url;
	return false;
	}
	return true;
	
	/*var el = document.getElementById('ifrm')
	if (el && el.src){ //
		document.getElementById('elframe').style.display = "block";	
        el.src = url;
		var te = frames['ifrm'].document.body.innerHTML;
		
		//document.getElementById('ifrm').style.font_size = "70%";
		var d = '<a onclick="return noveTexto(\''+ url + '\')" ';
		d+= 'href="'+ url + '">Ocultar Fallo</a>';
		document.getElementById('esLink').innerHTML = d;
        return false;
    }
    return true;
}

function noveTexto(url) {
	var el = document.getElementById('ifrm')
	if (el && el.src){ //
		document.getElementById('elframe').style.display = "none";	
        el.src ="";
		var d = '<a onclick="return veTexto(\''+ url + '\')" ';
		d+= 'href="'+ url + '">Ver Fallo</a>';
		document.getElementById('esLink').innerHTML = d;
        return false;
    }
    return true;
}*/

</script>
