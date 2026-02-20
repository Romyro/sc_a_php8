<?php session_start(); ?>
<?php if(!$_SESSION['usuario']){header("Location: index.php");} ?>
<?php // if(!$usuario){header("Location: index.php");} ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>

<?php
foreach($_POST as $clave => $valor){$_POST[$clave] = trim($valor); /*echo" ".$_POST[$clave]." ";*/}
$tipo = strtolower($tipo);
$titulo = strtoupper($titulo);
if($direccion){$direccion=ucwords($direccion);}
if($coordinacion){$coordinacion=ucwords($coordinacion);}
if($ej_observaciones){$ej_observaciones=ucfirst($ej_observaciones);}
$ej_fealta = date("YmdHis");

//ARMAR UPDATE
$sqlUpdate = "UPDATE ax_ejemplares SET tipo = '$tipo',
                                       titulo = '$titulo',
									   autor = '$autor',
									   tomo = '$tomo',
									   editorial = '$editorial',
									   ano = '$ano',
									   paginas = '$paginas',									   
									   isbn = '$isbn',
									   direccion = '$direccion',
									   coordinacion = '$coordinacion',
									   ej_observaciones = '$ej_observaciones'
			  WHERE id_ejemplar = $id_ejemplar";

//echo "<br>sqlUpdate: ".$sqlUpdate."<br>";

			  
$result=mysql_query($sqlUpdate, $juris_carga);
if(!mysql_error()){
	
	//Consultar datos grabados en ax_ejemplares
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_consultar = "SELECT * FROM ax_ejemplares WHERE ax_ejemplares.inventario = $inventario";
	$consultar = mysql_query($query_consultar, $juris_carga) or die(mysql_error());
	$row_consultar = mysql_fetch_assoc($consultar);
	$totalRows_consultar = mysql_num_rows($consultar);
	//Consultar los datos de las unidades grabadas - ax_unidades
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_sqlUnidades = "SELECT * FROM ax_unidades WHERE ax_unidades.id_ejemplar = $id_ejemplar";
	$sqlUnidades = mysql_query($query_sqlUnidades, $juris_carga) or die(mysql_error());
	$row_sqlUnidades = mysql_fetch_assoc($sqlUnidades);
	$totalRows_sqlUnidades = mysql_num_rows($sqlUnidades);
	
	$grabado=1;
	$mensaje = "<br>EJEMPLAR MODIFICADO EXITOSAMENTE<br>"; 
}
else{$mensaje="<br>ERROR al Modificar - ".mysql_errno().": ".mysql_error()."<br>"; $grabado=0;}


?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>MODIFICAR EJEMPLAR</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js"></script>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
    <style type="text/css">
<!--
.Estilo6 {font-size: 11px; font-weight: bold; font-family: Arial, Helvetica, sans-serif; }
-->
    </style>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">MODIFICAR EJEMPLAR </p>
		<br><br>
				<div id="caja">			
		<?php 
			echo "<p class='mensaje'>".$mensaje."</p>";
			if($grabado==1){
				if($totalRows_consultar>0){
				?>
					<input name="id_ejemplar" type="hidden" class="texto" value="<?php echo $row_consultar['id_ejemplar']; ?>">
					<hr>					
					<p class="azul">
						&nbsp;&nbsp;&nbsp;&nbsp;<strong><?php echo ucwords($row_consultar['tipo']); ?>:&nbsp;&nbsp;<?php echo $row_consultar['titulo']; ?></strong><br>
						<?php if($row_consultar['tomo']!="" AND $row_consultar['tomo']>0){ ?>
							&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Tomo:&nbsp;&nbsp;</span><?php echo $row_consultar['tomo']; ?><br>
						<?php } ?>
						&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Autor/es:&nbsp;&nbsp;</span><?php echo $row_consultar['autor']; ?><br>
						&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Editorial:&nbsp;&nbsp;</span><?php echo $row_consultar['editorial']; ?><br>
						&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">A&ntilde;o:&nbsp;&nbsp;</span><?php echo $row_consultar['ano']; ?><br>						
						<!--&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Ubicaci&oacute;n:&nbsp;&nbsp;</span><?php echo $row_consultar['ubicacion']; ?><br>-->
						&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Cant. P&aacute;ginas:&nbsp;&nbsp;</span><?php echo $row_consultar['paginas']; ?><br>						
						<?php if($row_consultar['isbn']!=""){ ?>
							&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Isbn:&nbsp;&nbsp;</span><?php echo $row_consultar['isbn']; ?><br>
						<?php } ?>
						<?php if($row_consultar['direccion']!=""){ ?>
							&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Direcci&oacute;n:&nbsp;&nbsp;</span><?php echo $row_consultar['direccion']; ?><br>
						<?php } ?>
						<?php if($row_consultar['coordinacion']!=""){ ?>
							&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Coordinaci&oacute;n:&nbsp;&nbsp;</span><?php echo $row_consultar['coordinacion']; ?><br>
						<?php } ?>
						<?php if($row_consultar['ej_observaciones']!=""){ ?>
							&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Observaciones:&nbsp;&nbsp;</span><?php echo $row_consultar['ej_observaciones']; ?><br>
						<?php } ?>
						&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Cant. Unidades:&nbsp;&nbsp;</span><?php echo $totalRows_sqlUnidades; ?><br><br>
						
						<div align="center">
						<table width="90%"  border="0" cellspacing="0" cellpadding="0">
							<tr bgcolor="#EAEAEA">
								<td width="26%"><div align="center" class="Estilo6">Inventario</div></td>
								<td width="45%"><div align="center" class="Estilo6">Ubicaci&oacute;n</div></td>
								<td width="29%"><div align="center" class="Estilo6">Estado</div></td>
							</tr>
							<?php do{ ?>
							<tr class="azul">
								<td><div align="center"><?php echo $row_sqlUnidades['inventario']; ?></div></td>
								<td><div align="center"><?php echo $row_sqlUnidades['ubicacion']; ?></div></td>
								<td><div align="center"><?php echo ucwords($row_sqlUnidades['estado']); ?></div></td>
							</tr>
							<?php }while($row_sqlUnidades = mysql_fetch_assoc($sqlUnidades));?>
							
						</table>
						</div> 
						
						
				  <div align="center">
								<hr>
								<input name="bAceptar" type="button" class="boton" value="Aceptar" onClick="form.action='ej_modinv.php';form.submit();">
						</div>
				<?php
				}//end if($totalRows_consultar>0)
			}//end if($grabado==1)		   
		?>		
		</div>
	</form>
</div>


</body>
</html>

<script type="text/javascript" language="javascript">
	
	function Enter(form,e){
		var keycode;
		if(window.event) keycode = window.event.keyCode;
		else if (e) keycode = e.which;
		else return true;
		
		if(keycode == 13){valGrabAutor();}
	}
	

</script>
