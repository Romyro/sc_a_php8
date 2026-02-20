<?php
include("../../adodb/adodb.inc.php"); 
include("../../adodb/adodb-pager.inc.php");
include('../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>
<?php

foreach($_POST AS $clave => $valor) {
	//${$clave} = $valor;
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
//exit;
?>
<?php

if($funcion=="nada"){echo ""; }

// *************************************************************
// BUSCAR
// *************************************************************
if($funcion=="buscar"){
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	
	$query = "SELECT * FROM dvds ";
	$query.= "WHERE id_dvd > 0 ";
	if(isset($autor)){$query.= "AND autor LIKE '%".$autor."%' "; }
	if(isset($titulo)){$query.= "AND titulo LIKE '%".$titulo."%' "; }
	if(isset($ubicacion)){$query.= "AND ubicacion LIKE '".$ubicacion."' "; }
	$query.= "ORDER BY ubicacion DESC ";
	
	$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	
	if($cant > 0){
		$top = '<h2>&nbsp;&nbsp;&nbsp;VIDEOS CARGADOS: '.$cant.'</h2>';
		$top.= '<div class="subcolumns coolsubcol">';
		//$top.= '<div class="c08l"><div class="subc"><h5>Id.</h5></div></div>';
		$top.= '<div class="c08l"><div class="subc"><h5>Ubica.</h5></div></div>';
		$top.= '<div class="c38l"><div class="subc"><h5>T&iacute;tulo</h5></div></div>';
		$top.= '<div class="c38l"><div class="subc"><h5>Autor</h5></div></div>';
		$top.= '<div class="c08l"><div class="subc"><h5>Forma</h5></div></div>';
		$top.= '<div class="c08l"><div class="subc"><h5>Copias</h5></div></div>';
		$top.= '</div>';
		
		$filas = '';
		
		$pie = '<br><hr><br>';
		
		while(!$result->EOF){		
			$id_dvd = $result->fields['id_dvd'];	
			$cop = $result->fields['copias'];	
			$tit = $result->fields['titulo']; //$tit = strtolower($tit); $tit = ucwords($tit);
			$tit = normalizar($tit);
			$aut = $result->fields['autor'];  $aut = strtolower($aut); $aut = ucwords($aut);
			$aut = normalizar($aut);
			$ubi = $result->fields['ubicacion'];	
			$for = $result->fields['formato']; $for = strtoupper($for);
			
			$fila = '<div class="subcolumns filas">';
			//$fila.= '<div class="c08l"><div class="subcs"><h5>'.$id_dvd.'</h5></div></div>';
			$fila.= '<div class="c08l"><div class="subcs"><h5>'.$ubi.'</h5></div></div>';
			$fila.= '<div class="c38l"><div class="subcf"><h5>'.$tit.'</h5></div></div>';
			$fila.= '<div class="c38l"><div class="subcf"><h5>'.$aut.'</h5></div></div>';
			$fila.= '<div class="c08l"><div class="subcs"><h5>'.$for.'</h5></div></div>';
			$fila.= '<div class="c08l"><div class="subcs"><h5>'.$cop.'</h5></div></div>';
			$fila.= '</div>';
			
			$filas.= $fila;
			$result->MoveNext();	
		
		}//while(!$result->EOF){		
		echo $top.$filas.$pie;
	}//($cant > 0)
	
	
}
			
		
if($funcion=="buscarId"){
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	
	$query = "SELECT * FROM dvds ";
	$query.= "WHERE ubicacion LIKE '".$ubicacion."' ";
	
	$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	
	if($cant==1){
		$id_dvd = $result->fields['id_dvd'];	
		$cop = $result->fields['copias'];	
		$tit = $result->fields['titulo']; //$tit = strtolower($tit); $tit = ucwords($tit);
		$tit = normalizar($tit);
		$aut = $result->fields['autor'];  $aut = strtolower($aut); $aut = ucwords($aut);
		$aut = normalizar($aut);
		$ubi = $result->fields['ubicacion'];	
		$for = $result->fields['formato']; $for = strtoupper($for);
		echo utf8_encode(normal2($id_dvd."@@".$tit."@@".$aut."@@".$ubi."@@".$cop."@@".$for));
	}//($cant > 0)	
	if($cant==0){echo "0@@NO EXISTEN COINCIDENCIAS"; }
	if($cant >1){echo "0@@ERROR ubicacion duplicada"; }
}
		
	
if($funcion=="ultimaUbica"){
	$u = "";
	$query = "SELECT ubicacion FROM dvds ";
	$query.= "WHERE ubicacion = (SELECT MAX(ubicacion) FROM dvds)";
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	if($result>0){
		$u = $result->fields['ubicacion'];		
		$u = $u + 1; 
	}
	echo $u;
}
	
	
if($funcion=="verCopias"){	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	
	$query = "SELECT * FROM dvds_unidades ";
	$query.= "WHERE id_dvd LIKE '".$id."' ";
	$query.= "ORDER BY unidad ";
	
	$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	
	$linea = ""; $e="";
	if($cant > 0){
		$linea = '<b>&nbsp;&nbsp;&nbsp;<u>Unidad/es</u>:</b><ul>';
		while(!$result->EOF){		
			$id_unidad= $result->fields['id_unidad'];	
			$unidad = $result->fields['unidad'];	
			$estado = $result->fields['estado']; //echo $estado." - ENLACE: ".$enlace; 
			switch($estado){
				case "d": $estado = "Disponible"; 
					if($enlace=="bc"){$e='<a href="#" onclick="eliminarCopia(\''.$id.'\',\''.$id_unidad.'\')">Eliminar</a>'; }
					if($enlace=="p" ){$e='<a href="#" onclick="verPrestar(\''.$id.'\',\''.$id_unidad.'\',\''.$unidad.'\')">Prestar</a>'; }		
				break;			
				case "p": $estado = "Prestado"; 				
				break;
				default: $estado = "ERROR"; break;
			}								
			$linea.= '<li>&nbsp;<b>'.$unidad.'</b>&nbsp; - &nbsp;'.$estado.'&nbsp;&nbsp;&nbsp;'.$e.'</li>';			
			$result->MoveNext();			
		}//while(!$result->EOF){		
		$linea.='</ul>';
		
	}//($cant > 0)	
	echo '<div id="sonCopias">'.$linea.'</div>';
}

function normalizar($str){
    # Quotes cleanup
   /*
    $str = ereg_replace( chr(ord("`")), "'", $str );        # `
    $str = ereg_replace( chr(ord("´")), "'", $str );        # ´
    $str = ereg_replace( chr(ord("„")), ",", $str );        # „
    $str = ereg_replace( chr(ord("`")), "'", $str );        # `
    $str = ereg_replace( chr(ord("´")), "'", $str );        # ´
    $str = ereg_replace( chr(ord("“")), "\"", $str );        # “
    $str = ereg_replace( chr(ord("”")), "\"", $str );        # ”
    $str = ereg_replace( chr(ord("´")), "'", $str );        # ´
   */

    # Bullets, dashes, and trademarks
    $str = ereg_replace( chr(149), "&#8226;", $str );    # bullet •
    $str = ereg_replace( chr(150), "&ndash;", $str );    # en dash
    $str = ereg_replace( chr(151), "&mdash;", $str );    # em dash
    $str = ereg_replace( chr(153), "&#8482;", $str );    # trademark
    $str = ereg_replace( chr(169), "&copy;", $str );    # copyright mark
    $str = ereg_replace( chr(174), "&reg;", $str );        # registration mark
	
	$ent = array(
    'á' => '&aacute;',
    'Á' => '&Aacute;',
    'é' => '&eacute;',
    'É' => '&Eacute;',
    'í' => '&iacute;',
    'Í' => '&Iacute;',
    'ó' => '&oacute;',
    'Ó' => '&Oacute;',
	'ö' => '&ouml;',
	'Ö' => '&Ouml;',
    'ú' => '&uacute;',
    'Ú' => '&Uacute;',
	'ü' => '&uuml;',
	'Ü' => '&Uuml;',
    'ñ' => '&ntilde;',
    'Ñ' => '&Ntilde;',
    '°' => '&deg;',
	'¿' => '&iquest;',	
	'-' => '&ndash;',
	'-' => '&mdash;',
	'-' => '&minus;',  
	'º' => '&ordm;',
	'ª' => '&ordf;',  
);
	$str = strtr($str, $ent);		
    return $str;
}


function sinacentos($str){
  	$ent = array(
    	'á' => 'a',
    	'Á' => 'A',
    	'é' => 'e',
    	'É' => 'E',
    	'í' => 'i',
    	'Í' => 'I',
    	'ó' => 'o',
    	'Ó' => 'O',
		'ö' => 'o',
		'Ö' => 'O;',
   		'ú' => 'u',
    	'Ú' => 'U',
		'ü' => 'u',
		'Ü' => 'U;',
		/*
    	'ñ' => '&ntilde;',
    	'Ñ' => '&Ntilde;',
		*/
    
);
	$str = strtr($str, $ent);		
    return $str;
}


function normal2($str){	
	$ent = array(
    '&aacute;' => 'á',
    '&Aacute;' => 'Á',
    '&eacute;' => 'é',
    '&Eacute;' => 'É' ,
    '&iacute;' => 'í',
    '&Iacute;' => 'Í',
    '&oacute;' => 'ó' ,
    '&Oacute;' => 'Ó',
	'&ouml;' => 'ö',
	'&Ouml;' => 'Ö',
    '&uacute;' => 'ú',
    '&Uacute;' => 'Ú',
	'&uuml;' => 'ü',
	'&Uuml;' => 'Ü',
    '&ntilde;' => 'ñ',
    '&Ntilde;' => 'Ñ',
    '&deg;' => '°',
	//'¿' => '&iquest;',	
	//'-' => '&ndash;',
	//'-' => '&mdash;',
	//'-' => '&minus;',  
	//'º' => '&ordm;',
	//'ª' => '&ordf;',  
);
	$str = strtr($str, $ent);		
    return $str;
}
?>