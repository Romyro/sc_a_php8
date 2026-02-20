<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php 
$inventario = $_GET[inventario];
$id_indice = $_GET[id_indice];
if($inventario!="" AND $id_indice!=""){
	//Armar sql
	$sql="DELETE FROM tyan_indices WHERE id_indice = $id_indice";
	$result = mysql_query($sql, $juris_carga);
	if(!mysql_error()){?>
	<script language="javascript" type="text/javascript">alert("Indice Borrado Exitosamente");</script>
	<?php }else{ ?>
	<script language="javascript" type="text/javascript">alert("ERROR: No Se Borró el Índice");</script>
	<?php } 
}
?>
<?php
if($inventario==""){$inventario = $_POST[inventario];}
if($inventario!=""){
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bInventario = "SELECT * FROM tyan_unidades WHERE id_ejemplar =( SELECT id_ejemplar FROM tyan_unidades WHERE tyan_unidades.inventario = $inventario)";
	$bInventario = mysql_query($query_bInventario, $juris_carga) or die(mysql_error());
	$row_bInventario = mysql_fetch_assoc($bInventario);
	$totalRows_bInventario = mysql_num_rows($bInventario);
	if($totalRows_bInventario==0){}
	else{
		$id_ejemplar = $row_bInventario['id_ejemplar'];
		mysql_select_db($database_juris_carga, $juris_carga);
		$query_bEjemplares = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.id_ejemplar = $id_ejemplar";
		$bEjemplares = mysql_query($query_bEjemplares, $juris_carga) or die(mysql_error());
		$row_bEjemplares = mysql_fetch_assoc($bEjemplares);
		$totalRows_bEjemplares = mysql_num_rows($bEjemplares);
		$id_ejemplar = $row_bEjemplares['id_ejemplar'];

		mysql_select_db($database_juris_carga, $juris_carga);
		$query_bIndices = "SELECT * FROM tyan_indices WHERE tyan_indices.id_ejemplar=$id_ejemplar AND tyan_indices.pagina NOT LIKE '0' ORDER BY tyan_indices.pagina";
		$bIndices = mysql_query($query_bIndices, $juris_carga) or die(mysql_error());
		$row_bIndices = mysql_fetch_assoc($bIndices);
		$totalRows_bIndices = mysql_num_rows($bIndices);
	}
}

?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>INDICE - BORRAR</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">	
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post" action="in_borinv.php">
		<p class="titulo">BORRAR INDICE</p><br><br>
		<label>Inventario:</label><input name="inventario" type="text" class="texto" id="inventario" value="<?php echo $inventario; ?>"><br><br>
	  <div align="center">
			<input name="buscar" type="button" class="boton" id="buscar" value="Buscar" onClick="Inventario()"><input name="bBorrar" type="button" class="boton" id="bBorrar" onClick="form.inventario.value='';form.action='in_borinv.php';form.submit()" value="Borrar">
		</div>
		<?php if($inventario!="" AND $totalRows_bInventario==0){ ?>
			<div class="mensaje">NO EXISTEN COINCIENCIAS</div>
		<?php } ?>
		<?php if($inventario!="" AND $totalRows_bInventario!=0){ ?>
		
		<div class="scroll" style="height:300px;">
		<table width="90%" border="0" cellspacing="0" cellpadding="0">		 
		  <tr>
			<td colspan="2"><strong class="azul"><?php echo ucwords($row_bEjemplares['tipo']); ?>:&nbsp;&nbsp;<?php echo $row_bEjemplares['titulo']; ?></strong></td>
			</tr>
		  <?php if($row_bEjemplares['tomo']!="" AND $row_bEjemplares['tomo']!=0){ ?>	
		  <tr>
			<td class="gris">Tomo:</td>
			<td><div align="justify"><?php echo $row_bEjemplares['tomo']; ?></div></td>
		  </tr>
		  <?php } ?>
		  <tr>
			<td width="17%" class="gris">Autor/es:</td>
			<td width="83%"><div align="justify"><?php echo $row_bEjemplares['autor']; ?></div></td>
		  </tr>
		  <tr>
			<td class="gris">Editorial:</td>
			<td><div align="justify"><?php echo $row_bEjemplares['editorial']; ?></div></td>
		  </tr>
		  <tr>
			<td class="gris">A&ntilde;o:</td>
			<td><div align="justify"><?php echo $row_bEjemplares['ano']; ?></div></td>
		  </tr>
		  <tr>
			<td class="gris">P&aacute;ginas:</td>
			<td><div align="justify"><?php echo $row_bEjemplares['paginas']; ?></div></td>
		  </tr>
		  <tr>
			<td class="gris">Ubicaci&oacute;n:</td>
			<td><div align="justify"><?php echo $row_bEjemplares['ubicacion']; ?></div></td>
		  </tr>
		  <?php if($row_bEjemplares['ej_observaciones']!=""){ ?>
		  <tr>
			<td class="gris">Observaciones:</td>
			<td><div align="justify"><?php echo $row_bEjemplares['ej_observaciones']; ?></div></td>
		  </tr>
		  <?php } ?>
		  <tr>
			<td colspan="2"><hr></td>
			</tr>
		  <tr>
			<td class="gris">Inventario/s:</td>
			<td><?php do{echo $row_bInventario['inventario']."&nbsp;&nbsp;&nbsp;&nbsp;";}while ($row_bInventario = mysql_fetch_assoc($bInventario)); ?></td>
		  </tr>
		  <tr>
			<td colspan="2"><hr></td>
			</tr>
		  <tr>
			<td colspan="2"><div align="center" class="gris">&Iacute;ndice</div></td>
		  </tr>
		  <?php do{ ?>
		  <tr valign="top">    
			<td colspan="2">
			  <div align="justify">
				  <?php if($row_bIndices['pagina']!=""){ ?>
				  <span class="gris">P&aacute;g:</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $row_bIndices['pagina']; ?><br><?php } ?>
				  <?php if($row_bIndices['in_titulo']!=""){ ?>
				  <span class="gris">T&iacute;tulo:</span>&nbsp;&nbsp;&nbsp;<?php echo $row_bIndices['in_titulo']; ?><br><?php } ?>
				  <?php if($row_bIndices['tema']!=""){ ?>
				  <span class="gris">Tema:</span>&nbsp;&nbsp;&nbsp;<?php echo $row_bIndices['tema']; ?><br><?php } ?>		  
				</div>
			</td>
			
		  </tr>
		  <?php if($row_bIndices['pagina']!=""){ ?>
		  <tr valign="bottom">
			<td colspan="2"><div align="right"><a href="in_borinv.php?id_indice=<?php echo $row_bIndices['id_indice']; ?>&inventario=<?php echo $inventario; ?>">Borrar</a></div>
			  <hr></td>
		  </tr>
		  <?php } ?>
		  <?php }while ($row_bIndices = mysql_fetch_assoc($bIndices)); ?>
		  <tr>
			<td colspan="2">&nbsp;</td>
			</tr>
		  <tr>
			<td colspan="2">&nbsp;</td>
			</tr>
		</table>
		</div>

		<?php } ?>
  </form>
</div>
</body>
</html>

<script type="text/javascript" language="javascript">
form.inventario.focus();

function Numero(numero){
   //Sacamos los posibles puntos
   var i;
   var nume;
   nume = "";
   for(i=0;i<numero.length;i++){
		  valor = numero.charAt(i);
		  if(valor!="." && valor!=""){nume=nume+valor;}
   }//endfor(i=0;i<numero.length;i++)
   numero = nume;
   //Verificar que sea un número
   if(isNaN(numero)){numero = false;}
   return (numero);   
}

function Inventario(){
	var inventario = form.inventario.value;
	if(inventario==""){
		validar=false;
		alert("ERROR: Ingresar Inventario.");
		form.inventario.focus();
		return;
	}else{		
		esNum=Numero(inventario);
		//alert(esNum);
		if(esNum==false){
			validar=false;
			alert("ERROR: Inventario Debe Ser Igual o Mayor a 1.");
			form.inventario.focus();
			return;
		}else{
			form.action = "in_borinv.php";
			form.submit();				
		}
	}
}
</script>

<?php
if($bInventario){mysql_free_result($bInventario);}
if($bEjemplares){mysql_free_result($bEjemplares);}
if($bIndices){mysql_free_result($bIndices);}
?>