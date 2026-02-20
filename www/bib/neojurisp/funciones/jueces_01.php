<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
include('jueces.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>



<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;



if ( $funcion == "buscar" ) {
	// $materia $juez $tipoVoto $voces
	$sale = "";
	
	$Voces = array();	
	if (  trim($voces) != "" ) {
		$pos = strpos($voces, "-");
		if ( $pos === false ) { array_push($Voces,trim($voces)); }
		else { $Voces = explode("-",$voces); } 
	}	
		

// listaMaterias

	if ( $accion == "listaMaterias" ){
		$sql = "SELECT s.materia, COUNT(s.sumario) AS cS ";				
	}
	
	if ( $accion == "listaAsociadas" ){
		$sql = "SELECT GROUP_CONCAT(s.voces SEPARATOR ' - ') AS all_voz  " ;
	} 
	
	
	if ( $accion == "menuVotos" ){
	} // $accion == "menuVotos" 
	
	
	if ( $accion == "buscaS" ){
		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.magistrados, 
				f.instancia, f.sala, f.competencia, f.tipo, f.libro, f.fojas, f.web, 
				s.sumario, s.materia, s.voces, s.texto, 
				s.mantieneF, s.mantieneS, 
				s.voto, s.adhiereV, s.disidente, s.adhiereD, 
				s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA,
				s.otrovoto, s.adhiereO ";				
	} // $accion == "buscaS"
	
	
	$sql.= "FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE s.sumario > 0 " ;
	
	
	// Juez
	if ( $juez != "" ) {		
		
		switch ( $tipoVoto ) {		
			case "v_pre":
				$sql.= "AND f.magistrados LIKE '".$juez."%' 
						AND ( s.minoria LIKE '' OR s.minoria IS NULL ) 
						AND ( s.disidente LIKE '' OR s.disidente IS NULL ) 
						AND ( s.ampliatorio LIKE '' OR s.ampliatorio IS NULL ) 
						AND ( s.otrovoto LIKE '' OR s.otrovoto IS NULL ) ";	
			break;		
			case "v_min":	
				$sql.= "AND f.magistrados LIKE '".$juez."%' 
						AND s.minoria LIKE '%".$juez."%' ";		
			break;		
			case "v_dis":	
				$sql.= "AND f.magistrados LIKE '%-%".$juez."%' 
						AND s.disidente LIKE '%".$juez."%' ";	
			break;		
			case "v_amp":	
				$sql.= "AND f.magistrados LIKE '%".$juez."%' 
						AND s.ampliatorio LIKE '%".$juez."%' ";			
			break;		
			case "v_otr":	
				$sql.= "AND f.magistrados LIKE '%".$juez."%' 
						AND s.otrovoto LIKE '%".$juez."%' ";			
			break;	
			case "v_adh": 
				$sql.= "AND f.magistrados LIKE '%-%".$juez."%' 
						AND (s.minoria LIKE '' OR s.minoria IS NULL ) 
						AND (s.adhiereV LIKE '' OR s.adhiereV IS NULL OR s.adhiereV LIKE '%".$juez."%' ) 
						AND (s.disidente LIKE '' OR s.disidente IS NULL ) 
						AND (s.adhiereD LIKE '' OR s.adhiereD IS NULL ) 
						AND (s.adhiereM LIKE '' OR s.adhiereM IS NULL OR s.adhiereM LIKE '%".$juez."%' ) 
						AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL ) 
						AND (s.adhiereA LIKE '' OR s.adhiereA IS NULL ) 
						AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL ) 
						AND (s.adhiereO LIKE '' OR s.adhiereO IS NULL ) ";
			break;			
			default:
				$sql.= "AND f.magistrados LIKE '%".$juez."%' 
						AND (s.voto LIKE '' OR s.voto IS NULL OR s.voto LIKE '%".$juez."%') 
						AND (s.adhiereV LIKE '' OR s.adhiereV IS NULL OR s.adhiereV LIKE '%".$juez."%') 
						AND (s.disidente LIKE '' OR s.disidente IS NULL OR s.disidente LIKE '%".$juez."%') 
						AND (s.adhiereD LIKE '' OR s.adhiereD IS NULL OR s.adhiereD LIKE '%".$juez."%') 
						AND (s.minoria LIKE '' OR s.minoria IS NULL OR s.minoria LIKE '%".$juez."%') 
						AND (s.adhiereM LIKE '' OR s.adhiereM IS NULL OR s.adhiereM LIKE '%".$juez."%') 
						AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL OR s.ampliatorio LIKE '%".$juez."%') 
						AND (s.adhiereA LIKE '' OR s.adhiereA IS NULL OR s.adhiereA LIKE '%".$juez."%') 
						AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL OR s.otrovoto LIKE '%".$juez."%') 
						AND (s.adhiereO LIKE '' OR s.adhiereO IS NULL OR s.adhiereO LIKE '%".$juez."%') ";		
			break;			
		} // switch
	} // $juez != ""
	
	
	// Materia	
	if ( $materia != "" ) { $sql.= "AND s.materia LIKE '".$materia."' "; }
	
	// Voces
	if ( trim($voces) != "" ) {
		for ($i = 0; $i < count($Voces); $i++) {
			$sql.= "AND s.voces LIKE '%".$Voces[$i]."%' ";
		}
	} // trim($voces) != ""
	
	
	if ( $accion == "listaMaterias" ){			
		$sql.= "GROUP BY s.materia
				ORDER BY s.materia ASC"; 
	} // $accion == "listaMaterias"
	
	if ( $accion == "buscaS" ){
		$sql.= "ORDER BY f.fecha DESC, f.fallo DESC ";
	}
	
		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); // echo "<br>".$sql."<br>".$can; exit;
	
	if ( $accion == "listaMaterias" ){
		$sale = $can."@@";
	} 
	
	if ( $can > 0 ) { $sale.= registros($db,$res,$can,$accion); }
	
	echo utf8_encode($sale);	
}




/*
if ( $funcion == "buscaS" ) {
	//$juez $accion
	
	$sale = "";
	
	$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.magistrados, 
			f.instancia, f.sala, f.competencia, f.tipo, f.libro, f.fojas, f.web, 
			s.sumario, s.materia, s.voces, s.texto, 
			s.mantieneF, s.mantieneS, 
			s.voto, s.adhiereV, s.disidente, s.adhiereD, 
			s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA,
			s.otrovoto, s.adhiereO 
			FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo ";
			
	switch ( $accion ) {		
		case "v_pre":
			$sql.= "WHERE f.magistrados LIKE '".$juez."%' 
					AND ( s.minoria LIKE '' OR s.minoria IS NULL ) 
					AND ( s.disidente LIKE '' OR s.disidente IS NULL ) 
					AND ( s.ampliatorio LIKE '' OR s.ampliatorio IS NULL ) 
					AND ( s.otrovoto LIKE '' OR s.otrovoto IS NULL ) ";	
		break;		
		case "v_min":	
			$sql.= "WHERE f.magistrados LIKE '".$juez."%' 
					AND s.minoria LIKE '%".$juez."%' ";		
		break;		
		case "v_dis":	
			$sql.= "WHERE f.magistrados LIKE '%-%".$juez."%' 
					AND ( s.disidente LIKE '%".$juez."%' OR s.adhiereD LIKE '%".$juez."%' ) ";	
		break;		
		case "v_amp":	
			$sql.= "WHERE f.magistrados LIKE '%".$juez."%' 
					AND ( s.ampliatorio LIKE '%".$juez."%' OR s.adhiereA LIKE '%".$juez."%' ) ";			
		break;		
		case "v_otr":	
			$sql.= "WHERE f.magistrados LIKE '%".$juez."%' 
					AND ( s.otrovoto LIKE '%".$juez."%' OR s.adhiereO LIKE '%".$juez."%' ) ";			
		break;		
		
	} // switch
	$sql.= "ORDER BY f.fecha DESC, f.fallo DESC ";
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	
	if ( $can > 0 ) {
		$sale.= registros($db,$res,$can,"buscaS");
	}
	
	echo utf8_encode($sale);	
}
*/

/*
if ($funcion == "listarMaterias"){
	
	$sale = "";
	
		
	$sql = "SELECT s.materia, COUNT(s.sumario) AS cS 
			FROM sc_sumarios AS s ";
	$sql.= "GROUP BY s.materia
			ORDER BY s.materia ASC"; 
	
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	$sale = $can."@@";
	if ( $can > 0 ) { 
		$sale.= registros($db,$res,$can,"listarMaterias");
	} // $can > 0
	echo utf8_encode($sale);		
}
*/



if ( $funcion == "menuVotos" ) { 
	//$juez 
	
	$sale = "";
	
	$voto_Name = array("Preopinante", "Minor&Iacute;a", "Disidente", "Ampliatorio", "Por su Voto", "Adhiere");
	$voto_Tipo = array("v_pre", "v_min", "v_dis", "v_amp", "v_otr", "v_adh"); 
	
	$i = 0;
	for ( $i = 0; $i < count($voto_Tipo); $i++) {
		$sql = "SELECT COUNT(s.sumario) AS ".$voto_Tipo[$i]."  
				FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE s.sumario > 0 ";		
		
			
		switch ( $voto_Tipo[$i] ) {		
			case "v_pre":
				$sql.= "AND f.magistrados LIKE '".$juez."%' 
						AND ( s.minoria LIKE '' OR s.minoria IS NULL ) 
						AND ( s.disidente LIKE '' OR s.disidente IS NULL ) 
						AND ( s.ampliatorio LIKE '' OR s.ampliatorio IS NULL ) 
						AND ( s.otrovoto LIKE '' OR s.otrovoto IS NULL ) ";	
			break;		
			case "v_min":	
				$sql.= "AND f.magistrados LIKE '".$juez."%' 
						AND s.minoria LIKE '%".$juez."%' ";		
			break;		
			case "v_dis":	
				$sql.= "AND f.magistrados LIKE '%-%".$juez."%' 
						AND s.disidente LIKE '%".$juez."%' ";	
			break;		
			case "v_amp":	
				$sql.= "AND f.magistrados LIKE '%".$juez."%' 
						AND s.ampliatorio LIKE '%".$juez."%' ";			
			break;		
			case "v_otr":	
				$sql.= "AND f.magistrados LIKE '%".$juez."%' 
						AND s.otrovoto LIKE '%".$juez."%' ";			
			break;	
			case "v_adh": 
				$sql.= "AND f.magistrados LIKE '%-%".$juez."%' 
						AND (s.minoria LIKE '' OR s.minoria IS NULL ) 
						AND (s.adhiereV LIKE '' OR s.adhiereV IS NULL OR s.adhiereV LIKE '%".$juez."%' ) 
						AND (s.disidente LIKE '' OR s.disidente IS NULL ) 
						AND (s.adhiereD LIKE '' OR s.adhiereD IS NULL ) 
						AND (s.adhiereM LIKE '' OR s.adhiereM IS NULL OR s.adhiereM LIKE '%".$juez."%' ) 
						AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL ) 
						AND (s.adhiereA LIKE '' OR s.adhiereA IS NULL ) 
						AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL ) 
						AND (s.adhiereO LIKE '' OR s.adhiereO IS NULL ) ";
			break;
		} // switch
		
		if ( $materia != "" ) { $sql.= "AND s.materia LIKE '".$materia."' "; }
				
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
		$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 
		$vt = 0; // voto_Tipo
		if(isset($res->fields[$voto_Tipo[$i]])){$vt = $res->fields[$voto_Tipo[$i]]; }	
		$sale.= '<a href="#" ';
		if ( $vt > 0 ) { 
			$sale.= 'onclick="selVoto(\''.$voto_Tipo[$i].'\')"'; 
		} 
		else { $sale.= 'class="nohabil" ';	}
		$sale.= '>'.$voto_Name[$i].' ('.$vt.')</a>';
	} // for
	
	
	
	
	
	
	echo utf8_encode($sale);

}






///////////////////////////////////////////////////////////////////////////
// Armar menú horizontal con los tipos de votos del juez seleccionado
///////////////////////////////////////////////////////////////////////////
if ( $funcion == "menuVotos2" ) { 
	//$juez 
	
	$sale = "";
		
	// Preopinante		
	$sql = "SELECT COUNT(s.sumario) AS v_pre 
			FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE f.magistrados LIKE '".$juez."%' 
			AND ( s.minoria LIKE '' OR s.minoria IS NULL ) 
			AND ( s.disidente LIKE '' OR s.disidente IS NULL ) 
			AND ( s.ampliatorio LIKE '' OR s.ampliatorio IS NULL ) 
			AND ( s.otrovoto LIKE '' OR s.otrovoto IS NULL ) ";				
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 
	$v_pre = 0; 
	if(isset($res->fields['v_pre'])){$v_pre = $res->fields['v_pre']; }		
	$sale.= '<a href="#" ';
	if ( $v_pre > 0 ) { $sale.= 'onclick="buscaS(\''.$juez.'\',\'v_pre\')"'; } 
	else { $sale.= 'class="nohabil" ';	}
	$sale.= '>Preopinante ('.$v_pre.')</a>';
	// $sale.= '<a href="#" onclick="buscaS(\''.$juez.'\',\'v_pre\')">Preopinante ('.$v_pre.')</a>';
	
	// Minoría		
	$sql = "SELECT COUNT(s.sumario) AS v_min 
			FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE f.magistrados LIKE '".$juez."%' 
			AND s.minoria LIKE '%".$juez."%' ";				
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	$v_min = 0; 
	if(isset($res->fields['v_min'])){$v_min = $res->fields['v_min']; }			
	$sale.= '<a href="#" ';
	if ( $v_min > 0 ) { $sale.= 'onclick="buscaS(\''.$juez.'\',\'v_min\')"'; } 
	else { $sale.= 'class="nohabil" ';	}
	$sale.= '>Minor&Iacute;a ('.$v_min.')</a>';	
	// $sale.= '<a href="#" onclick="buscaS(\''.$juez.'\',\'v_min\')">Minor&Iacute;a ('.$v_min.')</a>';
	
	
	// Disidente		
	$sql = "SELECT COUNT(s.sumario) AS v_dis 
			FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE f.magistrados LIKE '%-%".$juez."%' 
			AND ( s.disidente LIKE '%".$juez."%' OR s.adhiereD LIKE '%".$juez."%' ) "; 	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	$v_dis = 0; 
	if(isset($res->fields['v_dis'])){$v_dis = $res->fields['v_dis']; }			
	$sale.= '<a href="#" ';
	if ( $v_dis > 0 ) { $sale.= 'onclick="buscaS(\''.$juez.'\',\'v_dis\')"'; } 
	else { $sale.= 'class="nohabil" ';	}
	$sale.= '>Disidente ('.$v_dis.')</a>';
	// 	$sale.= '<a href="#" onclick="buscaS(\''.$juez.'\',\'v_dis\')">Disidente ('.$v_dis.')</a>';
	
	// Ampliatorio		
	$sql = "SELECT COUNT(s.sumario) AS v_amp 
			FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE f.magistrados LIKE '%".$juez."%' 
			AND ( s.ampliatorio LIKE '%".$juez."%' OR s.adhiereA LIKE '%".$juez."%' ) ";		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	$v_amp = 0; 
	if(isset($res->fields['v_amp'])){$v_amp = $res->fields['v_amp']; }			
	$sale.= '<a href="#" ';
	if ( $v_amp > 0 ) { $sale.= 'onclick="buscaS(\''.$juez.'\',\'v_amp\')"'; } 
	else { $sale.= 'class="nohabil" ';	}
	$sale.= '>Ampliatorio ('.$v_amp.')</a>';
	// 	$sale.= '<a href="#" onclick="buscaS(\''.$juez.'\',\'v_amp\')">Ampliatorio ('.$v_amp.')</a>';
	
	// Por su Voto		
	$sql = "SELECT COUNT(s.sumario) AS v_otr 
			FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE f.magistrados LIKE '%".$juez."%' 
			AND ( s.otrovoto LIKE '%".$juez."%' OR s.adhiereO LIKE '%".$juez."%' ) ";		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	$v_otr = 0; 
	if(isset($res->fields['v_otr'])){$v_otr = $res->fields['v_otr']; }			
	$sale.= '<a href="#" ';
	if ( $v_otr > 0 ) { $sale.= 'onclick="buscaS(\''.$juez.'\',\'v_otr\')"'; } 
	else { $sale.= 'class="nohabil" ';	}
	$sale.= '>Por su voto ('.$v_otr.')</a>';
	// 	$sale.= '<a href="#" onclick="buscaS(\''.$juez.'\',\'v_otr\')">Por su voto ('.$v_otr.')</a>';
	
	
	// Adhiere a otro preopinante		
	$sql = "SELECT COUNT(s.sumario) AS v_adh 
			FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE f.magistrados LIKE '%-%".$juez."%' 
			AND (s.minoria LIKE '' OR s.minoria IS NULL ) 
			AND (s.adhiereV LIKE '' OR s.adhiereV IS NULL OR s.adhiereV LIKE '%".$juez."%' ) 
			AND (s.disidente LIKE '' OR s.disidente IS NULL ) 
			AND (s.adhiereD LIKE '' OR s.adhiereD IS NULL ) 
			AND (s.adhiereM LIKE '' OR s.adhiereM IS NULL OR s.adhiereM LIKE '%".$juez."%' ) 
			AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL ) 
			AND (s.adhiereA LIKE '' OR s.adhiereA IS NULL ) 
			AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL ) 
			AND (s.adhiereO LIKE '' OR s.adhiereO IS NULL ) ";
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	$v_adh = 0; 
	if(isset($res->fields['v_adh'])){$v_adh = $res->fields['v_adh']; }			
	$sale.= '<a href="#" ';
	if ( $v_dis > 0 ) { $sale.= 'onclick="buscaS(\''.$juez.'\',\'v_adh\')"'; } 
	else { $sale.= 'class="nohabil" ';	}
	$sale.= '>Adhiere ('.$v_adh.')</a>';
	// 	$sale.= '<a href="#" onclick="buscaS(\''.$juez.'\',\'v_dis\')">Disidente ('.$v_dis.')</a>';
	
	echo utf8_encode($sale);

}

	



?>