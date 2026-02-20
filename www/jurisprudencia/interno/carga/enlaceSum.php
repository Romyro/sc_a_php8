<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>FALLO: ENLAZAR SUMARIO</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>	
	<script language="javascript" type="text/javascript" src="funciones/sumarios.js"></script>	
	<script language="javascript" type="text/javascript" src="funciones/normativa.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
    
</head>
<body>
<div id="cuerpo">
	<div id="titulo">FALLO: ENLAZAR SUMARIO</div>
	<div id="contenedor">
		<form action="" method="get" name="f1" id="f1">
        	<input name="accionF" type="hidden" id="accionF"  />
			<input name="accionS" type="hidden" id="accionS" />
			<input name="fallo" type="hidden" id="fallo" />		
			<input name="sTribunal" type="hidden" id="sTribunal" readonly="" />		
		</form><!--f1-->									
		
		<div id="esFallo"></div>
		 
		<div id="esEnlace">
			<div id="tabla">
			<table width="100%"  border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td width="20%" class="celTit">Sumario Nº:</td>
					<td width="80%"><input name="sumario" type="text" id="sumario" onkeypress="return acceptNum(event)" /></td>
				</tr>
			</table>
			</div><!--tabla-->
						<input name="bBorraS" type="button" class="boton" id="bBorraS" value="Borrar" onclick="borra()" />  		
            <input name="bBuscaS" type="button" class="boton" id="bBuscaS" value="Buscar" onclick="vale()" />	
			
			<input name="bCancelaS" type="button" class="boton" id="bCancelaS" value="Cancelar" onclick="cancela()" />
			<input name="bEnlazaS" type="button" class="boton" id="bEnlazaS" value="Enlazar" onclick="relacionFS()" disabled />
							
	  </div><!--esEnlace-->
	  
	<div id="sonSumarios"></div>
	<div id="sonNormativas"></div>

	</div><!--contenedor-->

	<div id="footer">- Inform&aacute;tica Documental - </div>

</div><!--cuerpo-->

</body>
</html>

<script language="javascript" type="text/javascript">
//var accionF = '<?php echo $_GET["accionF"]; ?>';
document.getElementById('accionF').value = "mostrarF";	
document.getElementById('accionS').value = "enlazarS";
var fallo = '<?php echo $_GET["fallo"]; ?>';
document.getElementById('fallo').value = fallo;	
var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
document.getElementById('sTribunal').value = sTribunal;	

var estado = leerCookie();//alert(estado);
if(estado==false){
	//document.f1.action="loguin.php";
	//document.f1.submit();
}else{
	buscaF(); //fallos.js
}

document.getElementById('sumario').focus();

function cancela(){
	document.f1.action="estaFal.php";
	document.f1.submit();
}

function borra(){
	document.getElementById('sumario').value = "";	
	document.getElementById('sumario').focus();
	document.getElementById('sonSumarios').innerHTML="";
	document.getElementById('sonNormativas').innerHTML="";
	document.getElementById('bEnlazaS').disabled = true;
}

function vale(){
	var sumario = document.getElementById('sumario').value;
	document.getElementById('sonSumarios').innerHTML = "";
	document.getElementById('sonNormativas').innerHTML = "";
	if(sumario==""){
		alert("\nERROR: Ingresar Sumario.\n");
		document.getElementById('sumario').focus;
		return;
	}else{
		buscaS('n');
	}
}
</script>
