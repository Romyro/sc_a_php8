<?php error_reporting(E_ALL);
/*ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('registros.inc.php');
//include('year.inc.php');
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
	
	if ( isset($filtroCompetencia) && $filtroCompetencia != "" ){ 
		$sql.= "AND f.competencia LIKE '".$filtroCompetencia."' "; }
	
	if ( isset($filtroTipo) && $filtroTipo != "" ) { 
		$sql.= "AND f.tipo LIKE '".$filtroTipo."' "; }
	
	if ( isset($filtroFecha) && $filtroFecha != "" ) { $sql.= "AND f.fecha = '".$filtroFecha."' "; }
	
	if ( isset($filtroExpediente) && $filtroExpediente != "" ) { 
		$sql.= "AND f.expediente LIKE '".$filtroExpediente."' "; }
	
	if ( isset($filtroCaratula) && $filtroCaratula != "" ) { 
		$sql.= "AND f.actor LIKE '%".$filtroCaratula."%' "; }	
	
	if ( isset($filtroUsuario) && $filtroUsuario != "" ) { 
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
	
	
	//$sale = $can."@@";
	$sale = '<div class="cantidad"><span>A&ntilde;o </span> <span id="year">'.$aaaa.'</span> <span> - Fallos: </span><span id="canLista">'.$can.'</span> </div>';
	if ( $can > 0 ) {
		$sale.= '<table id="tabla-listado">';
			$sale.= '<thead>'; 
				$sale.= year_filtros($db,$res,$can,$accion,$aaaa,$filtroCompetencia,$filtroTipo,$filtroFecha_aux,$filtroExpediente,$filtroCaratula);
				$sale.= encabezado($accion);
			$sale.= '</thead>';
			$sale.= '<tbody>';
				$sale.= registros($db,$db->Execute($sql),$can,"buscar_mini");
			$sale.= '</tbody>';
		$sale.= '</table>';
		
	}else { 
		$sale.= "@@";
	}
	
	echo utf8_encode($sale);	

}


function year_filtros($db,&$re,$ca,$accion,$aaaa,$filtroCompetencia,$filtroTipo,$filtroFecha_aux,$filtroExpediente,$filtroCaratula){	

	$filtros = "";
	
	// Filtros
	$Co_f = $Ti_f = $Fe_f = $Ex_f = $Us_f = array();
		
	while (!$re->EOF) {		
		
		// corte_fallos
		$fallo = $falloensc = $fecha = $expediente = $actor = "";
		$competencia = $tipo = $usuarioF = "";	
		
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		if(isset($re->fields['fecha'])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); }
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 		
		if(isset($re->fields["competencia"])){$competencia = $re->fields["competencia"]; } 
		if(isset($re->fields["tipo"])){$tipo = $re->fields["tipo"]; } 
		//if(isset($re->fields["usuarioF"])){$usuarioF = $re->fields["usuarioF"]; } 
		
		// corte_sumarios 
		$sumario = "";		
		if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; }

		$cS = $cS_subidos = $cS_diferencia = "";
		if(isset($re->fields["cS"])){$cS = $re->fields["cS"]; } 
		if(isset($re->fields["cS_subidos"])){$cS_subidos = $re->fields["cS_subidos"]; }  
		if(isset($re->fields["cS_diferencia"])){$cS_diferencia = $re->fields["cS_diferencia"]; } 
		
		// Filtros
		//$Co_f = $Ti_f = $Fe_f = $Ex_f
		if ( $competencia != "" ){ array_push($Co_f, $competencia); }
		if ( $tipo != "" ){ array_push($Ti_f, $tipo); }
		if ( $fecha != "" ){ array_push($Fe_f, $fecha);	}	
		if ( $expediente != "" ){ array_push($Ex_f, $expediente); }		
		//if ( $usuarioF != "" ){ array_push($Us_f, $usuarioF); }

		$re->MoveNext();		
	} // while
	
	
	// Filtros
	// $filtroCompetencia $filtroTipo $filtroFecha $filtroExpte $filtroCaratula $filtroUsuario 
	
	$estado_limpiarFiltros = ' class="desabilitado" disabled';
	if ( trim($filtroCaratula) != "" ){ $estado_limpiarFiltros = ' class="habilitado"'; }
	
	$Co_f = array_values(array_unique($Co_f)); 
	sort($Co_f); // print_r($Co_f); exit;
	$Ti_f = array_values(array_unique($Ti_f));
	sort($Ti_f); // print_r($Ti_f); exit;
	$Fe_f = array_values(array_unique($Fe_f)); // print_r($Fe_f);
	$Ex_f = array_values(array_unique($Ex_f));
	sort($Ex_f); // print_r($Ex_f);
	//$Us_f = array_values(array_unique($Us_f)); // print_r($Us_f); exit;
	//sort($Us_f);
	
	$Filt = array($Co_f,$Ti_f,$Fe_f,$Ex_f);
	$nfiltro = "";
	$op = "";
	
	$filtros = '<tr>';
	
	for ($i = 0; $i < count($Filt); $i++){				
		$filtros.= '<th>';
		$filtros.= '<select onChange="yearListar(\''.$aaaa.'\',\'fechA\')" ';
		switch($i){
			case 0: 
				$filtros.= 'id="filtroCompetencia" '; 
				if ( $filtroCompetencia != "" ){ $filtros.= 'class="filtro_seleccionado" '; }
				$nfiltro = "Competencia"; 
			break;
			case 1: 
				$filtros.= 'id="filtroTipo" '; 
				if ( $filtroTipo != "" ){ $filtros.= 'class="filtro_seleccionado" '; }
				$nfiltro="Tipo"; 
			break;
			case 2: 
				$filtros.= 'id="filtroFecha" '; 
				if ( $filtroFecha_aux != "" ){ $filtros.= 'class="filtro_seleccionado" '; }
				$nfiltro="Fecha"; 
			break;
			case 3: 
				$filtros.= 'id="filtroExpediente" '; 
				if ( $filtroExpediente != "" ){ $filtros.= 'class="filtro_seleccionado" '; }
				$nfiltro="Expediente"; 
			break;
		}		
		//$filtros.= '"';
		$filtros.= '>';
		
				
		$filtros.= '<option value="">'.$nfiltro.'</option>';
		
		foreach($Filt[$i] as $vl){
			$filtros.= '<option ';
			
			if ( $vl == $filtroCompetencia || $vl == $filtroTipo || $vl == $filtroFecha_aux || $vl == $filtroExpediente ) { 
				$filtros.= 'selected="selected" ';
				$estado_limpiarFiltros = ' class="habilitado"'; 				
			}
			
			$filtros.= 'value="'.$vl.'">';
			switch($vl){								
				case "S1": $op = "Sala Primera"; break;
				case "S2": $op = "Sala Segunda"; break;
				case "ORI": $op = "Originaria"; break;
				case "Ext": $op = "Extraordinaria"; break;
				case "A": $op = "Auto"; break;
				case "S": $op = "Sentencia"; break;
				case "CP": $op = "En Pleno"; break;
				case "P": $op = "Plenario"; break;
				default: $op = $vl; break;
				
			}
			
			$filtros.= $op;
			$filtros.= '</option>';
		}		
		$filtros.= '</select>';
		$filtros.= '</th>';	
	}
	
	$filtros.= '<th colspan="3"><input type="text" id="filtroCaratula" placeholder="Car&aacute;tula" value="'.$filtroCaratula.'" onkeyup="yearListar(\''.$aaaa.'\',\'fechA\')"></th>';
	
	
	$filtros.= '<th>';
	$filtros.= '<button onclick="year_limpiar_filtros(\''.$aaaa.'\',\'fechA\')" '.$estado_limpiarFiltros.'>';
	$filtros.= '<i class="fa-solid fa-filter-circle-xmark"></i></button>';
	$filtros.= '</th>';
	
	$filtros.= '</tr>';
	
	return $filtros;	
}
*/
?>
