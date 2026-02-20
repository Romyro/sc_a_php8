<?php error_reporting(E_ALL);
header("Content-Type: text/html;charset=utf-8"); //PARA BUENA VISUALIZACIÓN
include("../adodb/adodb.inc.php"); 
include('../Connections/bibli.php');

$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

//$db->debug = true;

?>


<html>


<style>
.resaltado{background-color:#3F9; }
</style>
<body>
</body>

</html>
<?php
/*

$string = 'La resolución que homologa -o no- un convenio de partes relativo a la reparación de daños derivados de la violencia de género resulta inapelable en tanto no puede encuadrarse en el art. 33 de la <a target="_blank" title="ley 26485" href="http://www.saij.gob.ar/26485-nacional-ley-proteccion-integral-para-prevenir-sancionar-erradicar-violencia-contra-mujeres-ambitos-desarrollen-sus-relaciones-interpersonales-lns0005513-2009-03-11/123456789-0abc-defg-g31-55000scanyel">26.485</a> porque no se disponen en ella medidas preventivas de la violencia, su cese o interrupción, y porque dentro del marco del art. 35 de la misma ley, que se refiere a la reparación civil de los daños y perjuicios que reclame la parte damnificada, rigen las normas comunes que determinan la apelabilidad de las resoluciones judiciales.<br>';


//$string = 'Para resolver la compensación económica, en cuanto al enfoque con que se debe resolver, no debe estar exento de la necesaria perspectiva de género. Así, la Ley N° 27.499/18, conocida como Ley Micaela, que impone la capacitación obligatoria en la temática de género y violencia contra las mujeres para todas las personas que se desempeñen en la función pública en todos sus niveles y jerarquías en los poderes Ejecutivo, Legislativo y Judicial, trasunta el compromiso de nuestro país con la capacitación en perspectiva de género y el cumplimiento de las convenciones internacionales en este sentido.';

$string.= '819/15 CARRASCO ESTHER MARIA C/ JUAN CARLOS MONTALDI P/ ALIMENTOS';

$string = 'ALIMENTOS - DEBER DE ASISTENCIA ENTRE CONYUGES - CONYUGE - ENFERMEDADES';



echo '<br>Cadena original<br>'.$string.' <br><hr> <br>';

$V = array("violencia","carlos","819/15","26485","cónyuge");
$V = array("DEBER DE ASISTENCIA ENTRE CONYUGES", "CONYUGE");

//$V = array("CONYUGE");

$ver = resaltarTe($string,$V);

//$ver = resaltar($string,$V,'');
//$ver = subrayar($string, $V);
echo $ver;

*/

function resaltarTe($cadena,$V){
	$C = array();
	// Estamos trando las voces o sea el Tesauro
	$pos = strpos($cadena, '-');
	if($pos !== false){$C = explode(' - ',$cadena); }
	else{array_push($C,$cadena); } // print_r($C);
	
	for($i = 0; $i < count($V); $i++){
		for($j = 0; $j < count($C); $j++){
			if($V[$i] == $C[$j]){
			
				$C[$j] = '<u>'.$C[$j].'</u>';
			
			}
		} // for $j		
	
	} // for $i
	
	$ca = implode(' - ', $C);
	return $ca;
}


$libre = "conyuge 819/15 carlos alimentos";

$tesauro = "DEBER DE ASISTENCIA ENTRE CONYUGES";
//$tesauro = "";
$tribunal = "1CF1";

$ver =  sqlJ($libre, $tesauro, $tribunal);

echo $ver; 

function sqlJ($libre, $tesauro, $tribunal){
 	// $libre, $tesauro, $tribunal
	
	$L = array();
	
	$sql = "SELECT f.id_fallo, f.tribunal, f.fecha, f.numero, f.caratula, f.juez, f.www, f.ubicacion,
			s.id_sumario, s.voces, s.sumario
			FROM cam_fallos AS f, cam_sumarios AS s 
			WHERE f.id_fallo = s.id_fallo ";
	
	if(isset($libre) AND ($libre!="")){
		$libre = trim($libre);
		$pos = strpos($libre, ' ');
		if($pos !== false){$L = explode(' ',$libre); }
		else{array_push($L,$libre); }
		for($i=0; $i < count($L); $i++){
			$sql.= "AND (";
			  $sql.= "f.numero LIKE '%".$L[$i]."%' OR 
			  		  f.caratula LIKE '%".$L[$i]."%' OR 
					  f.juez LIKE '".$L[$i]."%' OR 
					  s.sumario LIKE '%".$L[$i]."%'";
			  if(isset($tesauro) AND ($tesauro == "")){
				  $sql.= "OR s.voces LIKE '%".$L[$i]."%'";
			  } // if(isset($tesauro) AND ($tesauro == "")
			$sql.= ") ";
		} // for $i		
	} // if isset($libre) AND ($libre!="")
	
	if(isset($tesauro) AND ($tesauro!="")){
		$te = explode("-",$tesauro);
		$longT = count($te);		
		for($i=0;$i<$longT;$i++){
			$sql.= " AND (s.voces LIKE '".trim($te[$i])." -%' 
					OR s.voces LIKE '%- ".trim($te[$i])." -%' 
					OR s.voces LIKE '%- ".trim($te[$i])."') ";
			
		}	
	} 
	
	if(isset($tribunal) AND ($tribunal!="")){
		$sql.= "AND f.tribunal LIKE '".$tribunal."' ";
	}
	
	$sql.= "ORDER BY f.fecha DESC "; echo $sql; exit;
	
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	
	echo utf8_encode($sql)."@@".utf8_encode($can);
}


function subrayar($cadena, $V){
	
	$no_permitidas= array ("á","é","í","ó","ú","Á","É","Í","Ó","Ú");
	$permitidas= array ("a","e","i","o","u","A","E","I","O","U");

	for($i=0; $i<count($V); $i++){
		// Pasar a mayúsculas
		$buscar = mb_strtoupper($V[$i], 'UTF-8'); 
		// Sacar acentos
		$buscar = str_replace($no_permitidas, $permitidas ,$buscar);
		
		
		echo $buscar."<br>";
		$reemplazo = '<span class="subraya">'.$buscar.'</span>';
		$cadena = str_ireplace($buscar,$reemplazo,$cadena);
	} // for
	
	return $cadena;
	
}


function quitar_tildes($cadena) {
$no_permitidas= array ("á","é","í","ó","ú","Á","É","Í","Ó","Ú");
$permitidas= array ("a","e","i","o","u","A","E","I","O","U");
$texto = str_replace($no_permitidas, $permitidas ,$cadena);
return $texto;
}

function resaltar($cadena,$V,$color){ 
	// Eliminar vacíos y saltos de lineas
	$cadena = preg_replace('/\s\s+/', ' ', $cadena);	
	
	for($j=0; $j < count($V); $j++){
		
		if(strlen(trim($V[$j])) > 2){				
			
			$pos = strpos($V[$j], '/');
			if ($pos !== false){$V[$j] = str_replace('/','\/',$V[$j]); }
			
			$regex = '/';
			$regex.= '(^|:|;|,|\-|_|\.|\/|\s)'.$V[$j].'([sS]*|:|;|,|\-_|\.|\s)';	
			$regex.= '|'.$V[$j].'[sS:;,\-_]*';
			$regex.= '/i';// echo "<hr>regex/patron: ". $regex."<br>";  
			
			$v1 = "/".trim($V[$j])."/i"; //echo "v1 ".$v1."<br>";
			$v2 = '<span class="resaltado">'.$V[$j].'</span>'; //echo "v2: ". $v2."<br>"; 
			
			// Verificar si la cadena tienes enlaces
			$c = preg_match_all('/(?=<a)|(?<=\/a>)/',$cadena,$estar);
			if($c >1){
				$Cadena = preg_split('/(?=<a)|(?<=\/a>)/', $cadena); //print_r($Cadena); //exit;
				
				for($i=0; $i < count($Cadena); $i++) {
					$anchor = preg_match_all('/(?=<a)|(?<=\/a>)/',$Cadena[$i],$coinciden,PREG_OFFSET_CAPTURE);  					
					if($anchor === 0){echo "<br>Cadena[".$i."]: ".$Cadena[$i]."<br>";
						if(strlen(trim($V[$j])) > 2){							
							$encontrado = preg_match_all($regex,$Cadena[$i],$coincidencias); echo $encontrado."<br>";							
							if($encontrado > 0 ){							
								$v1 = "/".trim($V[$j])."/i"; echo "v1 ".$v1."<br>";
								$v2 = ' <span class="resaltado">'.$V[$j].'</span> '; echo "v2: ". $v2."<br>"; 
								$Cadena[$i] = preg_replace($v1,$v2,$Cadena[$i]); //echo $Cadena[$i]."<hr>";							
							}// if($encontrado)							
						} // if(strlen(trim($V[$j])) > 2)
					} //if($anchor === 0)
				} // for($i=0; $i < count($Cadena); $i++)

				$cadena = implode(" ",$Cadena);				
			}else{		
			
				echo $regex."<br>";
				$encontrado = preg_match_all($regex, $cadena, $coincidencias, PREG_OFFSET_CAPTURE);				
				if($encontrado){
					print "Se han encontrado $encontrado coincidencias.<br>";
					
					foreach($coincidencias[0] as $coincide){
						print "Cadena: '$coincide[0]' - Posición: $coincide[1]<br>";					
						echo 'Reemplazar '.$coincide[0].' con <span style="font-weight:bold;color:#FF6000;">'.$coincide[0].'</span><br>';
					
					//	$v1 = "/".$coincide[0]."/i"; echo "v1 ".$v1."<br>";
					//	$v2 = '<span class="resaltado">'.$coincide[0].'</span>'; echo "v2: ". $v2."<br>"; 
						
						$vi = $coincide[0];
						$v2 = '<span style="font-weight:bold;color:#FF6000;">'.$coincide[0].'</span>';
						
						echo '<hr>'.$cadena."<br>";
						
						$cadena = preg_replace($v1,$v2,$cadena);
					} // foreach				
				} // if{$encontrado)					
				
			} // if($c >1){		
			
		} // (strlen(trim($V[$j])) > 2)
		
	} // ($j=0; $j < count($V); $j++)
	
	// Reemplazar posibles '\/'
	$pos =  strpos($cadena, '\/');
	if ($pos !== false){$cadena = str_replace('\/','/',$cadena); }
	
	return $cadena;
}


function resaltar2($cadena,$V){
	//$cadena = sinacentos($cadena);
	$cadena = strtoupper($cadena);
	$cadena = str_replace(chr(ord('ñ')),'Ñ',$cadena);
	$S = array(":",";",",",".","?","!"); //$S=signos de puntuacion
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],$S[$i].' ',$cadena); }
	$S = array("-","_"); //$S=signos separados por espacios antes y despues
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],' '.$S[$i].' ',$cadena); }		
	$cadena = trim($cadena);
	//echo $cadena."<br>"; 
	//$V = explode(" ",$V);
	$L = count($V); 
	for($j=0;$j<$L;$j++){
		if(strlen($V[$j])>2){
			$vj = strtoupper($V[$j]); //pasar a mayúsculas
			$vj = trim($vj);
			$vj = str_replace(chr(ord('ñ')),'Ñ',$vj);
			//echo "<hr>vj:".$vj."<br>"; //exit;
			$patron = '/';
			$patron.= '(^|:|;|,|\-|_|\.|\s)'.$vj.'([sS]*|:|;|,|\-_|\.|\s)';		
			$patron.= '|'.$vj.'[sS:;,\-_]*$';
			$patron.= '/i';
			//echo "Patron: ".$patron."<br>";
			$encontrado = preg_match_all($patron,$cadena,$coincidencias,PREG_OFFSET_CAPTURE);
			//echo "<br>encontrado: ".$encontrado."<br>";
			if($encontrado){
				//print "Se han encontrado $encontrado coincidencias.<br>";
				foreach($coincidencias[0] as $coincide){
					//print "Cadena: '$coincide[0]' - Posición: $coincide[1]<br>";					
					//echo 'Reemplazar '.$coincide[0].' con <span style="font-weight:bold;color:#FF6000;">'.$coincide[0].'</span><br>';
					$v1 = "/".$coincide[0]."/";
					$v2 = ' <span class="resaltado">'.$coincide[0].'</span>';
					$cadena = preg_replace($v1,$v2,$cadena);
				}
				//print "<pre>"; print_r($coincidencias); print "</pre>\n";
			}//else{print "No se han encontrado coincidencias.<br>"; }						
		}//if(strlen($V[$j])>2)
	}//for
	//echo implode(" ",$V).'<br><br>';
	//echo $cadena; 
	return $cadena;
}
?>