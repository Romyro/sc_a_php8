<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
include('buscar.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>



<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;


if ( $funcion == "accidenteT" ) {
	//$juez $accion
	
	$sale = "";
	$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.magistrados, 
			f.instancia, f.sala, f.competencia, f.tipo, f.libro, f.fojas, f.web, 
			s.sumario, s.materia, s.voces, s.texto, 
			s.mantieneF, s.mantieneS, 
			s.voto, s.adhiereV, s.disidente, s.adhiereD, 
			s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA,
			s.otrovoto, s.adhiereO 
FROM
sc_fallos AS f
LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo
WHERE
(s.voces LIKE '%ACCIDENTE%TRANSITO%' OR s.texto LIKE '%ACCIDENTE%TRANSITO%')
AND 
(s.texto LIKE '%causa%' OR s.texto LIKE '%causa%')
ORDER BY f.fecha DESC, f.expediente ASC ";


	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	
	if ($can > 0 ){
		//$sale.= '<h1>Accidente de Tr&aacute;nsito - Causalidad</h1>';
		$sale.= '<h2>Sumarios: '.$can.'</h2>';
		$sale.= registros($db,$res,$can,"buscaS");
	}
	
	echo utf8_encode($sale);	
}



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
		$materia = $cS = "";
		
		if(isset($res->fields['v_pre'])){$v_pre = $res->fields['v_pre']; }		
	} // $can > 0
	echo utf8_encode($sale);		
}




///////////////////////////////////////////////////////////////////////////
// Armar menú horizontal con los tipos de votos del juez seleccionado
///////////////////////////////////////////////////////////////////////////
if ( $funcion == "menuVotos" ) { 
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
			AND s.disidente LIKE '%".$juez."%' "; 	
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
			AND s.ampliatorio LIKE '%".$juez."%' ";		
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
			AND s.otrovoto LIKE '%".$juez."%' ";		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	$v_otr = 0; 
	if(isset($res->fields['v_otr'])){$v_otr = $res->fields['v_otr']; }			
	$sale.= '<a href="#" ';
	if ( $v_otr > 0 ) { $sale.= 'onclick="buscaS(\''.$juez.'\',\'v_otr\')"'; } 
	else { $sale.= 'class="nohabil" ';	}
	$sale.= '>Por su voto ('.$v_otr.')</a>';
	// 	$sale.= '<a href="#" onclick="buscaS(\''.$juez.'\',\'v_otr\')">Por su voto ('.$v_otr.')</a>';
	
	echo utf8_encode($sale);

}

	



?>