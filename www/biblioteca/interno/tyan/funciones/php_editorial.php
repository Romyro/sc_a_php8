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
		
		if($totalRows_sqlConsultar==0){echo"<br>Editorial Inexistente<br>";}
		if($totalRows_sqlConsultar==1){
			echo"<br><hr><br><p class='titulo'>Modificar</p><br><label class='gris'>Apellido:</label><input name='apellido' type='text' class='texto' value='".$row_sqlConsultar['apellido']."'><br><label class='gris'>Nombre:</label><input name='nombre' type='text' class='texto' value='".$row_sqlConsultar['nombre']."'><br><div align='center'><input name='modificar' type='button' value='Modificar' class='boton' onClick='valGrabEditorial()'></div>";
			
		}		
	}else{echo"<br>Ingresar Nombre y Apellido<br>";}
	if($sqlConsultar){mysql_free_result($sqlConsultar);}
}


?>
<?php
if($_GET[funcion]=="mod"){	
	if($_GET[apellido] && $_GET[nombre]){	
		$apellido = trim(strtoupper($_GET[apellido]));
		$nombre = trim(ucwords($_GET[nombre]));
		//Verificar que no exista el autor
		mysql_select_db($database_juris_carga, $juris_carga);
		$query_sqlConsultar = "SELECT * FROM tyan_autores WHERE tyan_autores.apellido LIKE '".$_GET[apellido]."'  AND tyan_autores.nombre LIKE '".$_GET[nombre]."'";
		$sqlConsultar = mysql_query($query_sqlConsultar, $juris_carga) or die(mysql_error());
		$row_sqlConsultar = mysql_fetch_assoc($sqlConsultar);
		$totalRows_sqlConsultar = mysql_num_rows($sqlConsultar);
			
		if($totalRows_sqlConsultar > 0){echo "<br>ERROR: Editorial existente<br>";}
		if($totalRows_sqlConsultar ==0){		
			$sql = "UPDATE tyan_autores SET apellido = '$apellido', nombre = '$nombre' WHERE id_autor = ".$_GET[id_autor];
			$result= mysql_query($sql, $juris_carga);
			if(!mysql_error()){
				mysql_select_db($database_juris_carga, $juris_carga);
				$query_sqlConsulta = "SELECT * FROM tyan_autores WHERE tyan_autores.id_autor = ".$_GET[id_autor];
				$sqlConsulta = mysql_query($query_sqlConsulta, $juris_carga) or die(mysql_error());
				$row_sqlConsulta = mysql_fetch_assoc($sqlConsulta);
				$totalRows_sqlConsulta = mysql_num_rows($sqlConsulta);				
				echo"<br><p>Exito al Modificar&nbsp;&nbsp;-&nbsp;&nbsp;Editorial:&nbsp;&nbsp;".$row_sqlConsulta['apellido'].", ".$row_sqlConsulta['nombre']."<br>";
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
if($_GET[funcion]=="bEditorial"){
	$id_editorial = $_GET[id_editorial];
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bEditorial = "SELECT * FROM tyan_editoriales WHERE tyan_editoriales.id_editorial = $id_editorial";
	$bEditorial = mysql_query($query_bEditorial, $juris_carga) or die(mysql_error());
	$row_bEditorial = mysql_fetch_assoc($bEditorial);
	$totalRows_bEditorial = mysql_num_rows($bEditorial);
	echo Acentos($row_bEditorial['editorial']);
	mysql_free_result($bEditorial);
}

if($_GET[funcion]=="mEditorial"){
	$id_editorial = trim($_GET[id_editorial]);	
	$editorial = Procesar($_GET[editorial]);	
	$editorial = strtoupper($editorial);
		
	$sql = "UPDATE tyan_editoriales SET editorial = '$editorial'
			WHERE id_editorial = $id_editorial";
	$result = mysql_query($sql, $juris_carga);
	if(!mysql_error()){echo"1@".$editorial;}
	else{echo"0";}	
	
}

if($_GET[funcion]=="borrarEditorial"){
	$id_editorial = $_GET[id_editorial];
	$sql = "DELETE FROM tyan_editoriales WHERE id_editorial = $id_editorial";
	//echo $sql; exit;
	$result = mysql_query($sql, $juris_carga);
	if(!mysql_error()){echo "1";}
	else{echo"ERROR: Registro No Eliminado \n Tabla tyan_editoriales inaccesible\n".mysql_errno().": ".mysql_error();}
}



if($_GET[funcion]=="busEditorial"){
	$editorial = $_GET[editorial];
	$editorial = Procesar($editorial);
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bEditorial = "SELECT * FROM tyan_editoriales WHERE tyan_editoriales.editorial LIKE '".$editorial."%'";
	//echo $query_bEditorial; exit;
	$bEditorial = mysql_query($query_bEditorial, $juris_carga) or die(mysql_error());
	$row_bEditorial = mysql_fetch_assoc($bEditorial);
	$totalRows_bEditorial = mysql_num_rows($bEditorial);
	if($totalRows_bEditorial>0){
		do{
			$id_editorial = $row_bEditorial['id_editorial'];			
			$editorial = strtoupper($row_bEditorial['editorial']);
			$celda1 = '<tr><td width="72%">'.$editorial.'</td>';
			$celda2 = '<td width="28%"><div align="center"><a href="buscar04_resultado.php?editorial='.$editorial.'">Ver</a></div></td></tr>';
			$celda3 = '<tr><td colspan="2"><hr></td></tr>';
			$filas.= $celda1.$celda2.$celda3;			
		}while ($row_bEditorial = mysql_fetch_assoc($bEditorial));
		$inicio = '<table width="100%"  border="0" cellspacing="0" cellpadding="0">';
	 	$fin = '</table><br>';
		$tabla = $inicio.$filas.$fin;
		
	}else{//($totalRows_bEditorial>0)
		$tabla="0";
		
	}//($totalRows_bEditorial>0)
	echo $tabla;
	
	//echo $totalRows_bEditorial; //exit;
	//
	//echo Acentos($row_bEditorial['editorial']);
	//if($totalRows_bEditorial>0){echo $id_editorial;}
	//else{echo "";}
	mysql_free_result($bEditorial);
}
?>


		