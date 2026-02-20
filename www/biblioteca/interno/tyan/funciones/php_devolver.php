<?php require_once('../../../../Connections/juris_carga.php'); ?>

<?php
function Procesar(&$frase){
  //sacar espacios blancos de inicio y final
  $frase = trim($frase);
  do{
     $frase = eregi_replace("  ", " ", $frase); //sacar posibles espacios blancos demás intermedios
  }while (eregi("  ", $frase));
  return $frase;
}//end function Procesar($frase)

function armarVector($frase){
	$vector = split(" ", $frase);
  	$longitud = count($vector);
	return $vector;
}

function sacarBarra($frase){
	$frase=trim($frase);
	do{
		$frase = eregi_replace("\\", "", $frase); //sacar posibles espacios blancos demás intermedios
	}while (eregi("  ", $frase));
    return $frase;	
}

function fechaLinux($fe){
	$vector=split("/", $fe);
	$dd = trim($vector[0]);
	$mm = trim($vector[1]);
	$aa = trim($vector[2]);
	$fe = $aa.$mm.$dd;
	return $fe;
}

function fechaOrdenada($fe){
	$vector=split("-", $fe);
	$aa = trim($vector[0]);
	$mm = trim($vector[1]);
	$dd = trim($vector[2]);
	$fe = $dd."/".$mm."/".$aa;
	return $fe;
}

function Acentos($cadena){
	do{$cadena = eregi_replace("á", "&aacute;", $cadena);}while(eregi("á", $cadena));
	do{$cadena = eregi_replace("Á", "&Aacute;", $cadena);}while(eregi("Á", $cadena));
	do{$cadena = eregi_replace("é", "&eacute;", $cadena);}while(eregi("é", $cadena));
	do{$cadena = eregi_replace("É", "&Eacute;", $cadena);}while(eregi("É", $cadena));
	do{$cadena = eregi_replace("í", "&iacute;", $cadena);}while(eregi("í", $cadena));
	do{$cadena = eregi_replace("Í", "&Iacute;", $cadena);}while(eregi("Í", $cadena));
	do{$cadena = eregi_replace("ó", "&oacute;", $cadena);}while(eregi("ó", $cadena));
	do{$cadena = eregi_replace("Ó", "&Oacute;", $cadena);}while(eregi("Ó", $cadena));
	do{$cadena = eregi_replace("ú", "&uacute;", $cadena);}while(eregi("ú", $cadena));
	do{$cadena = eregi_replace("Ú", "&uacute;", $cadena);}while(eregi("Ú", $cadena));	 
	do{$cadena = eregi_replace("ñ", "&ntilde;", $cadena);}while(eregi("ñ", $cadena));
	do{$cadena = eregi_replace("Ñ", "&Ntilde;", $cadena);}while(eregi("Ñ", $cadena));
    return $cadena;
}

?>
<?php 
if($_GET[funcion]=="buscarInventario"){
	$inventario = $_GET[inventario];	
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bInventario = "SELECT * FROM tyan_unidades WHERE tyan_unidades.inventario = $inventario";	
	
	$bInventario = mysql_query($query_bInventario, $juris_carga) or die(mysql_error());
	$row_bInventario = mysql_fetch_assoc($bInventario);
	$totalRows_bInventario = mysql_num_rows($bInventario);
	$estado = $row_bInventario['estado'];
	$id_ejemplar = $row_bInventario['id_ejemplar'];
	$ubicacion = $row_bInventario['ubicacion'];
	//echo $totalRows_bInventario;
	if($totalRows_bInventario == 0){echo"<p class='mensaje'>NO EXISTEN COINCIDENCIAS</p>";}
	else{
		//Consultar otros datos
		mysql_select_db($database_juris_carga, $juris_carga);
		$query_bEjemplares = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.id_ejemplar = $id_ejemplar";
		$bEjemplares = mysql_query($query_bEjemplares, $juris_carga) or die(mysql_error());
		$row_bEjemplares = mysql_fetch_assoc($bEjemplares);
		$totalRows_bEjemplares = mysql_num_rows($bEjemplares);		
		if($estado=="disponible"){
			echo"<br>
			<table width='100%' border='0' cellspacing='0' cellpadding='0'>
			  <tr>
			  	<td colspan='2'><div align='right'><p class='mensaje'>LIBRO DISPONIBLE - NO HA SIDO PRESTADO</p></div></td>
			  </tr>
			  <tr>
				<td colspan='2'><hr></td>
			  </tr>
			  <tr>
				<td colspan='2' class='azul'><strong>".ucwords($row_bEjemplares['tipo']).":&nbsp;&nbsp;&nbsp;&nbsp;".Acentos($row_bEjemplares['titulo'])."</td>
			  </tr>
			  <tr><td colspan='2'>&nbsp;&nbsp;</td></tr>";
			  if($row_bEjemplares['tomo']!='' AND $row_bEjemplares['tomo']!=0){ 
			  echo"
			  <tr>
				<td width='15%'><span class='gris'>Tomo:</span></td>			
				<td width='75%'>".$row_bEjemplares['tomo']."</td>
			  </tr>";
			  }
			  echo"<tr>
				<td><span class='gris'>Autor/es:</span></td>
				<td>".$row_bEjemplares['autor']."</td>
			  </tr>
			  <tr>
				<td><span class='gris'>Editorial:</span></td>
				<td>".$row_bEjemplares['editorial']."</td>
			  </tr>
			  <tr>
				<td><span class='gris'>A&ntilde;o:</span></td>
				<td>".$row_bEjemplares['ano']."</td>
			  </tr>
			  <tr>
				<td><span class='gris'>P&aacute;ginas:</span></td>
				<td>".$row_bEjemplares['paginas']."</td>
			  </tr>
			  <tr>
				<td><span class='gris'>Ubicaci&oacute;n</span></td>
				<td>".$ubicacion."</td>
			  </tr>";
			  if($row_bEjemplares['isbn']!=''){
			  echo"
			  <tr>
				<td><span class='gris'>Isbn:</span></td>
				<td>".$row_bEjemplares['isbn']."</td>
			  </tr>";
			  }			  
			  if($row_bEjemplares['direccion']!=''){echo"
			  <tr>
				<td><span class='gris'>Direcci&oacute;n:</span></td>
				<td>".$row_bEjemplares['direccion']."</td>
			  </tr>";		  
			  }
			  if($row_bEjemplares['coordinacion']!=''){ echo"
			  <tr>
				<td><span class='gris'>Coordinaci&oacute;n</span></td>
				<td>".$row_bEjemplares['coordinacion']."</td>
			  </tr>";
			  }
			  if($row_bEjemplares['ej_observaciones']!='') {echo"
			  <tr>
				<td><span class='gris'>Observaciones:</span></td>
				<td>".$row_bEjemplares['ej_observaciones']."</td>
			  </tr>";
			  }
			  echo"
			  <tr>
				<td colspan='2'><hr></td>
			  </tr>
			  <tr>
			  	<td class='gris'>Inventario:</td>
				<td>".$row_bInventario['inventario']."</td>
			  </tr>		
			  <tr>
			  	<td colspan='2'><hr></td>
			  </tr>	  
			</table><br>"; 			
		}
		if($estado=="de baja"){
		//Consultar fecha de baja			 
			echo"<br>
			<table width='100%' border='0' cellspacing='0' cellpadding='0'>
			  <tr>
			  	<td colspan='2'><div align='right'><p class='mensaje'>LIBRO DADO DE BAJA EL&nbsp;&nbsp;".strftime("%d/%m/%Y",strtotime($row_bInventario['un_febaja']))."</p></div></td>
			  </tr>
			  <tr>
				<td colspan='2'><hr></td>
			  </tr>
			  <tr>
				<td colspan='2' class='azul'><strong>".ucwords($row_bEjemplares['tipo']).":&nbsp;&nbsp;&nbsp;&nbsp;".Acentos($row_bEjemplares['titulo'])."</td>
			  </tr>";
			  if($row_bEjemplares['tomo']!=''){ 
			  echo"
			  <tr>
				<td width='15%'><span class='gris'>Tomo:</span></td>			
				<td width='75%'>".$row_bEjemplares['tomo']."</td>
			  </tr>";
			  }
			  echo"<tr>
				<td><span class='gris'>Autor/es:</span></td>
				<td>".$row_bEjemplares['autor']."</td>
			  </tr>
			  <tr>
				<td><span class='gris'>Editorial:</span></td>
				<td>".$row_bEjemplares['editorial']."</td>
			  </tr>
			  <tr>
				<td><span class='gris'>A&ntilde;o:</span></td>
				<td>".$row_bEjemplares['ano']."</td>
			  </tr>
			  <tr>
				<td><span class='gris'>P&aacute;ginas:</span></td>
				<td>".$row_bEjemplares['paginas']."</td>
			  </tr>
			  <tr>
			  	<td class='gris'>Inventario:</td>
				<td>".$row_bInventario['inventario']."</td>
			  </tr>		
			  <tr>
			  	<td colspan='2'><hr></td>
			  </tr>	  
			</table><br>"; 			
		}
		if($estado=="prestado"){echo"1";}
	}
	
	if($bInventario){mysql_free_result($bInventario);}
	if($bEjemplares){mysql_free_result($bEjemplares);}

}

//BUSCAR PRESTADO
if($_GET[funcion]=="buscarPrestado"){
	$inventario = $_GET[inventario];
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bEjePre = "SELECT * FROM tyan_ejemplares, tyan_prestamos WHERE tyan_ejemplares.id_ejemplar = tyan_prestamos.id_ejemplar AND tyan_prestamos.inventario LIKE '$inventario'";
	$bEjePre = mysql_query($query_bEjePre, $juris_carga) or die(mysql_error());
	$row_bEjePre = mysql_fetch_assoc($bEjePre);
	$totalRows_bEjePre = mysql_num_rows($bEjePre);
		
	echo"<br>
	<table width='100%' border='0' cellspacing='0' cellpadding='0'>	  
	  <tr>
		<td colspan='2'><hr></td>
	  </tr>
	  <tr>
		<td colspan='2' class='azul'><strong>".ucwords($row_bEjePre['tipo']).":&nbsp;&nbsp;&nbsp;&nbsp;".Acentos($row_bEjePre['titulo'])."</td>
	  </tr>
	  <tr><td colspan='2'>&nbsp;&nbsp;</td></tr>";
	  if($row_bEjePre['tomo']!='' AND $row_bEjePre['tomo']!=0){ 
	  echo"
	  <tr>
		<td width='15%'><span class='gris'>Tomo:</span></td>			
		<td width='85%'>".$row_bEjePre['tomo']."</td>
	  </tr>";
	  }
	  echo"<tr>
		<td><span class='gris'>Autor/es:</span></td>
		<td>".$row_bEjePre['autor']."</td>
	  </tr>
	  <tr>
		<td><span class='gris'>Editorial:</span></td>
		<td>".$row_bEjePre['editorial']."</td>
	  </tr>
	  <tr>
		<td><span class='gris'>A&ntilde;o:</span></td>
		<td>".$row_bEjePre['ano']."</td>
	  </tr>
	  <tr>
		<td><span class='gris'>P&aacute;ginas:</span></td>
		<td>".$row_bEjePre['paginas']."</td>
	  </tr>";
	  if($row_bEjePre['isbn']!=''){
	  echo"
	  <tr>
		<td><span class='gris'>Isbn:</span></td>
		<td>".$row_bEjePre['isbn']."</td>
	  </tr>";
	  }			  
	  if($row_bEjePre['direccion']!=''){echo"
	  <tr>
		<td><span class='gris'>Direcci&oacute;n:</span></td>
		<td>".$row_bEjePre['direccion']."</td>
	  </tr>";		  
	  }
	  if($row_bEjePre['coordinacion']!=''){ echo"
	  <tr>
		<td><span class='gris'>Coordinaci&oacute;n</span></td>
		<td>".$row_bEjePre['coordinacion']."</td>
	  </tr>";
	  }
	  if($row_bEjePre['ej_observaciones']!='') {echo"
	  <tr>
		<td><span class='gris'>Observaciones:</span></td>
		<td>".$row_bEjePre['ej_observaciones']."</td>
	  </tr>";
	  }
	  echo"	  
	  <tr>
	  	<td class='gris'>Inventario:</td>
		<td>".$inventario."</td>
	  </tr>		
	  <tr>
	  	<td colspan='2'><hr></td>
	  </tr>	  
	</table>"; 		
	
	echo"	
	<table width='100%'  border='0' cellspacing='0' cellpadding='0' bgcolor='#EAF3FF'>
  <tr>
    <td colspan='2'>&nbsp;</td>
    </tr>
  <tr>
    <td width='15%'><span class='gris'>Prestado el:</span></td>
    <td width='85%'>".fechaOrdenada($row_bEjePre['f_prestamo'])."</td>
  </tr>
  <tr>
    <td><span class='gris'>Nombre:</span></td>
    <td>".ucwords($row_bEjePre['nombre'])."&nbsp;&nbsp;-&nbsp;&nbsp;".$row_bEjePre['cargo']."</td>
  </tr>
  <tr>
    <td><span class='gris'>Tel&eacute;fono:</span></td>
    <td>".$row_bEjePre['telefono']."</td>
  </tr>
  <tr>
    <td><span class= 'gris'>Domicilio:</span></td>
    <td>".$row_bEjePre['domicilio']."</td>
  </tr>
  <tr>
    <td colspan='2'>&nbsp;</td>
    </tr>
</table>";
	mysql_free_result($bEjePre);
}

if($_GET[funcion]=="devolver"){
	$inventario = $_GET[inventario];	
	$sql = "UPDATE tyan_unidades SET estado = 'disponible' WHERE inventario = $inventario";
	$result = mysql_query($sql, $juris_carga);
	if(!mysql_error()){
		//borrar en tyan_prestamos
		$sqlB = "DELETE FROM tyan_prestamos WHERE inventario = $inventario";
		$resultB = mysql_query($sqlB, $juris_carga);
		if(!mysql_error()){echo "DEVOLUCION EXITOSA";}
		else{echo"ERROR GRAVE: No se completó la devoluci&oacute;n \n Tabla tyan_prestamos no modificada\n".mysql_errno().": ".mysql_error();}
	}else{echo"ERROR: No Se Registr&oacute; La Devoluci&oacute;n - ".mysql_errno().": ".mysql_error();}
}
?>
