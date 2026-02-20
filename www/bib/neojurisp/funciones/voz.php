<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
include('voz.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>

<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;


if ($funcion == "buscarVoz"){
	//$voz, $tabla, $materia, $juez, $asociadas
	$sale = "";
	
	$A = array(); // voces asociadas
	if ( trim($asociadas) != "" ){
		$pos = strpos($asociadas, "-");
			if ( $pos === false ) { array_push($A,trim($asociadas)); }
			else { $A = explode("-",$asociadas); } 
	}	
		
	if ( $tabla == "sc" ) { 		
		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, f.magistrados, f.instancia, f.sala, f.tipo, 
				f.libro, f.fojas, f.web, s.sumario, s.materia, s.voces, s.texto
				FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE ( s.voces LIKE '".$voz."' 
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."') ";
		if ( $materia != "" ){ $sql.= "AND s.materia LIKE '".$materia."' "; }
		if ( $juez != "" ){ $sql.= "AND f.magistrados LIKE '".$juez."%' "; }
		// voces asociadas
		if ( count($A) > 0 ){
			for ( $i = 0; $i < count($A); $i++ ) {
				$aso = trim($A[$i]);
				$sql.= "AND (
							s.voces LIKE '".$aso."' 
							OR s.voces LIKE '".$aso." -%' 
							OR s.voces LIKE '%- ".$aso." -%' 
							OR s.voces LIKE '%- ".$aso."') ";				
			} // for
		}				  
		$sql.= "ORDER BY f.fecha DESC"; //echo $sql; exit;
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	//echo "<br>".$sql."<br>".$can; exit;
	$sale.= 'Coincidencias: '.$can."@@";
	if ( $can > 0 ) {
		$sale.= registros($db,$res,$can,$tabla,"buscarVoz");
	} 
	echo utf8_encode($sale);	

	
}

if ($funcion == "lasMaterias"){
	//$voz, $tabla, $maeria, $juez, $asociadas
	$sale = "";
	
	$A = array(); // voces asociadas
	if ( trim($asociadas) != "" ){
		$pos = strpos($asociadas, "-");
			if ( $pos === false ) { array_push($A,trim($asociadas)); }
			else { $A = explode("-",$asociadas); } 
	}	
	
	if ( $tabla == "sc" ) { 		
		$sql = "SELECT s.materia, COUNT(s.sumario) AS cS
				FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE s.materia NOT LIKE '' 				
				AND (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."') ";
		if( $materia != "" ) { $sql.= "AND s.materia LIKE '".$materia."%' "; }
		if( $juez != "" ) { $sql.= "AND f.magistrados LIKE '".$juez."%' "; }
		// voces asociadas
		if ( count($A) > 0 ){
			for ( $i = 0; $i < count($A); $i++ ) {
				$aso = trim($A[$i]);
				$sql.= "AND (
							s.voces LIKE '".$aso."' 
							OR s.voces LIKE '".$aso." -%' 
							OR s.voces LIKE '%- ".$aso." -%' 
							OR s.voces LIKE '%- ".$aso."') ";				
			} // for
		}			
		$sql.= "GROUP BY s.materia
				ORDER BY s.materia ASC";
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	//echo "<br>".$sql."<br>".$can; exit;
	if ( $can > 0 ) { 
		
			$sale.= registros($db,$res,$can,$tabla,"lasMaterias");
		
	} // ( $can > 0 )
	echo utf8_encode($sale);	

	
}


if ($funcion == "losPreopinantes"){
	//$voz, $tabla, $maeria, $juez, $asociadas
	$sale = "";
	
	$A = array(); // voces asociadas
	if ( trim($asociadas) != "" ){
		$pos = strpos($asociadas, "-");
			if ( $pos === false ) { array_push($A,trim($asociadas)); }
			else { $A = explode("-",$asociadas); } 
	}	
	
	if ( $tabla == "sc" ) { 		
		
		$sql = "SELECT f.fallo, f.magistrados
				FROM sc_fallos AS f 
    		    LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 

				WHERE (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."'
				)";
		
		if( $materia != "" ) { $sql.= "AND s.materia LIKE '".$materia."%' "; }
		if( $juez != "" ) { $sql.= "AND f.magistrados LIKE '".$juez."%' "; }		
		// voces asociadas
		if ( count($A) > 0 ){
			for ( $i = 0; $i < count($A); $i++ ) {
				$aso = trim($A[$i]);
				$sql.= "AND (
							s.voces LIKE '".$aso."' 
							OR s.voces LIKE '".$aso." -%' 
							OR s.voces LIKE '%- ".$aso." -%' 
							OR s.voces LIKE '%- ".$aso."') ";				
			} // for
		}			
		
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	//echo "<br>".$sql."<br>".$can; exit;
	if ( $can > 0 ) { 
		
			$sale.= registros($db,$res,$can,$tabla,"losPreopinantes");
		
	} // ( $can > 0 )
	echo utf8_encode($sale);	
}



if ($funcion == "losAaaa"){
	
	//$voz, $tabla, $maeria, $juez, $asociadas
	$sale = "";
	/*
	$A = array(); // voces asociadas
	if ( trim($asociadas) != "" ){
		$pos = strpos($asociadas, "-");
			if ( $pos === false ) { array_push($A,trim($asociadas)); }
			else { $A = explode("-",$asociadas); } 
	}	
	*/
	if ( $tabla == "sc" ) { 		
		
		$sql = "SELECT YEAR(f.fecha) AS aaaa, COUNT(f.fallo) AS cF 
				FROM sc_fallos AS f 
    		    LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 

				WHERE (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."'
				) 
				GROUP BY YEAR(f.fecha) 
				ORDER BY YEAR(f.fecha) DESC";
		
		//if( $materia != "" ) { $sql.= "AND s.materia LIKE '".$materia."%' "; }
		//if( $juez != "" ) { $sql.= "AND f.magistrados LIKE '".$juez."%' "; }		
		// voces asociadas
		/*if ( count($A) > 0 ){
			for ( $i = 0; $i < count($A); $i++ ) {
				$aso = trim($A[$i]);
				$sql.= "AND (
							s.voces LIKE '".$aso."' 
							OR s.voces LIKE '".$aso." -%' 
							OR s.voces LIKE '%- ".$aso." -%' 
							OR s.voces LIKE '%- ".$aso."') ";				
			} // for
		}	*/		
		
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	//echo "<br>".$sql."<br>".$can; exit;
	if ( $can > 0 ) { 
		
			$sale.= armarTabla ($db, $res, $can );
		
	} // ( $can > 0 )
	
	
	
	
	
	echo utf8_encode($sale);	
}


function armarTabla ($db, $rs, $ca ) {
	
	//Dibujar tabla
	
	//echo $ca; exit;
	
	
	$A = array();
	while (!$rs->EOF) {	
		$aaaa = $cF = 0; 
		if(isset($rs->fields['aaaa'])){$aaaa = $rs->fields['aaaa']; }
		if(isset($rs->fields['cF'])){$cF = $rs->fields['cF']; }	
		$valor = $aaaa." (".$cF.")";	
		array_push($A, $valor);
		$rs->MoveNext();	
	} // while
	
	//echo count($A); exit;
	
	$tabla = "";	
	$columnas = 3;
	$filas = ceil($ca / $columnas); 
	$fil = "";
	$i = 0;
	
	
		
	
	$fil = '<tr>';
		for ($i = 0; $i < $columnas; $i++ ){
			$aa = "";
			if(  $i < count($A) ){ 
				
				$aa = '<a href="#" >'.$A[$i].'</a>';
			}
			$fil.= '<td>'.$aa.'</td>';
		}
	$fil.= '</tr>';
	

	for ($fi = 1; $fi < $filas; $fi++ ) {		
			
		$fil.= '<tr>';
		
		for ( $j = 0; $j < $columnas; $j++ ){
			$aa = "";					
			if( $i < count($A) ){ 
				//$aa = '<input type="checkbox" id="'.substr($A[$i], 0, 4).'" name="'.substr($A[$i], 0, 4).'" value="'.substr($A[$i], 0, 4).'" checked>'." ".$A[$i]; 
				$aa = '<a href="#" >'.$A[$i].'</a>';
			}
			$fil.= '<td>'.$aa.'</td>';
			$i++;
		}
						
		$fil.= '</tr>';
	} // for
		
	
	return '<table>'.$fil.'</table>'; 	

}



//if( $funcion == "buscarMaterias" ){

/*	//$voz, $tabla
function buscarMaterias($db,$voz,$fallo,$tabla) {
	$sale_m = "";
	if ( $tabla == "sc" ) { 
				
		$sql = "SELECT s.materia, COUNT(s.sumario) AS cS
				FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE s.materia NOT LIKE '' 
				AND f.fallo NOT LIKE '".$fallo."'
				AND (
					s.thesauro LIKE '".$voz." -%' 
					OR s.thesauro LIKE '%- ".$voz." -%' 
					OR s.thesauro LIKE '%- ".$voz."'					
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."') 
				GROUP BY s.materia
				ORDER BY s.materia ASC";
				
	} // ( $tabla == "sc" )
	//return $sql; exit;
	
	
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	if ( $can > 0 ) { 
		$Ma = registros($db,$res,$can,$tabla,"buscarMaterias");
		//print_r($Ma);exit;
		for ($i=0; $i < count($Ma); $i++){
			$MC = explode("|",$Ma[$i]); //print_r($MC); exit;
			$sale_m.= '<a href="javascript:void(0)" onclick="buscarVozMat(\''.$voz.'\',\''.$MC[0].'\',\''.$tabla.'\')">'.$MC[0].' ('.$MC[1].')</a>';
		}//for
	} // ( $can > 0 )
	//echo utf8_encode($sale);	
	return $sale_m;
}

*/

if ($funcion == "lasAsociadas"){
	//$voz, $tabla, $maeria, $juez, $asociadas
	$sale = $all_voz = "";
	$V = $Vo = array();
	
	$A = array(); // voces asociadas
	if ( trim($asociadas) != "" ){
		$pos = strpos($asociadas, "-");
			if ( $pos === false ) { array_push($A,trim($asociadas)); }
			else { $A = explode("-",$asociadas); } 
	}	
		
	if ( $tabla == "sc" ) { 		
		
		$sql = "SELECT GROUP_CONCAT(s.voces SEPARATOR ' - ') AS all_voz 

				FROM sc_fallos AS f 
    		    LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 

				WHERE (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."'
				)";
		
		if( $materia != "" ) { $sql.= "AND s.materia LIKE '".$materia."%' "; }
		if( $juez != "" ) { $sql.= "AND f.magistrados LIKE '".$juez."%' "; }	
		// voces asociadas
		if ( count($A) > 0 ){
			for ( $i = 0; $i < count($A); $i++ ) {
				$aso = trim($A[$i]);
				$sql.= "AND (
							s.voces LIKE '".$aso."' 
							OR s.voces LIKE '".$aso." -%' 
							OR s.voces LIKE '%- ".$aso." -%' 
							OR s.voces LIKE '%- ".$aso."') ";				
			} // for
		}				
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	//echo "<br>".$sql."<br>".$can; exit;
	if ( $can == 1 ) { 
		$all_voz = $res->fields['all_voz'];
		$Aux = explode(" - ", $all_voz);
		$long = count($Aux);
		for ( $i = 0; $i < $long; $i++ ) {
			$v = trim($Aux[$i]);
			
			if ( $v != $voz ) { 
				if ( !in_array($v, $A) ) { array_push($V,$v); }
			}
						
		} // for
		//sort($V);	
		$Vo = array_count_values($V);
		
		foreach ($Vo as $vo => $val) {		
			$sale.= '<a class="panel_enlace" href="javascript:void(0)" onclick="filtraAsociada(\''.$tabla.'\',\''.$vo.'\')" >'.$vo.' ( '.$val.' )</a>';		
		}
		
	} // ( $can > 0 )
	echo utf8_encode($sale);	
}

?>