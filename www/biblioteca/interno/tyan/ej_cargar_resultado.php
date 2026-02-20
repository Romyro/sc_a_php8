<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	//echo $clave." = ".$valor."\n";
}
//exit;
$tipo = strtolower($tipo);
$titulo = strtoupper($titulo);
if($direccion){$direccion=ucwords($direccion);}
if($coordinacion){$coordinacion=ucwords($coordinacion);}
if($ej_observaciones){$ej_observaciones=ucfirst($ej_observaciones);}
$ej_fealta = date("YmdHis");

//Armar insert tabla tyan_ejemplares
$sql = "INSERT INTO tyan_ejemplares (inventario, tipo, tomo, titulo, autor, editorial, ano, paginas, unidades, isbn, direccion, coordinacion, ej_observaciones, ej_fealta)
                           VALUES ('$inventario', '$tipo', '$tomo', '$titulo', '$autor', '$editorial', '$ano', '$paginas', '$unidades', '$isbn', '$direccion', '$coordinacion', '$ej_observaciones', '$ej_fealta')";
//echo $sql; exit;
mysql_select_db($database_juris_carga, $juris_carga);
$resultado = mysql_query($sql, $juris_carga);

if(!mysql_error()){	
	//Consultar datos grabados en tyan_ejemplares
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_consultar = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.inventario = $inventario";
	$consultar = mysql_query($query_consultar, $juris_carga) or die(mysql_error());
	$row_consultar = mysql_fetch_assoc($consultar);
	$totalRows_consultar = mysql_num_rows($consultar);
	$id_ejemplar = $row_consultar['id_ejemplar'];

	//Armar Insert Tabla tyan_unidades
	$i = 0;
	do{
		$sqlUni = "INSERT INTO tyan_unidades (inventario, id_ejemplar, ubicacion, estado, un_fealta) VALUES ('$inventario', '$id_ejemplar', '$ubicacion', 'disponible', '$ej_fealta')";
		//echo "<br>".$sqlUni."<br>";
		$resUni = mysql_query($sqlUni, $juris_carga);
		$i = $i + 1;
		$inventario = $inventario + 1;
	} while($i < $unidades);
	if(!mysql_error()){
		//Armar insert tabla tyan_indices
		$sqlIndice = "INSERT INTO tyan_indices (in_titulo, tema, pagina, id_ejemplar, in_fealta)
                          VALUES ('$titulo', '', '0', '$id_ejemplar', '$ej_fealta')";
		$resIndice = mysql_query($sqlIndice, $juris_carga);

		if(!mysql_error()){						  
			$mensaje = "<br>EJEMPLAR AGREGADO EXITOSAMENTE<br>"; 
			$grabado=1;
			//Consultar los datos de las unidades grabadas - tyan_unidades
			mysql_select_db($database_juris_carga, $juris_carga);
			$query_sqlUnidades = "SELECT * FROM tyan_unidades WHERE tyan_unidades.id_ejemplar = $id_ejemplar";
			$sqlUnidades = mysql_query($query_sqlUnidades, $juris_carga) or die(mysql_error());
			$row_sqlUnidades = mysql_fetch_assoc($sqlUnidades);
			$totalRows_sqlUnidades = mysql_num_rows($sqlUnidades);
		}else{$mensaje = "<br>ERROR: Grabó tyan_ejemplares. Grabó tyan_unidades. NO GRABÓ tyan_indices - ".mysql_errno().": ".mysql_error()."<br>";}
		
		
		
	}
	else{$mensaje = "<br>ERROR: Grabó tyan_ejemplares. NO GRABÓ tyan_unidades - ".mysql_errno().": ".mysql_error()."<br>";}
}else{$mensaje = "<br>ERROR al agregar Ejemplar - ".mysql_errno().": ".mysql_error()."<br>"; $grabado=0;}

/*
mysql_free_result($consultar);
mysql_free_result($resUni);
mysql_free_result($resIndice);
mysql_free_result($sqlUnidades);*/

?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>EJEMPLARES - CARGAR - RESULTADO</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js"></script>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">RESULTADO DE LA CARGA DEL EJEMPLAR</p>
		<br>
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
						&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Cant. Unidades:&nbsp;&nbsp;</span><?php echo $row_consultar['unidades']; ?><br>
						
		  <div id="t2">
								<div class="cabeza1t2"><span class="gris">Inventario</span></div>
								<div class="cabeza2t2"><span class="gris">Ubicaci&oacute;n</span></div>
								<?php do{ ?>
								<div class="c1t2"><span class="azul"><?php echo $row_sqlUnidades['inventario']; ?></span></div>
								<div class="c2t2"><span class="azul"><?php echo $row_sqlUnidades['ubicacion']; ?></span></div>
								<?php }while($row_sqlUnidades = mysql_fetch_assoc($sqlUnidades));?>
		  </div>
							
							<br>
							<div align="center">
								<hr>
								<input name="bAceptar" type="button" class="boton" value="Aceptar" onClick="form.action='ej_cargar.php';form.submit();">
								<input name="bIndice" type="button" class="boton" value="Cargar Índice" onClick="form.action='in_cargar.php';form.submit();">
								<input type="button" name="menu" value="Atrás" onClick="form.action='javascript:history.back(1)';form.submit();" class="boton">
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

<?php 
if($consultar){mysql_free_result($consultar);}
if($sqlUnidades){mysql_free_result($sqlUnidades);}
?>
