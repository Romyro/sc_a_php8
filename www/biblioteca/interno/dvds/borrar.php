<?php  session_start(); ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php  $identificador = $_POST["identificador"]; ?>
<?php
$id = $_GET["id"];
//echo "<br>id: ".$id."<br>";
$id_unidad = $_GET["id_unidad"];
//echo"<br>id_unidad: ".$id_unidad."<br>";
?>

<?php
if(($id!="") AND ($id!=0)){
	$identificador = $id;
	
	//Consultar copias en dvds
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_sqlCopias = "SELECT * FROM dvds WHERE dvds.id_dvd = $identificador";
	$sqlCopias = mysql_query($query_sqlCopias, $juris_carga) or die(mysql_error());
	$row_sqlCopias = mysql_fetch_assoc($sqlCopias);
	$totalRows_sqlCopias = mysql_num_rows($sqlCopias);
	$copias = $row_sqlCopias['copias'] - 1;
	
	if($copias > 0){
		$sqlBorrar = "DELETE FROM dvds_unidades WHERE id_unidad = $id_unidad";
		$result = mysql_query($sqlBorrar, $juris_carga);
		if(!mysql_error()){			
			$m = 2; 
			//Modificar copias en dvds			
			$ModificarDvd = "UPDATE dvds set copias = '$copias' WHERE id_dvd = $identificador";
			//echo"<br>ModificarDvd: ".$ModificarDvd."<br>";
			$result_2 = mysql_query($ModificarDvd, $juris_carga);
			if(!mysql_error()){$mensaje = "<br>MODIFICACIÓN EXITOSA.<br>";}
			else{
				$m = 3;
				$mensaje = "<br>ERROR: Al Modificar Cantidad de Unidades - ".mysql_errno().": ".mysql_error()."<br>"; 
			}		
		}else{
			$mensaje = "<br>ERROR al eliminar la Unidad - ".mysql_errno().": ".mysql_error()."<br>";
			$m = 3;
		}	
	}
	
	if($copias == 0){
		$m=4;
		$mensaje = "<br>ERROR: Imposible Borrar.<br>";	
	}
	
	
	
	
	

		
		
		
	
}

if(($identificador !="") AND ($identificador > 0) AND ($identificador <10001)){

	mysql_select_db($database_juris_carga, $juris_carga);
$query_consultar = "SELECT * FROM dvds, dvds_unidades WHERE dvds.id_dvd = dvds_unidades.id_dvd  AND dvds.id_dvd = $identificador";
	$consultar = mysql_query($query_consultar, $juris_carga) or die(mysql_error());
	$row_consultar = mysql_fetch_assoc($consultar);
	$totalRows_consultar = mysql_num_rows($consultar);

	//$identificador = $_POST["identificador"]; 
}
?>



<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>BORRAR VIDEO</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js" ></script>
</head>

<body>
<div id="contenedor">
   <div id="contenedorform">
   <form action="borrar.php" method="post" name="f1">
      <p class="titulo">Borrar Video</p><br>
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
	  
	  <?php if(($totalRows_consultar > 0) AND ($m!=3)){ ?>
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
				<label></label><p class="negrita"><span class="gris">&nbsp;Unidad:&nbsp;</span><?php echo $row_consultar['unidad']; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Estado:&nbsp;</span><?php echo ucwords($row_consultar['estado']); ?>
					<?php if($row_consultar['estado']=="disponible"){ ?>
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="borrar.php?id=<?php echo $identificador; ?>&id_unidad=<?php echo $row_consultar['id_unidad']; ?>&borrar=1">Borrar</a>
					
					<?php } ?>
				</p>
			<?php } while ($row_consultar = mysql_fetch_assoc($consultar)); ?>
			<?php if($m==4){ ?>
					<p class="mensaje"><?php echo $mensaje; ?></p>			
			<?php } ?>
		</div>
	<?php } ?>
	
	<?php if($m==3){ ?>
		<div id="caja">
			<p class="mensaje"><?php echo $mensaje; ?></p>
		</div>
	
	<?php } ?>
	
   
   
   </form>   
   </div><!--contenedorform-->
</div><!--contenedor-->
</body>
</html>
<?php
if(($id!="") AND ($id!=0)){mysql_free_result($sqlCopias); }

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
