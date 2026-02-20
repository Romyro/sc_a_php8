<?php  session_start(); ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php require_once('funciones/php_funciones.php'); ?>
<?php  $identificador = $_POST["identificador"]; ?>
<?php
$id = $_GET["id"];
//echo "<br>id: ".$id."<br>";
$id_unidad = $_GET["id_unidad"];
//echo"<br>id_unidad: ".$id_unidad."<br>";
$unidad = $_GET["unidad"];
//echo"<br>unidad: ".$unidad."<br>";
?>

<?php if(($id!="") AND ($id!=0)){$identificador = $id; } ?>
<?php
if($identificador !=""){
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_buscar = "SELECT * FROM dvds, dvds_unidades WHERE dvds.id_dvd = dvds_unidades.id_dvd AND dvds_unidades.estado LIKE 'disponible' AND dvds.id_dvd = $identificador";
	//echo"<br>query_buscar: ".$query_buscar."<br>";
	$buscar = mysql_query($query_buscar, $juris_carga) or die(mysql_error());
	$row_buscar = mysql_fetch_assoc($buscar);
	$totalRows_buscar = mysql_num_rows($buscar);	
}
?>
<?php
$apellido = $_POST["apellido"];
$apellido = MayuSinEspascios($apellido);
//echo"<br>apellido: ".$apellido."<br>";
$nombre = $_POST["nombre"];
$nombre = MayuPSinEspascios($nombre);
//echo"<br>nombre: ".$nombre."<br>";
$domicilio = $_POST["domicilio"];
//echo"<br>domicilio: ".$domicilio."<br>";
$telefono = $_POST["telefono"];
//echo"<br>telefono: ".$telefono."<br>";
$apenom = $apellido.", ".$nombre;
//echo"<br>apenom: ".$apenom."<br>";
$fechap = date("Ymd");
//echo $fechap;
$h_id_unidad = $_POST["h_id_unidad"];
//echo"<br>h_id_unidad: ".$h_id_unidad."<br>";
$_SESSION["$h_id_unidad"] = $h_id_unidad;
//echo"<br>h_id_unidad: ".$h_id_unidad."<br>";
$h_unidad = $_POST["h_unidad"];
$_SESSION["h_unidad"] = $h_unidad;
//echo"<br>h_unidad: ".$h_unidad."<br>";


if($apellido!=""){
	//Grabar dvds_prestamos
	//Armar insert
	$insertar = "INSERT INTO dvds_prestamos (apenom, domicilio, telefono, fechap, id_unidad, unidad)
                                 VALUES ('$apenom', '$domicilio', '$telefono', '$fechap', '$h_id_unidad', '$h_unidad')";
	//echo"<br>insertar: ".$insertar."<br>";
	$result = mysql_query($insertar, $juris_carga);
	if(!mysql_error()){
		$prestar = 1;
		//Modificar dvds
		$modificar = "UPDATE dvds_unidades SET estado = 'prestado' WHERE id_unidad = '$h_id_unidad' ";
		//echo"<br>modificar: ".$modificar."<br>";
		$result_2 = mysql_query($modificar, $juris_carga);
		if(!mysql_error()){
			$prestar = 1;		
			$recibo = 1; 
		}
		else{
			$presta = 3;
			$mensaje3="<br>ERROR: Modificación tabla dvds_unidades - ".mysql_errno().": ".mysql_error()."<br>";
		}
		
	}
	else{		
		$prestar = 2;
		$mensaje2="<br>ERROR: Grabación tabla dvds_prestamos - ".mysql_errno().": ".mysql_error()."<br>";	
	}
}





?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>PRESTAR VIDEO</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js" ></script>
</head>

<body>
<div id="contenedor">
   <div id="contenedorform">
   <form action="prestar.php" method="post" name="f1">
      <p class="titulo">PRESTAR VIDEO</p><br>
	  <label>Identificador:</label><input name="identificador" type="text" class="texto" onKeyPress="return Enter(this.form,event)" value="<?php echo $identificador; ?>"><br>
	  <div align="center">
	  	<br>
	  	<input name="buscar" type="button" class="boton" value="Buscar" onClick="ValidarIdentificador(this.form)">
		<input name="borrar" type="button" class="boton" value="Borrar" onClick="f1.identificador.value = '';f1.submit();">
		<br><br>
	  </div>	
	  
	  <?php if($identificador != "" AND $totalRows_buscar!=0 AND $prestar!=1){ ?>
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
				<label></label><p class="negrita"><span class="gris">&nbsp;Unidad:&nbsp;</span><?php echo $row_buscar['unidad']; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Estado:&nbsp;</span><?php echo ucwords($row_buscar['estado']); ?>
				<?php if($row_buscar['estado']=="disponible"){ ?>
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="prestar.php?id=<?php echo $identificador; ?>&id_unidad=<?php echo $row_buscar['id_unidad']; ?>&unidad=<?php echo $row_buscar['unidad']; ?>&prestar=1">Prestar</a>
				<?php } ?>
				</p>				
			<?php } while ($row_buscar = mysql_fetch_assoc($buscar)); ?>		
			
			
	  </div>  
   	  <?php } ?>
	  
	  <?php if($identificador !="" AND $totalRows_buscar!=0 AND $prestar ==1 AND $recibo!=1){ ?>
	  	<div id="caja">	
			<p class="negrita"><?php echo strtoupper($row_buscar['titulo']); ?></p>			
			<p><span class="gris">Autor/es:&nbsp;&nbsp;</span><?php echo ucwords($row_buscar['autor']); ?></p>
			<p><span class="gris">Ubicación::&nbsp;&nbsp;</span><?php echo $row_buscar['ubicacion']; ?>
			&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;
			<span class="gris">Formato:&nbsp;&nbsp;</span><?php echo ucwords($row_buscar['formato']); ?>
			&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;
			<span class="gris">Copias:&nbsp;&nbsp;</span><?php echo ucwords($row_buscar['copias']); ?>
			</p>
			<hr>
			<p class="titulo">Datos</p><br>
            <input name="h_id_unidad" type="hidden" class="texto" value="<?php echo $id_unidad; ?>" readonly="">
			<input name="h_unidad" type="hidden" class="texto" value="<?php echo $unidad; ?>">		
          <label>Unidad:</label><input name="unidad" type="text" class="texto" value="<?php echo $unidad; ?>">
			<label>Apellido:</label><input name="apellido" type="text" class="texto" onKeyPress="return Enter(this.form,event)"><br>
			<label>Nombre:</label><input name="nombre" type="text" class="texto" onKeyPress="return Enter(this.form,event)"><br>
			<label>Domicilio:</label><input name="domicilio" type="text" class="texto" onKeyPress="return Enter(this.form,event)"><br>
			<label>Teléfono:</label><input name="telefono" type="text" class="texto" onKeyPress="return Enter(this.form,event)"><br>
			<div align="center">
				<br>
                <input name="grabar" type="button" class="boton" value="Grabar" onClick="ValidarPrestar(this.form)">				
              <input name="borrar2" type="button" class="boton" value="Borrar" onClick=" f1.identificador.value = '';f1.submit();">
				<br>
			</div>
			
		</div>	  		
	  <?php } ?>
	  
	  <?php if($identificador !="" AND $totalRows_buscar!=0 AND $prestar ==1 AND $recibo==1){ 
	  			if($prestar==2){echo "<br><p class='mensaje'>".$mensaje2."</p><br>"; }
				if($prestar==3){echo "<br><p class='mensaje'>".$mensaje3."</p><br>"; }
			} 
	  ?>
	  
	  <?php if($identificador != "" AND $totalRows_buscar==0){ ?>
	  		<p class="mensaje">VIDEO PRESTADO O INEXISTENTE.</p>
	  <?php } ?>
	  
	  <?php if($prestar==1 AND $recibo==1){ ?>
	  		<div id="caja">
				<p class="mensaje">PRÉSTAMO REGISTRADO EN EL SISTEMA</p>
				<div align="center">
				  <input name="recibo" type="button" class="boton" value="Recibo" onClick="f1.action='reciboprestamo.php'; f1.target='_blank';f1.submit()">
</div>
			</div>				  		
	  <?php }?>
	  
   </form>   
   </div><!--contenedorform-->
</div><!--contenedor-->
</body>
</html>
<?php
//mysql_free_result($prestados);

if($identificador !=""){mysql_free_result($buscar);}
if($prestar==1 AND $recibo==1){
?>
	<script language="javascript" type="text/javascript">
	//	f1.action = "reciboprestamo.php";
	//	f1.submit();
	</script>
<?php } ?>



<script language="javascript" type="text/javascript">
if(f1.apellido){f1.apellido.focus();}
else{f1.identificador.focus()}
function Enter(form,e){
	var keycode;
	if(window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if(keycode == 13){
		if(form.apellido){ValidarPrestar(form);}
		else{ValidarIdentificador(form);}
	}
}
</script>

