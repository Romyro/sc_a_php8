<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
include('adodb-paginar.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>

<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;



if($funcion == "armarSql"){
	
	// $tesauro, $libre, $materia, $tribunal, $competencia, $expediente,
	// $partes, $preopinante, $cota, $fecha,
	// $ubica, $libro, $fojas, $norma, $numero, $articulo, $mostrar
	
	$esRespuesta = "";
	
	
	$L = array(); // libre
	$P = array();
	$Tr = array(); // tribunal
	$Te = array(); // tesauro
	
	$instancia = $tribu."%";  
	$numT = "";
	$circunscripcion = "";

	//echo $tribunal; exit;
	//if($tribunal != "0" && $tribunal != "SC"){ //	
	if ($tribunal != "SC" && $tribunal != "CC" && $tribunal != "CT") {	
		$Tr =  explode("_", $tribunal);	
		$instancia = trim(strtoupper($Tr[0])).trim(strtoupper($Tr[1]));
		$numT = trim(strtoupper($Tr[1]));	//echo $numT; exit;
		$cicunscripcion = trim(strtoupper($Tr[2]));
	}
	
	if($tribunal == "0"){}
	
	
	
		
	$sql = "SELECT f.id AS id_fallo, f.fallo, f.relacionados, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, 
			f.magistrados, f.instancia, f.circunscripcion, 
			f.tipo, f.libro, f.fojas, f.ubicacion, f.f_completo, f.escaneado, f.web, ";
			if( $tribu == "SC" ){$sql.= "f.sala, f.competencia, "; }
			//else{$sql.= " "; } 
	$sql.= "s.sumario, s.materia, s.thesauro, s.voces, s.texto, s.origen, ";
	
	if ( $tribu == "SC" ){
		$sql.= "s.idem, s.idem_fecha, s.mantieneF, s.mantieneS, 
				s.voto, s.adhiereV, s.disidente, s.adhiereD, 
				s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA, 
				s.otrovoto, s.adhiereO, ";
	}
	$sql.= "GROUP_CONCAT( 
				CONCAT_WS('#', r.norma, r.descripcion, r.numero, r.articulo, r.tipo, r.inciso, r.ano, r.provincia) 
				SEPARATOR '|') AS normativa "; 

			//r.id AS id_norma, r.norma, r.descripcion, r.numero, r.articulo, r.tipo AS tipo_norma, r.ano, r.inciso, 
			//r.provincia ";
	
	switch ($tribu){ 
		case "SC":
			$sql.= "FROM sc_fallos AS f 
					LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
					LEFT JOIN sc_referencias AS r ON s.sumario = r.sumario ";					
			$sql.= "WHERE s.sumario > 0 ";
					if($numT != ""){$sql.= "AND f.sala LIKE '".$numT."' "; }
			break;
			
		case "JC": $sql = ""; break;
		
		default:
			$sql.= "FROM cc_fallos AS f 
					INNER JOIN cc_sumarios AS s ON f.fallo = s.fallo 
					LEFT JOIN cc_referencias AS r ON s.sumario = r.sumario 
					WHERE s.sumario > 0 
					AND f.instancia LIKE '".$instancia."' ";
					if($circunscripcion != ""){ $sql.= "AND f.circunscripcion LIKE '".$cicunscripcion."' "; }
			break;
	} // switch
	
	
// Competencia - Supema Corte
	if ( $competencia != "" && $tribu == "SC" ) {
		$sql.= "AND f.competencia LIKE '".$competencia."' ";
	} // $competencia != ""
	
	
// Tesauro	
		if( $tesauro != "" ) {	
			$pos = strpos($tesauro,"-");
			if( $pos !== false ) { $Te = explode("-",$tesauro); }
			else { array_push($Te,$tesauro); }				
			
			for ( $i = 0; $i < count($Te); $i++) {
				$sql.= "AND (s.voces LIKE '%".$Te[$i]."%' OR s.thesauro LIKE '%".$Te[$i]."%') " ;
			}				
			// echo $sql; exit;
		}
		
// Libre			
		if($libre != ""){
			
			$pos = strpos($libre, " "); //echo " pos: ".$pos;
			if($pos === false){
				$L[0] = trim($libre); 					
			}else{
				$L = explode(" ",$libre); 
			}
		 			
			for($i = 0; $i < count($L); $i++){
				// Verificar posibles números				
    			if (is_numeric($L[$i])) {
        			//echo var_export($L[$i], true) . " is numeric", PHP_EOL;
					$pos = strpos($L[$i],'.');
					if ($pos === false) { // agregar puntos de miles						
						$auxiliar  = number_format($L[$i], 0, '', '.');
					} else { // sacar puntos de miles
						$auxiliar  = str_replace('.','',$L[$i]);			
					}
					$sql.= "AND (s.texto LIKE '% ".$L[$i]."%' OR s.texto LIKE '% ".$auxiliar."%') ";
					
				} else {
					//echo var_export($L[$i], true) . " is NOT numeric", PHP_EOL;
					$sql.= "AND (s.thesauro LIKE '%".$L[$i]."%' OR s.voces  LIKE '%".$L[$i]."%' 
						    OR s.texto LIKE '%".$L[$i]."%') ";
				} // if
				
			} // for
			
		}

// Partes	
		if($partes != "") {
			$pos = strpos($partes, " ");
			if($pos === false){array_push($P,$partes); }
			else{$P = explode(" ", $partes); }	
			
			//$sql.= "AND(f.actor BINARY '%".$P[0]."%' OR f.demandado LIKE '%".$P[0]."%' OR f.objeto LIKE '%".$P[0]."%') "; 
			for($i = 0; $i < count($P); $i++){
				$sql.= "AND (f.actor LIKE '%".$P[$i]."%' OR f.demandado LIKE '%".$P[$i]."%' OR f.objeto LIKE '%".$P[$i]."%') ";
			} // for			
		}
			
// Materia		
		if($materia != "0") {$sql.= "AND s.materia LIKE '".$materia."' "; }

// Expediente
		if($expediente != "") { //echo gettype($expediente); 
			if ( strtoupper(substr($tribu,0,2)) == "CF" ) { 
				$sql.= "AND f.expediente LIKE '".$expediente."' ";
				$pos = strpos($expediente,"/"); //echo $pos; exit;
				if ( $pos === false ) { $sql.= "OR f.expediente LIKE '".$expediente."/%' "; } 
				else{
					$largo = strlen($expediente);
					$ultimo = substr($expediente, $largo - 1);
					if( $ultimo == '/' ) { $sql.= "OR f.expediente LIKE '".$expediente."%' "; }					
				}
				
			} else {
			
				$pos = strpos($expediente,"-");
				if($pos === false){ 				
					settype($expediente,"integer");
					
					if($expediente < 200000){$sql.= "AND f.expediente LIKE '".$expediente."' "; }
					else{settype($expediente,"string");}
				}
				//echo "<br>".gettype($expediente); 
			

				if( gettype($expediente) == "string"  ){
					//echo "<br>".strlen($expediente);
					//exit;
					$expe_1 = str_replace("-","",$expediente);
					$expe_2 = str_replace("/","",$expe_1);
					//echo "<br>expe_2 ".$expe_2;
					//echo "<br>".strlen($expe_2);
					if(strlen($expe_2) == 11){
						$sql.= "AND (f.expediente LIKE '".$expe_2."' OR f.expediente LIKE '".$expediente."%') ";
					}
					
					if(strlen($expe_2) > 11){
						//echo "<br>".strlen($expe_2);					
						$pos = strpos($expediente,"/");
						if($pos !== false){
							$E_aux = explode("/",$expediente);
							$sql.= "AND (f.expediente LIKE '".$E_aux[0]."' OR f.expediente LIKE '".$expediente."') ";
						} else {
							$sql.= "AND f.expediente LIKE '".$expediente."' ";
						}
						
					}
				} // if( gettype($expediente) == "string"  )				
				 
			} // if ( strtoupper($tribu) == "CF" )			
		
		} // if($expediente != "")
		

// Preopinante		
		if($preopinante != "") {$sql.= "AND f.magistrados LIKE  '".$preopinante."%' "; }

// Fecha	
		if($cota != "0" && $fecha != ""){
			$sql.= "AND f.fecha ".$cota." '".$fecha."' "; 
		}
		
// Ubicacion
		if($ubica != "0" && $libro != ""){
			$sql.= "AND f.libro LIKE '".$ubica.$libro."' ";
			if($fojas != ""){$sql.= "AND f.fojas LIKE '".$fojas."' "; }
		}
		
// Normativa		
		if($norma != "" ){			//echo $norma; exit;
			$pos = strpos($norma,"_");
			if ( $pos === false ) {
			} else {
				$Nor = explode("_",$norma);							
				//$sql.= "AND r.norma LIKE '".$Nor[0]."' ";
				if( $numero != "" ){ 
					$sql.= "AND (";
					$sql.= " s.texto LIKE '%".$Nor[1]." ".$numero."%' ";
					if( strlen($numero) > 3 ){
						$sql.= "OR s.texto LIKE '%".$Nor[1]." ".number_format((int)$numero,0,'','.')."%' ";
					}
					$sql.= ") ";					
					//$sql.= "AND r.numero LIKE '".$numero."' "; 
				} else { 
					$sql.= "AND r.norma LIKE '".$Nor[0]."' ";
				}
				if($articulo != ""){$sql.= "AND r.articulo LIKE '".$articulo."' "; }
			}		
		}
		
		$sql.= "GROUP BY s.sumario 
				ORDER BY f.fecha DESC ";
		
		$sql = trim($sql);
		// echo $sql; exit;
		
		$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
				
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
		$can = $res->RecordCount();
		echo utf8_encode($can."@@".$sql);	exit;		
		 
		 
		 
		 
		 
		 	
		if($can > 0){ 
			//$_SESSION["sqlPpal"] = $sql; 
			//resultar($db,1,$can,$mostrar,$sql);
			//$esRespuesta.= "@@".$sql;
		}
		else {
			$_SESSION["sqlPpal"] = "";
			echo "";
		} 
		//echo $esRespuesta;
		//echo $sql."@@".$can; 
	//	exit;
		/*if($can > 0){
			buscar($db,$sql,"1");	
		}*/
}


function resultar($db,$sql,$next_p,$total,$mostrar){
	$sql = stripslashes($sql); 
	$total = trim($total); //exit;
	//$sql = $_SESSION["sqlPpal"];	
	$pager = new ADODB_Pager($db,$sql,$next_p,$total,$mostrar);
	$pager->showPageLinks = false;
	$pager->linksPerPage = 10;
	$pager->Render($rows=$mostrar);

}


if($funcion=="buscar"){	
	
	resultar($db,$sql,$next_p,$total,$mostrar);
}


if($funcion=="verTextoHtml") {
	// $fallo; $tabla;
	$f_completo = "";
	
	$sql = "SELECT f.f_completo ";
	
	switch (strtolower($tabla)){		
		case "sc": $sql.= "FROM sc_fallos AS f "; break;			
		case "jc": $sql = ""; break;		
		default: $sql.= "FROM cc_fallos AS f "; break;
	} // switch		
	
	$sql.= "WHERE f.fallo LIKE '".$fallo."' ";
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	
	if($can == 1){
		if(isset($res->fields['f_completo'])){$f_completo = $res->fields['f_completo']; } 
	}
	
	echo utf8_encode($f_completo); exit;
	
}



?>