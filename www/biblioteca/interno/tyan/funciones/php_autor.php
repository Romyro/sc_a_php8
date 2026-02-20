<?php require_once('../../../../Connections/juris_carga.php'); ?>
<?php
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
function Procesar(&$frase){
  //sacar espacios blancos de inicio y final
  $frase = trim($frase);
  do{
     $frase = eregi_replace("  ", " ", $frase); //sacar posibles espacios blancos demás intermedios
  }while (eregi("  ", $frase));
  return $frase;
}//end function Procesar($frase)
?>
<?php
if($_GET[funcion]=="modificar"){
	//strtoupper($_GET[apellido]).", ".ucwords($_GET[nombre]);
	if($_GET[id_autor]){	
		mysql_select_db($database_juris_carga, $juris_carga);
		$query_sqlConsultar = "SELECT * FROM tyan_autores WHERE tyan_autores.id_autor = $_GET[id_autor]";
		//echo "<br>".$query_sqlConsultar."<br>";		
		
		$sqlConsultar = mysql_query($query_sqlConsultar, $juris_carga) or die(mysql_error());
		$row_sqlConsultar = mysql_fetch_assoc($sqlConsultar);
		$totalRows_sqlConsultar = mysql_num_rows($sqlConsultar);
		//echo"<br>".$totalRows_sqlConsultar."<br>";
		
		if($totalRows_sqlConsultar==0){echo"<br>Autor Inexistente<br>";}
		if($totalRows_sqlConsultar==1){
			echo"<br><hr><br><p class='titulo'>Modificar</p><br><label class='gris'>Apellido:</label><input name='apellido' type='text' class='texto' value='".$row_sqlConsultar['apellido']."'><br><label class='gris'>Nombre:</label><input name='nombre' type='text' class='texto' value='".$row_sqlConsultar['nombre']."'><br><div align='center'><input name='modificar' type='button' value='Modificar' class='boton' onClick='valGrabAutor()'></div>";
			
		}		
	}else{echo"<br>Ingresar Nombre y Apellido<br>";}
}


?>
<?php
if($_GET[funcion]=="mod"){
	//strtoupper($_GET[apellido]).", ".ucwords($_GET[nombre]);
	if($_GET[apellido] && $_GET[nombre]){	
		$apellido = trim(strtoupper($_GET[apellido]));
		$nombre = trim(ucwords($_GET[nombre]));
		//Verificar que no exista el autor
		mysql_select_db($database_juris_carga, $juris_carga);
		$query_sqlConsultar = "SELECT * FROM tyan_autores WHERE tyan_autores.apellido LIKE '".$_GET[apellido]."'  AND tyan_autores.nombre LIKE '".$_GET[nombre]."'";
		//echo "<br>".$query_sqlConsultar."<br>";		
		$sqlConsultar = mysql_query($query_sqlConsultar, $juris_carga) or die(mysql_error());
		$row_sqlConsultar = mysql_fetch_assoc($sqlConsultar);
		$totalRows_sqlConsultar = mysql_num_rows($sqlConsultar);
		//echo"<br>".$totalRows_sqlConsultar."<br>";
		
		if($totalRows_sqlConsultar > 0){echo "<br>ERROR: Autor existente<br>";}
		if($totalRows_sqlConsultar ==0){		
			$sql = "UPDATE tyan_autores SET apellido = '$apellido', nombre = '$nombre' WHERE id_autor = ".$_GET[id_autor];
			//echo $sql; 
			$result= mysql_query($sql, $juris_carga);
			if(!mysql_error()){
				mysql_select_db($database_juris_carga, $juris_carga);
				$query_sqlConsulta = "SELECT * FROM tyan_autores WHERE tyan_autores.id_autor = ".$_GET[id_autor];
				$sqlConsulta = mysql_query($query_sqlConsulta, $juris_carga) or die(mysql_error());
				$row_sqlConsulta = mysql_fetch_assoc($sqlConsulta);
				$totalRows_sqlConsulta = mysql_num_rows($sqlConsulta);				
				echo"<br><p>Exito al Modificar&nbsp;&nbsp;-&nbsp;&nbsp;Autor:&nbsp;&nbsp;".$row_sqlConsulta['apellido'].", ".$row_sqlConsulta['nombre']."<br>";
			}
			else{
				$ver="<br><span id='respuesta' name='respuesta'>ERROR: ".mysql_errno().": ".mysql_error()."</span><br>";
				echo $ver;
			}			
		}		
	}else{echo"<br>Ingresar Nombre y Apellido<br>";}
}
?>
<?php
if($_GET[funcion]=="bAutor"){
	$id_autor = $_GET[id_autor];
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bAutores = "SELECT * FROM tyan_autores WHERE tyan_autores.id_autor = $id_autor";
	$bAutores = mysql_query($query_bAutores, $juris_carga) or die(mysql_error());
	$row_bAutores = mysql_fetch_assoc($bAutores);
	$totalRows_bAutores = mysql_num_rows($bAutores);

/*
mysql_select_db($database_juris_carga, $juris_carga);
$query_autorViejo = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.autor LIKE '%$viejo%'";
$autorViejo = mysql_query($query_autorViejo, $juris_carga) or die(mysql_error());
$row_autorViejo = mysql_fetch_assoc($autorViejo);
$totalRows_autorViejo = mysql_num_rows($autorViejo);
*/
	echo Acentos($row_bAutores['apellido'])."@".Acentos($row_bAutores['nombre']);
	mysql_free_result($bAutores);
}

if($_GET[funcion]=="mAutor"){
	$id_autor = trim($_GET[id_autor]);	
	$apellido = Procesar($_GET[apellido]);	
	$apellido = strtoupper($apellido);
	$nombre = Procesar($_GET[nombre]);
	$nombre = ucwords(strtolower($nombre));
	$h_apellido = $_GET[h_apellido];
	$h_nombre = $_GET[h_nombre];
	
	$sql = "UPDATE tyan_autores SET apellido = '$apellido',
	                              nombre = '$nombre'
			WHERE id_autor = $id_autor";
	$result = mysql_query($sql, $juris_carga);
	if(!mysql_error()){
		//Reemplazar el nombre viejo por el nuevo en todos los ejemplares que aparezca		
		$viejo = $h_apellido.", ".$h_nombre;
		//echo $viejo."<br>";		
		$nuevo = $apellido.", ".$nombre;
		//echo $nuevo."<br>";
		
		mysql_select_db($database_juris_carga, $juris_carga);
		$query_autorViejo = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.autor LIKE '%$viejo%'";
		//echo $query_autorViejo."<br>";
		$autorViejo = mysql_query($query_autorViejo, $juris_carga) or die(mysql_error());
		$row_autorViejo = mysql_fetch_assoc($autorViejo);
		$totalRows_autorViejo = mysql_num_rows($autorViejo);
		//echo $totalRows_autorViejo."<br>";
		
		do{
			$autorAntes = $row_autorViejo['autor'];
			 //echo "antes: ".$autorAntes."\n";
									
			$autorNuevo = str_replace($viejo, $nuevo, $autorAntes); 
			//echo "despues: ".$autorNuevo."\n";			
			
			$reemplazo = "UPDATE tyan_ejemplares SET autor = '$autorNuevo' WHERE autor LIKE '".$autorAntes."'";
			//echo "sql: ".$reemplazo."\n \n";
			
			$resultR = mysql_query($reemplazo, $juris_carga);
			if(!mysql_error()){}
			else{echo"0";}
			
		}while($row_autorViejo = mysql_fetch_assoc($autorViejo));		
				
		echo"1@".$apellido."@".$nombre;
	}
	else{echo"0";}	
	
}

if($_GET[funcion]=="borrarAutor"){
	$id_autor = $_GET[id_autor];
	$sql = "DELETE FROM tyan_autores WHERE id_autor = $id_autor";
	$result = mysql_query($sql, $juris_carga);
	if(!mysql_error()){echo "1";}
	else{echo"ERROR: Registro No Eliminado \n Tabla tyan_autores inaccesible\n".mysql_errno().": ".mysql_error();}
}
?>
<?php
//mysql_free_result($autorViejo);
?>
