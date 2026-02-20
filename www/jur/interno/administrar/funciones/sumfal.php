<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../../adodb/adodb.inc.php');
include('../../../../Connections/bibli.php');
include('sumfal.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>



<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;

if ( $funcion == "verFal" ){
	
	$sale = ""; 
	
	$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.magistrados,  
			f.instancia, f.circunscripcion, f.tipo, f.libro, f.fojas, 
			f.ubicacion, f.f_completo, f.web, f.sala, f.competencia, 
			s.sumario, s.materia, s.voces, s.texto, s.mantieneF, s.mantieneS 
			FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE f.fallo LIKE '".$fallo."' ";	
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 
	
	if ( $can > 0 ){
		$sale.= registros($db,$res,$can,"verFS");		
	}
	
	echo utf8_encode($sale);
}

/*
if ( $funcion == "verSum" ){
	
	$sale = ""; 
	
	$sql = "SELECT s.fallo, s.sumario, s.materia, s.voces, s.texto ";
	
	switch (strtoupper($tabla)){
		case "SC": 
			$sql.= ", s.mantieneF, s.mantieneS, 
					  s.voto, s.adhiereV, s.disidente, s.adhiereD, 
					  s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA,
					  s.otrovoto, s.adhiereO 
					  FROM sc_sumarios AS s "; 
		break; 
		case "JC": 
			$sql = ""; 
		break;		
		default: 
			$sql.= "FROM cc_sumarios AS s ";	
		break;
	} // switch	
	
	$sql.= "WHERE s.fallo LIKE '".$fallo."' ";	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); // echo "<br>".$sql."<br>".$can; exit; 
	
	if ( $can > 0 ){
		$sale.= registros($db,$res,$can,"verSum");		
	}
	
	echo utf8_encode($sale);
}

*/


/*
if ( $funcion == "verSumFal" ){
	// $tabla, $fallo, $tabla
	
	$todo = $www = "";
	$laCausa = $losSumarios = "";
		
	$sql = "SELECT f.id AS id_fallo, f.fallo, f.relacionados, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, 
			f.magistrados, f.instancia, f.circunscripcion, f.tipo, f.libro, f.fojas, f.ubicacion, f.f_completo, f.web ";			
			
	if( strtoupper($tabla) == "SC" ){$sql.= ", f.sala "; }
		
	//$sql.= "s.sumario, s.materia, s.thesauro, s.voces, s.texto, s.origen "; 	
	
	switch (strtoupper($tabla)){
		case "SC": 
			$sql.= "FROM sc_fallos AS f ";
			//$sql.= "LEFT JOIN sc_sumarios AS s "; break;							
		break;			
		case "JC": $sql = ""; break;		
		default:
			$sql.= "FROM cc_fallos AS f ";			
			//$sql.= "LEFT JOIN cc_sumarios AS s ";
			break;
	} // switch
	
	$sql.= "WHERE f.fallo  LIKE '".$fallo."' "; 
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); 
	
	if ( $can > 0 ) {
		
		if(isset($res->fields['web'])){
			$www = $res->fields['web']; 
			$valida = webSegura($www);
			if($valida != ""){$web = $valida; }
		
		}	//echo $www; exit;
					
		
		
		$laCausaweb = registros($db,$res,$can,"causaAparte");
		
		
		$CW = explode("@@", $laCausaweb);
		$laCausa = $CW[0];
		$www = $CW[1]; 
		
		$sql2 = "SELECT s.sumario, s.materia, s.thesauro, s.voces, s.texto, s.origen ";		
		switch (strtoupper($tabla)){
			case "SC": $sql2.= "FROM sc_sumarios AS s "; break;												
			case "JC": $sql2 = ""; break;		
			default: $sq2l.= "FROM cc_sumarios AS s "; break;
		} // switch
		$sql2.= "WHERE s.fallo LIKE '".$fallo."' "; 
		$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
		$can2 = $res2->RecordCount(); 	
		if ( $can2 > 0 ) {
			$losSumarios = registros($db,$res2,$can2,"sumsAparte");
		}
		
		
	} // ( $can > 0 ) 
	
	echo utf8_encode($laCausa."@@".$losSumarios."@@".$www);
	
}

*/
/*
if($funcion == "losIdems") {	
	// $tabla, $fallo, $sumario, $xpediente, $accion
	// $accion = "idems" o "externo"	
	$idems = "";
	
	$sql = "SELECT f.id AS id_fallo, f.fallo, f.relacionados, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, 
			f.magistrados, f.instancia, f.circunscripcion, f.tipo, f.libro, f.fojas, f.ubicacion, f.f_completo, f.web, ";			
			if( strtoupper($tabla) == "SC" ){$sql.= "f.sala, "; }
			
	$sql.= "s.sumario, s.materia, s.thesauro, s.voces, s.texto, s.origen "; 	
	
	switch (strtoupper($tabla)){
		case "SC":
			$sql.= "FROM sc_fallos AS f 
					LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo ";								
			break;
			
		case "JC": $sql = ""; break;
		
		default:
			$sql.= "FROM cc_fallos AS f 
					LEFT JOIN cc_sumarios AS s ON f.fallo = s.fallo ";
			break;
	} // switch
	
	$sql.= "WHERE f.fallo  LIKE '".$fallo."' "; 
	//if( $sumario != "") { $sql.= "AND s.sumario LIKE '".$sumario."' "; }
	if( isset($expediente) AND $expediente != "") { $sql.= "AND f.expediente LIKE '".$expediente."' "; }
		
	//$sql.= "GROUP BY s.sumario ";
	//$sql.= "ORDER BY f.fecha DESC ";
	
	//echo $sql; exit;
		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); 
	
	if ( $can > 0 ) {
		$idems = registros($db,$res,$can,$accion);
	} // $can > 0
	
	echo utf8_encode($idems);
	
	
}

*/
?>