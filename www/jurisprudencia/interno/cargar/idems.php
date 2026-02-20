<?php session_start(); ?>
<?php if(!$usuario){header("Location: indice.php");} ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Idems</title>

	<link rel="stylesheet" type="text/css" href="css/cargar.css" media="screen" />	
	<script type="text/javascript" src="funciones/js_funciones.js"></script>
	<script type="text/javascript" src="funciones/idems.js"></script>
	<script type="text/javascript" src="funciones/fallos.js"></script>
</head>

<body>

<div id="maincontainer">	
	<div id="contentwrapper">
		<div id="contentcolumn">
			<div id="elFallo"></div><!--elFallo-->			
			<div id="esIdem">
				
			
			
			</div><!--esIdem-->
			<form action="" method="get" name="form">
				<input name="hBd" type="text" id="hBd">
				<input name="hId" type="text" id="hId">
				<input name="hFallo" type="text" id="hFallo">
			</form>
		</div><!--contentcolumn-->
	</div><!--contentwrapper-->
</div><!--maincontainer-->
				

</body>
</html>
<script language="javascript" type="text/javascript">
var bd = '<? echo $_GET[hBd]; ?>';
var id = '<? echo $_GET[hId]; ?>';
var fallo = '<? echo $_GET[hFallo]; ?>';
document.getElementById('hBd').value = bd;
document.getElementById('hId').value = id;
document.getElementById('hFallo').value = fallo;
busFallo(id,bd);


</script>