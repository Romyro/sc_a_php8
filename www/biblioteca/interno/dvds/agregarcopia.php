<?php session_start(); ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>

<?php $identificador = $_POST["identificador"]; ?>

<?php

//echo "<br>identificador: ".$identificador."<br>";
if(($identificador !="") AND ($identificador > 0) AND ($identificador <10001)){
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_consultar = "SELECT * FROM dvds, dvds_unidades WHERE dvds.id_dvd = dvds_unidades.id_dvd AND dvds.id_dvd = $identificador ";
	$consultar = mysql_query($query_consultar, $juris_carga) or die(mysql_error());
	$row_consultar = mysql_fetch_assoc($consultar);
	$totalRows_consultar = mysql_num_rows($consultar);
}
?>
<?php
$h_agregar = $_POST["h_agregar"];
//echo "<br>h_agregar: ".$h_agregar."<br>";
if ($h_agregar == 1){
	//Modificar tabla dvds -agregar copia-
	$copias = $row_consultar['copias'] + 1;
	//echo"<br>copias: ".$copias."<br>";
	$ModificarDvd = "UPDATE dvds set copias = '$copias'	WHERE id_dvd = $identificador";
	$result = mysql_query($ModificarDvd, $juris_carga);
	
	if(!mysql_error()){
		$mensaje = "<br>MODIFICACIÓN EXITOSA.<br>";		
		$m = 2;
		//Agregar unidad en dvds_unidades
		$unidad = $row_consultar['id_dvd'].".".$copias;
		$SqlGrabUnidades = "INSERT INTO dvds_unidades (unidad, estado, id_dvd)
			                VALUES ('$unidad', 'disponible', '$identificador')";
		$ResultGrabUnidades = mysql_query($SqlGrabUnidades, $juris_carga);		
		//echo"<br>SqlGrabUnidades: ".$SqlGrabUnidades."<br>";
		if(!mysql_error()){
			$mensaje="<br>COPIA AGREGADA.<br>";
			$m = 2;
			
		}else{
			$mensaje = "<br>ERROR: Al Agregar - ".mysql_errno().": ".mysql_error()."<br>"; 			
			$m = 3;
		}		
	}
	else{
		$mensaje = "<br>ERROR: Al Modificar - ".mysql_errno().": ".mysql_error()."<br>"; 			
		$m = 3;
	}
	
	
}
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>Agregar Copia</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js" ></script>
</head>

<body>
<div id="contenedor">
   <div id="contenedorform">
   <form action="agregarcopia.php" method="post" name="f1">
      <p class="titulo">Agregar Copia</p><br>
	  <label>Identificador:</label><input name="identificador" type="text" class="texto" onKeyPress="return Enter(this.form,event)" value="<?php echo $identificador; ?>"><br>
	  <div align="center">
	  		<br>
	  		<input name="buscar" type="button" class="boton" value="Buscar" onClick="ValidarIdentificador(this.form)">
			<input name="borrar" type="button" class="boton" value="Borrar" onClick="f1.identificador.value = '';f1.submit();">
			<br><br>
	  </div>
	  <?php if(($totalRows_consultar < 1) AND ($identificador !="") AND ($identificador > 0) AND ($identificador <10001)){ ?>
	  			<div id="caja">
					<br><p class="mensaje">NO EXISTEN COINCIDENCIAS</p><br>
				</div>	  
	  <?php } ?>
	  
	  
	  <?php if($m == 3){ ?>
	  			<div id="caja">
					<p class="mensaje"><?php echo $mensaje; ?></p>
				</div>
	  <?php } ?>
	  
	  <?php if(($totalRows_consultar > 0) AND ($m != 3)){ ?>
	  
	  <?php
	  		mysql_select_db($database_juris_carga, $juris_carga);
			$query_consultar = "SELECT * FROM dvds, dvds_unidades WHERE dvds.id_dvd = dvds_unidades.id_dvd AND dvds.id_dvd = $identificador ";
			$consultar = mysql_query($query_consultar, $juris_carga) or die(mysql_error());
			$row_consultar = mysql_fetch_assoc($consultar);
			$totalRows_consultar = mysql_num_rows($consultar);
	  ?>
  	  <?php if($mensaje!=""){//if($m == 3){ ?>
	  			<div id="caja">
					<p class="mensaje"><?php echo $mensaje; ?></p>
				</div>
	  <?php } ?>
	  			<div id="caja">
				<p class="negrita"><?php echo strtoupper($row_consultar['titulo']); ?></p>
				<p><span class="gris">Autor/es:&nbsp;&nbsp;</span><?php echo ucwords($row_consultar['autor']); ?></p>
				<p><span class="gris">Ubicación:&nbsp;&nbsp;</span><?php echo $row_consultar['ubicacion']; ?>
				&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;
				<span class="gris">Formato:&nbsp;&nbsp;</span><?php echo $row_consultar['formato']; ?>
				&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;
				<span class="gris">Copias:&nbsp;&nbsp;</span><?php echo ucwords($row_consultar['copias']); ?>
				</p>
				
					<?php do { ?>
					<label></label><p class="negrita"><span class="gris">&nbsp;Unidad:&nbsp;</span><?php echo $row_consultar['unidad']; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Estado:&nbsp;</span><?php echo ucwords($row_consultar['estado']); ?></p>
				<?php } while ($row_consultar = mysql_fetch_assoc($consultar)); ?>
				
				<div align="center">
					<br>
                    <input name="agregar" type="button" class="boton" value="Agregar Copia" onClick="f1.h_agregar.value=1; f1.submit()">					
                  <input name="h_agregar" type="hidden" class="texto">
					<br>
				</div>					
				
				</div>
	  <?php } ?>
   
   </form>   
   </div><!--contenedorform-->
</div><!--contenedor-->
</body>
</html>
<?php
if(($identificador !="") AND ($identificador > 0) AND ($identificador <10001)){mysql_free_result($consultar); }
?>



<script language="javascript" type="text/javascript">
f1.identificador.focus()
function Enter(form,e){
	var keycode;
	if(window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if(keycode == 13){
		ValidarIdentificador(form);
	}
}

</script>
