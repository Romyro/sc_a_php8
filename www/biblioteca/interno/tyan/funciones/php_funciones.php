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

function sacarAcentos($cadena){
	do{$cadena = eregi_replace("á", "a", $cadena);}while(eregi("á", $cadena));
	do{$cadena = eregi_replace("Á", "A", $cadena);}while(eregi("Á", $cadena));
	do{$cadena = eregi_replace("é", "e", $cadena);}while(eregi("é", $cadena));
	do{$cadena = eregi_replace("É", "E", $cadena);}while(eregi("É", $cadena));
	do{$cadena = eregi_replace("í", "i", $cadena);}while(eregi("í", $cadena));
	do{$cadena = eregi_replace("Í", "I", $cadena);}while(eregi("Í", $cadena));
	do{$cadena = eregi_replace("ó", "o", $cadena);}while(eregi("ó", $cadena));
	do{$cadena = eregi_replace("Ó", "O", $cadena);}while(eregi("Ó", $cadena));
	do{$cadena = eregi_replace("ú", "u", $cadena);}while(eregi("ú", $cadena));
	do{$cadena = eregi_replace("Ú", "U", $cadena);}while(eregi("Ú", $cadena));		
    return $cadena;
}

function normalHtml($cadena){
	$cadena = str_replace('á', '&aacute;', $cadena);
	$cadena = str_replace('é', '&eacute;', $cadena);
	$cadena = str_replace('í', '&iacute;', $cadena);
	$cadena = str_replace('ó', '&oacute;', $cadena);
	$cadena = str_replace('ö', '&ouml;', $cadena);
	$cadena = str_replace('ú', '&uacute;', $cadena);
	$cadena = str_replace('ü', '&uuml;', $cadena);
	$cadena = str_replace('Á', '&Aacute;', $cadena);
	$cadena = str_replace('É', '&Eacute;', $cadena);
	$cadena = str_replace('Í', '&Iacute;', $cadena);
	$cadena = str_replace('Ó', '&Oacute;', $cadena);
	$cadena = str_replace('Ö', '&Ouml;', $cadena);
	$cadena = str_replace('Ú', '&Uacute;', $cadena);
	$cadena = str_replace('Ü', '&Uuml;', $cadena);
	$cadena = str_replace('ñ', '&ntilde;', $cadena);
	$cadena = str_replace('Ñ', '&Ntilde;', $cadena);
	$cadena = str_replace('º', '&deg;', $cadena);
	$cadena = str_replace('°', '&deg;', $cadena);
	return $cadena;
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

function sqlBuscarAutor($identificador, $apellido, $nombre){
	if($identificador!=0){$sql_1 = "tyan_autores.id_autor = ".$identificador;}
	else{$sql_1="";}
	if($apellido!=""){$sql_2 = "tyan_autores.apellido LIKE '%".$apellido."%'";}
	else{$sql_2="tyan_autores.apellido LIKE '%'";}
	if($nombre!=""){$sql_3 = "tyan_autores.nombre LIKE '%".$nombre."%'";}
	else{$sql_3="tyan_autores.nombre LIKE '%'";}
	
	if($sql_1!="" && $sql_2!="" && $sql_3!=""){$sql = $sql_1." AND ".$sql_2." AND ".$sql_3;}
	if($sql_1==""){$sql = $sql_2." AND ".$sql_3;}
	return $sql;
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
?>
<?php
//GENERA Nº INVENTARIO
if($_GET[funcion]=="numInventario"){
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_NumInv = "SELECT MAX(inventario) FROM tyan_unidades";
	$NumInv = mysql_query($query_NumInv, $juris_carga) or die(mysql_error());
	$row_NumInv = mysql_fetch_assoc($NumInv);
	$totalRows_NumInv = mysql_num_rows($NumInv);
	$inventario ="";
	$inventario =$row_NumInv['MAX(inventario)']+1;
	mysql_free_result($NumInv);
	echo $inventario;	
}


//GRABAR AUTOR
if($_GET[funcion]=="grabar"){
	if($_GET[apellido] && $_GET[nombre]){	
		$apellido = strtoupper(sacarAcentos($_GET[apellido]));
		//$apellido = sacarAcentos($apellido);
		$nombre = ucwords(strtolower(sacarAcentos($_GET[nombre])));
		//$nombre = sacarAcentos($nombre);
		//Verificar que no exista el autor
		mysql_select_db($database_juris_carga, $juris_carga);
		$query_sqlConsultar = "SELECT * FROM tyan_autores WHERE tyan_autores.apellido LIKE '".$apellido."'  AND tyan_autores.nombre LIKE '".$nombre."'";		
		$sqlConsultar = mysql_query($query_sqlConsultar, $juris_carga) or die(mysql_error());
		$row_sqlConsultar = mysql_fetch_assoc($sqlConsultar);
		$totalRows_sqlConsultar = mysql_num_rows($sqlConsultar);
		
		if($totalRows_sqlConsultar > 0){echo "<br>ERROR: Autor existente<br>";}
		if($totalRows_sqlConsultar ==0){
			$sqlAutor = "INSERT INTO tyan_autores (apellido, nombre) VALUES ('$apellido', '$nombre')";			
			$result= mysql_query($sqlAutor, $juris_carga);
			if(!mysql_error()){echo"<br><p>Exito al Grabar Autor:&nbsp;&nbsp;<span class='subrayado'>".$apellido.", ".$nombre."</span></p><br>";}
			else{
				$ver="<br><span id='respuesta' name='respuesta'>ERROR: ".mysql_errno().": ".mysql_error()."</span><br>";
				echo $ver;
			}			
		}
	}else{echo"<br>ERROR: Ingresar Nombre y Apellido<br>";}
	mysql_free_result($sqlConsultar);
}


//BUSCAR AUTOR
if($_GET[funcion]==buscarAutor){
	$mensaje = "<br><br>&nbsp;&nbsp;&nbsp;Búsqueda realizada por <br>";
	if($_GET[identificador]!="" || $_GET[apellido] || $_GET[nombre]){
		$valor=0;	
		if($_GET[apellido]){$apellido = Procesar($_GET[apellido]); $valor=1;}
		if($_GET[nombre]){$nombre = Procesar($_GET[nombre]); $valor=1;}
		$identificador = Procesar($_GET[identificador]);
		settype($identificador, "integer");
		if($identificador==0 && $valor==0){echo"<br>&nbsp;&nbsp;&nbsp;ERROR:&nbsp;Identificador debe ser un N&uacute;mero.";}
		else{
			$buscarAutor = sqlBuscarAutor($identificador, $apellido, $nombre);
			mysql_select_db($database_juris_carga, $juris_carga);
			$query_busAutor = "SELECT * FROM tyan_autores WHERE ".$buscarAutor;
			$busAutor = mysql_query($query_busAutor, $juris_carga) or die(mysql_error());
			$row_busAutor = mysql_fetch_assoc($busAutor);
			$totalRows_busAutor = mysql_num_rows($busAutor);			
			echo"<div align='center'><p><table width='80%' border='0' cellspacing='0'><tr align='left'  bgcolor='#FFFCF0'><td width='10%' style='color:#000000'><strong>#</strong></td><td width='10%' style='color:#000000'><strong>Id.</strong></td><td width='40%' style='color:#000000'><strong>Apellido</strong></td><td width='40%' style='color:#000000'><strong>Nombre</strong></td></tr>";
			$i=1;
			do{
			echo"<tr align='center' valign='middle'><td style='font-weight:bold; color:#666666'><div align='left'>".$i."</div></td><td style='font-weight:100'><div align='left'>".$row_busAutor['id_autor']."</div></td><td style='font-weight:100'><div align='left'>".$row_busAutor['apellido']."</div></td><td style='font-weight:100'><div align='left'>".$row_busAutor['nombre']."</div></td></tr>";
			$i++;
			} while($row_busAutor = mysql_fetch_assoc($busAutor));			
			echo"</p></div>";		
		}//end else if($identificador==0 && $valor==0)		
		//$buscarAutor = sqlBuscarAutor($identificador, $apellido, $nombre);	
	}else{echo"<br><br>&nbsp;&nbsp;&nbsp;ERROR: Ingresar Alg&uacute;n Dato.<br>";
	}//end if else ($_GET[identificador] || $_GET[apellido] || $_GET[nombre])	
}//end if($_GET[funcion]==buscarAutor)

?>
<?php
//GRABAR EDITORIAL
if($_GET[funcion]==editorialGrabar){
	if($_GET[editorial]){
		$editorial = $_GET[editorial];
		$editorial = Procesar($editorial);
		$editorial = strtoupper($editorial);
		$editorial = sacarAcentos($editorial);
		mysql_select_db($database_juris_carga, $juris_carga);
		$query_sqlEditorial = "SELECT * FROM tyan_editoriales WHERE tyan_editoriales.editorial = '".$editorial."'";
		$sqlEditorial = mysql_query($query_sqlEditorial, $juris_carga) or die(mysql_error());		
		$row_sqlEditorial = mysql_fetch_assoc($sqlEditorial);
		$totalRows_sqlEditorial = mysql_num_rows($sqlEditorial);
		
		if($totalRows_sqlEditorial > 0){echo"<br>ERROR: Editorial Existente<br>";}
		if($totalRows_sqlEditorial == 0){
			$sql = "INSERT INTO tyan_editoriales (editorial) VALUES ('$editorial')";			
			$result= mysql_query($sql, $juris_carga);
			if(!mysql_error()){echo"<br><span class='azul'>Exito al Grabar Editorial:&nbsp;&nbsp;".$editorial."</span><br>";}
			else{
				$ver="<br><span id='respuesta' name='respuesta'>ERROR: ".mysql_errno().": ".mysql_error()."</span><br>";
				echo $ver;
			}								
		}
	}else{echo"<br>Ingresar Editorial.<br>";}
	mysql_free_result($sqlEditorial);
}

  
if($_GET[funcion]=="buscar_Autor"){
	$apellido = $_GET[apellido];
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_buscarAutor = "SELECT * FROM tyan_autores WHERE tyan_autores.apellido LIKE '".$apellido."%' ORDER BY apellido, nombre";
	$buscarAutor = mysql_query($query_buscarAutor, $juris_carga) or die(mysql_error());
	$row_buscarAutor = mysql_fetch_assoc($buscarAutor);
	$totalRows_buscarAutor = mysql_num_rows($buscarAutor);
	$resultado1 = "<select name='busquedaA' size='10' onDblClick='armarSeleccionados()'>";
	do{
		$resultado.= "<option value='".$row_buscarAutor['apellido']."' onClick='form.selecionados.value = form.selecionados.value + form.busquedaA.options[form.busquedaA.selectedIndex].value;'>".$row_buscarAutor['apellido'].", ".$row_buscarAutor['nombre']."</option>";		
	} while($row_buscarAutor = mysql_fetch_assoc($buscarAutor));
	$resultado2="</select>";
	$resultado = Acentos($resultado);
	$resultado=$resultado1.$resultado.$resultado2;
	echo $resultado;
	mysql_free_result($buscarAutor);	
}


if($_GET[funcion]=="buscar_Editorial"){
	$editorial= $_GET[editoriales];
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_buscarEditorial = "SELECT * FROM tyan_editoriales WHERE tyan_editoriales.editorial LIKE '".$editorial."%' ORDER BY editorial";
	$buscarEditorial = mysql_query($query_buscarEditorial, $juris_carga) or die(mysql_error());
	$row_buscarEditorial = mysql_fetch_assoc($buscarEditorial);
	$totalRows_buscarEditorial = mysql_num_rows($buscarEditorial);
	$resultado1 = "<select name='busquedaE' size='10' onDblClick='armarSeleccionadas()'>";
	do{
		$resultado.= "<option value='".$row_buscareditorial['editorial']."' onClick='form.selecionada.value = form.selecionada.value + form.busquedaE.options[form.busquedaE.selectedIndex].value;'>".$row_buscarEditorial['editorial']."</option>";
	} while($row_buscarEditorial = mysql_fetch_assoc($buscarEditorial));
	$resultado2="</select>";
	$resultado = Acentos($resultado);
	$resultado=$resultado1.$resultado.$resultado2;
	echo $resultado;	
	mysql_free_result($buscarEditorial);
}

//BUSCAR EJEMPLAR
if($_GET[funcion]=="buscarEjemplar"){
	$inventario = $_GET[inventario];
	$id_ejemplar = $_GET[id_ejemplar];
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_sqlEjemplar = "SELECT * FROM tyan_ejemplares, tyan_unidades WHERE tyan_ejemplares.id_ejemplar = tyan_unidades.id_ejemplar  AND tyan_ejemplares.id_ejemplar = $id_ejemplar AND tyan_unidades.estado NOT LIKE 'de baja'";
	//echo $query_sqlEjemplar; exit;
	$sqlEjemplar = mysql_query($query_sqlEjemplar, $juris_carga) or die(mysql_error());
	$row_sqlEjemplar = mysql_fetch_assoc($sqlEjemplar);
	$totalRows_sqlEjemplar = mysql_num_rows($sqlEjemplar); 
	
	if($totalRows_sqlEjemplar<1){echo"<br>No existen coincidencias. Ingrese otro número.<br>";}
	else{
		echo"<div class='cabezat2'><strong><span class='azul'>".ucwords($row_sqlEjemplar['tipo']).":&nbsp;&nbsp;".Acentos(strtoupper($row_sqlEjemplar['titulo']))."</span></strong></div>";
		if($row_sqlEjemplar['tomo']!=0 AND $row_sqlEjemplar['tomo']!=""){echo"<div class='c1t2'><span class='gris'>Tomo:</span></div><div class='c2t2'><span class='azul'>".$row_sqlEjemplar['tomo']."</span></div>";}
		echo"<div class='c1t2'><span class='gris'>Autor/es:</span></div><div class='c2t2'><span class='azul'>".Acentos($row_sqlEjemplar['autor'])."</span></div>";
		echo"<div class='c1t2'><span class='gris'>Editorial:</span></div><div class='c2t2'><span class='azul'>".Acentos($row_sqlEjemplar['editorial'])."</span></div>";
		echo"<div class='c1t2'><span class='gris'>Cant. Unidades:</span></div><div class='c2t2'><span class='azul'>".$totalRows_sqlEjemplar."</span></div>";		
		echo"<div class='c1t2'><span class='gris'>Inventario/s:</span></div><div class='c2t2'><span class='azul'>";
		do{
			echo $row_sqlEjemplar['inventario']."&nbsp;&nbsp;&nbsp;";
		}while($row_sqlEjemplar = mysql_fetch_assoc($sqlEjemplar));
		
		echo"</span></div>";		
	}
	mysql_free_result($sqlEjemplar);
}

//Grabar indice
if($_GET[funcion]=="grabarIndice"){
	$id_ejemplar=$_GET[id_ejemplar];
	$pagina=trim($_GET[pagina]);
	$in_titulo=strtoupper(Procesar($_GET[in_titulo]));
	$tema=strtoupper(Procesar($_GET[tema]));
	$in_fealta=date("YmdHis");
	//Armar Insert
	$gIndice="INSERT INTO tyan_indices(id_ejemplar, pagina, in_titulo, tema, in_fealta)
	                      VALUES('$id_ejemplar', '$pagina', '$in_titulo', '$tema', '$in_fealta')";
	//echo $gIndice; exit;
	$result=mysql_query($gIndice, $juris_carga);
	if(!mysql_error()){
		//HACER CONSULTA DEL INDICE
		mysql_select_db($database_juris_carga, $juris_carga);
		$query_bIndice = "SELECT * FROM tyan_indices WHERE tyan_indices.id_ejemplar=$id_ejemplar AND tyan_indices.pagina NOT LIKE '0' ORDER BY pagina";
		//echo $query_bIndice; exit;
		$bIndice = mysql_query($query_bIndice, $juris_carga) or die(mysql_error());
		$row_bIndice = mysql_fetch_assoc($bIndice);
		$totalRows_bIndice = mysql_num_rows($bIndice);
		
		echo"<div class='cabeza1t3'>P&aacute;g.</div><div class='cabeza2t3'>T&iacute;tulo</div>";
		
		do{
			echo"<div class='c1t3'>".$row_bIndice['pagina']."</div><div class='c2t3'>".Acentos($row_bIndice['in_titulo'])."<br></div><div class='c3t3'>Tema:&nbsp;&nbsp;&nbsp;".Acentos($row_bIndice['tema'])."</div><br>";
		}while($row_bIndice = mysql_fetch_assoc($bIndice));		
	}
	else{echo"<br>ERROR al grabar &Iacute;ndice - ".mysql_errno().": ".mysql_error()."<br>";}mysql_free_result($bIndice);
}


//BUSCAR INDICE
if($_GET[funcion]=="buscarIndice"){
	$id_ejemplar=$_GET[id_ejemplar];
	//HACER CONSULTA DEL INDICE
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bIndice = "SELECT * FROM tyan_indices WHERE tyan_indices.id_ejemplar=$id_ejemplar AND tyan_indices.pagina NOT LIKE '0' ORDER BY pagina";
	$bIndice = mysql_query($query_bIndice, $juris_carga) or die(mysql_error());
	$row_bIndice = mysql_fetch_assoc($bIndice);
	$totalRows_bIndice = mysql_num_rows($bIndice);	
	
	if($totalRows_bIndice>0){		
		echo"<div class='cabeza1t3'>P&aacute;g.</div><div class='cabeza2t3'>T&iacute;tulo</div>";		
		do{
			echo"<div class='c1t3'>".$row_bIndice['pagina']."</div><div class='c2t3'>".Acentos($row_bIndice['in_titulo'])."<br></div><div class='c3t3'>Tema:&nbsp;&nbsp;&nbsp;".Acentos($row_bIndice['tema'])."</div><br>";			
		}while($row_bIndice = mysql_fetch_assoc($bIndice));		
	}	
	else{echo"";}
	mysql_free_result($bIndice);
}


//AGREGAR UNIDAD
if($_GET[funcion]=="agregarUnidad"){	
	$id_ejemplar=$_GET[id_ejemplar];
	$ubicacion=$_GET[ubicacion];
	$un_fealta=date("YmdHis");
	//CONSULTAR NUMERO DE INVENTARIO
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_NumInv = "SELECT MAX(inventario) FROM tyan_unidades";
	//echo $query_NumInv; exit;
	$NumInv = mysql_query($query_NumInv, $juris_carga) or die(mysql_error());
	$row_NumInv = mysql_fetch_assoc($NumInv);
	$totalRows_NumInv = mysql_num_rows($NumInv);
	mysql_free_result($NumInv);
	
	mysql_select_db($database_juris_carga, $juris_carga);
	$q_bObras = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.id_ejemplar = $id_ejemplar";
	//echo $q_bObras; exit;
	
	$bObras = mysql_query($q_bObras, $juris_carga) or die(mysql_error());
	$row_bObras = mysql_fetch_assoc($bObras);
	$totalRows_bObras = mysql_num_rows($bObras);
	
	$unidades = $row_bObras['unidades'] + 1;

	$inventario ="";
	$inventario =$row_NumInv['MAX(inventario)']+1;
	
	mysql_free_result($bObras);
	//ARMAR INSERT
	$unInsert = "INSERT INTO tyan_unidades (inventario, id_ejemplar, ubicacion, estado, un_fealta) VALUES ('$inventario', '$id_ejemplar', '$ubicacion', 'disponible', '$un_fealta')";
	//echo $unInsert;
	$ReunInsert = mysql_query($unInsert, $juris_carga);
	if(!mysql_error()){
		echo"1";
		//Modificar tabla tyan_ejemplares
		$ejUpdate = "UPDATE tyan_ejemplares SET unidades = '$unidades'
		            WHERE id_ejemplar = '$id_ejemplar'";
		
		$ReejUpdate = mysql_query($ejUpdate, $juris_carga);
	}else{echo"0";}
}

//BAJA UNIDAD

if($_GET[funcion]=="bajaUnidad"){	
	$id_unidad=$_GET[id_unidad];
	$motivo = ucwords(strtolower(sacarAcentos($_GET[motivo])));
	$un_febaja=date("YmdHis");
		
	//ARMAR UPDATE
	$unUpdate = "UPDATE tyan_unidades set estado = 'de baja',
	                                    un_febaja = '$un_febaja',
										motivo = '$motivo'
				 WHERE id_unidad = $id_unidad";	
	$ReunUpdate = mysql_query($unUpdate, $juris_carga);
	if(!mysql_error()){echo"1";}
	else{echo"0";}	
	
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
  $fe = $dd.$mm.$aa;
  //echo $fe;
  return $fe;
}//end function
?>
<?php

//BUSCAR INDICE PARA MODIFICAR
if($_GET[funcion]=="inBusIndice"){
	$id_ejemplar=$_GET[id_ejemplar];
	//HACER CONSULTA DEL INDICE
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bIndice = "SELECT * FROM tyan_indices WHERE tyan_indices.id_ejemplar=$id_ejemplar AND tyan_indices.pagina NOT LIKE '0' ORDER BY pagina";
	$bIndice = mysql_query($query_bIndice, $juris_carga) or die(mysql_error());
	$row_bIndice = mysql_fetch_assoc($bIndice);
	$totalRows_bIndice = mysql_num_rows($bIndice);	
	if($totalRows_bIndice>0){				
		echo"<div class='cabeza1t3'>P&aacute;g.</div><div class='cabeza2t3'>T&iacute;tulo</div><div class='cabeza3t3'></div>";		
		do{
			$id=$row_bIndice['id_indice'];
			$pag=$row_bIndice['pagina'];
			$tit=Acentos($row_bIndice['in_titulo']);
			$tem=Acentos($row_bIndice['tema']);
			$resultado=$id."@".$pag."@".$tit."@".$tem;
			
			echo"<div class='c1t3'>".$row_bIndice['pagina']."</div><div class='c2t3'><span class='azul'><strong>T&iacute;tulo:&nbsp;&nbsp;</strong></span>".Acentos($row_bIndice['in_titulo'])."<br><span class='azul'><strong>Tema:&nbsp;&nbsp;</strong></span>".Acentos($row_bIndice['tema'])."</div><div class='c3t3' id='capa1'><a href='#' onclick='mostrar();form.pag.value=".$pag.";form.id_i.value=".$id."; datos();'>Modificar</a>&nbsp;&nbsp;&nbsp;&nbsp;</div><br>";		
		}while($row_bIndice = mysql_fetch_assoc($bIndice));		
	}
	else{echo"";}
	if($bIndice){mysql_free_result($bIndice);}
}

if($_GET[funcion]=="busIndice"){
	$id_indice = $_GET[id_indice];
	$pagina =$_GET[pagina];
	
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bI = "SELECT * FROM tyan_indices WHERE tyan_indices.id_indice LIKE '$id_indice' AND tyan_indices.pagina LIKE '$pagina'";
	$bI = mysql_query($query_bI, $juris_carga) or die(mysql_error());
	$row_bI = mysql_fetch_assoc($bI);
	$totalRows_bI = mysql_num_rows($bI);
	$in_titulo = $row_bI['in_titulo'];
	$tema= $row_bI['tema'];
	echo Acentos($in_titulo)."@".Acentos($tema);
	if($bI){mysql_free_result($bI);}
}




//BUSCAR OBRA
if($_GET[funcion]=="buscarObra"){
	$obra=Procesar($_GET[obra]);	
	$tema=Procesar($_GET[tema]);
	$autor=Procesar($_GET[autor]);
	$inventario=Procesar($_GET[inventario]);
	//ARMAR SQL
	if($obra==""){$sqlObra="tyan_ejemplares.titulo LIKE '%'";}
	else{
		$vecObra=armarVector($obra);
		$eleObra = count($vecObra);
		//echo $elementos;
		if($eleObra > 1){
			$i=0;
			while($i<$eleObra -1){
				$sqlObra.= "tyan_ejemplares.titulo LIKE '%".$vecObra[$i]."%' AND ";
				$i++;
			}//end while
			$sqlObra.= "tyan_ejemplares.titulo LIKE '%".$vecObra[$i]."%'";
			//echo $sqlObra;
		}
		if($eleObra==1){$sqlObra.= "tyan_ejemplares.titulo LIKE '%".$vecObra[0]."%'";}
	}
	if($tema==""){$sqlTema="tyan_indices.tema LIKE '%'";}
	else{
		$vecTema=armarVector($tema);
		$eleTema=count($vecTema);
		if($eleTema > 1){
			$i=0;
			while($i<$eleTema-1){
				$sqlTema_1.= "tyan_indices.in_titulo LIKE '%".$vecTema[$i]."%' AND ";
				$sqlTema_2.= "tyan_indices.tema LIKE '%".$vecTema[$i]."%' AND ";
				$i++;
			}//end while
			$sqlTema_1.= "tyan_indices.in_titulo LIKE '%".$vecTema[$i]."%'";
			$sqlTema_2.= "tyan_indices.tema LIKE '%".$vecTema[$i]."%'";
		}
		if($eleTema==1){
			$sqlTema_1.= "tyan_indices.in_titulo LIKE '%".$vecTema[0]."%'";
			$sqlTema_2.= "tyan_indices.tema LIKE '%".$vecTema[0]."%'";
		}	
		$sqlTema= "((".$sqlTema_1.") OR (".$sqlTema_2."))";
		//echo $sqlTema;				
	}
	if($autor==""){$sqlAutor="tyan_ejemplares.autor LIKE '%'";}
	else{
		$vecAutor=armarVector($autor);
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
		//echo $sqlAutor;
	}
	if($inventario==""){$sqlInventario="tyan_unidades.inventario LIKE'%'";}
	else{$sqlInventario="tyan_unidades.inventario = $inventario";}
	
	$sql = $sqlObra." AND ".$sqlTema." AND ".$sqlAutor." AND ".$sqlInventario;
	//echo $sql;
	//buscar($sql);
	
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bObra = "SELECT * FROM tyan_ejemplares, tyan_unidades, tyan_indices  WHERE tyan_ejemplares.id_ejemplar = tyan_indices.id_ejemplar  AND tyan_unidades.id_ejemplar = tyan_indices.id_ejemplar AND tyan_indices.pagina NOT LIKE '0' AND ".$sql." ORDER BY tyan_ejemplares.id_ejemplar";
	$bObra = mysql_query($query_bObra, $juris_carga) or die(mysql_error());
	$row_bObra = mysql_fetch_assoc($bObra);
	$totalRows_bObra = mysql_num_rows($bObra);
	//echo"<br>".$query_bObra."<br>";
	echo $totalRows_bObra."@".$sqlObra."@".$sqlTema."@".$sqlAutor."@".$sqlInventario;
	mysql_free_result($bObra);

}

if($_GET[funcion]=="insertPrestamos"){
	$id_ejemplar = $_GET[id_ejemplar];
	$inventario = $_GET[inventario];
	$apellido = strtoupper(sacarAcentos($_GET[apellido]));	
	$nombre = ucwords(strtolower(sacarAcentos($_GET[nombre])));
	$cargo = ucwords(strtolower(sacarAcentos($_GET[cargo])));
	$telefono = $_GET[telefono];
	$domicilio = ucwords(strtolower(sacarAcentos($_GET[domicilio])));	
	$f_prestamo = fechaLinux($_GET[fecha]);
	$nombre = $apellido.", ".$nombre;
	//Armar Insert para PRESTAMOS
	$sql = "INSERT INTO tyan_prestamos (id_ejemplar, inventario, nombre, cargo, telefono, domicilio, f_prestamo)
	        VALUES('$id_ejemplar', '$inventario', '$nombre', '$cargo', '$telefono', '$domicilio', '$f_prestamo')";	
	//echo $sql;					
	$result = mysql_query($sql, $juris_carga);
	if(!mysql_error()){
		//Armar Update para UNIDADES
		$sqlUnidades = "UPDATE tyan_unidades SET estado = 'prestado' WHERE id_ejemplar = $id_ejemplar AND inventario = $inventario";
		//echo $sqlUnidades;		
		$resultUnidades = mysql_query($sqlUnidades, $juris_carga);
		if(!mysql_error()){echo"1";}
		else{echo"ERROR: Se grabó Prestamos. NO se grabó Unidades - ".mysql_errno().": ".mysql_error();}
	}else{echo"ERROR al grabar en Prestamos - ".mysql_errno().": ".mysql_error();}
}

//BUSCAR EN UNIDADES POR INVENTARIO
if($_GET[funcion]=="buscarInventario"){
	$inventario = $_GET[inventario];	
	
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bInventario = "SELECT * FROM tyan_unidades WHERE tyan_unidades.inventario LIKE '$inventario'";	
	$bInventario = mysql_query($query_bInventario, $juris_carga) or die(mysql_error());
	$row_bInventario = mysql_fetch_assoc($bInventario);
	$totalRows_bInventario = mysql_num_rows($bInventario);
	//echo $inventario;
	
	if($totalRows_bInventario > 0){
		$estado = $row_bInventario['estado'];
		if($estado=="disponible"){$resp = '1@';}
		if($estado=="prestado"){$resp = '2@';}
		if($estado=="de baja"){$resp ='3@';}
	}
	if($totalRows_bInventario==0){echo"0@";}
	echo $resp.$inventario;	
	mysql_free_result($bInventario);
}

//BUSCAR POR INVENTARIO EN EJEMPLARES Y UNIDADES
if($_GET[funcion]=="buscarDisponible"){
	$inventario=$_GET[inventario];
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bEjeUni = "SELECT * FROM tyan_ejemplares, tyan_unidades WHERE tyan_ejemplares.id_ejemplar = tyan_unidades.id_ejemplar  AND tyan_unidades.inventario LIKE '$inventario'";
	$bEjeUni = mysql_query($query_bEjeUni, $juris_carga) or die(mysql_error());
	$row_bEjeUni = mysql_fetch_assoc($bEjeUni);
	$totalRows_bEjeUni = mysql_num_rows($bEjeUni);
	$id_ejemplar=$row_bEjeUni['id_ejemplar'];
	
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bIndices = "SELECT * FROM tyan_indices WHERE tyan_indices.id_ejemplar LIKE '$id_ejemplar' AND tyan_indices.pagina NOT LIKE '0'";
	$bIndices = mysql_query($query_bIndices, $juris_carga) or die(mysql_error());
	$row_bIndices = mysql_fetch_assoc($bIndices);
	$totalRows_bIndices = mysql_num_rows($bIndices);
	
	$tomo = $row_bEjeUni['tomo'];
	if($tomo!="" AND $tomo!='0'){
		$tomo ="<tr><td><span class='gris'>Tomo: </span></td><td colspan='2'>".Acentos($row_bEjeUni['tomo'])."</td></tr>";
	}else{$tomo="";}
	
echo"
<table width='100%' border='0' cellspacing='0' cellpadding='0'>
  <tr>
    <td width='18%'>&nbsp;</td>
    <td colspan='2'>&nbsp;</td>
  </tr>
  <tr>
  	<td colspan='3'><hr></td>
  </tr>
  <tr>
    <td colspan='3'><span class='azul'><strong>".ucwords($row_bEjeUni['tipo']).":&nbsp;&nbsp;".Acentos($row_bEjeUni['titulo'])."</strong></span></td>
  </tr>
  <tr>
  	<td colspan='3'>&nbsp;</td>
  </tr>";
  echo $tomo;
  //echo "<tr><td><span class='gris'>Tomo: </span></td><td colspan='2'>";echo Acentos($row_bEjeUni['tomo']);echo"</td></tr>";
  echo "<tr>
    <td><span class='gris'>Autor/es:</span></td>
    <td colspan='2'>";echo Acentos($row_bEjeUni['autor']); echo"</td>
  </tr>
  <tr>
    <td><span class='gris'>Editorial:</span></td>
    <td colspan='2'>".Acentos($row_bEjeUni['editorial'])."</td>
  </tr>
  <tr>
    <td><span class='gris'>A&ntilde;o:</span></td>
    <td colspan='2'>".$row_bEjeUni['ano']."</td>
  </tr>
  <tr>
    <td><span class='gris'>P&aacute;ginas:</span></td>
    <td colspan='2'>".$row_bEjeUni['paginas']."</td>
  </tr>
  <tr>
    <td><span class='gris'>Ubicaci&oacute;n</span></td>
    <td colspan='2'>".$row_bEjeUni['ubicacion']."</td>
  </tr>";
  if($row_bEjeUni['isbn']!=''){echo"<tr><td><span class='gris'>Isbn:</span></td><td colspan='2'>".$row_bEjeUni['isbn']."</td></tr>";}
  if($row_bEjeUni['direccion']!=''){echo"<tr><td><span class='gris'>Direcci&oacute;n:</span></td><td colspan='2'>".Acentos($row_bEjeUni['direccion'])."</td></tr>";}
  if($row_bEjeUni['coordinacion']!=''){echo"<tr><td><span class='gris'>Coordinaci&oacute;n</span></td>
    <td colspan='2'>".Acentos($row_bEjeUni['coordinacion'])."</td></tr>";} 
  if($row_bEjeUni['ej_observaciones']!=''){echo"<tr><td><span class='gris'>Observaciones</span></td>
    <td colspan='2'>".Acentos($row_bEjeUni['ej_observaciones'])."</td></tr>";}
  echo"
  <tr>    
    <td colspan='3'><hr></td>
  </tr>
  <tr>
    <td><span class='gris'>Inventario:</span></td>
    <td width='44%'>".$row_bEjeUni['inventario']."</td>
    <td width='38%'>";
	if($row_bEjeUni['estado']=="disponible"){echo"
		<a href='prestar_datos.php?inventario=".$row_bEjeUni['inventario']."'>Prestar</a>";
	}
	
	echo"</td>
  </tr>
  <tr>    
    <td colspan='3'><hr></td>
  </tr>  
</table>";

echo"
<table width='100%' border='0' cellspacing='0' cellpadding='0'>
   <tr><td bgcolor='#ECE9D8'><div align='center' class='gris'>&Iacute;ndice</div></td></tr>";
  do { 
  echo"
  <tr>
    <td>";
	    if($row_bIndices['pagina']!=""){echo"
	    <span class='gris'>P&aacute;g:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>".$row_bIndices['pagina']."<br>";
		}
		if($row_bIndices['in_titulo']!=""){echo"
	    <span class='gris'>T&iacute;tulo:&nbsp;&nbsp;</span>".Acentos($row_bIndices['in_titulo'])."<br>";
		}
		if($row_bIndices['tema']!=""){echo"
	    <span class='gris'>Tema:&nbsp;&nbsp;</span>".Acentos($row_bIndices['tema'])."</td>";
		}
  echo"		
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>";
  } while ($row_bIndices = mysql_fetch_assoc($bIndices));
  echo"
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>";	
	mysql_free_result($bIndices);
	mysql_free_result($bEjeUni);
}

//BUSCAR DADOS DE BAJA
if($_GET[funcion]=="buscarBaja"){
	$inventario = $_GET[inventario];
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bEjeBaj = "SELECT * FROM tyan_ejemplares, tyan_unidades WHERE tyan_ejemplares.id_ejemplar = tyan_unidades.id_ejemplar AND tyan_unidades.inventario = $inventario";
	$bEjeBaj = mysql_query($query_bEjeBaj, $juris_carga) or die(mysql_error());
	$row_bEjeBaj = mysql_fetch_assoc($bEjeBaj);
	$totalRows_bEjeBaj = mysql_num_rows($bEjeBaj);
	echo"<br>
<div id='caja'>	
<table width='100%' border='0' cellspacing='0' cellpadding='0'>
  <tr>
    <td width='20%'>&nbsp;</td>
    <td width='80%' class='mensaje'><div align='right'>UNIDAD DADA DE BAJA </div></td>
  </tr>
  <tr>
    <td colspan='2'><hr></td>    
  </tr>
  <tr>
    <td colspan='2' class='azul'><strong>".ucwords($row_bEjeBaj['tipo']).":&nbsp;&nbsp;".strtoupper($row_bEjeBaj['titulo'])."</strong></td>
  </tr>
  <tr><td colspan='2'>&nbsp;</td></tr>";
 
  if($row_bEjeBaj['tomo']!="" AND $row_bEjeBaj['tomo']!=0){echo"  
  <tr>
    <td><span class='gris'>Tomo:</span></td>
    <td>".$row_bEjeBaj['tomo']."</td>
  </tr>";
  }
  if($row_bEjeBaj['autor']!=""){echo"
  <tr>
    <td><span class='gris'>Autor/es:</span></td>
    <td>".$row_bEjeBaj['autor']."</td>
  </tr>";
  }
  if($row_bEjeBaj['editorial']!=""){echo"
  <tr>
    <td><span class='gris'>Editorial:</span></td>
    <td>".$row_bEjeBaj['editorial']."</td>
  </tr>";
  }echo"
  <tr>
    <td><span class='gris'>A&ntilde;o:</span></td>
    <td>".$row_bEjeBaj['ano']."</td>
  </tr>
  <tr>
    <td><span class='gris'>P&aacute;ginas</span></td>
    <td>".$row_bEjeBaj['paginas']."</td>
  </tr>
  <tr>
    <td><span class='gris'>Ubicaci&oacute;n</span></td>
    <td>".$row_bEjeBaj['ubicacion']."</td>
  </tr>";
  if($row_bEjeBaj['isbn']!=""){echo" 
  <tr>
    <td><span class='gris'>Isbn:</span></td>
    <td>".$row_bEjeBaj['isbn']."</td>
  </tr>";
  }
  if($row_bEjeBaj['direccion']!=""){echo"
  <tr>
    <td><span class='gris'>Direcci&oacute;n:</span></td>
    <td>".$row_bEjeBaj['direccion']."</td>
  </tr>";
  }
  if($row_bEjeBaj['coordinacion']!=""){echo"
  <tr>
    <td><span class='gris'>Coordinaci&oacute;n:</span></td>
    <td>".$row_bEjeBaj['coordinacion']."</td>
  </tr>";
  }
  if($row_bEjeBaj['ej_observaciones']!=""){echo"
  <tr>
    <td><span class='gris'>Observaciones:</span></td>
    <td>".$row_bEjeBaj['ej_observaciones']."</td>
  </tr>";
  }echo"
  <tr>
    <td><span class='gris'>Inventario:</span></td>
    <td>".$row_bEjeBaj['inventario']."</td>
  </tr>
  <tr>
    <td><span class='gris'>Fecha de Baja: </span></td>
    <td>".strftime("%d/%m/%Y",strtotime($row_bEjeBaj['un_febaja']))."</td>	
  </tr>
  <tr>
  	<td><span class='gris'>Motivo:</span></td>
	<td>".ucwords($row_bEjeBaj['motivo'])."</td>
  </tr>
  <tr>
    <td colspan='2'>&nbsp;</td>
  </tr>
</table></div>";
mysql_free_result($bEjeBaj);

}

//BUSCAR POR INVENTARIO EN PRESTADOS Y EJEMPLARES

if($_GET[funcion]=="buscarPrestado"){
	$inventario = $_GET[inventario];
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bEjePre = "SELECT * FROM tyan_ejemplares, tyan_prestamos WHERE tyan_ejemplares.id_ejemplar = tyan_prestamos.id_ejemplar AND tyan_prestamos.inventario LIKE '$inventario'";
	$bEjePre = mysql_query($query_bEjePre, $juris_carga) or die(mysql_error());
	$row_bEjePre = mysql_fetch_assoc($bEjePre);
	$totalRows_bEjePre = mysql_num_rows($bEjePre);
	echo"<br><br>
	
	
<table width='100%'  border='0' cellspacing='0' cellpadding='0' bgcolor='#EAF3FF'>
  <tr bgcolor='#ACC7EB'>
    <td width='12%'><div align='center'><span style='font-weight: bold'>Inv.</span></div></td>
    <td width='78%'><span style='font-weight: bold'>Obra</span></td>
  </tr>
  <tr>
    <td><div align='center'>".$row_bEjePre['inventario']."</div></td>
    <td><span style='font-weight: bold'>".Acentos($row_bEjePre['titulo'])."</span></td>
  </tr>
  <tr>
    <td><div align='center'></div></td>
    <td><span class='gris' style='font-style: italic'>Autor:&nbsp;&nbsp;</span>".Acentos($row_bEjePre['autor'])."</td>
  </tr>
  <tr>
    <td><div align='center'></div></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><div align='center'></div></td>
    <td>Prestado el:&nbsp;&nbsp;".fechaOrdenada($row_bEjePre['f_prestamo'])."</td>
  </tr>
  <tr>
    <td><div align='center'></div></td>
    <td>A:&nbsp;&nbsp;".Acentos($row_bEjePre['nombre'])."&nbsp;&nbsp;-&nbsp;&nbsp;".Acentos($row_bEjePre['cargo'])."</td>
  </tr>
  <tr>
    <td><div align='center'></div></td>
    <td>".Acentos($row_bEjePre['domicilio'])."&nbsp;&nbsp;-&nbsp;&nbsp;T&eacute;l.:&nbsp;&nbsp;".$row_bEjePre['telefono']."</td>
  </tr>
  <tr>
    <td><div align='center'></div></td>
    <td>&nbsp;</td>
  </tr>
</table>";
	
	mysql_free_result($bEjePre);
}


if($_GET[funcion]=="modificarIndice"){
	$id_indice = $_GET[id_indice];
	$in_titulo = strtoupper($_GET[in_titulo]);
	$pagina = $_GET[pagina];
	$tema = strtoupper($_GET[tema]);
	
	$sql = "UPDATE tyan_indices SET in_titulo = '$in_titulo',
	                              tema = '$tema',
								  pagina = '$pagina'
			WHERE id_indice = $id_indice";
	//echo $sql; exit;
	$result = mysql_query($sql, $juris_carga);
	if(!mysql_error()){	
		//Hacer consulta en tyan_indices para ver moficación
		mysql_select_db($database_juris_carga, $juris_carga);
		$query_bmIndice = "SELECT * FROM tyan_indices WHERE tyan_indices.id_ejemplar = (SELECT tyan_indices.id_ejemplar FROM tyan_indices WHERE tyan_indices.id_indice = $id_indice) AND tyan_indices.pagina NOT LIKE '0' ORDER BY tyan_indices.pagina";
		$bmIndice = mysql_query($query_bmIndice, $juris_carga) or die(mysql_error());
		$row_bmIndice = mysql_fetch_assoc($bmIndice);
		$totalRows_bmIndice = mysql_num_rows($bmIndice);
	
		echo"<div class='cabeza1t3'>P&aacute;g.</div><div class='cabeza2t3'>T&iacute;tulo</div><div class='cabeza3t3'></div>";		
		do{
			/*$id=$row_bmIndice['id_indice'];
			$pag=$row_bmIndice['pagina'];
			$tit=Acentos($row_bmIndice['in_titulo']);
			$tem=Acentos($row_bmIndice['tema']);
			$resultado=$id."@".$pag."@".$tit."@".$tem;*/
			
			echo"<div class='c1t3'>".$row_bmIndice['pagina']."</div><div class='c2t3'><span class='azul'><strong>T&iacute;tulo:&nbsp;&nbsp;</strong></span>".Acentos($row_bmIndice['in_titulo'])."<br><span class='azul'><strong>Tema:&nbsp;&nbsp;</strong></span>".Acentos($row_bmIndice['tema'])."</div><div class='c3t3' id='capa1'><a href='#' onclick='mostrar();form.pag.value=".$pag.";form.id_i.value=".$id."; datos();'>Modificar</a>&nbsp;&nbsp;&nbsp;&nbsp;</div><br>";		
		}while($row_bmIndice = mysql_fetch_assoc($bmIndice));		
	}
	else{echo"ERROR al Modificar el Indice - ".mysql_errno().": ".mysql_error();}
	//if($result){mysql_free_result($result);}
	if($bmIndice){mysql_free_result($bmIndice);}
}

?>
<?php
if($_GET[funcion]=="buscarUnidad"){
	$inventario = $_GET[inventario];
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bUnidad = "SELECT * FROM tyan_unidades WHERE tyan_unidades.inventario = $inventario";
	$bUnidad = mysql_query($query_bUnidad, $juris_carga) or die(mysql_error());
	$row_bUnidad = mysql_fetch_assoc($bUnidad);
	$totalRows_bUnidad = mysql_num_rows($bUnidad);
	
	if($totalRows_bUnidad>0){
		$existe = "1";
		$id_ejemplar = $row_bUnidad['id_ejemplar'];
		
		mysql_select_db($database_juris_carga, $juris_carga);
		$query_bEjemplar = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.id_ejemplar = $id_ejemplar";
		$bEjemplar = mysql_query($query_bEjemplar, $juris_carga) or die(mysql_error());
		$row_bEjemplar = mysql_fetch_assoc($bEjemplar);
		$totalRows_bEjemplar = mysql_num_rows($bEjemplar);
		
		$inicioTabla = "<table width='100%'  border='0' cellspacing='0' cellpadding='0'><tr valign='top'><td colspan='2' align='left'><hr></td></tr>";
		$titulo = "<tr align='left' valign='top'><td colspan='2'><span class='azul'><strong>".ucwords($row_bEjemplar['tipo']).":&nbsp;&nbsp;&nbsp;".normalHtml($row_bEjemplar['titulo'])."</strong></span></td></tr>";
		$inventario = "<tr valign='top'><td>Inventario:</td><td align='left'><span class='azul'>".$row_bUnidad['inventario']."</span></td></tr>";
		if($row_bEjemplar['tomo']!=""){
			$tomo = "<tr valign='top'><td width='17%' >Tomo:</td><td width='83%' align='left'><span class='azul'>".$row_bEjemplar['tomo']."<span></td></tr>";
		}else{$tomo ="";}
		$autor = "<tr valign='top'><td >Autor/es:</td><td align='left'><span class='azul'>".$row_bEjemplar['autor']."</span></td></tr>";
		$editorial = "<tr valign='top'><td >Editorial:</td><td align='left'><span class='azul'>".$row_bEjemplar['editorial']."</span></td></tr>";
		$ano = "<tr valign='top'><td >A&ntilde;o:</td><td align='left'><span class='azul'>".$row_bEjemplar['ano']."</span></td></tr>";
		$paginas = "<tr valign='top'><td >P&aacute;ginas</td><td align='left'><span class='azul'>".$row_bEjemplar['paginas']."</span></td></tr>";
		if($row_bEjemplar['isbn']!=""){
			$isbn = "<tr valign='top'><td >Isbn:</td><td align='left'><span class='azul'>".$row_bEjemplar['isbn']."</span></td></tr>";
		}else{$isbn="";}
		if($row_bEjemplar['direccion']!=""){
			$direccion = "<tr valign='top'><td >Direcci&oacute;n:</td><td align='left'><span class='azul'>".$row_bEjemplar['direccion']."</span></td></tr>";
		}else{$direccion="";}
		if($row_bEjemplar['coordinacion']!=""){	
			$coordinacion = "<tr valign='top'><td >Coordinaci&oacute;n:</td><td align='left'><span class='azul'>".$row_bEjemplar['coordinacion']."</span></td></tr>";
		}else{$coordinacion = "";}
		if($row_bEjemplar['ej_observaciones']!=""){
			$observaciones = "<tr valign='top'><td >Observaciones:</td><td align='left'><span class='azul'>".$row_bEjemplar['ej_observaciones']."</span></td></tr>";
		}else{$observaciones = "";}
		$filaVacia = "<tr valign='top'><td >&nbsp;</td><td align='left'>&nbsp;</td></tr>";
		$ubicacion = "<tr valign='top'><td >Ubicaci&oacute;n:</td><td align='left'><input name='ubicacion' type='text' class='texto' id='ubicacion' value='".$row_bUnidad['ubicacion']."'></td></tr>";
		$linea = "<tr><td colspan='2'><hr></td></tr>";
		$boton = "<tr><td colspan='2'><div align='center'><input name='bmodificar' type='button' class='boton' id='bmodificar' value='Modificar' onClick='modificarUbicacion()'><input name='bcancelar' type='button' class='boton' id='bcancelar' value='Cancelar' onClick='cancelaModifica()'></div></td></tr>";
		$finTabla = "</table>";
				
		$contenido = $inicioTabla.$titulo.$filaVacia.$inventario.$tomo.$autor.$editorial.$ano.$paginas.$isbn.$direccion.$coordinacion.$observaciones.$filaVacia.$ubicacion.$linea.$boton.$finTabla;
		
		echo "1@".$contenido."@".$inventario;		
		
		mysql_free_result($bEjemplar);
	}else{echo "0@0@0";}
	mysql_free_result($bUnidad);
}

if($_GET[funcion]=="modificarUnidad"){
	$inventario = $_GET[inventario];
	$ubicacion = $_GET[ubicacion];
	mysql_select_db($database_juris_carga, $juris_carga);
	$sqlModifica = "UPDATE tyan_unidades SET ubicacion = '$ubicacion' WHERE inventario = $inventario";
	//echo $sqlModifica;
	$result = mysql_query($sqlModifica, $juris_carga);
	
	if(!mysql_error()){echo "1@0";}
	else{echo "0@ERROR Al Modificar La Ubicación - ".mysql_errno().": ".mysql_error();}
}

?>
