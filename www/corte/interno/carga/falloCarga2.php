<?php 
include('funciones/ip.php');
$ip="";
$ip = getRealIpAddr();
echo '<div style="font-size:12px; width:90%; margin:5px auto; text-align:right; color:#235A8F; "> Su Ip: '.$ip.'</div>';
if($ip==""){header("Location: index.php"); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	
	<!--<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>-->
	<link rel="stylesheet" type="text/css" href="css/tablas.css" media="screen"/>
	<!--<script language="javascript" type="text/javascript" src="funciones/inicio.js"></script>-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallo.js"></script>
	<title>JURISPRUDENCIA - SUPREMA CORTE - CARGA</title>
	
<style>
*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; }
body{width:90%; margin:10px auto; }
h2{font-size:105%; font-weight:bold; text-decoration:underline; color:#235A8F; }
.subcolumns input{width:96%; font-size:14px; }
.subcolumns textarea{width:96%; font-size:14px;  }
.subcolumns select{width:96%; font-size:14px;  }
.subcolumns input.textito{width:48%; }
.subcolumns input.boton{width:20%; color:#235A8F; }
.subcolumns label.celTit{font-size:12px; font-weight:bold; color:#235A8F; }
.subcolumns hr{margin:20px 0; }
</style>	
</head>

<body>
	<div id="container">
		<div id="main">
			<div id="sonDatos">
				<form action="" method="get" name="f1">
				<h2>Fallo</h2><br>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Fecha:</label></div></div>
					<div class="c80r"><div class="subcl"><input name="fecha" type="text" id="fecha" readonly=""></div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Tipo:</label></div></div>
					<div class="c80r"><div class="subcl"><input name="txtTipo" type="text" id="txtTipo"  readonly=""><input name="tipo" type="hidden" id="tipo">
					</div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">N&ordm; de Expte.:</label></div></div>
					<div class="c80r"><div class="subcl"><input name="numero" type="text" id="numero" readonly="" ></div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Car&aacute;tula:</label></div></div>
					<div class="c80r"><div class="subcl"><textarea name="caratula" cols="" rows="2" id="caratula"></textarea></div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Magistrados:</label></div></div>
					<div class="c80r"><div class="subcl"><input name="magistrados" type="text" id="magistrados" ></div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Sala:</label></div></div>
					<div class="c80r"><div class="subcl">
						<select name="sala" id="sala"><option value="2" selected>Sala 2</option>		</select></div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Libro:</label></div></div>
					<div class="c80r"><div class="subcl">
						<input name="txtLibro" type="text" class="textito" id="txtLibro"  onBlur="esLibro(this.value);" maxlength="3"><input name="libro" type="text" id="libro" readonly="" class="textito"><span id="libro"></span></div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Fojas:</label></div></div>
					<div class="c80r"><div class="subcl"><input name="fojas" type="text" id="fojas" maxlength="3" onBlur="formar(this.value)"></div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Observaciones:</label></div></div>
					<div class="c80r"><div class="subcl"><textarea name="observaciones" cols="" rows="3" id="observaciones"></textarea></div></div>				
				</div>
				
				<div class="subcolumns">
					<!--<div class="c20l">&nbsp;</div>-->
					<div class="c100l"><div class="subc">			
						<hr>			
						<input name="bAceptar" type="button" class="boton" id="bAceptar" value="Aceptar" onClick="validaFallo();">						
						<input name="bBorrar" type="button" class="boton" id="bBorrar" value="Borrar" onClick="borraDatos();">
						<input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" onClick="cancelaDatos();" >
					</div></div>
				</div>
				
				
				
				
				</form><!--f1-->
				<form action="" method="get" name="f2" id="f2">
					<input name="id" type="hidden" id="id">
				</form><!--f2-->
			</div><!--sonDatos-->
			
		</div><!--main-->		
			
		
	</div><!--container-->
</body>
</html>
<script language="javascript" type="text/javascript">
var estado = leerCookie();
//alert(estado);
if(estado==false){
	document.f1.action="loguin.php";
	document.f1.submit();
}
var fecha = '<? echo $_GET[fecha]; ?>'
document.getElementById('fecha').value = fecha;
var tipo = '<? echo $_GET[tipo]; ?>'
document.getElementById('tipo').value = tipo;
switch(tipo){
	case "A":
		document.getElementById('txtTipo').value = "Auto"; //tipoLibro
		var li = "A";
		//document.getElementById('tipoLibro').innerHTML = "LA: ";
		break;
	case "S":
		document.getElementById('txtTipo').value = "Sentencia";
		var li = "S";
		//document.getElementById('tipoLibro').innerHTML = "LS: ";
		break;
	case "CP":
		document.getElementById('txtTipo').value = "Corte en Pleno";
		var li = "S";
		//document.getElementById('tipoLibro').innerHTML = "LS: ";
		break;
	case "P":
		document.getElementById('txtTipo').value = "PLENARIO";
		var li = "S";
		//document.getElementById('tipoLibro').innerHTML = "LS: ";
		break;
}
var numero = '<? echo $_GET[numero]; ?>'
document.getElementById('numero').value = numero;

function esLibro(li){
	var lib = document.getElementById('txtLibro').value;
	var t = document.getElementById('tipo').value;
		if(lib!=""){
		var ll = completaCeros(lib,'3');
		//ll = li+ll;
		if(t=="CP" || t=="P"){t="S";}
		
		document.getElementById('libro').value = t+ll;		
	}else{//(lib!="")
		document.getElementById('libro').value = "";
	}//(lib!="")
}

function formar(cad){
	fs = completaCeros(cad,'3');
	document.getElementById('fojas').value = fs;
}

function borraDatos(){
	document.getElementById('caratula').value = "";
	document.getElementById('magistrados').value = "";
	document.getElementById('sala').value = "2";
	document.getElementById('txtLibro').value = "";
	document.getElementById('libro').value = "";
	document.getElementById('fojas').value = "";
}

function cancelaDatos(){
	document.f1.action="carga.php";
	document.f1.submit();
}
</script>