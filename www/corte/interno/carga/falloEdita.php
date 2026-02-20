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
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	
	<!--<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>-->
	<link rel="stylesheet" type="text/css" href="css/tablas.css" media="screen"/>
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
	
	<style>
*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; }
body{width:90%; margin:10px auto; }
h2{font-size:105%; font-weight:bold; text-decoration:underline; color:#235A8F; }
.subcolumns input{width:96%; font-size:14px; }
.subcolumns input#fecha{width:92%; }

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
				<h2>Modificar Fallo</h2><br>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Fecha:</label></div></div>
					<div class="c80r"><div class="subcl"><input name="fecha" type="text" id="fecha" readonly=""><img src="images/calendar.gif" id="lanzador" alt="Seleccionar Fecha" style="border:3px solid #A4CDEF; vertical-align:middle; "><input name="fecha2" type="hidden" id="fecha2">	
					</div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Tipo:</label></div></div>
					<div class="c80r"><div class="subcl"><select name="tipo" id="tipo" class="tipo">
                        <option value="0" selected>Seleccionar</option>
                        <option value="S">Sentencia</option>
                        <option value="P">Plenario</option>
                        <option value="CP">Corte en Pleno</option>
                        <option value="A">Auto</option>
                      </select>						
                      <input name="tipo2" type="hidden" id="tipo2">
					</div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">N&ordm; de Expte.:</label></div></div>
					<div class="c80r"><div class="subcl"><input name="numero" type="text" id="numero" readonly="" ><input name="numero2" type="hidden" id="numero2"></div></div>				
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
					<div class="c100l"><div class="subc">			
						<hr>			
						<input name="bAceptar" type="button" class="boton" id="bAceptar" value="Aceptar" onClick="valModFal();">					  		
						<input name="bBorrar" type="button" class="boton" id="bBorrar" value="Borrar" onClick="borraMod();">
						<input name="bCancelar" type="button" class="boton" id="bCancela" value="Cancelar" onClick="cancelaMod()">
					</div></div>
				</div>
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

//setTimeout('buscaFallo()',250);
buscaFallo()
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