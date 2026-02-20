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
	<script language="javascript" type="text/javascript" src="../funciones/tribunal.js"></script>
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
			<form action="falloDatos.php" method="get" name="f1" id="f1">
				<input name="id_fallo" type="hidden" id="id_fallo" />
				<div id="esFallo" class="capa">&nbsp;</div>
				<hr />
				<div class="botones">
					<input name="bModificar" type="button" id="bModificar" value="Modificar" class="boton" onclick="modificaFal()" />
					<input name="bBorrar" type="button" id="bBorrar" value="Eliminar" class="boton" onclick="eliminaFal()" />
					<input name="bCancelar" type="submit" id="bCancelar" value="Cancelar" class="boton" />				</div>
			</form><!--f1-->	
				
		<br><br><br><br><br>
		<br><br><br><br><br>
	</div><!--contenedor-->

	
</div><!--cuerpo-->
<script language="javascript" type="text/javascript">

var id_fallo = '<? echo $_GET[id_fallo]; ?>'
$('id_fallo').value = id_fallo;

verFal();
//setTimeout('menu()',250);
var estado = leerCookie();//alert(estado);
if(estado==false){
	$('f1').action="../index.php";
	$('f1').submit();
}

function modificaFal(){
	$('f1').action="falloEdita.php";
	$('f1').submit();
	
}
</script>


</body>
</html>