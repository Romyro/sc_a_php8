<?php session_start(); ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
/*mysql_select_db($database_juris_carga, $juris_carga);
$query_buscar = "SELECT * FROM dvds, dvds_unidades WHERE dvds.id_dvd = dvds_unidades.id_dvd  AND dvds.id_dvd =$identificador";
$buscar = mysql_query($query_buscar, $juris_carga) or die(mysql_error());
$row_buscar = mysql_fetch_assoc($buscar);
$totalRows_buscar = mysql_num_rows($buscar);
*/
 require_once('funciones/php_funciones.php'); ?>
<?php $identificador = $_POST["identificador"]; ?>

<?php 
$devolver = $_GET["devolver"];
//echo"<br>devolver: ".$devolver."<br>";
$id = $_GET["id"];
if($id!=""){$identificador = $id;}
//echo "<br>id: ".$id."<br>";
$id_unidad = $_GET["id_unidad"];
//echo"<br>id_unidad: ".$id_unidad."<br>";
$unidad = $_GET["unidad"];
//echo"<br>unidad: ".$unidad."<br>";
$fechad = date("YmdHis");
?>

<?php
if($identificador!=""){
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_buscar = "SELECT * FROM dvds, dvds_unidades WHERE dvds.id_dvd = dvds_unidades.id_dvd  AND dvds.id_dvd =$identificador";
	$buscar = mysql_query($query_buscar, $juris_carga) or die(mysql_error());
	$row_buscar = mysql_fetch_assoc($buscar);
	$totalRows_buscar = mysql_num_rows($buscar);
/*
mysql_select_db($database_juris_carga, $juris_carga);
$query_devolucion = "SELECT * FROM dvds_unidades, dvds_prestamos WHERE dvds_unidades.id_unidad = dvds_prestamos.id_unidad AND dvds_unidades.id_unidad = $id_unidad";
$devolucion = mysql_query($query_devolucion, $juris_carga) or die(mysql_error());
$row_devolucion = mysql_fetch_assoc($devolucion);
$totalRows_devolucion = mysql_num_rows($devolucion);


*/
	if($totalRows_buscar > 0 AND $devolver==1){
	//Cambiar estado en dvds_unidades
		if(id_unidad!=""){
			$modificar = "UPDATE dvds_unidades SET estado = 'disponible' WHERE id_unidad = '$id_unidad'";
			//echo"<br>modificar: ".$modificar."<br>";
			$result_1 = mysql_query($modificar, $juris_carga);
			if(!mysql_error()){
				$devolver = 2;
				//Modificar registro de dvds_prestamos
				$modificar_2 = "UPDATE dvds_prestamos SET fechad = '$fechad' WHERE id_unidad = $id_unidad";
				$result_2 = mysql_query($modificar_2, $juris_carga);
				if(!mysql_error()){$devolver=3;}
				else{echo"<br>ERROR al borrar dvds_prestamos - ".mysql_errno().": ".mysql_error()."<br>";}				
			}
			else{echo"<br>ERROR al modificar dvds_unidades - ".mysql_errno().": ".mysql_error()."<br>";}
		
		}
	}
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>Modificar &Iacute;ndice</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js" ></script>
</head>

<body>
<div id="contenedor">
   <div id="contenedorform">
   <form action="devolver.php" method="post" name="f1">
      <p class="titulo">Devolución de Video</p><br>
	  <label>Identificador:</label><input name="identificador" type="text" class="texto" onKeyPress="return Enter(this.form,event)" value="<?php echo $identificador; ?>"><br>
	  <div align="center">
	  	<br>
	  	<input name="buscar" type="button" class="boton" value="Buscar" onClick="ValidarIdentificador(this.form)">
		<input name="borrar" type="button" class="boton" value="Borrar" onClick="f1.identificador.value = '';f1.submit();">
		<br><br>
	  </div>	
	  
	  <?php if($identificador != "" AND $totalRows_buscar!=0){ ?>
	  <div id="caja">
	  		<p class="negrita"><?php echo strtoupper($row_buscar['titulo']); ?></p>			
			<p><span class="gris">Autor/es:&nbsp;&nbsp;</span><?php echo ucwords($row_buscar['autor']); ?></p>
			<p><span class="gris">Ubicación:&nbsp;&nbsp;</span><?php echo $row_buscar['ubicacion']; ?>
			&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;
			<span class="gris">Formato:&nbsp;&nbsp;</span><?php echo $row_buscar['formato']; ?>
			&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;
			<span class="gris">Copias:&nbsp;&nbsp;</span><?php echo ucwords($row_buscar['copias']); ?>
			</p>

			<?php do { ?>
			<?php if($row_buscar['estado']=="prestado"){ ?>
				<label></label>
				<p class="negrita"><span class="gris">&nbsp;Unidad:&nbsp;</span><?php echo $row_buscar['unidad']; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Estado:&nbsp;</span><?php echo ucwords($row_buscar['estado']); ?>								
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<a href="devolver.php?id=<?php echo $identificador; ?>&id_unidad=<?php echo $row_buscar['id_unidad']; ?>&unidad=<?php echo $row_buscar['unidad']; ?>&devolver=1">Devolver</a>				
				</p>		
			<?php } ?>		
			<?php } while ($row_buscar = mysql_fetch_assoc($buscar)); ?>		
			
	  </div>
	  <?php } ?>
	  
	 
	  
	  
	  
	  
	  <?php if($identificador !="" AND $totalRows_buscar<1){ ?>
	  <div id="caja">
	  	<p class="mensaje"><br>NO EXISTEN COINCIDENCIAS<br></p>
	  </div>
	  <?php } ?>
   
   </form>   
   </div><!--contenedorform-->
</div><!--contenedor-->
</body>
</html>
<?php




if($identificador!=""){mysql_free_result($buscar);}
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

