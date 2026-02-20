<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php 
//CONVERTIR FECHA
function converFecha(&$fe)//$fe=fecha
{
  $vector_fe = split("-", $fe);
  $aa = $vector_fe[0];
  //echo "<br>".$dd."<br>";
  $mm = $vector_fe[1];
  //echo $mm."<br>";
  $dd = $vector_fe[2];
  $vector_dia = split(" ",$dd);
  $dd=$vector_dia[0];
  //echo $aa."<br>";
  $fe = $dd."-".$mm."-".$aa;
  //echo $fe;
  return $fe;
}//end function
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	//echo $clave." = ".$valor."\n";
}



mysql_select_db($database_juris_carga, $juris_carga);
$query_cEjemplar = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.id_ejemplar = $id_ejemplar";
//echo $query_cEjemplar; exit;
$cEjemplar = mysql_query($query_cEjemplar, $juris_carga) or die(mysql_error());
$row_cEjemplar = mysql_fetch_assoc($cEjemplar);
$totalRows_cEjemplar = mysql_num_rows($cEjemplar);

mysql_select_db($database_juris_carga, $juris_carga);
$query_cUnidades = "SELECT * FROM tyan_unidades WHERE tyan_unidades.id_ejemplar = $id_ejemplar";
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
	<style>
		#t3 {
			width:70%;
			height:auto;
			/*text-align:center;*/
			margin-left:18px;
		}

		.cabeza1t3{
			width:33%;
			height:auto;
			border-bottom:2px solid #EFEFEF;
			float:left;
			background-color:#EFEFEF;
			text-align:center;
		}
		
		.cabeza2t3{
			width:33%;
			height:auto;
			border-bottom:2px solid #EFEFEF;
			float:left;
			background-color:#EFEFEF;
			text-align:left;
		}
		
		.cabeza3t3{
			width:34%;
			height:auto;
			border-bottom:2px solid #EFEFEF;
			float:right;
			background-color:#EFEFEF;
			text-align:center;
		}

		.c1t3{
			width:33%;
			height:auto;
			background-color:#FFFFFF;
			float:left;
			text-align:center;
		}
		
		.c2t3{
			width:33%;
			height:auto;
			background-color:#FFFFFF;
			float:left;
			text-align:left;
		}

		.c3t3{
			width:34%;
			height:auto;
			background-color:#FFFFFF;
			float:right;
			text-align:left;
		}
.Estilo4 {font-family: Arial, Helvetica, sans-serif; font-weight: bold; font-size: 11px; }
.Estilo6 {font-family: Arial, Helvetica, sans-serif; font-size: 11px; }
    </style>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">DAR DE BAJA A UNA  UNIDAD</p>
		<br><br>
		<div id="caja">
			<input name="id_ejemplar" type="hidden" class="texto" id="id_ejemplar" value="<?php echo $row_cEjemplar['id_ejemplar']; ?>">
			<p class="azul"><br>
			&nbsp;&nbsp;&nbsp;&nbsp;<strong><?php echo ucwords($row_cEjemplar['tipo']); ?>:&nbsp;&nbsp;<?php echo $row_cEjemplar['titulo']; ?></strong><br>
			<?php if($row_cEjemplar['tomo']!="" AND $row_cEjemplar['tomo']!=0){ ?>
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Tomo:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['tomo']; ?><br>
			<?php } ?>
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Autor/es:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['autor']; ?><br>
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Editorial:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['editorial']; ?><br>
			&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">A&ntilde;o:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['ano']; ?><br>
			<!--&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Ubicaci&oacute;n:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['ubicacion']; ?><br>-->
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
			<!--&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Cant. Unidades:&nbsp;&nbsp;</span><?php echo $row_cEjemplar['unidades']; ?>--><br>
			
			
			<div align="center">
			<table width="90%"  border="0" cellspacing="0" cellpadding="0">
			  <tr bgcolor="#EAEAEA">
				<td width="20%"><div align="center"><span class="Estilo4">Inventario</span></div></td>
				<td width="30%"><div align="center"><span class="Estilo4">Ubicaci&oacute;n</span></div></td>
				<td width="22%"><div align="center"><span class="Estilo4">Estado</span></div></td>
				<td width="28%">&nbsp;</td>
			  </tr>
			  <?php do{ ?>
			  <tr>
				<td class="azul"><div align="center"><?php echo $row_cUnidades['inventario']; ?></div></td>
				<td class="azul"><div align="center"><?php echo $row_cUnidades['ubicacion']; ?></div></td>
				<td class="azul"><div align="center"><?php echo ucwords($row_cUnidades['estado']); ?></div></td>
				<td>
					<?php if($row_cUnidades['estado']=="disponible"){ ?>
						<a href="#" onClick="bajaUnidad(<?php echo $row_cUnidades['id_unidad']; ?>)">Dar de Baja</a>
					<?php } else { ?>
						<?php echo converFecha($row_cUnidades['un_febaja']); ?>
					<?php } ?>
				</td>
			  </tr>
			  <?php }while($row_cUnidades = mysql_fetch_assoc($cUnidades));?>
			  <tr>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
			  </tr>
			</table>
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

function bajaUnidad(id_unidad){	
	var motivo = prompt("Ingresar Motivo de Baja", "");	
	if(motivo!="" && motivo!=null){	
		XMLHttp = crearInstancia();
		if(XMLHttp){
			//alert(id_unidad);		
			url="funciones/php_funciones.php?id_unidad=" + id_unidad + "&motivo="+ motivo + "&funcion=bajaUnidad";
			//alert(url);
			XMLHttp.open("POST", url, true)
			XMLHttp.onreadystatechange=eBajaUnidad;
			XMLHttp.send(null)		
		}else{alert("ERROR de Conexión - No se puede crear la instancia");}
	}else{alert("Debe Ingresar El Motivo");}
}

function eBajaUnidad(){
	var respuesta;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
		if(resp==1){
			alert("UNIDAD DADA DE BAJA.");
			form.action="un_baja.php";
			form.submit();			
		}
		else{alert("ERROR: No se dio de baja a la Unidad.");}		
	}
}


</script>

<?php
if($cEjemplar){mysql_free_result($cEjemplar);}
if($cUnidades){mysql_free_result($cUnidades);}
?>