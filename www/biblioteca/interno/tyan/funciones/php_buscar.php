<?php require_once('../../../../Connections/juris_carga.php'); ?>

<?php
function Acentos($cadena){
	do{$cadena = eregi_replace("á", "&aacute;", $cadena);}while(eregi("á", $cadena));
	do{$cadena = eregi_replace("Á", "&Aacute;", $cadena);}while(eregi("Á", $cadena));
	do{$cadena = eregi_replace("é", "&eacute;", $cadena);}while(eregi("é", $cadena));
	do{$cadena = eregi_replace("É", "&Eacute;", $cadena);}while(eregi("É", $cadena));
	do{$cadena = eregi_replace("í", "&iacute;", $cadena);}while(eregi("í", $cadena));
	do{$cadena = eregi_replace("Í", "&Iacute;", $cadena);}while(eregi("Í", $cadena));
	do{$cadena = eregi_replace("ó", "&oacute;", $cadena);}while(ereg("ó", $cadena));
	do{$cadena = eregi_replace("Ó", "&Oacute;", $cadena);}while(ereg("Ó", $cadena));
	do{$cadena = eregi_replace("ú", "&uacute;", $cadena);}while(eregi("ú", $cadena));
	do{$cadena = eregi_replace("Ú", "&uacute;", $cadena);}while(eregi("Ú", $cadena)); 
	do{$cadena = eregi_replace("ñ", "&ntilde;", $cadena);}while(eregi("ñ", $cadena));
	do{$cadena = eregi_replace("Ñ", "&Ntilde;", $cadena);}while(eregi("Ñ", $cadena));	 
    return $cadena;
}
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

<?
function Procesar(&$frase){
  //sacar espacios blancos de inicio y final
  $frase = trim($frase);
  do{
     $frase = eregi_replace("  ", " ", $frase); //sacar posibles espacios blancos demás intermedios
  }while (eregi("  ", $frase));
  return $frase;
}//end function Procesar($frase)

function Vectorizar($frase){
	$vector = split(" ", $frase);
  	$longitud = count($vector);
	return $vector;
}

function fechaOrdenada($fe){
	$vector=split("-", $fe);
	$aa = trim($vector[0]);
	$mm = trim($vector[1]);
	$dd = trim($vector[2]);
	$fe = $dd."/".$mm."/".$aa;
	return $fe;
}
?>
<?php // FUNCIONES LLAMADAS DESDE JAVASCRIPT // ?>
<?
if($_GET[funcion]=="buscar01"){
	$obra = Procesar($_GET[obra]);
	$autor = Procesar ($_GET[autor]);
	if($obra!==""){
		$vecObra = Vectorizar($obra);
		$eleObra = count($vecObra);
		if($eleObra > 1){
			$i=0;
			while($i<$eleObra -1){
				$sqlObra.= "tyan_ejemplares.titulo LIKE '%".$vecObra[$i]."%' AND ";
				$i++;
			}//end while
			$sqlObra.= "tyan_ejemplares.titulo LIKE '%".$vecObra[$i]."%'";
		}
		if($eleObra==1){$sqlObra.= "tyan_ejemplares.titulo LIKE '%".$vecObra[0]."%'";}
	}
	else{$sqlObra="tyan_ejemplares.titulo LIKE '%'";}
	
	if($autor!==""){
		$vecAutor = Vectorizar($autor);
		$eleAutor = count($vecAutor);
		if($eleAutor > 1){
			$i=0;
			while($i<$eleAutor-1){
				$sqlAutor.="tyan_ejemplares.autor LIKE '%".$vecAutor[$i]."%' AND ";
				$i++;
			}
			$sqlAutor.="tyan_ejemplares.autor LIKE '%".$vecAutor[$i]."%'";
		}
		if($eleAutor==1){$sqlAutor.="tyan_ejemplares.autor LIKE '%".$vecAutor[0]."%'";}
	}
	else{$sqlAutor="tyan_ejemplares.autor LIKE '%'";}
	
	$sql = $sqlObra." AND ".$sqlAutor;
	
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bObra01 = "SELECT * FROM tyan_ejemplares WHERE $sql";
	$bObra01 = mysql_query($query_bObra01, $juris_carga) or die(mysql_error());
	$row_bObra01 = mysql_fetch_assoc($bObra01);
	$totalRows_bObra01 = mysql_num_rows($bObra01);
	
	echo $totalRows_bObra01."@".$sql;
	mysql_free_result($bObra01);
	
}
//BUSCAR POR INVENTARIO
if($_GET[funcion]=="buscarInventario"){
	$inventario = $_GET[inventario];
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bInventario = "SELECT * FROM tyan_ejemplares, tyan_unidades WHERE tyan_ejemplares.id_ejemplar = tyan_unidades.id_ejemplar AND tyan_unidades.inventario = $inventario";
	$bInventario = mysql_query($query_bInventario, $juris_carga) or die(mysql_error());
	$row_bInventario = mysql_fetch_assoc($bInventario);
	$totalRows_bInventario = mysql_num_rows($bInventario);
	
	
	echo $totalRows_bInventario."@".$row_bInventario['id_ejemplar']."@".$inventario."@".trim($row_bInventario['estado']);
	mysql_free_result($bInventario);
	
}

//BUSCAR EN PRESTAMOS

if($_GET[funcion]=="bPrestamos"){
	$inventario = $_GET[inventario];
//	$inventario = 105;
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bUnidades = "SELECT * FROM tyan_unidades WHERE tyan_unidades.inventario = $inventario";
	$bUnidades = mysql_query($query_bUnidades, $juris_carga) or die(mysql_error());
	$row_bUnidades = mysql_fetch_assoc($bUnidades);
	$totalRows_bUnidades = mysql_num_rows($bUnidades);
	$id_ejemplar = $row_bUnidades['id_ejemplar'];
	//echo "<br>id_ejemplar: ".$id_ejemplar."<br>";
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bEjemplar = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.id_ejemplar = $id_ejemplar";
	//echo $query_bEjemplar;
	$bEjemplar = mysql_query($query_bEjemplar, $juris_carga) or die(mysql_error());	
	$row_bEjemplar = mysql_fetch_assoc($bEjemplar);
	$totalRows_bEjemplar = mysql_num_rows($bEjemplar);
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bPrestamos = "SELECT * FROM tyan_prestamos WHERE tyan_prestamos.id_ejemplar = $id_ejemplar  AND tyan_prestamos.inventario = $inventario";
	//echo"<br>query_bPrestamos: ".$query_bPrestamos."<br>";
	$bPrestamos = mysql_query($query_bPrestamos, $juris_carga) or die(mysql_error());
	$row_bPrestamos = mysql_fetch_assoc($bPrestamos);
	$totalRows_bPrestamos = mysql_num_rows($bPrestamos);

	echo"<br>";
	echo"<table width='100%' border='0' cellpadding='0' cellspacing='0' bgcolor='#EAF3FF'><tr bgcolor='#ACC7EB'><td width='12%'><div align='center'><strong>Inv.</strong></div></td><td width='88%'><strong>Obra</strong></td></tr><tr><td><div align='center'>"; 
	echo $row_bUnidades['inventario']; 
	echo"</div></td><td><strong>"; 
	echo Acentos($row_bEjemplar['titulo']); 
	echo"</strong></td></tr><tr><td><div align='center'></div></td><td><em><span class='gris'>Autor:&nbsp;&nbsp;</span></em>";
	echo Acentos($row_bEjemplar['autor']); 
	echo"</td></tr><tr><td><div align='center'></div></td><td>&nbsp;</td></tr><tr><td><div align='center'></div></td><td>Prestado el:&nbsp;&nbsp;"; 
	echo fechaOrdenada($row_bPrestamos['f_prestamo']); 
	echo"</td></tr><tr><td><div align='center'></div></td><td>A:&nbsp;&nbsp;"; 
	echo Acentos($row_bPrestamos['nombre']); 
	echo"&nbsp;&nbsp;-&nbsp;&nbsp;"; 
	echo Acentos($row_bPrestamos['cargo']); 
	echo"</td></tr><tr><td><div align='center'></div></td><td>";
	echo Acentos($row_bPrestamos['domicilio']); 
	echo"&nbsp;&nbsp;-&nbsp;&nbsp;T&eacute;l.:&nbsp;&nbsp;";
	echo $row_bPrestamos['telefono']; 
	echo"</td></tr><tr><td><div align='center'></div></td><td>&nbsp;</td></tr></table>";
	
	mysql_free_result($bUnidades);
	mysql_free_result($bEjemplar);
	mysql_free_result($bPrestamos);
}

if($_GET[funcion]=='bBajas'){
	$inventario = $_GET[inventario];
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_Bajas = "SELECT * FROM tyan_ejemplares, tyan_unidades WHERE tyan_ejemplares.id_ejemplar = tyan_unidades.id_ejemplar AND tyan_unidades.inventario = $inventario";
	$Bajas = mysql_query($query_Bajas, $juris_carga) or die(mysql_error());
	$row_Bajas = mysql_fetch_assoc($Bajas);
	$totalRows_Bajas = mysql_num_rows($Bajas);
	echo"<br>


<table width='100%'  border='0' cellspacing='0' cellpadding='0'>
  <tr bgcolor='#EAEACA'>
    <td width='15%'><div align='center' style='font-weight: bold'>Inv.</div></td>
    <td width='85%'><span style='font-weight: bold'>Obra</span></td>
  </tr>
  <tr bgcolor='#F3F3E5'>
    <td><div align='center'>".$row_Bajas['inventario']."</div></td>
    <td><span style='font-weight: bold'>".strtoupper($row_Bajas['titulo'])."</span></td>
  </tr>
  <tr bgcolor='#F3F3E5'>
    <td><div align='center'></div></td>
    <td><span style='font-style: italic' class='gris'>Autor:&nbsp;&nbsp;</span>".$row_Bajas['autor']."</td>
  </tr>
  <tr bgcolor='#F3F3E5'>
    <td><div align='center'></div></td>
    <td>&nbsp;</td>
  </tr>
  <tr bgcolor='#F3F3E5'>
    <td><div align='center'></div></td>
    <td><span class='gris'>Dado De Baja El:&nbsp;&nbsp;</span>".strftime("%d/%m/%Y",strtotime($row_Bajas['un_febaja']))."</td>
  </tr>
  <tr bgcolor='#F3F3E5'>
    <td><div align='center'></div></td>
    <td><span class='gris'>Motivo:&nbsp;&nbsp;</span>".ucwords($row_Bajas['motivo'])."</td>
  </tr>
  <tr bgcolor='#F3F3E5'>
    <td><div align='center'></div></td>
    <td>&nbsp;</td>
  </tr>
  <tr bgcolor='#F3F3E5'>
    <td><div align='center'></div></td>
    <td>&nbsp;</td>
  </tr>
</table>";
} 


if($_GET[funcion]=='buscar03'){
	$tema = $_GET[tema];	
//	$tema = "prueba";
	
	/*Sacar espacios intermedios*/
	$i = 1;
	do{
		$tema = str_replace("  ", " ", $tema);
		$i=$i+1;
	}while($i < strlen($tema));
	$tema = trim($tema);
	
	/*Armar vector*/
	$vector = split(" ", $tema);
  	$longitud = count($vector);
	if($longitud == 1){	
		$sql = "CONCAT(in_titulo,' ',tema) LIKE '%".$vector[0]."%'";
	}else{
		$j=0;
		while($j<$longitud -1){
			$sql.= "CONCAT(in_titulo,' ',tema) LIKE '%".$vector[$j]."%' AND ";
			$j++;
		}//end while
		$sql.="CONCAT(in_titulo,' ',tema) LIKE '%".$vector[$j]."%'";
	}
	
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bIndices = "SELECT * FROM tyan_indices WHERE $sql";	
	$bIndices = mysql_query($query_bIndices, $juris_carga) or die(mysql_error());
	$row_bIndices = mysql_fetch_assoc($bIndices);
	$totalRows_bIndices = mysql_num_rows($bIndices);
	
	
	if($totalRows_bIndices > 0){	
		do{
			$id_ejemplar = $row_bIndices['id_ejemplar'];
			mysql_select_db($database_juris_carga, $juris_carga);
			$query_bEjemplares = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.id_ejemplar = $id_ejemplar";
			$bEjemplares = mysql_query($query_bEjemplares, $juris_carga) or die(mysql_error());
			$row_bEjemplares = mysql_fetch_assoc($bEjemplares);
			$totalRows_bEjemplares = mysql_num_rows($bEjemplares);		
			
			$resultado.="<tr bgcolor=''>
				<td colspan='2'><div align='left'><span style='font-family: Arial, Helvetica, sans-serif; font-size: 14px; font-weight: bold; color: #00518C'>".ucwords($row_bEjemplares['tipo']).": ".$row_bEjemplares['titulo']."</span></div></td>
				</tr>	
				
			  	<tr><td colspan='2'>&nbsp;</td></tr>
				
			  <tr>
				<td valign='top'><div align='right' style='color: #666666'><span style='font-family: Arial, Helvetica, sans-serif; font-weight: bold; font-size: 12px'>P&aacute;g.&nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;</span></div></td>
				<td><div align='justify'><span style='font-family: Arial, Helvetica, sans-serif; font-size: 12px'>".$row_bIndices['pagina']."</span></div></td>
			  </tr>
			  	  
			  <tr>
				<td valign='top'><div align='right' style='color: #666666'><span style='font-family: Arial, Helvetica, sans-serif; font-weight: bold; font-size: 12px'>T&iacute;tulo:&nbsp;&nbsp;&nbsp;</span></div></td>
				<td><div align='justify'><span style='font-family: Arial, Helvetica, sans-serif; font-size: 12px'>".$row_bIndices['in_titulo']."</span></div></td>
			  </tr>";
			 
			  if($row_bIndices['tema']!=""){
			  	$resultado.="
				  <tr>
					<td valign='top'><div align='right' style='color: #666666'><span style='font-family: Arial, Helvetica, sans-serif; font-weight: bold; font-size: 12px'>Tema:&nbsp;&nbsp;&nbsp;</span></div></td>
					<td><div align='justify'><span style='font-family: Arial, Helvetica, sans-serif; font-size: 11px; font-style: italic'>". $row_bIndices['tema']."</span></div></td>
				  </tr>";
			 }
			 
			 //abrir(pantallacompleta, herramientas, direcciones, estado, barramenu, barrascroll, cambiatamano, ancho, alto, sustituir)
			 $id = $row_bEjemplares['id_ejemplar'];
			 $resultado.="<tr>
			 				<td colspan='2' valign='top'>
								<div align='right'> 								
									<a href='#' onclick='abrir(".$id.",0,0,0,0,0,0,0,630,450,1);'>IR</a>
									&nbsp;&nbsp;
								</div>
							</td>
							
			 </tr>";
			 $resultado.="<tr><td colspan='2'><hr></td></tr>";
		}while($row_bIndices = mysql_fetch_assoc($bIndices));		
		echo "1@
			<table width='90%'  border='0' cellspacing='0' cellpadding='0'>".
				Acentos($resultado)."			  
			</table>";
	}else{echo "0@-";}
	
	if($bIndices){$mysql_free_result($bIndices);}
	if($bEjemplares){mysql_free_result($bEjemplares);}
	
}//end if($_GET[funcion]=='buscar03'){





//mysql_free_result($Bajas);





/*
mysql_select_db($database_juris_carga, $juris_carga);
$query_bUnidades = "SELECT * FROM tyan_unidades WHERE tyan_unidades.inventario = $inventario";
$bUnidades = mysql_query($query_bUnidades, $juris_carga) or die(mysql_error());
$row_bUnidades = mysql_fetch_assoc($bUnidades);
$totalRows_bUnidades = mysql_num_rows($bUnidades);

mysql_select_db($database_juris_carga, $juris_carga);
$query_bEjemplar = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.id_ejemplar = $id_ejemplar";
$bEjemplar = mysql_query($query_bEjemplar, $juris_carga) or die(mysql_error());
$row_bEjemplar = mysql_fetch_assoc($bEjemplar);
$totalRows_bEjemplar = mysql_num_rows($bEjemplar);

mysql_select_db($database_juris_carga, $juris_carga);
$query_bPrestamos = "SELECT * FROM tyan_prestamos WHERE tyan_prestamos.id_ejemplar = $id_ejemplar  AND tyan_prestamos.inventario = $inventario";
$bPrestamos = mysql_query($query_bPrestamos, $juris_carga) or die(mysql_error());
$row_bPrestamos = mysql_fetch_assoc($bPrestamos);
$totalRows_bPrestamos = mysql_num_rows($bPrestamos);

mysql_select_db($database_juris_carga, $juris_carga);
$query_Bajas = "SELECT * FROM tyan_ejemplares, tyan_unidades WHERE tyan_ejemplares.id_ejemplar = tyan_unidades.id_ejemplar AND tyan_unidades.inventario = $inventario";
$Bajas = mysql_query($query_Bajas, $juris_carga) or die(mysql_error());
$row_Bajas = mysql_fetch_assoc($Bajas);
$totalRows_Bajas = mysql_num_rows($Bajas);
*/
?>
<?php




/*


mysql_select_db($database_juris_carga, $juris_carga);
$query_bIndices = "SELECT * FROM tyan_indices WHERE $sql";
$bIndices = mysql_query($query_bIndices, $juris_carga) or die(mysql_error());
$row_bIndices = mysql_fetch_assoc($bIndices);
$totalRows_bIndices = mysql_num_rows($bIndices);

mysql_select_db($database_juris_carga, $juris_carga);
$query_bEjemplares = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.id_ejemplar = $id_ejemplar";
$bEjemplares = mysql_query($query_bEjemplares, $juris_carga) or die(mysql_error());
$row_bEjemplares = mysql_fetch_assoc($bEjemplares);
$totalRows_bEjemplares = mysql_num_rows($bEjemplares);
*/
?>
<?php

?> 
