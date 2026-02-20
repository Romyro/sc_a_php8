<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('adodb-paginar.inc.php');
include('registros.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;


if ( $funcion == "buscarSum" ) {
	// parametros
	// $juez; $materia; $tipoVoto; $v_tot, $voces; $causa; $fecha; $libro; $fojas; $libre; $compet
	
	$sale = ""; 
	$sql_aux = "SELECT COUNT(sumario) AS cS ";
	$sql_aux.= "FROM cor_fallos AS f 
				LEFT JOIN cor_sumarios AS s ON f.id = s.fallo 
				WHERE s.sumario > 0 "; 
	$sql_aux.= restrictores($juez,$tipoVoto,$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet); //echo $sql_aux; exit;	
	$res_aux = $db->Execute($sql_aux) or die("Error: $sql_aux. " . $db->ErrorMsg());		
	//$can_aux = $res_aux->RecordCount(); 
	//echo "<br>".$res_aux."<br>".$sql_aux; exit;
	$cS = "";
	if(isset($res_aux->fields["cS"])){$cS = $res_aux->fields["cS"]; }
	
	$sql = "SELECT f.id AS fallo, f.fecha, f.expediente, f.actor, f.magistrados,  
			f.instancia, f.sala, f.competencia, f.tipo, f.libro, f.fojas, f.web, 
			s.sumario, s.materia, s.voces, s.texto, s.sumensc, 
			s.idem, s.idem_fecha, s.mantieneF, s.mantieneS, 
			s.voto, s.adhiereV, s.disidente, s.adhiereD, 
			s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA,
			s.otrovoto, s.adhiereO, 
			sc_sumarios.alta AS sc_sumarios_alta  ";
	$sql.= "FROM cor_fallos AS f 
			INNER JOIN cor_sumarios AS s ON f.id = s.fallo 
			LEFT JOIN sc_sumarios ON s.sumensc = sc_sumarios.sumario 
			WHERE s.sumario > 0 ";
	
	$sql.= restrictores($juez,$tipoVoto,$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet);	
	
	$sql.= "ORDER BY f.fecha DESC, f.id DESC "; // echo "<br>".$sql; exit;
	
	
	
	//$res = $db->Execute($sql_aux) or die("Error: $sql_aux. " . $db->ErrorMsg());		
	//$can = $res->RecordCount(); 
	//echo "<br>".$sql."<br>".$can; exit; 
	
	echo utf8_encode($cS."@@".$sql);	exit;	
}



if ( $funcion == "buscarMaterias" ) {
	// parametros
	// $juez; $materia; $tipoVoto; $voces; $causa; $fecha; $libro; $fojas; $libre; $compet
	
	$sale = "";
	
	$sql = "SELECT s.materia, COUNT(s.sumario) AS cS ";
	$sql.= "FROM cor_sumarios AS s 
			INNER JOIN cor_fallos AS f ON f.id = s.fallo 
			WHERE s.sumario > 0 " ;
	if ( isset($juez) || isset($tipoVoto) || isset($materia) || isset($voces) || isset($fecha) || isset($causa) || isset($libro) || isset($fojas) || isset($libre) || isset($compet) ){
		$sql.= restrictores($juez,$tipoVoto,$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet);	
	}	
	$sql.= "GROUP BY s.materia ORDER BY s.materia ASC ";
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 	
	$sale = $can."@@";
	if ( $can > 0 ) { $sale.= registros ($db, $res, $can, "buscarMaterias"); }
	echo utf8_encode($sale);
	exit;
	
	
	
}


if ( $funcion == "selCausa" ) {	
	$sale = "";
	
	$sql = "SELECT f.id AS fallo, f.fecha, f.expediente, f.actor, f.magistrados,  
			f.instancia, f.sala, f.competencia, f.tipo, f.libro, f.fojas, f.web,
			COUNT(s.sumario) AS cS ";
	$sql.= "FROM cor_fallos AS f 
			LEFT JOIN cor_sumarios AS s ON f.id = s.fallo
			WHERE f.id LIKE '".$fallo."' 
			GROUP BY f.id " ;	
			
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 			
			
	if ( $can == 1 ) {
		$sale.= registros($db, $res, $can, "soloFallo");		
	}
	// echo $sale; exit;	
	$sale.= "@@";
			
	$sql = "SELECT s.sumario, s.materia, s.voces, s.texto, 
			s.idem, idem_fecha, s.mantieneF, s.mantieneS, 
			s.voto, s.adhiereV, s.disidente, s.adhiereD, 
			s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA,
			s.otrovoto, s.adhiereO, s.fallo ";
	$sql.= "FROM cor_sumarios AS s 
			WHERE s.fallo LIKE '".$fallo."' " ;	
			
			
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 	
	if ( $can > 0 ) { $sale.= registros($db, $res, $can, "soloSumarios"); }
	
	
	echo utf8_encode($sale);
	
	exit;
	
}



if ( $funcion == "buscarCausas" ) {	
	// parametros
	// $juez; $materia; $tipoVoto; $voces; $causa; $fecha; $libro; $fojas; $libre; $compet
	$sale = "";
	
	$sql = "SELECT f.id AS fallo, f.fecha, f.expediente, f.actor ";
	$sql.= "FROM cor_fallos AS f 
			LEFT JOIN cor_sumarios AS s ON f.id = s.fallo 
			WHERE s.sumario > 0 " ;
	
	$sql.= restrictores($juez,$tipoVoto,$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet);	
	$sql.= "GROUP BY f.id 
			ORDER BY f.fecha DESC ";
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 	
	$sale = $can."@@";
	if ( $can > 0 ) { $sale.= registros ($db, $res, $can, "lasCausas"); }
	echo utf8_encode($sale);
	
	exit;
	
}



if ( $funcion == "buscarVocesAsociadas" ) {	
	// parametros
	// $juez; $materia; $tipoVoto; $voces; $causa; $fecha; $libro; $fojas; $libre; $compet
	$sale = "";
	
	$sql = "SELECT GROUP_CONCAT(s.voces SEPARATOR '-') AS all_voz ";
	$sql.= "FROM cor_fallos AS f 
			INNER JOIN cor_sumarios AS s ON f.id = s.fallo 
			WHERE s.sumario > 0 " ;
	
	$sql.= restrictores($juez,$tipoVoto,$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet);
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 	
	if ( $can == 1 ) { $sale.= registros ($db, $res, $can, "buscarVocesAsociadas"); }
	//echo utf8_encode($sale);
	echo $sale;
	exit;	
}


if ( $funcion == "menuVotos" ) {
	// parametros
	// $juez; $materia; $tipoVoto; $v_tot, $voces; $causa; $fecha; $libro; $fojas; $libre; $compet
	$sale = "";
	
	if ( $juez == "" ) { echo $sale; exit; }
	
	if ( $tipoVoto == "" ) { $tipoVoto = "v_pre"; }
	
	$voto_Name = array("Preopinante", "Disidente", "Ampliatorio", "Por su Voto", "Adhiere", "Total");
	$voto_Tipo = array("v_pre", "v_dis", "v_amp", "v_otr", "v_adh", "v_tot"); 
	$iv = 0; // recorre vectores de menuVotos
			
	for ( $iv = 0; $iv < count($voto_Tipo); $iv++) {
		$sql = "SELECT COUNT(s.sumario) AS ".$voto_Tipo[$iv]."  
				FROM cor_fallos AS f 
				LEFT JOIN cor_sumarios AS s ON f.id = s.fallo 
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






if ( $funcion=="paginarSumarios" ){	
	// parametros: $next_p, $total, $mostrar, $sql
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
