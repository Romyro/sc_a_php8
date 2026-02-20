<?php
$textWithAnchors = '- En un			    	juicio de -desalojo que pretende excluir a una mujer, hoy adulta mayor; la circunstancia de ocupar la vivienda por más de cuarenta años junto con su pareja de hecho con quien previamente convivió varios años en un proyecto familiar común; implica que no tiene mayor protección legal frente a la pretensión de los herederos de aquél, que nunca habitaron el inmueble. En tal sentido, el art. 24 de la Convención Interamericana de Protección de los Derechos del Adulto Mayor (aprobada por <a title ="Ley 27360. Aprobación de la Convención Interamericana sobre Protección de los DDHH     de las Personas Mayores" target="_blank" href="http://www.saij.gob.ar/27360-nacional-aprobacion-convencion-interamericana-sobre-proteccion-derechos-humanos-personas-mayores-adoptada-organizacion-estados-americanos-durante-45a-asamblea-general-oea-lnt0006311-2017-05-09/123456789-0abc-defg-g11-36000tcanyel?q=%28numero-norma%3A27360%20%29&o=0&f=Total%7CTipo%20de%20Documento/Legislaci%F3n%7CFecha%7COrganismo%7CPublicaci%F3n%7CTema%7CEstado%20de%20Vigencia%7CAutor%7CJurisdicci%F3n&t=2">ley 27.360</a>) impone el deber de adoptar las medidas pertinentes para      
promover el pleno goce de del derecho a la vivienda, y la  !!!!!! - ley-     necesidad de un mayor celo y carácter restrictivo a la decisión que implique su privación.';

echo $textWithAnchors."<hr>";


$parts= preg_split('/(?=<a)|(?<=\/a>)/', $textWithAnchors);



print_r($parts); exit;

foreach ($parts as $part)
   echo "$part\n";


/* error_reporting(E_ALL);
header("Content-Type: text/html;charset=utf-8"); //PARA BUENA VISUALIZACIÓN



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
*/
?>