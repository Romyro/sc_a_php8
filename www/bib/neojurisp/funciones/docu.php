<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
include('docu.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>

<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;

if($funcion == "sc_jueces"){
	$msg = "";
	$subidos = 0;
	
	$sql = "TRUNCATE TABLE sc_jueces";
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
	
	$sql = "TRUNCATE TABLE sc_voces";
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
	
	$sql = "SELECT GROUP_CONCAT(s.voces SEPARATOR ' - ') AS vo 
			FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo
			WHERE f.id > 9502";
			
	
					
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	if($can == 1 ){
		$vo = $res->fields['vo'];
		$Vo = explode("-",$vo);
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
				$res3 = $db->Execute($sql3) or die("Error: $sql. " . $db->ErrorMsg());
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



if($funcion == "esFallo"){
	// $tabla; $fallo;
	$sale = $sql = "";
	$can = 0;
	
	if ( $tabla == "sc" ) { 		
		$sql = "SELECT f.id AS id_fallo, f.fallo, f.relacionados, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, 
				f.magistrados, f.instancia, f.circunscripcion, f.tipo, f.libro, f.fojas 
				FROM sc_fallos AS f 
				WHERE f.fallo LIKE '".$fallo."' ";
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	//echo "sql: <br>".$sql."<br>can: ".$can; exit;
	if ( $can == 0 ) { }	
	if ( $can > 1 ) { } // ( $can > 1 )
	
	if ( $can == 1 ) {
		$sale = registros($db,$res,$can,$tabla,"esFallo");
	} // ( $can == 1 )
	
	echo utf8_encode($sale);	 
	
}


if($funcion == "losPrecedentes"){
	// $fallo, $tabla
	$sale = $sql = "";
	$can = 0;
	if ( $tabla == "sc" ) { 	
		$sql = "SELECT YEAR(f.fecha) AS aaF, COUNT(f.fallo) AS cF, f.fallo, f.libro, f.fojas, 
				GROUP_CONCAT( CONCAT_WS('_',f.fallo,f.libro,f.fojas) SEPARATOR '|' ) AS flf 
				FROM sc_fallos AS f 
				WHERE f.fallo IN (
					SELECT DISTINCT(sc_sumarios.mantieneF) FROM sc_fallos 
					LEFT JOIN sc_sumarios ON sc_fallos.fallo = sc_sumarios.fallo 
					WHERE sc_fallos.fallo LIKE '".$fallo."'  
					AND sc_sumarios.mantieneF NOT LIKE '' ) 				
				AND f.libro NOT LIKE ''
				AND f.fojas NOT LIKE ''
				GROUP BY YEAR(f.fecha) 
				ORDER BY YEAR(f.fecha) DESC ";
	}
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	if ( $can > 0 ) {
		$sale = registros($db,$res,$can,$tabla,"losPrecedentes");
	}
	echo utf8_encode($sale);	 

}

if($funcion == "losSucesores"){
	// $fallo, $tabla
	$sale = $sql = "";
	$can = 0;
	if ( $tabla == "sc" ) { 		
		$sql = "SELECT YEAR(f.fecha) AS aaF, COUNT(f.fallo) AS cF, 
				f.fallo, f.libro, f.fojas, 
				GROUP_CONCAT(
					CONCAT_WS('_',f.fallo,f.libro,f.fojas) SEPARATOR '|'
				) AS flf 
				FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE s.mantieneF LIKE '".$fallo."'  				
				AND f.libro NOT LIKE ''
				AND f.fojas NOT LIKE ''
				GROUP BY YEAR(f.fecha) 
				ORDER BY YEAR(f.fecha) DESC "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
		$can = $res->RecordCount();
		if ( $can > 0 ) {
			$sale = registros($db,$res,$can,$tabla,"losSucesores");
		}
	}
	echo utf8_encode($sale);	 
}


if($funcion == "losSumarios"){
	// $fallo, $tabla
	$sale = $sql = "";
	$can = 0;
	if ( $tabla == "sc" ) { 		
		$sql = "SELECT s.fallo, s.sumario, s.materia, s.thesauro, s.voces, s.texto, s.mantieneF, s.mantieneS 
				FROM sc_sumarios AS s 
				WHERE s.fallo LIKE '".$fallo."' "; //echo $sql; exit;
		
	}
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	if ( $can > 0 ) {
		$sale = registros($db,$res,$can,$tabla,"losSumarios");
	}
	echo utf8_encode($sale);	 
}




if ($funcion == "buscarVoz"){
	//$voz, $fallo, $tabla
	$sale = "";
	if ( $tabla == "sc" ) { 		
		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, f.magistrados, f.instancia, f.sala, f.tipo, 
				f.libro, f.fojas, f.web, s.sumario, s.materia, s.thesauro, s.voces, s.texto
				FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE f.fallo NOT LIKE '".$fallo."'
				AND (
					s.thesauro LIKE '".$voz." -%' 
					OR s.thesauro LIKE '%- ".$voz." -%' 
					OR s.thesauro LIKE '%- ".$voz."'					
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."')  
				ORDER BY f.fecha DESC"; //echo $sql; exit;
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	//echo "<br>".$sql."<br>".$can; exit;
	if ( $can > 0 ) { 
		$sale = '<div class="modal-header">';
			$sale.= '<span class="close">&times;</span>';
        	$sale.= '<h2>'.$voz.'<br>Uusada: '.$can.' vez / veces m&aacute;s</h2>';
        $sale.= '</div>';
		
		$sale.= '<div class="modal-body">';
			$sale.= registros($db,$res,$can,$tabla,"buscarVoz");
		$sale.= '</div>';
		
		
		$sale.= '<div class="modal-footer">';
			$sale.= 'Materias: ';
			$sale.= buscarMaterias($db,$voz,$fallo,$tabla);
		$sale.= '</div>';
		//$sale = registros($db,$res,$can,$tabla,"buscarVoz");
	} // ( $can > 0 )
	echo utf8_encode($sale);	

	
}


//if( $funcion == "buscarMaterias" ){
	//$voz, $tabla
function buscarMaterias($db,$voz,$fallo,$tabla) {
	$sale_m = "";
	if ( $tabla == "sc" ) { 		
		/*$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, f.magistrados, f.instancia, f.sala, f.tipo, 
				f.libro, f.fojas, f.web, s.sumario, s.materia, s.voces, s.texto
				FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE s.voces LIKE '".$voz." -%' 
				OR s.voces LIKE '%- ".$voz." -%' 
				OR s.voces LIKE '%- ".$voz."' 
				ORDER BY s.materia ASC, f.fecha DESC";*/
				
				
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



if($funcion == "lasVoces"){
	// $tabla; $fallo;
	
	$sale = $sql = "";
	$can = 0;
	if ( $tabla == "sc" ) { 		
//		$sql = "SELECT s.fallo, s.thesauro, s.voces
//				FROM sc_sumarios AS s 
//				WHERE s.fallo LIKE '".$fallo."' ";
				
		$sql = "SELECT s.fallo, 
				GROUP_CONCAT(s.voces SEPARATOR ' - ') AS voces
				FROM sc_sumarios AS s 
				WHERE s.fallo LIKE '".$fallo."' ";						
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	//echo "sql: <br>".$sql."<br>can: ".$can; exit;
	if ( $can == 0 ) { }	
	if ( $can > 0 ) { 
		$sale = registros($db,$res,$can,$tabla,"lasVoces");
	} // ( $can > 0 )
	echo utf8_encode($sale);	
	
}



/*
if($funcion == "porVoz"){
	// $fallo; $voz; $tabla;
	$sale = $sql = "";
	$can = 0;
	
	if ( $tabla == "sc" ) { 		
		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.instancia, f.sala, f.circunscripcion, f.tipo, f.libro, 
		f.fojas, s.sumario, s.materia, s.voces, s.texto 
		FROM sc_fallos AS f 
		LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
		WHERE f.fallo NOT LIKE '".$fallo."' 
		AND s.voces LIKE '%".$voz."%' 
		ORDER BY f.fecha DESC ";
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
}
*/
?>