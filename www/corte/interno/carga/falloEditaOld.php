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
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
	<title>JURISPRUDENCIA - SUPREMA CORTE - MODIFICAR</title>
</head>

<body>
<div id="container">
		<div id="main">
			<div id="sonDatos">
				<form action="" method="get" name="f1">
				<br>
				<table width="100%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
				    <td colspan="2"><h2>Modificar Fallo</h2></td>
			      </tr>
				  <tr>
				    <td class="celTit">&nbsp;</td>
				    <td>&nbsp;</td>
			      </tr>
				  <tr>
					<td width="17%" class="celTit">Fecha:</td>
					<td width="83%">
<input name="fecha" type="text" id="fecha" readonly=""/>						
<img src="images/calendar.gif" id="lanzador" alt="Seleccionar Fecha" style="border:3px solid #A4CDEF; vertical-align:middle; ">					  <input name="fecha2" type="hidden" id="fecha2">	
					</td>
				  </tr>
				  <tr>
				    <td class="celTit">Tipo:</td>
				    <td>
                      <select name="tipo" id="tipo" class="tipo">
                        <option value="0" selected>Seleccionar</option>
                        <option value="S">Sentencia</option>
                        <option value="P">Plenario</option>
                        <option value="CP">Corte en Pleno</option>
                        <option value="A">Auto</option>
                      </select>						
                      <input name="tipo2" type="hidden" id="tipo2">
					</td>
			      </tr>
				  <tr>
					<td class="celTit">N&ordm; de Expte.:</td>
					<td>
						<!--<input name="numero" type="text" class="texto" id="numero" onKeyPress="return acceptNum(event)">-->
						<input name="numero" type="text" class="texto" id="numero">
						<input name="numero2" type="hidden" id="numero2">
					</td>
				  </tr>
				  <tr>
				    <td class="celTit">Carátula:</td>
				    <td><input name="caratula" type="text" class="texto" id="caratula" ></td>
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
						  <option value="1">Sala 1</option>
						  <option value="2">Sala 2</option>
						  <option value="3">Sala 3</option>							
						</select>
					</td>
			      </tr>
				  <tr>
				    <td class="celTit">Libro:</td>
				    <td>
						<input name="txtLibro" type="text" class="textito" id="txtLibro" onBlur="esLibro(this.value);" maxlength="3">
						<input name="libro" type="text" id="libro" readonly="" class="textito">
						<span id="libro"></span>
					</td>
			      </tr>
				  <tr>
				    <td class="celTit">Fojas:</td>
				    <td><input name="fojas" type="text" id="fojas" class="texto" maxlength="3" onBlur="formar(this.value)"></td>
			      </tr>
				  <tr>
				    <td class="celTit">&nbsp;</td>
				    <td>&nbsp;</td>
			      </tr>
				  <tr>
					<td colspan="2" style="height:20px; "><hr></td>
				  </tr>
				  <tr>
					<td colspan="2" align="center">				
						<input name="bAceptar" type="button" class="boton" id="bAceptar" value="Aceptar" onClick="valModFal();">					  <!--valModFal-->				
						<input name="bBorrar" type="button" class="boton" id="bBorrar" value="Borrar" onClick="borraMod();">
						<input name="bCancelar" type="button" class="boton" id="bCancela" value="Cancelar" onClick="cancelaMod()">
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
				
	<div id="footer"></div>
	</div>
</body>
</html>
<script language="javascript" type="text/javascript">
var estado = leerCookie();
//alert(estado);
if(estado==false){
	document.f1.action="loguin.php";
	document.f1.submit();
}
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

var id = '<? echo $_GET[id]; ?>'
document.getElementById('id').value = id;

setTimeout('buscaFallo()',250);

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

setTimeout('poneValores()',500);

function poneValores(){
	document.getElementById('fecha').value = document.getElementById('fecha2').value;
	document.getElementById('tipo').value = document.getElementById('tipo2').value;
	document.getElementById('numero').value = document.getElementById('numero2').value
}

function borraMod(){
	document.getElementById('fecha').value = "";
	document.getElementById('tipo').value = "0";
	document.getElementById('numero').value = "";
	document.getElementById('caratula').value = "";
	document.getElementById('magistrados').value = "";
	document.getElementById('sala').value = "0";
	document.getElementById('caratula').value = "";
	document.getElementById('libro').value = "";
	document.getElementById('fojas').value = "";
}

function cancelaMod(){
	document.f2.action="falloExiste.php";
	document.f2.submit();
}

</script>