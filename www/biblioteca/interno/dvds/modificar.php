<?php session_start(); ?>
<?php require_once('../../../Connections/juris_carga.php'); 

$identificador = $_POST["identificador"];
//echo "<br>identificador: ".$identificador."<br>";
if(($identificador !="") AND ($identificador > 0) AND ($identificador <10001)){
	//echo "<br>identificador: ".$identificador."<br>";
	//Verificar que exista ese DVD/CD
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_consultaDvd = "SELECT * FROM dvds WHERE dvds.id_dvd = $identificador";
	//echo "<br>query_consultaDvd: ".$query_consultaDvd."<br>";
	$consultaDvd = mysql_query($query_consultaDvd, $juris_carga) or die(mysql_error());
	$row_consultaDvd = mysql_fetch_assoc($consultaDvd);
	$totalRows_consultaDvd = mysql_num_rows($consultaDvd);
	//echo $totalRows_consultaDvd;
	
}
?>

<?php
$modificar = $_POST["modificar"];
//echo "<br>modificar: ".$modificar."<br>";
if($modificar == 1){
   //Modificar Registro
   $titulo = $_POST["titulo"];
   //echo"<br>titulo: ".$titulo."<br>";
   $autor = $_POST["autor"];
   //echo"<br>autor: ".$autor."<br>";
   $ubicacion = $_POST["ubicacion"];
   //echo"<br>ubicacion: ".$ubicacion."<br>";
   $formato = $_POST["formato"];
   //echo"<br>formato: ".$formato."<br>";
   $fe_modificacion = date("YmdHis");
   
   //Armar Update
   $ModificarDvd = "UPDATE dvds set titulo = '$titulo',
                                    autor = '$autor',
									ubicacion = '$ubicacion',
									formato = '$formato',
									fe_modificacion = '$fe_modificacion'
					WHERE id_dvd = $identificador";
	//echo"<br>ModificarDvd: ".$ModificarDvd."<br>";
	$result = mysql_query($ModificarDvd, $juris_carga);
	
	if(!mysql_error()){$mensaje = "<br>MODIFICACIÓN EXITOSA.<br>";}
	else{$mensaje = "<br>ERROR: Al Modificar - ".mysql_errno().": ".mysql_error()."<br>"; }
	$Modificar = 2;
	
}


?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>MODIFICAR DATOS VIDEO</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js" ></script>
	
</head>

<body>
<div id="contenedor">
   <div id="contenedorform">
   <form action="modificar.php" method="post" name="f1">
      <p class="titulo">Modificar Datos</p><br>
	  <label>Identificador:</label><input name="identificador" type="text" class="texto" value="<?php echo $identificador; ?>" onKeyPress="return Enter(this.form,event)"><br>
	  <div align="center">
	  		<br>
	  		<input name="buscar" type="button" class="boton" value="Buscar" onClick="ValidarIdentificador(this.form)">
			<input name="borrar" type="button" class="boton" value="Borrar" onClick="f1.identificador.value = '';f1.submit();">
			<br><br>
	  </div>
	  
	  <?php if(($totalRows_consultaDvd > 0) AND ($Modificar != 2)){ ?>
	  	<div id="caja">
			<br>
	  		<label>Título:</label><input name="titulo" type="text" class="texto" value="<?php echo $row_consultaDvd['titulo']; ?>" onKeyPress="return Enter(this.form,event)">
	  		<br>
			<label>Autor/es:</label><input name="autor" type="text" class="texto" value="<?php echo $row_consultaDvd['autor']; ?>" onKeyPress="return Enter(this.form,event)" >
			<br>
			<label>Ubicación:</label><input name="ubicacion" type="text" class="texto" value="<?php echo $row_consultaDvd['ubicacion']; ?>" onKeyPress="return Enter(this.form,event)">
			<br>
			<label>Formato:</label>
			<select name="formato" title="<?php echo $row_consultaDvd['formato']; ?>">
			  <option value="D.V.D.">D.V.D.</option>
			  <option value="C.D.">C.D.</option>
                  </select>
			<br>
			<label>Copias:</label><input name="copias" type="text" class="texto" readonly="" value="<?php echo $row_consultaDvd['copias']; ?>">
			<br><br>
		  <div align="center">
				<input name="modificar" type="button" class="boton" value="Modificar" onClick="<?php $modificar=1; ?>ValidarCargar(this.form)">
			    <input type="hidden" name="modificar" value="<?php echo $modificar; ?>" class="texto">
			</div>
	  	</div>	
	  <?php } ?>
	  <?php if(($identificador !="") AND ($identificador > 1) AND ($identificador <10001) AND ($totalRows_consultaDvd < 1)){ ?>
	  		<br><p class="mensaje">NO EXISTEN COINCIDENCIAS</p><br>							
	  <?php } ?>
	  <?php if($Modificar == 2){ ?>
	  	<div id="caja">
	  		<p class="mensaje"><?php echo $mensaje; ?></p>	
			<?php
				mysql_select_db($database_juris_carga, $juris_carga);
				$query_consultaDvd = "SELECT * FROM dvds WHERE dvds.id_dvd = $identificador";
				$consultaDvd = mysql_query($query_consultaDvd, $juris_carga) or die(mysql_error());
				$row_consultaDvd = mysql_fetch_assoc($consultaDvd);
				$totalRows_consultaDvd = mysql_num_rows($consultaDvd);
			?>			
			<p class="negrita"><?php echo strtoupper($row_consultaDvd['titulo']); ?></p>	
			<p><span class="gris">Autor/es:&nbsp;&nbsp;</span><?php echo ucwords($row_consultaDvd['autor']); ?></p>
			<p><span class="gris">Ubicación:&nbsp;&nbsp;</span><?php echo strtoupper($row_consultaDvd['ubicacion']); ?>
			&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;
			<span class="gris">Formato:&nbsp;&nbsp;</span><?php echo $row_consultaDvd['formato']; ?>
			&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;
			<span class="gris">Copias:&nbsp;&nbsp;</span><?php echo $row_consultaDvd['copias']; ?>			
			</p>
    	</div>					
	  <?php	} ?>
   
   </form>   
   </div><!--contenedorform-->
</div><!--contenedor-->
</body>
</html>
<?php
if(($identificador !="") AND ($identificador > 1) AND ($identificador <10001)){mysql_free_result($consultaDvd);}
?>


<script language="javascript" type="text/javascript">
f1.identificador.focus()
function Enter(form,e){
	var keycode;
	if(window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if(keycode == 13){
		if(form.modificar){ValidarCargar(form);}
		else{ValidarIdentificador(form);}
	}
}

</script>
