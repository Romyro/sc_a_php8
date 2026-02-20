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
	<script language="javascript" type="text/javascript" src="funciones/fallo.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/sumario.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/materia.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<title>JURISPRUDENCIA - SUPREMA CORTE - MODIFICAR SUMARIO</title>
</head>

<body>
	<div id="container">
		<div id="main">
			<h2>Fallo</h2>
			<form action="" method="get" name="f1" id="f1">
				<input name="id" type="hidden" id="id">
				<input name="sumario" type="hidden" id="sumario">
			</form>			
			<div id="esFallo" class="capa"></div><!--esFallo-->				
			<hr>
			<div id="sonDatos">
				<form action="" method="get" name="f2">
				<table width="100%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
				    <td colspan="2"><h2>Sumario</h2></td>
			      </tr>
				  <tr>
				    <td class="celTit">&nbsp;</td>
				    <td>&nbsp;</td>
			      </tr>
				  <tr>
					<td width="17%" class="celTit">Materia:</td>
					<td width="83%"><span id="sonMaterias"></span></td>
				  </tr>
				  <tr>
				    <td class="celTit">Voces:</td>
				    <td>
						<textarea name="voces" cols="" rows="2" class="area" id="voces"></textarea>
						<!--<input name="voces" type="text" class="texto" id="voces" >-->
					</td>
			      </tr>
				  <tr>
					<td class="celTit">Texto:</td>
					<td>
						<textarea name="texto" class="area" cols="" rows="10" id="texto"></textarea></td>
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
				  <tr>
					<td colspan="2" style="height:20px; "><hr></td>
				  </tr>
				  <tr>
					<td colspan="2" align="center">
						<input name="bAceptar" type="button" class="boton" id="bAceptar" value="Aceptar" onClick="validaSum();">						
						<input name="bBorrar" type="button" class="boton" id="bBorrar" value="Borrar" onClick="borraSum();">
						
						<input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" onClick="cancelaSum()">
					</td>
				  </tr>
				  <tr>
					<td colspan="2">&nbsp;</td>
				  </tr>
				</table>		
				</form><!--f2-->
				
			</div><!--sonDatos-->
		</div><!--main-->
		
		<div id="sidebar">&nbsp;</div>
		
		<div id="footer"></div>
	</div><!--container-->
</body>
</html>
<script language="javascript" type="text/javascript">
var estado = leerCookie();
//alert(estado);
if(estado==false){
	document.f2.action="loguin.php";
	document.f2.submit();
}

var id = '<? echo $_GET[id]; ?>'
document.getElementById('id').value = id;
var sumario = '<? echo $_GET[sumario]; ?>'
document.getElementById('sumario').value = sumario;
setTimeout('muestraFallo()', 250);
setTimeout('buscaMat()', 500);
setTimeout('editaSum()', 750);
function borraSum(){
	document.getElementById('materia').value="0";
	document.getElementById('voces').value="";
	document.getElementById('texto').value="";
	
}

function cancelaSum(){
	document.f1.action="falloExiste.php";
	document.f1.submit();
}
</script>