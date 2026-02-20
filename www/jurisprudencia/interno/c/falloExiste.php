<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	<title>JURISPRUDENCIA: MEN&Uacute; DE CARGA</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tribunal.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallosPI.js"></script>
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
    
</head>
<body>
<div id="cuerpo">
	<div id="header">&nbsp;&nbsp;Jurisprudencia De Primera Instancia</div>
	<div id="contenedor">
		<div id="izquierda">
			IZQUIERDA
		</div><!--izquierda-->
		
		<div id="derecha">
			<form action="falloDatos.php" method="get" name="f1" id="f1">
				<input name="id_fallo" type="hidden" id="id_fallo" />
				<div id="esFallo" class="capa">&nbsp;</div>
				<hr />
				<div align="center">
					<input name="bModificar" type="button" id="bModificar" value="Modificar" class="boton" onclick="modificaFal()" />
					<input name="bBorrar" type="button" id="bBorrar" value="Eliminar" class="boton" onclick="eliminaFal()" />
					<input name="bCancelar" type="submit" id="bCancelar" value="Cancelar" class="boton" />
				</div>
			</form><!--f1-->			
		</div><!--derecha-->
	</div><!--contenedor-->

	<div id="footer">
		- Inform&aacute;tica Documental -
	</div>

</div><!--cuerpo-->

</body>
</html>
<script language="javascript" type="text/javascript">

var id_fallo = '<? echo $_GET[id_fallo]; ?>'
document.getElementById('id_fallo').value = id_fallo;

verFal();
setTimeout('menu()',250);
var estado = leerCookie();//alert(estado);
if(estado==false){
	document.f1.action="loguin.php";
	document.f1.submit();
}

function modificaFal(){
	document.f1.action="falloEdita.php";
	document.f1.submit();
	
}
</script>
