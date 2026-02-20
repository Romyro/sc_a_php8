<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('year.inc.php');
//include('ip.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;
?>
<?php
if ($funcion == "yearListar"){ 
	// $aaaa, $orden $accion 
	// $filtroCompetencia $filtroTipo $filtroFecha $filtroExpediente $filtroCaratula $filtroUsuario
	$filtroFecha_aux = $filtroFecha;
	$sale = "";
	$filtros = "";
	$valor_filtro = "";
	
	if ( $filtroFecha != "" ) {
		$fF = explode( "/", $filtroFecha );
		$filtroFecha = $fF[2].$fF[1].$fF[0];
	}
	
	$sql = "SELECT f.id AS fallo, f.fecha, f.expediente, f.actor, f.competencia, f.tipo, f.usuario AS usuarioF, 
			COUNT(s.sumario) AS cS, COUNT(s.sumensc) AS cS_subidos, 
			(COUNT(s.sumario) - COUNT(s.sumensc)) AS cS_diferencia 
			FROM cor_fallos AS f 
			LEFT JOIN cor_sumarios AS s ON f.id = s.fallo 
			WHERE YEAR(f.fecha) = ".$aaaa." ";	
	
	if ( $filtroCompetencia != "" ) { $sql.= "AND f.competencia LIKE '".$filtroCompetencia."' "; }
	if ( $filtroTipo != "" ) { $sql.= "AND f.tipo LIKE '".$filtroTipo."' "; }
	if ( $filtroFecha != "" ) { $sql.= "AND f.fecha = '".$filtroFecha."' "; }
	if ( $filtroExpediente != "" ) { $sql.= "AND f.expediente LIKE '".$filtroExpediente."' "; }
	if ( $filtroCaratula != "" ) { $sql.= "AND f.actor LIKE '%".$filtroCaratula."%' "; }	
	if ( $filtroUsuario != "" ) { 
		if ( $filtroUsuario == 's/u' ){ $sql.= "AND (f.usuario LIKE '' OR f.usuario IS NULL) "; }
		else { $sql.= "AND f.usuario LIKE '%".$filtroUsuario."%' ";  }
	}			
	
	$sql.= "GROUP BY f.id ";
			
	if ($orden == "fechA"){ $sql.= "ORDER BY f.fecha ASC ";}
	if ($orden == "fechD"){ $sql.= "ORDER BY f.fecha DESC ";}
	if ($orden == "tipoA"){ $sql.= "ORDER BY f.tipo ASC ";}
	if ($orden == "tipoD"){ $sql.= "ORDER BY f.tipo DESC ";}
	if ($orden == "compA"){ $sql.= "ORDER BY f.competencia ASC ";}
	if ($orden == "compD"){ $sql.= "ORDER BY f.competencia DESC ";}
	if ($orden == "cuijA"){ $sql.= "ORDER BY f.expediente ASC ";}
	if ($orden == "cuijD"){ $sql.= "ORDER BY f.expediente DESC ";}
	if ($orden == "caraA"){ $sql.= "ORDER BY f.actor ASC ";}
	if ($orden == "caraD"){ $sql.= "ORDER BY f.actor DESC ";}
	if ($orden == "sumaA"){ $sql.= "ORDER BY COUNT(s.sumario) ASC ";}
	if ($orden == "sumaD"){ $sql.= "ORDER BY COUNT(s.sumario) DESC ";}
	if ($orden == "subiA"){ $sql.= "ORDER BY COUNT(s.sumensc) ASC ";}
	if ($orden == "subiD"){ $sql.= "ORDER BY COUNT(s.sumensc) DESC ";}
	
	if ($orden == "difeA"){ $sql.= "ORDER BY (COUNT(s.sumario) - COUNT(s.sumensc)) ASC ";}
	if ($orden == "difeD"){ $sql.= "ORDER BY (COUNT(s.sumario) - COUNT(s.sumensc)) DESC ";}
	
	if ($orden == "altaA"){ $sql.= "ORDER BY MAX(s.alta) ASC ";}
	if ($orden == "altaD"){ $sql.= "ORDER BY MAX(s.alta) DESC ";}
	
	
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	
	
	$sale = $can."@@";
	if ( $can > 0 ) { 	
		$sale.= year_registros($db,$res,$can,$accion,$aaaa,$filtroCompetencia,$filtroTipo,$filtroFecha_aux,$filtroExpediente,$filtroCaratula,$filtroUsuario); 
	}else { 
		$sale.= "@@";
	}
	
	echo utf8_encode($sale);	

}

?>
