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
	
	$fila = '<div class="widget_tableDiv"><table id="myTable"><thead><tr><td>Inv.</td><td>Autor</td><td>T&iacute;tulo</td><td>Tomo</td><td>Ubicaci&oacute;n</td><td>Repetido</td><td>Relaciona a:</td></tr></thead><tbody class="scrollingContent">';
	//$fila="";
	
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
			  
			  $fila.= '<td><a href="error.php" ';
			  $fila.= 'onclick="mostrar(\'inventario\',\''.$inventario.'\'); return false; "><b>';
			  $fila.= $inventario;
			  $fila.= '</b></a></td>';  
			  
			  
			  $fila.= '<td>'.$autor.'</td>';
			  $fila.= '<td>'.$titulo.'</td>';		  
			  $fila.= '<td>'.$tomo.'</td>';
			  if($ubicacion>0){
			  	$fila.= '<td><a href="error.php" ';
			  	$fila.= 'onclick="mostrar(\'ubicacion\',\''.$ubicacion.'\'); return false; "><b>';
				$fila.= $ubicacion;
			 	$fila.= '</b></a></td>';  
			  }else{
			  	$fila.= '<td><b>'.$ubicacion.'</b></td>';
			  }	
			
			  $fila.= '<td>'.$repetido.'</td>';
			  $fila.= '<td>'.$relaciona_a.'</td>';
			  $fila.= '</tr>';
				  
			  $result->MoveNext();		
			}//while(!$result->EOF)
			$fila.='</tbody></table></div>';
			$fila.='Encontrados: '.$cant;
			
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