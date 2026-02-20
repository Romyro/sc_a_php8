<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
include('adodb-paginar.inc.php');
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

if ( $funcion == "buscarSum" ) {
	$sale = ""; $cS = "";
	$sql_aux = "SELECT COUNT(sumario) AS cS ";
	$sql_aux.= "FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE s.sumario > 0 ";
	$sql_aux.= restrictores($juez,$tipoVoto,$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet);	
	$res_aux = $db->Execute($sql_aux) or die("Error: $sql_aux. " . $db->ErrorMsg());		
	//$can_aux = $res_aux->RecordCount(); //echo "<br>".$res_aux."<br>".$can_aux; exit;
	if(isset($res_aux->fields["cS"])){$cS = $res_aux->fields["cS"]; }
	
	$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.magistrados,  
			f.instancia, f.sala, f.competencia, f.tipo, f.libro, f.fojas, f.web, 
			s.sumario, s.materia, s.voces, s.texto, 
			s.idem, s.idem_fecha, s.mantieneF, s.mantieneS, 
			s.voto, s.adhiereV, s.disidente, s.adhiereD, 
			s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA,
			s.otrovoto, s.adhiereO ";
	$sql.= "FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE s.sumario > 0 ";
	$sql.= restrictores($juez,$tipoVoto,$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet);	
	$sql.= "ORDER BY f.fecha DESC, f.fallo DESC "; // echo "<br>".$sql; exit;
	
	
	
	//$res = $db->Execute($sql_aux) or die("Error: $sql_aux. " . $db->ErrorMsg());		
	//$can = $res->RecordCount(); 
	//echo "<br>".$sql."<br>".$can; exit; 
	
	echo utf8_encode($cS."@@".$sql);	exit;	
}


if ( $funcion == "listarMaterias" ) {
	
	$sale = "";
	
	$sql = "SELECT s.materia, COUNT(s.sumario) AS cS ";
	$sql.= "FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE s.sumario > 0 " ;
	//$sql.= restrictores($juez,$tipoVoto,$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet);	
	$sql.= "GROUP BY s.materia ORDER BY s.materia ASC ";
	
	$sql = "SELECT s.materia, COUNT(s.sumario) AS cS 
			FROM sc_sumarios AS s 
			INNER JOIN sc_fallos AS f ON f.fallo = s.fallo 
			WHERE s.sumario > 0 
			GROUP BY s.materia 
			ORDER BY s.materia ASC "; 
	
	
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 	
	$sale = $can."@@";
	if ( $can > 0 ) { $sale.= registros ($db, $res, $can, "lasMaterias"); }
	echo utf8_encode($sale);
	exit;
	
}


if ( $funcion == "buscarMaterias" ) {
	
	$sale = "";
	
	$sql = "SELECT s.materia, COUNT(s.sumario) AS cS ";
	$sql.= "FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE s.sumario > 0 " ;
	$sql.= restrictores($juez,$tipoVoto,$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet);	
	$sql.= "GROUP BY s.materia ORDER BY s.materia ASC ";
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 	
	$sale = $can."@@";
	if ( $can > 0 ) { $sale.= registros ($db, $res, $can, "lasMaterias"); }
	echo utf8_encode($sale);
	exit;
	
}


if ( $funcion == "verCausa" ) {	
	$sale = "";
	
	$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.magistrados,  
			f.instancia, f.sala, f.competencia, f.tipo, f.libro, f.fojas, f.web,
			COUNT(s.sumario) AS cS ";
	$sql.= "FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo
			WHERE f.fallo LIKE '".$fallo."' 
			GROUP BY f.fallo " ;	
			
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 			
			
	if ( $can == 1 ) {
		$sale.= registros ($db, $res, $can, "soloFallo");		
	}
	// echo $sale; exit;	
	//$sale.= "@@";
			
	$sql = "SELECT s.sumario, s.materia, s.voces, s.texto, 
			s.idem, idem_fecha, s.mantieneF, s.mantieneS, 
			s.voto, s.adhiereV, s.disidente, s.adhiereD, 
			s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA,
			s.otrovoto, s.adhiereO, s.fallo ";
	$sql.= "FROM sc_sumarios AS s 
			WHERE s.fallo LIKE '".$fallo."' " ;	
			
			
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 	
	if ( $can > 0 ) { $sale.= registros ($db, $res, $can, "soloSumarios"); }
	
	
	echo utf8_encode($sale);
	
	exit;
	
}



if ( $funcion == "buscarCausas" ) {	
	$sale = "";
	
	$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor ";
	$sql.= "FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE s.sumario > 0 " ;
	
	$sql.= restrictores($juez,$tipoVoto,$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet);	
	$sql.= "GROUP BY f.fallo 
			ORDER BY f.fecha DESC ";
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 	
	$sale = $can."@@";
	if ( $can > 0 ) { $sale.= registros ($db, $res, $can, "lasCausas"); }
	echo utf8_encode($sale);
	
	exit;
	
}



if ( $funcion == "buscarVoces" ) {	
	$sale = "";
	
	$sql = "SELECT GROUP_CONCAT(s.voces SEPARATOR '-') AS all_voz ";
	$sql.= "FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE s.sumario > 0 " ;
	
	$sql.= restrictores($juez,$tipoVoto,$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet);
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 	
	if ( $can == 1 ) { $sale.= registros ($db, $res, $can, "lasVoces"); }
	//echo utf8_encode($sale);
	echo $sale;
	exit;	
}


if ( $funcion == "menuVotos" ) {
	$sale = "";
	
	if ( $juez == "" ) { echo $sale; exit; }
	
	if ( $tipoVoto == "" ) { $tipoVoto = "v_pre"; }
	
	$voto_Name = array("Preopinante", "Disidente", "Ampliatorio", "Por su Voto", "Adhiere", "Total");
	$voto_Tipo = array("v_pre", "v_dis", "v_amp", "v_otr", "v_adh", "v_tot"); 
	$iv = 0; // recorre vectores de menuVotos
			
	for ( $iv = 0; $iv < count($voto_Tipo); $iv++) {
		$sql = "SELECT COUNT(s.sumario) AS ".$voto_Tipo[$iv]."  
				FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE s.sumario > 0 ";	
		$sql.= restrictores($juez,$voto_Tipo[$iv],$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet);
		
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
		$can = $res->RecordCount();  //echo "<br>".$sql."<br>".$can; exit; 
		$vt = 0; // voto_Tipo
		if(isset($res->fields[$voto_Tipo[$iv]])){$vt = $res->fields[$voto_Tipo[$iv]]; }	
		
		$sale.= '<a href="#" id="'.$voto_Tipo[$iv].'" ';
		if ( $vt > 0 ) { 
			$sale.= 'onclick="selVoto(\''.$voto_Tipo[$iv].'\')" '; 
			if ( $tipoVoto == $voto_Tipo[$iv] ) { $sale.= 'class="active" '; }
		} 
		else { $sale.= 'class="nohabil" ';	}
		$sale.= '>'.$voto_Name[$iv].' ('.$vt.')</a>';
	} // for $iv;
	echo utf8_encode($sale);
	exit;
	
}



if ($funcion == "listarVoces"){ 
	// $voz	
	$sale = "";
	$sql = "SELECT DISTINCT v.voz AS vozTesauro
			FROM sc_voces AS v 
			WHERE ( 
				v.voz LIKE '%".$voz."%' 
				
			)
			ORDER BY v.voz";
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
		
	if ( $can > 0 ) { $sale.= registros($db,$res,$can,"listarVoces"); }
	else { $sale = "Sin Coincidencias"; }	
	echo utf8_encode($can."@@".$sale);	
}



if ( $funcion=="paginarSumarios" ){	
	
	paginar($db,$sql,$next_p,$total,$mostrar);
}

function paginar($db,$sql,$next_p,$total,$mostrar){
	//echo $total; exit;
	$sql = stripslashes($sql); 
	$total = trim($total); //exit;
	//$sql.= " LIMIT 1, 10";
	//echo $sql; exit;
	//$sql = $_SESSION["sqlPpal"];	
	$pager = new ADODB_Pager($db,$sql,$next_p,$total,$mostrar);
	$pager->showPageLinks = false;
	$pager->linksPerPage = 10;
	$pager->Render($rows=$mostrar);

}





?>