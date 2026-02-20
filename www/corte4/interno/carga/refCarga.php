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
	<script language="javascript" type="text/javascript" src="funciones/normativa.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<title>JURISPRUDENCIA - SUPREMA CORTE - MODIFICAR SUMARIO</title>
</head>

<body>
	<div id="container">
		<div id="main">
			<form action="" method="get" name="f1" id="f1">
				<input name="id" type="text" id="id">
				<input name="sumario" type="text" id="sumario">
			</form>			
			<div id="esFallo"></div><!--esFallo-->			
			<br>	
			<div id="esSumario"></div>
			<br>
			<div id="sonNormas"></div><!--sonNormas-->
			<div id="listNor"></div><!--listNor-->
			<div id="listCagadas"></div><!--listCargadas-->
		</div><!--main-->
		
		<div id="sidebar">&nbsp;</div>
		
		<div id="footer">pie</div>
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
var id = '<? echo $_GET[id]; ?>'
document.getElementById('id').value = id;
var sumario = '<? echo $_GET[sumario]; ?>'
document.getElementById('sumario').value = sumario;
setTimeout('muestraFallo()',250);
setTimeout('esSumario()', 500);
//setTimeout('listaNor()', 400);

</script>