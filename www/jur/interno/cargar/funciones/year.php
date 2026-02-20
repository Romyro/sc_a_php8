<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('cargar.inc.php');
include('ip.php');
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
	// $filtroCompetencia $filtroTipo $filtroFecha $filtroExpte $&filtroCaratula
	
	$sale = "";
	$filtros = "";
	
// FILTROS
	$Filtros = array("competencia", "tipo", "fecha", "expediente");
	
	if ( $filtroFecha != "" ) {
		$fF = explode( "/", $filtroFecha );
		$filtroFecha = $fF[2].$fF[1].$fF[0];
	}
		
	
	for ( $i = 0; $i < count($Filtros); $i++ ) {
		$filtros.= '<td>';
		$sql = "SELECT DISTINCT f.".$Filtros[$i]."  
				FROM cor_fallos AS f
				LEFT JOIN cor_sumarios AS s ON f.id = s.fallo
				WHERE YEAR(f.fecha) = ".$aaaa." ";
		if ( $filtroCompetencia != "" ) { $sql.= "AND f.competencia LIKE '".$filtroCompetencia."' "; }
		if ( $filtroTipo != "" ) { $sql.= "AND f.tipo LIKE '".$filtroTipo."' "; }
		if ( $filtroFecha != "" ) { $sql.= "AND f.fecha = '".$filtroFecha."' "; }
		if ( $filtroExpediente != "" ) { $sql.= "AND f.expediente LIKE '".$filtroExpediente."' "; }
		if ( $filtroCaratula != "" ) { $sql.= "AND f.actor LIKE '%".$filtroCaratula."%' "; }		
		$sql.= "ORDER BY f.".$Filtros[$i]." ASC "; //echo "<br>".$sql."<br>"; 
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
		$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;	//$sale =  $can."@@";
		$filtros.= armarFiltro($db,$res,$can,$Filtros[$i]);
		$filtros.= '</td>';		
	} // for
		
	$filtros.= '<td><input type="text" id="filtroCaratula" placeholder="Car&aacute;tula"></td>';
	$filtros.= '<td>&nbsp;</td>';
	$filtros.= '<td>&nbsp;</td>';
	
	$filtros.= '<td colspan="2" class="der">';
	$filtros.= '<button onClick="yearListar(\''.$aaaa.'\',\''.$orden.'\')"><i class="fa-solid fa-filter"></i></button>';
	
	if ( $filtroCompetencia != "" || $filtroTipo != "" || $filtroFecha != "" || $filtroExpediente != "" || $filtroCaratula != "" ) {
		$filtros.= '<button onclick="noFiltrar(\''.$aaaa.'\',\''.$orden.'\')" ><i class="fa-solid fa-filter-circle-xmark"></i></button>';
	} else {
		$filtros.= '<button><i class="fa-solid fa-filter-circle-xmark"></i></button>';
	}
				
	$filtros.= '</td>';

	
	
	$sql = "SELECT f.id AS fallo, f.fecha, f.expediente, f.actor, f.competencia, f.tipo, 
			COUNT(s.sumario) AS cS, COUNT(s.sumensc) AS cS_subidos, 
			(COUNT(s.sumario) - COUNT(s.sumensc)) AS cS_diferencia,
			MAX(s.alta) AS altaS
			FROM cor_fallos AS f 
			LEFT JOIN cor_sumarios AS s ON f.id = s.fallo 
			WHERE YEAR(f.fecha) = ".$aaaa." ";	
	
	if ( $filtroCompetencia != "" ) { $sql.= "AND f.competencia LIKE '".$filtroCompetencia."' "; }
	if ( $filtroTipo != "" ) { $sql.= "AND f.tipo LIKE '".$filtroTipo."' "; }
	if ( $filtroFecha != "" ) { $sql.= "AND f.fecha = '".$filtroFecha."' "; }
	if ( $filtroExpediente != "" ) { $sql.= "AND f.expediente LIKE '".$filtroExpediente."' "; }
	if ( $filtroCaratula != "" ) { $sql.= "AND f.actor LIKE '%".$filtroCaratula."%' "; }		
	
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
	$sale.= $filtros."@@";
	if ( $can > 0 ) { 
		$sale.= registros($db,$res,$can,$accion); 
	} 
	
	echo utf8_encode($sale);	

}

?>
