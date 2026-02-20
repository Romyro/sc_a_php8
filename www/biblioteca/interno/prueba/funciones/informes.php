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
	$aux = 1; //echo $aux; exit;
	$faltan = "";
	
	$query = "SELECT inventario, autor, titulo, tomo, ubicacion, repetido, relaciona_a ";
	$query.= "FROM unidades ";
		
	if($campo=="inventario"){
   		//$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
		$query.= "WHERE inventario >= '".$desde."' "; 
		$query.= "AND inventario <= '".$hasta."' ";
		$query.= "AND ubicacion NOT LIKE '' ";
	}//($campo=="inventario")
	
	if($campo=="ubicacion"){
		$query.= "WHERE ubicacion >= ".$desde." "; 
		$query.= "AND ubicacion <= ".$hasta." ";
		$query.= "AND ubicacion NOT LIKE '' ";
		$query.= "AND ubicacion NOT LIKE 'R' ";
		$query.= "ORDER BY ubicacion ";
	}//($campo=="ubicacion")
	//echo $query; 
	if($campo=="inventario" OR $campo=="ubicacion"){
		 $result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
		 $cant = $result->RecordCount();
		 if($cant>0){
		 	
			$fila = '<div id="tablauno">Encontrados: '.$cant.'<br><br>';
			$fila.= '<table class="encabeza"><tr><td align="center" width="40px">Inv.</td><td width="165px">Autor</td><td width="165px">T&iacute;tulo</td><td width="50px">Tomo</td><td width="40px">Ubica.</td><td width="30px">Rep.</td><td width="45px">Rep. a</td></tr></thead></table></div><div id="tablados"><table class="cuerpo">';
	//$fila="";
			
			while(!$result->EOF){		
			  $inventario = $result->fields['inventario']; //echo $inventario.'<br>'; 
			  $autor = $result->fields['autor']; 
			  $autor = trim($autor); $autor = normalizar($autor);
			  if($autor==""){$autor="&nbsp;&nbsp;";}
			  $titulo = $result->fields['titulo']; 
			  $titulo = trim(normalizar($titulo));
			  if($titulo==""){$titulo="&nbsp;&nbsp;"; }
			  
			  $tomo = $result->fields['tomo']; 
			  $tomo = trim(normalizar($tomo));
			  if($tomo==""){$tomo="&nbsp;&nbsp;"; }
			  $ubicacion = $result->fields['ubicacion']; //echo $ubicacion; exit;
			  $repetido = $result->fields['repetido'];
			  $repetido = trim($repetido);
			  if($repetido==""){$repetido="&nbsp;&nbsp;"; }
			  else{$repetido = strtolower($repetido); }
			  $relaciona_a = $result->fields['relaciona_a'];
			  $relaciona_a = trim($relaciona_a); //echo $relaciona_a; exit; 
			  if($relaciona_a==""){$relaciona_a="&nbsp;&nbsp;"; }
			  
			  $fila.= '<tr>';
			 // $fila.= '<td>'.$inventario.'</td>';
			
			  $fila.= '<td width="40px"><span style="display=block; text-align=center; "><a href="error.php" ';
			  $fila.= 'onclick="mostrar(\'inventario\',\''.$inventario.'\'); return false; ">';
			  $fila.= $inventario;
			  $fila.= '</a></span></td>';  
			  
			  
			  $fila.= '<td width="165px">'.$autor.'</td>';
			  $fila.= '<td width="165px">'.$titulo.'</td>';		  
			  $fila.= '<td width="50px">'.$tomo.'</td>';
			  if($ubicacion>0){
			  	$fila.= '<td width="40px"><a href="error.php" ';
			  	$fila.= 'onclick="mostrar(\'ubicacion\',\''.$ubicacion.'\'); return false; ">';
				$fila.= $ubicacion;
			 	$fila.= '</a></td>';  
			  }else{
			  	$fila.= '<td width="40px">'.$ubicacion.'</td>';
			  }	
			
			  $fila.= '<td width="30px">'.$repetido.'</td>';
			  $fila.= '<td width="45px">'.$relaciona_a.'</td>';
			  $fila.= '</tr>';
				  
			  $result->MoveNext();		
			}//while(!$result->EOF)
			$fila.='</table></div>';
			//$fila.='Encontrados: '.$cant;
			
		 }else{//($cant>0)
	 	$fila = "";
	 }//($cant>0)
	}//($campo=="inventario" OR $campo=="ubicacion")
	 
	if($campo=="faltan"){//echo $fila; exit;
		$query = "SELECT DISTINCT inventario FROM unidades ";
		$query.= "ORDER BY inventario "; //echo $query; exit;
		$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
		$cant = $result->RecordCount(); //echo $cant; exit;
		if($cant>0){
			while(!$result->EOF){					
			  $inventario = $result->fields['inventario'];
			 
			 if($inventario==$aux){$faltan.= ""; $aux= $aux + 1;
		 	 }else{$faltan.= $aux."<br>"; $aux= $aux + 2;}
			 			 
              $result->MoveNext();	 $fila=$faltan;
			}	//while
		}//($cant>0)		
	}//($campo=="faltan")
	
	
	
	echo $fila;

	
}//FIN FUNCION BUSCAR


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
?>