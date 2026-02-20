<?php
/*$cadena = "Esto es una cadena de prueba";
$patron = "/de/";
$encontrado = preg_match_all($patron, $cadena, $coincidencias, PREG_OFFSET_CAPTURE);
if($encontrado) {
    print "<pre>"; print_r($coincidencias); print "</pre>\n";
    print "<p>Se han encontrado $encontrado coincidencias.</p>\n";
    foreach($coincidencias[0] as $coincide){
        print "<p>Cadena: '$coincide[0]' - Posición: $coincide[1]</p>\n";
    }
}else{print "<p>No se han encontrado coincidencias.</p>\n"; }
*/

?>
<?php

$Da = "CÓDIGO CIVIL"; //inv. 18696



//$c = "NORMAS INTERNACIONALES-INSTRUMENTOS-MERCOSUR-LEY 26061: PROTECCIóN INTEGRAL DERECHOS NIÑOS-PROHIBICION: LEY 26390 - NORMAS PENALES-CONTRAVENCIONALES - MILITARES-TRABAJO DEPORTIVO-ARTISTICO-MODELADO-DISCRIMINACION-SINDICALIZACION-EDAD MINIMA-CAPACIDAD-APTITUD FISICA-CONDICIONES-ACCIDENTES-ENFERMEDADES - ESTATUTOS ESPECIALES-NIÑOS-CONVENIOS COLECTIVOS-CONTRATO DE APRENDIZAJE-INSPECCION-ORGANISMOS;PROGRAMAS DE ACCION fin";

$c = 'OBRAR DAÑOSO DE NIÑOS/AS ADOLESCENTES EN EL USO DE INTERNET. ALCANCES DE LA REPARACION CIVIL EN EL MARCO DE LA RESPONSABILIDAD PARENTAL Y DEL PRINCIPIO DE AUTONOMIA PROGRESIVA - CÓDIGO civil';
//$c = strtoupper($c);
//$c = trim($c);
echo resaltar($c,$Da);

function resaltar($cadena,$V){
	//$cadena = sinacentos($cadena);
	$cadena = strtoupper($cadena);
	$cadena = str_replace(chr(ord('ñ')),'Ñ',$cadena);
	$S = array(":",";",",",".","?","!"); //$S=signos de puntuacion seguidos de espacio
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],$S[$i].' ',$cadena); }
	$S = array("-","_"); //$S=signos separados por espacios antes y despues
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],' '.$S[$i].' ',$cadena); }		
	$cadena = trim($cadena);
	echo $cadena."<br>"; 
	$V = explode(" ",$V);
	$L = count($V); 
	for($j=0;$j<$L;$j++){
		if(strlen($V[$j])>2){
			$vj = strtoupper($V[$j]); //pasar a mayúsculas
			$vj = trim($vj);
			$vj = str_replace(chr(ord('ñ')),'Ñ',$vj);
			echo "<hr>vj:".$vj."<br>"; //exit;
			$patron = '/';
			$patron.= '(^|:|;|,|\-|_|\.|\s)'.$vj.'([sS]*|:|;|,|\-_|\.|\s)';		
			$patron.= '|'.$vj.'[sS:;,\-_]*$';
			$patron.= '/i';
			echo "Patron: ".$patron."<br>";
			$encontrado = preg_match_all($patron,$cadena,$coincidencias,PREG_OFFSET_CAPTURE);
			echo "<br>encontrado: ".$encontrado."<br>";
			if($encontrado){
				print "Se han encontrado $encontrado coincidencias.<br>";
				foreach($coincidencias[0] as $coincide){
					print "Cadena: '$coincide[0]' - Posición: $coincide[1]<br>";					
					echo 'Reemplazar '.$coincide[0].' con <span style="font-weight:bold;color:#FF6000;">'.$coincide[0].'</span><br>';
					$v1 = "/".$coincide[0]."/";
					$v2 = '<span style="font-weight:bold;color:#FF6000;">'.$coincide[0].'</span>';
					$cadena = preg_replace($v1,$v2,$cadena);
				}
				//print "<pre>"; print_r($coincidencias); print "</pre>\n";
			}//else{print "No se han encontrado coincidencias.<br>"; }						
		}//if(strlen($V[$j])>2)
	}//for
	//echo implode(" ",$V).'<br><br>';
	echo $cadena; 
	return $cadena;
}

function guiones($cadena){
	$S = array(":",";",",",".","?","!"); //$S=signos de puntuacion
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],$S[$i].' ',$cadena); }
	$S = array("-","_"); //$S=signos separados por espacios antes y despues
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],' '.$S[$i].' ',$cadena); }	
	return $cadena;
}

function sinacentos($cadena){
	$cadena = str_replace('á', 'a', $cadena); 
	$cadena = str_replace('é', 'e', $cadena);
	$cadena = str_replace('í', 'i', $cadena);
	$cadena = str_replace('ó', 'o', $cadena);
	$cadena = str_replace('ö', 'o', $cadena);
	$cadena = str_replace('ú', 'u', $cadena);
	$cadena = str_replace('ü', 'u', $cadena);
	$cadena = str_replace('Á', 'A', $cadena);	
	$cadena = str_replace('É', 'E', $cadena);
	$cadena = str_replace('Í', 'I', $cadena);
	$cadena = str_replace('Ó', 'O', $cadena);
	$cadena = str_replace('Ö', 'O', $cadena);
	$cadena = str_replace('Ú', 'U', $cadena);
	$cadena = str_replace('Ü', 'U', $cadena);
	return $cadena;
}
?>
