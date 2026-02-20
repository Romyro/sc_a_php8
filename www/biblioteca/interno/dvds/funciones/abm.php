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
if($funcion=="a"){
	$alta = date("YmdHis");
	$query = "INSERT INTO dvds (titulo, autor, ubicacion, copias, formato, alta) ";
	$query.= "VALUES ('$titulo', '$autor', '$ubicacion', '$copias', '$formato', '$alta') "; 
	//echo "\n".$query."\n";
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); 					
	if($afectados==1){
		//buscar registro con id_dvd maximo
		$query = "SELECT * FROM dvds ";
		$query.= "WHERE id_dvd = (SELECT MAX(id_dvd) FROM dvds)";
		$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
		$id_dvd = $result->fields['id_dvd'];		 
		$cop = $result->fields['copias'];	
		$tit = $result->fields['titulo']; //$tit = strtolower($tit); $tit = ucwords($tit);
		$tit = normalizar($tit);
		$aut = $result->fields['autor'];  $aut = strtolower($aut); $aut = ucwords($aut);
		$aut = normalizar($aut);
		$ubi = $result->fields['ubicacion'];	
		$for = $result->fields['formato']; $for = strtoupper($for);		
		
		$top = '<br><h2>&nbsp;&nbsp;VIDEO CARGADO</h2>';
		$top.= '<div class="subcolumns coolsubcol">';
		//$top.= '<div class="c08l"><div class="subc"><h5>Id.</h5></div></div>';
		$top.= '<div class="c08l"><div class="subc"><h5>Ubica.</h5></div></div>';
		$top.= '<div class="c38l"><div class="subc"><h5>T&iacute;tulo</h5></div></div>';
		$top.= '<div class="c38l"><div class="subc"><h5>Autor</h5></div></div>';
		$top.= '<div class="c08l"><div class="subc"><h5>Forma</h5></div></div>';
		$top.= '<div class="c08l"><div class="subc"><h5>Copias</h5></div></div>';
		$top.= '</div>';
		
		$fila = '<div class="subcolumns filas">';
		//$fila.= '<div class="c08l"><div class="subcs"><h5>'.$id_dvd.'</h5></div></div>';
		$fila.= '<div class="c08l"><div class="subcs"><h5>'.$ubi.'</h5></div></div>';
		$fila.= '<div class="c38l"><div class="subcf"><h5>'.$tit.'</h5></div></div>';
		$fila.= '<div class="c38l"><div class="subcf"><h5>'.$aut.'</h5></div></div>';
		$fila.= '<div class="c08l"><div class="subcs"><h5>'.$for.'</h5></div></div>';
		$fila.= '<div class="c08l"><div class="subcs"><h5>'.$cop.'</h5></div></div>';
		$fila.= '</div>';
		
		$pie = '<br><hr><br>';
		
		echo $top.$fila.$pie;		
		//dar de alta en dvds_unidades;
		altaUnidades($db,$id_dvd,$cop,$ubi);		
		$db->Close();		
	}else{echo "ERROR AL GRABAR";}	
}


function altaUnidades($db,$id_dvd,$cop,$ubi){
	$i=1;
	do{ //echo $i." - ".$cop; 
		$unidad = $ubi.".".$i;
		$query = "INSERT INTO dvds_unidades (unidad, id_dvd) ";
	    $query.= "VALUES ('$unidad', '$id_dvd') "; 
	//echo "<br>".$query."<br>";
		$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
					
		$i=$i + 1; //echo $i."<br>";
	}while($i < $cop + 1 );
	$afectados = $db->Affected_Rows(); 
}


if($funcion=="b"){
	$query = "DELETE FROM dvds WHERE id_dvd = '".$ide."'";//echo $query; exit;	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows();	
	$query = "DELETE FROM dvds_unidades WHERE id_dvd = '".$ide."'";//echo $query; exit;	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());	
	echo $afectados;
}

if($funcion=="ec"){
	$afectados = "0"; $afe="0";
	$query = "DELETE FROM dvds_unidades WHERE id_unidad = '".$id_unidad."' ";//echo $query; exit;	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows();	
	if($afectados==1){
		//ver cuántas copias hay del dvd
		$query = "SELECT copias FROM dvds WHERE id_dvd LIKE '".$id_dvd."' ";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());	
		if($result==1){
			$co = $result->fields['copias'];	
			$co = $co - 1;
			if($co==0){
				//Eliminar Registro tabla dvds
				$que = "DELETE FROM dvds WHERE id_dvd LIKE '".$id_dvd."' ";
				$res = $db->Execute($que) or die("ERROR en: $que." . $db->ErrorMsg());
				$afe = $db->Affected_Rows();
			}else{
				if($co>0){//Modificar Registro tabla dvds					
					$fecha = date("YmdHis");
					$que = "UPDATE dvds set copias = '$co', ";
					$que.= "fe_modificacion = '$fecha' ";
					$que.= "WHERE id_dvd = $id_dvd"; //echo $query; exit;					
					$res = $db->Execute($que) or die("ERROR en: $que." . $db->ErrorMsg());
					$afe = $db->Affected_Rows();	
				}
			}
		}
	}
	echo $co."@@".$afectados."@@".$afe;
}

if($funcion=="m"){
	$fecha = date("YmdHis");
	$query = "UPDATE dvds set titulo = '$titulo', ";
	$query.= "autor = '$autor', ";
	$query.= "ubicacion = '$ubicacion', ";
	$query.= "copias = '$copias', ";
	$query.= "formato = '$formato', ";
	$query.= "fe_modificacion = '$fecha' ";
	$query.= "WHERE id_dvd = $id"; //echo $query; exit;
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); 			//echo $afectados; exit;		
	if($afectados==1){
		//buscar registro modificado
		$query = "SELECT * FROM dvds ";
		$query.= "WHERE id_dvd = $id";
		$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
		$id_dvd = $result->fields['id_dvd'];		 
		$cop = $result->fields['copias'];	
		$tit = $result->fields['titulo']; //$tit = strtolower($tit); $tit = ucwords($tit);
		$tit = normalizar($tit);
		$aut = $result->fields['autor'];  $aut = strtolower($aut); $aut = ucwords($aut);
		$aut = normalizar($aut);
		$ubi = $result->fields['ubicacion'];	
		$for = $result->fields['formato']; $for = strtoupper($for);
		
		$db->Close();
		
		$top = '<br><h2>&nbsp;&nbsp;VIDEO MODIFICADO</h2>';
		$top.= '<div class="subcolumns coolsubcol">';
		//$top.= '<div class="c08l"><div class="subc"><h5>Id.</h5></div></div>';
		$top.= '<div class="c08l"><div class="subc"><h5>Ubica.</h5></div></div>';
		$top.= '<div class="c38l"><div class="subc"><h5>T&iacute;tulo</h5></div></div>';
		$top.= '<div class="c38l"><div class="subc"><h5>Autor</h5></div></div>';
		$top.= '<div class="c08l"><div class="subc"><h5>Forma</h5></div></div>';
		$top.= '<div class="c08l"><div class="subc"><h5>Copias</h5></div></div>';
		$top.= '</div>';
		
		$fila = '<div class="subcolumns filas">';
		//$fila.= '<div class="c08l"><div class="subcs"><h5>'.$id_dvd.'</h5></div></div>';
		$fila.= '<div class="c08l"><div class="subcs"><h5>'.$ubi.'</h5></div></div>';
		$fila.= '<div class="c38l"><div class="subcf"><h5>'.$tit.'</h5></div></div>';
		$fila.= '<div class="c38l"><div class="subcf"><h5>'.$aut.'</h5></div></div>';
		$fila.= '<div class="c08l"><div class="subcs"><h5>'.$for.'</h5></div></div>';
		$fila.= '<div class="c08l"><div class="subcs"><h5>'.$cop.'</h5></div></div>';
		$fila.= '</div>';
		
		$pie = '<br><hr><br>';
		
		echo $top.$fila.$pie;
		
	}else{echo "NO SE HA EFECTUADO LA MODIFICACION";}	
}

if($funcion=="duplicar"){
	$fecha = date("YmdHis");
	$query = "UPDATE dvds set copias = '$copias', ";
	$query.= "fe_modificacion = '$fecha' ";
	$query.= "WHERE id_dvd = $id"; //echo $query; exit;
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); 			//echo $afectados; exit;		
	if($afectados==1){
		//Agregar en dvds_unidades
		$unidad = $ubicacion.".".$copias;
		$query = "INSERT INTO dvds_unidades (unidad, id_dvd) ";
	    $query.= "VALUES ('$unidad', '$id') "; 
		$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
		$afec = $db->Affected_Rows();
		if($afec==1){
			//buscar registro modificado
			$query = "SELECT * FROM dvds ";
			$query.= "WHERE id_dvd = $id";
			$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
			$id_dvd = $result->fields['id_dvd'];		 
			$cop = $result->fields['copias'];	
			$tit = $result->fields['titulo']; //$tit = strtolower($tit); $tit = ucwords($tit);
			$tit = normalizar($tit);
			$aut = $result->fields['autor'];  $aut = strtolower($aut); $aut = ucwords($aut);
			$aut = normalizar($aut);
			$ubi = $result->fields['ubicacion'];	
			$for = $result->fields['formato']; $for = strtoupper($for);
			
			$db->Close();
					
			$top = '<br><h2>&nbsp;&nbsp;COPIA AGREGADA</h2>';
			$top.= '<div class="subcolumns coolsubcol">';
			//$top.= '<div class="c08l"><div class="subc"><h5>Id.</h5></div></div>';
			$top.= '<div class="c08l"><div class="subc"><h5>Ubica.</h5></div></div>';
			$top.= '<div class="c38l"><div class="subc"><h5>T&iacute;tulo</h5></div></div>';
			$top.= '<div class="c38l"><div class="subc"><h5>Autor</h5></div></div>';
			$top.= '<div class="c08l"><div class="subc"><h5>Forma</h5></div></div>';
			$top.= '<div class="c08l"><div class="subc"><h5>Copias</h5></div></div>';
			$top.= '</div>';
			
			$fila = '<div class="subcolumns filas">';
			//$fila.= '<div class="c08l"><div class="subcs"><h5>'.$id_dvd.'</h5></div></div>';
			$fila.= '<div class="c08l"><div class="subcs"><h5>'.$ubi.'</h5></div></div>';
			$fila.= '<div class="c38l"><div class="subcf"><h5>'.$tit.'</h5></div></div>';
			$fila.= '<div class="c38l"><div class="subcf"><h5>'.$aut.'</h5></div></div>';
			$fila.= '<div class="c08l"><div class="subcs"><h5>'.$for.'</h5></div></div>';
			$fila.= '<div class="c08l"><div class="subcs"><h5>'.$cop.'</h5></div></div>';
			$fila.= '</div>';
			
			$pie = '<br><hr><br>';			
			echo $top.$fila.$pie;				
		}else{echo "ERROR GRAVE al copiar en tabla dvds_unidades"; }	
			
	}else{echo "NO SE HA EFECTUADO LA DUPLICACION";}	
}


function normalizar($str){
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



?>