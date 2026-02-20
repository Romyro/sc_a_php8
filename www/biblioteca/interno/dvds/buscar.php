<?php  session_start(); ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php require_once('funciones/php_funciones.php'); ?>
<?php

$autor = $_POST["autor"];
$titulo = $_POST["titulo"];
$identificador = $_POST["identificador"];
//echo"<br>autor: ".$autor."<br>";
//echo"<br>titulo: ".$titulo."<br>";
//echo"<br>identificador: ".$identificador."<br>";

if($autor != ""){
	$autor = SacarEspacios($autor);
	$campo = "dvds.autor";
	$sql_autor = ArmarSql($autor, $campo);	
	//echo"<br>sql_autor: ".$sql_autor."<br>";	
}
else{$sql_autor = "autor LIKE '%'";}

if($titulo != ""){
   $titulo = SacarEspacios($titulo);
   $campo = "dvds.titulo";
   $sql_titulo = ArmarSql($titulo, $campo);
   //echo"<br>sql_titulo: ".$sql_titulo."<br>";   
}
else{$sql_titulo = "titulo LIKE '%'";}

if($identificador != ""){
   $sql_identificador = "id_dvd = ".$identificador;   
}else{$sql_identificador = "dvds.id_dvd LIKE '%'";}

$sql = $sql_autor." AND ".$sql_titulo." AND ".$sql_identificador;

//echo"<br>sql: ".$sql."<br>";
$_SESSION["sql"] = $sql;
?>
<?php
mysql_select_db($database_juris_carga, $juris_carga);
$query_consultar = "SELECT * FROM dvds WHERE $sql";
$consultar = mysql_query($query_consultar, $juris_carga) or die(mysql_error());
$row_consultar = mysql_fetch_assoc($consultar);
$totalRows_consultar = mysql_num_rows($consultar);

if($totalRows_consultar<1){
	$mensaje = "<br>NO EXISTEN COINCIDENCIAS.<br>";
}

?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>BUSCAR VIDEO</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js" ></script>
</head>

<body>
<div id="contenedor">
   <div id="contenedorform">
   <form action="buscar.php" method="post" name="f1">
      <p class="titulo">Buscar Video</p><br><br>	  
	  <label>Autor:</label><input name="autor" type="text" class="texto" onKeyPress="return Enter(this.form,event)"><br>
	  <label>Título:</label><input name="titulo" type="text" class="texto" onKeyPress="return Enter(this.form,event)"><br>
	  <label>Identificador:</label><input name="identificador" type="text" class="texto" onKeyPress="return Enter(this.form,event)"><br>
	  <div align="center">
	  		<br>
            <input name="buscar" type="button" class="boton" value="Buscar" onClick="ValidarBuscar(this.form)">			
        <br>	   
	  </div>	  
	  
	  <?php if(($autor!="" OR $titulo!="" OR $identificador!="") AND $totalRows_consultar < 1){ ?>
	  	  	<p class="mensaje"><?php echo $mensaje; ?></p>
	  <?php } ?>
	  
	  <?php if(($autor!="" OR $titulo!="" OR $identificador!="") AND $totalRows_consultar != 0){ ?>
	  	
	  		<script language="javascript" type="text/javascript">
				f1.action = "buscar_resultado.php";
				f1.submit();
			</script>
	  <?php } ?>
	  
	  
   
   </form>   
   </div><!--contenedorform-->
</div><!--contenedor-->
</body>
</html>
<?php
mysql_free_result($consultar);
?>


<script language="javascript" type="text/javascript">
f1.autor.focus()
function Enter(form,e){
	var keycode;
	if(window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if(keycode == 13){
		ValidarBuscar(form);
	}
}

</script>
