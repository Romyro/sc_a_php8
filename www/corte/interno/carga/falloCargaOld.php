<?php 
include('funciones/ip.php');
$ip="";
$ip = getRealIpAddr();
echo '<span style="font-size:11px; margin-left:11px; "> Su Ip: '.$ip.'</span>';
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
	
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<!--<script language="javascript" type="text/javascript" src="funciones/inicio.js"></script>-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallo.js"></script>
	<title>JURISPRUDENCIA - SUPREMA CORTE - CARGA</title>
</head>

<body>
	<div id="container">
		<div id="main">
			<div id="sonDatos">
				<form action="" method="get" name="f1">
				<h2>Fallo</h2><br>
				<table width="100%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
				    <td colspan="2">&nbsp;</td>
			      </tr>
				  <tr>
				    <td class="celTit">&nbsp;</td>
				    <td>&nbsp;</td>
			      </tr>
				  <tr>
					<td width="17%" class="celTit">Fecha:</td>
					<td width="83%">
                      <input name="fecha" type="text" id="fecha" readonly="" class="texto" />
</td>
				  </tr>
				  <tr>
				    <td class="celTit">Tipo:</td>
				    <td>
						<input name="txtTipo" type="text" class="texto" id="txtTipo"  readonly="">
						<input name="tipo" type="hidden" class="texto" id="tipo">						
					</td>
			      </tr>
				  <tr>
					<td class="celTit">N&ordm; de Expte.:</td>
					<td><input name="numero" type="text" class="texto" id="numero" readonly="" ></td>
				  </tr>
				  <tr>
				    <td class="celTit">Carátula:</td>
				    <td>
					<textarea name="caratula" cols="" rows="2" class="area" id="caratula"></textarea>
					<!--<input name="caratula" type="text" class="texto" id="caratula" >-->
					</td>
				  </tr>
				  <!--<tr>
				    <td class="celTit">Demandado:</td>
				    <td><input name="demandado" type="text" class="texto" id="demandado" ></td>
			      </tr>
				 <tr>
				    <td class="celTit">Objeto:</td>
				    <td><input name="objeto" type="text" class="texto" id="objeto" ></td>
			      </tr>
				  <tr>-->
				    <td class="celTit">Magistrados:</td>
				    <td><input name="magistrados" type="text" class="texto" id="magistrados" ></td>
			      </tr>
				  <tr>
				    <td class="celTit">Sala:</td>
				    <td>
						<select name="sala" id="sala">
						  <option value="0">Seleccionar</option>
						  <option value="2" selected>Sala 2</option>
						 <!-- <option value="1">Sala 1</option>
						  <option value="3">Sala 3</option>-->						
						</select>
					</td>
			      </tr>
				  <tr>
				    <td class="celTit">Libro:</td>
				    <td>
						<input name="txtLibro" type="text" class="textito" id="txtLibro"  onBlur="esLibro(this.value);" maxlength="3">
						<input name="libro" type="text" id="libro" readonly="" class="textito">
						<span id="libro"></span>
					</td>
			      </tr>
				  <tr>
				    <td class="celTit">Fojas:</td>
				    <td><input name="fojas" type="text" id="fojas" class="texto" maxlength="3"  onBlur="formar(this.value)"></td>
			      </tr>
				  <tr>
					<td colspan="2" style="height:20px; "><hr></td>
				  </tr>
				  <tr>
					<td colspan="2" align="center">
						<input name="bAceptar" type="button" class="boton" id="bAceptar" value="Aceptar" onClick="validaFallo();">						
						<input name="bBorrar" type="button" class="boton" id="bBorrar" value="Borrar" onClick="borraDatos();">
						<input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" onClick="cancelaDatos();" >
</td>
				  </tr>
				  <tr>
					<td colspan="2">&nbsp;</td>
				  </tr>
				</table>		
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