<?php session_start(); ?>
<?php if(!$_SESSION['usuario']){header("Location: index.php");} ?>
<?php // if(!$usuario){header("Location: index.php");} ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php

foreach($_POST as $clave => $valor){$_POST[$clave] = trim($valor);}

mysql_select_db($database_juris_carga, $juris_carga);
$query_cEjemplar = "SELECT * FROM ax_ejemplares WHERE ax_ejemplares.id_ejemplar = $id_ejemplar";
//echo $query_cEjemplar;
$cEjemplar = mysql_query($query_cEjemplar, $juris_carga) or die(mysql_error());
$row_cEjemplar = mysql_fetch_assoc($cEjemplar);
$totalRows_cEjemplar = mysql_num_rows($cEjemplar);

mysql_select_db($database_juris_carga, $juris_carga);
$query_cUnidades = "SELECT * FROM ax_unidades WHERE ax_unidades.id_ejemplar = $id_ejemplar AND ax_unidades.estado NOT LIKE 'de baja'";
$cUnidades = mysql_query($query_cUnidades, $juris_carga) or die(mysql_error());
$row_cUnidades = mysql_fetch_assoc($cUnidades);
$totalRows_cUnidades = mysql_num_rows($cUnidades);

?>



<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>AGREGAR UNIDAD</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js"></script>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">AGREGAR UNIDAD</p><br><br>
		<div id="caja">
			<input name="id_ejemplar" type="hidden" class="texto" id="id_ejemplar" value="<?php echo $row_cEjemplar['id_ejemplar']; ?>">
			<p class="azul"><br>
			&nbsp;&nbsp;&nbsp;&nbsp;<strong><?php echo ucwords($row_cEjemplar['tipo']); ?>:&nbsp;&nbsp;<?php echo $row_cEjemplar['titulo']; ?></strong><br><br>
			<?php if($row_cEjemplar['tomo']!="" AND $row_cEjemplar['tomo']!=0){ ?>
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Tomo:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['tomo']; ?><br>
			<?php } ?>
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Autor/es:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['autor']; ?><br>
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Editorial:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['editorial']; ?><br>
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">A&ntilde;o:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['ano']; ?><br>
			<!--
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Ubicaci&oacute;n:&nbsp;&nbsp;</span><?php //echo $row_cEjemplar['ubicacion']; ?><br>
			-->
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Cant. P&aacute;ginas:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['paginas']; ?><br>
			<?php if($row_cEjemplar['isbn']!=""){ ?>
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Isbn:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['isbn']; ?><br>
			<?php } ?>
			<?php if($row_cEjemplar['direccion']!=""){ ?>
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Direcci&oacute;n:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['direccion']; ?><br>
			<?php } ?>
			<?php if($row_cEjemplar['coordinacion']!=""){ ?>
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Coordinaci&oacute;n:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['coordinacion']; ?><br>
			<?php } ?>
			<?php if($row_cEjemplar['ej_observaciones']!=""){ ?>
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Observaciones:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['ej_observaciones']; ?><br>
			<?php } ?>
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Cant. Unidades:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['unidades']; ?><br><br>
		    <div id="t2">
			 	<div class="cabeza1t2"><span class="gris">Inventario</span></div>
				<div class="cabeza2t2" align="left"><span class="gris">Ubicaci&oacute;n</span></div>
				<?php do{ ?>
				<div class="c1t2"><span class="azul"><?php echo $row_cUnidades['inventario']; ?></span></div>
				<div class="c2t2" align="left"><span class="azul"><?php echo $row_cUnidades['ubicacion']; ?></span></div>
				<?php }while($row_cUnidades = mysql_fetch_assoc($cUnidades));?>
				<div id="agregarUni">
				</div>
		    </div>			
			</p>
		</div>
	  <div align="center">
			<input name="bAgregar" type="button" class="boton" id="bAgregar" value="Agregar Unidad" onClick="agregarUnidad()"><input name="bVolver" type="button" class="boton" id="bVolver" onClick="form.action='un_agreinv.php';form.submit()" value="Volver">
		</div>
		
		
	</form>
</div>


</body>
</html>
<?php
mysql_free_result($cUnidades);

//mysql_free_result($cEjemplar);
?>

<script type="text/javascript" language="javascript">
	
	function Enter(form,e){
		var keycode;
		if(window.event) keycode = window.event.keyCode;
		else if (e) keycode = e.which;
		else return true;
		
		if(keycode == 13){valGrabAutor();}
	}
	

function crearInstancia(){
	XMLHttp = false;
	if(window.XMLHttpRequest){
		return new XMLHttpRequest();
	}else if(window.ActiveXObject){
			var versiones = ["Msxml2.XMLHTTP.7.0", "Msxml2.XMLHTTP.6.0", "Msxml2.XMLHTTP.5.0", "Msxml2.XMLHTTP.4.0", "Msxml2.XMLHTTP.3.0", "Msxml2.XMLHTTP", "Microsoft.XMLHTTP"];
			for(var i=0; i<versiones.length;i++){
				try{
					XMLHttp = new ActiveXObject(versiones[i]);
					if(XMLHttp){
						return XMLHttp;
						break;
					}
				}catch (e){};				
			}
	}
}

function agregarUnidad(){
	var ubicacion = prompt("Ingresar Ubicación.", "");	
	if(ubicacion!="" && ubicacion!=null){	
		XMLHttp = crearInstancia();
		//alert(XMLHttp);
		if(XMLHttp){
			var id_ejemplar = document.form.id_ejemplar.value;
			//alert(id_autor);
			
			url="funciones/php_funciones.php?id_ejemplar=" + id_ejemplar + "&ubicacion=" + ubicacion + "&funcion=agregarUnidad";
			//alert(url);
			XMLHttp.open("POST", url, true)
			XMLHttp.onreadystatechange=eAgregarUnidad;
			XMLHttp.send(null)
		}else{alert("ERROR de Conexión - No se puede crear la instancia");}
	}else{alert("Debe Ingresar La Ubicación");}
}

function eAgregarUnidad(){
	var respuesta;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		
		if(resp==1){
			alert("UNIDAD AGREGADA.");
			form.action="un_agregar.php";
			form.submit();			
		}
		else{alert("ERROR: No se agregó la Unidad."); alert(resp);}		
	}
}


</script>
