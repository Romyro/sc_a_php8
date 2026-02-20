<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
include('voces.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>

<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;



if ($funcion == "losSumarios"){
	//$voz, $tabla, $materia, $juez, $disidente, $asociadas, $aaaa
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
		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, f.magistrados, f.instancia, f.sala, f.tipo, 
				f.libro, f.fojas, f.web, s.sumario, s.materia, s.voces, s.texto, 
				s.disidente, s.ampliatorio, s.otrovoto, s.minoria, s.adhiere 
				FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE ( s.voces LIKE '".$voz."' 
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."') ";
		/*			
		if ( $materia != "" ){ $sql.= "AND s.materia LIKE '".$materia."' "; }
		if ( $juez != "" ){ $sql.= "AND f.magistrados LIKE '".$juez."%' "; }
		if ( $disidente != "" ){ $sql.= "AND s.disidente LIKE '%".$disidente."%' "; }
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
		// año	
		if ( $aaaa != "" ){ $sql.= "AND YEAR(f.fecha) = '".$aaaa."' "; }	
		*/
		$sql.= buscarBase($materia, $juez, $disidente, $ampliatorio, $asociadas, $aaaa);			  
		$sql.= "ORDER BY f.fecha DESC"; //echo $sql; exit;
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); // echo "<br>".$sql."<br>".$can; exit;
	$sale.= 'Coincidencias: '.$can."@@";
	if ( $can > 0 ) { $sale.= registros($db,$res,$can,$tabla,"losSumarios"); } 
	echo utf8_encode($sale);		
}



if ($funcion == "lasMaterias"){
	//$voz, $tabla, $maeria, $juez, $disidente,  $asociadas, $aaaa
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
		$sql = "SELECT s.materia, COUNT(s.sumario) AS cS
				FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE s.materia NOT LIKE '' 				
				AND (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."') ";
		/*
		if( $materia != "" ) { $sql.= "AND s.materia LIKE '".$materia."%' "; }
		if( $juez != "" ) { $sql.= "AND f.magistrados LIKE '".$juez."%' "; }
		if ( $disidente != "" ){ $sql.= "AND s.disidente LIKE '%".$disidente."%' "; }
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
		// año	
		if ( $aaaa != "" ){ $sql.= "AND YEAR(f.fecha) = '".$aaaa."' "; }	
		*/
		$sql.= buscarBase($materia, $juez, $disidente, $ampliatorio, $asociadas, $aaaa);					
		$sql.= "GROUP BY s.materia
				ORDER BY s.materia ASC";
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	$sale = $can."@@";
	if ( $can > 0 ) { $sale.= registros($db,$res,$can,$tabla,"lasMaterias"); } 
	echo utf8_encode($sale);		
}



function buscarBase($materia, $juez, $disidente, $ampliatorio, $asociadas, $aaaa){
	
	$base = "";
	
	$A = array(); // voces asociadas
	if ( trim($asociadas) != "" ){
		$pos = strpos($asociadas, "-");
		if ( $pos === false ) { array_push($A,trim($asociadas)); }
		else { $A = explode("-",$asociadas); } 
	}	
	
	if ( $materia != "" ) { $base.= "AND s.materia LIKE '".$materia."%' "; }
	if ( $juez != "" ) { $base.= "AND f.magistrados LIKE '".$juez."%' "; }	
	if ( $disidente != "" ){ $base.= "AND s.disidente LIKE '%".$disidente."%' "; }		
	//if ( $ampliatorio != "" ){ $base.= "AND s.disidente LIKE '%".$disidente."%' "; }	
	// voces asociadas
	if ( count($A) > 0 ){
		for ( $i = 0; $i < count($A); $i++ ) {
			$aso = trim($A[$i]);
			$base.= "AND (
						s.voces LIKE '".$aso."' 
						OR s.voces LIKE '".$aso." -%' 
						OR s.voces LIKE '%- ".$aso." -%' 
						OR s.voces LIKE '%- ".$aso."') ";				
		} // for
	}
	// año	
	if ( $aaaa != "" ){ $base.= "AND YEAR(f.fecha) = ".$aaaa." "; }		
	
	return $base;
}



if ($funcion == "losVotos"){
	//$voz, $tabla, $maeria, $juez, $disidente, $ampliatorio, $asociadas, $aaaa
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
		
		$sql = "SELECT f.fallo, f.magistrados, 
				s.voto, s.disidente, s.ampliatorio, 
				s.otrovoto, s.minoria, s.adhiere
				FROM sc_fallos AS f 
    		    LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 

				WHERE (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."'
				)";
		
/*
		if ( $materia != "" ) { $sql.= "AND s.materia LIKE '".$materia."%' "; }
		if ( $juez != "" ) { $sql.= "AND f.magistrados LIKE '".$juez."%' "; }	
		if ( $disidente != "" ){ $sql.= "AND s.disidente LIKE '%".$disidente."%' "; }		
		//if ( $ampliatorio != "" ){ $sql.= "AND s.disidente LIKE '%".$disidente."%' "; }	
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
		// año	
		if ( $aaaa != "" ){ $sql.= "AND YEAR(f.fecha) = ".$aaaa." "; }		
		
*/		
		$sql.= buscarBase($materia, $juez, $disidente, $ampliatorio, $asociadas, $aaaa);	
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".utf8_encode($sql)."<br>".$can; exit;
	$sale = $can."@@";
	if ( $can > 0 ) { $sale.= registros($db,$res,$can,$tabla,"losVotos"); }			
	echo utf8_encode($sale);	
	
}




/*
if ($funcion == "losPreopinantes"){
	//$voz, $tabla, $maeria, $juez, $disidente, $asociadas, $aaaa
	$sale = "";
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
		
		$sql.= buscarBase($materia, $juez, $disidente, $ampliatorio, $asociadas, $aaaa);			
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); echo "<br>".utf8_encode($sql)."<br>".$can; exit;
	$sale = $can."@@";
	if ( $can > 0 ) { $sale.= registros($db,$res,$can,$tabla,"losPreopinantes"); }			
	echo utf8_encode($sale);	
}



if ($funcion == "losDisidentes"){
	//$voz, $tabla, $maeria, $juez, $disidente, $asociadas, $aaaa
	$sale = 0;
	
	$A = array(); // voces asociadas
	if ( trim($asociadas) != "" ){
		$pos = strpos($asociadas, "-");
			if ( $pos === false ) { array_push($A,trim($asociadas)); }
			else { $A = explode("-",$asociadas); } 
	}	
	
	if ( $tabla == "sc" ) { 		
		
		$sql = "SELECT GROUP_CONCAT(s.disidente SEPARATOR ' - ') AS all_disidente
				FROM sc_fallos AS f 
    		    LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 

				WHERE (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."'
				) 
				AND s.disidente NOT LIKE '' ";
						
		if ( $materia != "" ) { $sql.= "AND s.materia LIKE '".$materia."%' "; }
		if ( $juez != "" ) { $sql.= "AND f.magistrados LIKE '".$juez."%' "; }
		if ( $disidente != "" ){ $sql.= "AND s.disidente LIKE '%".$disidente."%' "; }		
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
		// año	
		if ( $aaaa != "" ){ $sql.= "AND YEAR(f.fecha) = ".$aaaa." "; }			
		
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();  //echo "<br>".$sql."<br>".$can; exit;
	$all_disidente = "";
	
	if ( $can > 0 ) { 
		if(isset($res->fields['all_disidente'])){$all_disidente = $res->fields['all_disidente']; }
		
		if($all_disidente != "" ){$sale = registros($db,$res,$can,$tabla,"losDisidentes"); }
		else{ $sale = "0@@ "; }
	}
	
	echo utf8_encode($sale);	
}
*/

if ($funcion == "lasAsociadas"){
	//$voz, $tabla, $maeria, $juez, $disidente, $asociadas, $aaaa
	$sale = $all_voz = "";
	$V = $Vo = array();
	/*
	$A = array(); // voces asociadas
	if ( trim($asociadas) != "" ){
		$pos = strpos($asociadas, "-");
			if ( $pos === false ) { array_push($A,trim($asociadas)); }
			else { $A = explode("-",$asociadas); } 
	}	
	*/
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
		/*
		if( $materia != "" ) { $sql.= "AND s.materia LIKE '".$materia."%' "; }
		if( $juez != "" ) { $sql.= "AND f.magistrados LIKE '".$juez."%' "; }	
		if ( $disidente != "" ){ $sql.= "AND s.disidente LIKE '%".$disidente."%' "; }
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
		// año	
		if ( $aaaa != "" ){ $sql.= "AND YEAR(f.fecha) = '".$aaaa."' "; }	
		*/
		$sql.= buscarBase($materia, $juez, $disidente, $ampliatorio, $asociadas, $aaaa);							
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	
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
		sort($V);	
		$Vo = array_count_values($V);// echo count($Vo); exit;
		$sale = count($Vo)."@@";
		foreach ($Vo as $vo => $val) {		
			$sale.= '<a class="panel_enlace" href="javascript:void(0)" onclick="filtraAsociada(\''.$tabla.'\',\''.$vo.'\')" >'.$vo.' ( '.$val.' )</a>';		
		}
		
	} // ( $can > 0 )
	echo utf8_encode($sale);	
}


if ($funcion == "losAaaa"){
	
	//$voz, $tabla, $maeria, $juez, $disidente, $asociadas, $aaaa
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
				) ";
		
		/*
		if ( $materia != "" ) { $sql.= "AND s.materia LIKE '".$materia."%' "; }
		if ( $juez != "" ) { $sql.= "AND f.magistrados LIKE '".$juez."%' "; }
		if ( $disidente != "" ){ $sql.= "AND s.disidente LIKE '%".$disidente."%' "; }		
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
		// año	
		if ( $aaaa != "" ){ $sql.= "AND YEAR(f.fecha) = '".$aaaa."' "; }					
		*/
		$sql.= buscarBase($materia, $juez, $disidente, $ampliatorio, $asociadas, $aaaa);	
		$sql.= "GROUP BY YEAR(f.fecha) 
				ORDER BY YEAR(f.fecha) DESC";
		
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	//echo "<br>".$sql."<br>".$can; exit;
	if ( $can > 0 ) { 		
			$sale.= armarTabla ($db, $res, $can, $tabla );		
	} // ( $can > 0 )	
	
	echo utf8_encode($sale);	
}



if ($funcion == "lasCausas"){
	
	//$voz, $tabla, $maeria, $juez, $disidente, $asociadas, $aaaa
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
		
		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, f.magistrados, 
				f.tipo, f.libro, f.fojas, f.f_completo, f.web, Count(s.sumario) 
				FROM sc_fallos AS f 
    		    LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."'
				) ";
		
		/*
		if( $materia != "" ) { $sql.= "AND s.materia LIKE '".$materia."%' "; }
		if( $juez != "" ) { $sql.= "AND f.magistrados LIKE '".$juez."%' "; }	
		if ( $disidente != "" ){ $sql.= "AND s.disidente LIKE '%".$disidente."%' "; }	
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
		// año	
		if ( $aaaa != "" ){ $sql.= "AND YEAR(f.fecha) = '".$aaaa."' "; }					
		*/
		$sql.= buscarBase($materia, $juez, $disidente, $ampliatorio, $asociadas, $aaaa);	
		$sql.= "GROUP BY f.fallo  
				ORDER BY f.fecha DESC";
		
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	// echo "<br>".$sql."<br>".$can; exit;
	$sale = $can."@@";
	if ( $can > 0 ) { 		
			$sale.= registros($db,$res,$can,$tabla,"lasCausas");					
	} // ( $can > 0 )	
	
	echo utf8_encode($sale);	
}




function armarTabla ($db, $rs, $ca, $tabla ) {
	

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
	
	//$tabla = "";	
	$columnas = 3;
	$filas = ceil($ca / $columnas); 
	$fil = "";
	$i = 0;
			
	
	$fil = '<tr>';
		for ($i = 0; $i < $columnas; $i++ ){
			$aa = "";
			if(  $i < count($A) ){ 
				
				$aa = '<a class="panel_aaaa" href="javascript:void(0)" onclick="filtraAaaa(\''.$tabla.'\',\''.substr($A[$i], 0, 4).'\')" >'.$A[$i].'</a>';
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
				$aa = '<a class="panel_aaaa" href="javascript:void(0)" onclick="filtraAaaa(\''.$tabla.'\',\''.substr($A[$i], 0, 4).'\')">'.$A[$i].'</a>';
			}
			$fil.= '<td>'.$aa.'</td>';
			$i++;
		}
						
		$fil.= '</tr>';
	} // for		
	
	return '<table>'.$fil.'</table>'; 	
}


if ( $funcion == "buscaCausa" ) {
	//$voz, $tabla, $fallo;
	$sale = "";	
	
	if ( $tabla == "sc" ) { 		
		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, f.magistrados, f.instancia, f.sala, f.tipo, 
				f.libro, f.fojas, f.web
				FROM sc_fallos AS f 				
				WHERE f.fallo LIKE '".$fallo."' ";
	} // ( $tabla == "sc" )	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());			
	$can = $res->RecordCount(); //e cho "<br>".$sql."<br>".$can; exit;
	
	if ( $can == 1 ) { 
		$sale.= registros($db,$res,$can,$tabla,"buscaCausaF"); 
		$sql2 = "SELECT s.sumario, s.materia, s.voces, s.texto
				FROM sc_sumarios AS s 
				WHERE s.fallo LIKE '".$fallo."' ";
		$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());			
		$can2 = $res2->RecordCount(); //echo "<br>".$sql2."<br>".$can2; exit;			
		$sale.= '<div>Sumarios: '.$can2.'</div>@@';
		if ( $can2 > 0 ) {
			$sale.= registros($db,$res2,$can2,$tabla,"buscaCausaS"); 	
		} // $can2 > 0
		
		
	} // $can == 1
	echo utf8_encode($sale);	
	
}

/*
*/
/*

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

/*
*/

if($funcion == "sc_jueces"){
	$msg = "";
	$subidos = 0;
	
	//$sql = "TRUNCATE TABLE sc_jueces";
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
	
		
	$sql = "SELECT GROUP_CONCAT(f.magistrados SEPARATOR ' - ') AS jue 
			FROM sc_fallos AS f ";
					
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	if ( $can == 1 ){
		$jue = $res->fields['jue'];
		$J = explode("-",$jue);
		$lo = count($J);
		
		for ( $i = 0; $i < $lo; $i++ ) {
			$j = $can2 = 0;
			$j = trim($J[$i]);
			$j =  addslashes($j);
			
			
			$sql2 = "SELECT * FROM sc_jueces WHERE sc_jueces.juez LIKE '".$j."' ";
			$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
			$can2 = $res2->RecordCount();
			
			//echo $sql2." - ". $can2; //exit;
			if ( $can2 == 0 ) {
				$sql3 = "INSERT INTO sc_jueces (juez) VALUES('$j')"; //echo $sql3; exit;
				$res3 = $db->Execute($sql3) or die("Error: $sql. " . $db->ErrorMsg());
				$afe = $db->Affected_Rows();
				if ( $afe == 0 ) { $msg.= '<br>Pos.: '.$i.' - Juez: '.$j; }	
				if ( $afe == 1 ) { $subidos++; }
				
				
			} // if
			
		} // for
		
	} // if
	
	if ( $msg != "") { $msg = "<br>ERROR al intentar grabar".$msg; }
	echo "Subidos: ".$subidos.$msg;

}


if($funcion == "esPrueba"){
	//echo "hola"; 
	$V = array();
	$msg = "";
	$subidos = 0;
	
	//$sql = "TRUNCATE TABLE sc_voces";
	//$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
	
	$sql = "SELECT GROUP_CONCAT(s.voces SEPARATOR '-') AS vo 
			FROM sc_sumarios AS s 
			WHERE s.sumario >= 40000
			AND s.sumario < 45000";
	//WHERE s.sumario < 10000";
					
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	if($can == 1 ){
		$vo = $res->fields['vo']; 
		$vo = trim($vo);
		$vo = str_replace(' -', '-', $vo);	
		$vo = str_replace('- ', '-', $vo);	
		
		//echo $vo; exit;
		$Vo = explode("-",$vo); //print_r($Vo); exit;
		$lo = count($Vo);
		for ( $i = 0; $i < $lo; $i++ ) {
			$afe = $can2 = 0;
			$v = trim($Vo[$i]);
			//$sql2 = "SELECT * FROM sc_voces WHERE sc_voces.voz LIKE '".$v."' ";
//			$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
//			$can2 = $res2->RecordCount();
			
			//echo $sql2." - ". $can2; //exit;
			//if ( $can2 == 0 ) {
				
				$sql3 = "INSERT INTO sc_voces (voz) VALUES('$v')"; //echo $sql3; exit;
				$res3 = $db->Execute($sql3) or die("Error: $sql3. " . $db->ErrorMsg());
				$afe = $db->Affected_Rows();
				if ( $afe == 0 ) { $msg.= '<br>Pos.: '.$i.' - Voz: '.$v; }	
				if ( $afe == 1 ) { $subidos++; }
			//}
			
		}
		
	}
	//echo "de ".$lo." a ".count($V);
	if ( $msg != "") { $msg = "<br>ERROR al intentar grabar".$msg; }
	
	echo "Subidos: ".$subidos.$msg;
	//print_r($V); exit;
}




?>