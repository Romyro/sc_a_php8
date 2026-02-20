<?php
include("../../../adodb/adodb.inc.php"); 
include("../../../adodb/adodb-pager.inc.php");
include('../../../../../Connections/bibli.php');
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
/*
if($funcion=="nada"){echo ""; }

// *************************************************************
// NOEXISTE
// *************************************************************
if($funcion=="noexiste"){
	$anterior=0; 
	$diferencia=1;
	$vector = array();
	
	
	//echo $long; exit;
	
	$query = "SELECT DISTINCT inventario ";
	$query.= "FROM unidades ";
	$query.= "ORDER BY inventario ";
	$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount();
	if($cant>0){
		while(!$result->EOF){		
			$i = 1;
			$inventario = $result->fields['inventario']; //echo $inventario.'<br>'; 
			$diferencia = $inventario - $anterior; 
			$anterior = $inventario; //echo $diferencia."<br>";		
			if($diferencia >1){ 			
				//echo "<br>i: ".$i."<br>";
				//echo "Inventario: ".$inventario."<br>";
				//echo "Diferencia: ".$diferencia."<br>";
				//echo "Anterior: ".$anterior."<br>";				
				$aux = $inventario - 1;
				//agregar al vector;
				$long = count($vector);
				$vector[$long] = $aux;
				//echo "aux: ".$aux."<br>";
				while($i<$diferencia-1){
					$aux = $aux - 1 ;					
					//agregar al vector;
					//echo "aux: ".$aux."<br>";
					$long = count($vector);
					$vector[$long] = $aux;
					$i++;
				}				
			}//($diferencia > 1)
						
			$result->MoveNext();		
		}//while(!$result->EOF)
	}else{//($cant>0)
		echo "ERROR: Tabla vacía";
	}//($cant>0)
	$long =  count($vector); 
	if($long > 0 ){ 
		//ordenar vector
		sort($vector);
		$respuesta = '<span style="display:block; text-align:left; padding:5px 10px; border-top:1px solid #666; font-weight:bold; ">Inv.</span>';	;
		foreach($vector as $faltante) {
			$respuesta.= '<span style="display:block; text-align:left; padding:5px 10px; border-top:1px solid #666; ">'.$faltante.'</span>';			
		}
		$respuesta= '<span style="display:block; text-align:right; padding-right:10px; font-weight:bold; ">Total de Inventarios Vacios: '.$long.'</span><br>'.$respuesta;
		echo '<div style="margin:2% 10%; text-align:center;">'.$respuesta.'</div>';
	}
		
}//FIN FUNCION NOEXISTE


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
/* OJO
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
		//'ñ' => '&ntilde;',
    	//'Ñ' => '&Ntilde;',
    
);
	$str = strtr($str, $ent);		
    return $str;
}
		*/
?>