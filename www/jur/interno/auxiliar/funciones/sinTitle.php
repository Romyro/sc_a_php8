<?php
//session_start();
header('Content-Type: text/html; charset=UTF-8');
include('../../../../adodb/adodb.inc.php');
include('../../../../Connections/bibli.php');
//include('sc2base.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;



if($funcion == "buscarSC"){
	
	$texto_modificado = "";
	$si_modificado = 0;
	$no_modificado = 0;
	$sin_modificar = "";
	
			
	$sql = "SELECT s.sumario, s.texto
			FROM sc_sumarios AS s 
			WHERE s.texto LIKE '%title=%' 
			";
		
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;				
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();  // echo "<br>".$sql."<br>".$can; exit;
	
	if ( $can > 0 ) { 
		//echo "<br>".$sql."<br>".$can; exit;
		while (!$res->EOF) {
			$sumario = "";
			$texto = "";
			
			if ( isset($res->fields['sumario']) ) { $sumario = $res->fields['sumario']; } //echo $sumario; exit;
			if ( isset($res->fields['texto']) ) { $texto = $res->fields['texto']; }
			//echo $texto."<hr>";
			$texto = str_replace("'", '"', $texto);
			//echo "<br>texto: ".$texto; exit;
			$pattern = '/\stitle=("[^"]*"|\'[^\']*\')/i';
			$replacement = '';
			$texto_modificado = preg_replace($pattern, $replacement, $texto);
			//$texto_modificado = remove_title_attribute($texto);
			//echo utf8_encode($texto_modificado); exit;
			//echo "<br>texto: ".$texto."<br> - <br>Modificado: ".$texto_modificado; //exit;		
			
			if ( $texto != $texto_modificado ) {
				$sql2 = "UPDATE sc_sumarios SET ";
				$sql2.= "texto2 = '".$texto_modificado."' ";
				$sql2.= "WHERE sumario LIKE '".$sumario."' "; 
				//echo utf8_encode($sql2); exit;
				$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
				$afe2 =  $db->Affected_Rows();	
				
				if ( $afe2 == 1 ){
					$si_modificado++;
					
				} else { 
					$no_modificado++;
					$sin_modificar.= $sumario."<br>";
				}
			}
			$salida = "Encontrados: ".$can."<br>Modificados: ".$si_modificado." Sin Modificar: ".$no_modificado."<br>".$sin_modificar;
			//echo $salida; exit;
			$res->MoveNext();
		} // while
		
	}
	$salida = "Encontrados: ".$can."<br>Modificados: ".$si_modificado." Sin Modificar: ".$no_modificado."<br>".$sin_modificar;
	echo utf8_encode($salida);
}



function remove_title_attribute($text) {
    // Eliminar el atributo title en las etiquetas <a>
    $pattern = '/\stitle=("[^"]*"|\'[^\']*\')/i';
	//$pattern = '/\stitle="[^"]*"/i';
    //$replacement = '/\s/';
	//$pattern = '/\\stitle=("[^"]*"|\\\'[^\\\']*\\\')/i';
	$replacement = '';
    $text = preg_replace($pattern, $replacement, $text);
	return $text;
    
    // Asegurar que las etiquetas <a> estén correctamente formateadas después de la eliminación del title
    /*
	$pattern = '/<a\s+([^>]*)(\s+[^>]*)?>/';
    $replacement = '<a $1$2>';
    return preg_replace($pattern, $replacement, $text);
	*/
}

?>