<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('registros.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;
?>
<?php

if ( $funcion == "listar_causas" ) {
	// $accion = "yearListar" o "buscar_mini"
	// $orden
	// $accion Si "yearListar" -> $aaaa + $filtroCompetencia $filtroTipo $filtroFecha $filtroExpediente $filtroCaratula $filtroUsuario
	// $accion Si "buscar_mini" -> $fecha, $numero, $caratula
	
	$sale = "";	
	
	if ( isset($fecha) && $fecha != "" ) { $fecha = str_replace("-", "", $fecha); } 
	
	if ( isset($numero) && trim($numero) != "" ){
		$pos = strpos($numero,"/");
		if( $pos !== false ) { 
			$Num = explode("/",$numero);
			$numero = $Num[0];
		}	
	}
	
	$C = array();
	if ( isset($caratula) && trim($caratula) != "" ){		
		$pos = strpos($caratula," ");
		if( $pos !== false ) { $C = explode(" ",$caratula); }
		else { array_push($C,$caratula); }
	}
	
	$filtroFecha_aux = "";
	if ( isset($filtroFecha) && $filtroFecha != "" ){
		$filtroFecha_aux = $filtroFecha;
		$fF = explode( "/", $filtroFecha );
		$filtroFecha = $fF[2].$fF[1].$fF[0];
	}
	
	
	
	$sql = "SELECT f.id AS fallo, f.fecha, f.expediente, f.actor, f.competencia, f.tipo, f.usuario AS usuarioF,  
			COUNT(s.sumario) AS cS, 
			SUM(CASE WHEN s.sumensc > 0 THEN 1 ELSE 0 END) AS cS_subidos, 
			(COUNT(s.sumario) - SUM(CASE WHEN s.sumensc > 0 THEN 1 ELSE 0 END)) AS cS_diferencia 
			FROM cor_fallos AS f 
			LEFT JOIN cor_sumarios AS s ON f.id = s.fallo ";
		
	if ( $accion == "buscar_mini" ){
			$sql.= "WHERE f.expediente NOT LIKE '' ";
			if ( $fecha != "" ) { $sql.= "AND f.fecha = '".$fecha."' "; }
			if ( $numero != "" ) { $sql.= "AND f.expediente LIKE '".$numero."%' "; }
			for ( $i = 0; $i < count($C); $i++ ) {
				$sql.= "AND f.actor LIKE '%".$C[$i]."%' ";
			}
	}
	
	if ( $accion == "yearListar" ){		
		$sql.= "WHERE YEAR(f.fecha) = ".$aaaa." ";			
	} // $accion == "yearListar"		
			
	if ( isset($filtroCompetencia) && $filtroCompetencia != "" ){ 
		$sql.= "AND f.competencia LIKE '".$filtroCompetencia."' "; }
	
	if ( isset($filtroTipo) && $filtroTipo != "" ) { 
		$sql.= "AND f.tipo LIKE '".$filtroTipo."' "; }
	
	if ( isset($filtroFecha) && $filtroFecha != "" ) { $sql.= "AND f.fecha = '".$filtroFecha."' "; }
	
	if ( isset($filtroExpediente) && $filtroExpediente != "" ) { 
		$sql.= "AND f.expediente LIKE '".$filtroExpediente."' "; }
	
	if ( isset($filtroCaratula) && $filtroCaratula != "" ) { 
		$sql.= "AND f.actor LIKE '%".$filtroCaratula."%' "; }
	
	if ( isset($filtroUsuario) ){
		if ( $filtroUsuario == '-' ){ $sql.= "AND (f.usuario LIKE '' OR f.usuario IS NULL) "; }
		if ( $filtroUsuario != '-' && $filtroUsuario != "" ){
			$sql.= "AND f.usuario LIKE '".$filtroUsuario."' "; 
		}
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
	
	if ($orden == "userA"){ $sql.= "ORDER BY f.usuario ASC "; }
	if ($orden == "userD"){ $sql.= "ORDER BY f.usuario DESC ";}
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); 	//echo "<br>sql: $sql <br>can $can <br>";
	
	if ( isset($res->fields["fallo"]) ){ $fallo = $res->fields["fallo"]; } 
	$sale = $can."@@";
	
	$sale_cantidad = ""; 
	if ( $accion == "yearListar" ) { 
		$sale_cantidad = '<i class="fa-solid fa-xmark cerrarIcono" onclick="resetear()"></i>';
	}	
	$sale_cantidad.= '<div class="cantidad">';
		if ( $accion == "buscar_mini" ){ $sale_cantidad.= 'Coincidencias: '; } 
		if ( $accion == "yearListar" ) { 
			$sale_cantidad.= '<span>A&ntilde;o </span> ';
			$sale_cantidad.= '<span id="year">'.$aaaa.'</span> <span> - Fallos: </span>';
		}
		$sale_cantidad.= $can;
	$sale_cantidad.= '</div>';
	
	
	$sale_tabla = '<table id="tabla-listado">';
		$sale_tabla.= '<thead>'; 		
			//if ( $accion == "yearListar" ) {
				$sale_tabla.= armar_filtros($db,$db->Execute($sql),$can,$accion,$aaaa,$filtroCompetencia,$filtroTipo,$filtroFecha_aux,$filtroExpediente,$filtroCaratula,$filtroUsuario);
			//}			
			$sale_tabla.= encabezado();
		$sale_tabla.= '</thead>';
		$sale_tabla.= '<tbody>';
			$sale_tabla.= registros($db,$res,$can,"listar_causas"); 
		$sale_tabla.= '</tbody>';
	$sale_tabla.= '</table>';
	
	
	if ( $can == 0 ) { $sale.= $sale_cantidad; }
	
	if ( $can == 1 ){		
		if ( $accion == "buscar_mini" ) {
			//$fallo = 0;
			//if ( isset($res->fields["fallo"]) ){ $fallo = $res->fields["fallo"]; } 	
			$sale.= $fallo;
		}
		
		if ( $accion == "yearListar" ){ $sale.= $sale_cantidad.$sale_tabla; }		
	} // $can == 1
	
	if ( $can > 1 ){
		$sale.= $sale_cantidad.$sale_tabla;
	}
	
	echo utf8_encode($sale);
}


function armar_filtros($db,&$re,$ca,$accion,$aaaa,$filtroCompetencia,$filtroTipo,$filtroFecha_aux,$filtroExpediente,$filtroCaratula,$filtroUsuario){	

	$filtros = "";
	
	// Filtros
	$Co_f = $Ti_f = $Fe_f = $Ex_f = $Us_f = array();
		
	while (!$re->EOF) {		
		
		// corte_fallos
		$fallo = $falloensc = $fecha = $expediente = $actor = "";
		$competencia = $tipo = "";	
		$usuarioF = "-";
		
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		if(isset($re->fields['fecha'])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); }
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 		
		if(isset($re->fields["competencia"])){$competencia = $re->fields["competencia"]; } 
		if(isset($re->fields["tipo"])){$tipo = $re->fields["tipo"]; } 
		if(isset($re->fields["usuarioF"]) && $re->fields["usuarioF"] != ""){$usuarioF = $re->fields["usuarioF"]; } 
		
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
		if ( $usuarioF != "" ){ array_push($Us_f, $usuarioF); }
		
		$re->MoveNext();		
	} // while
	
	
	// Filtros
	
	// $filtroCompetencia $filtroTipo $filtroFecha_aux $filtroExpediente $filtroCaratula $filtroUsuario
	$estado_limpiarFiltros = ' class="desabilitado" disabled';
	
	if ( trim($filtroCompetencia) != "" || trim($filtroTipo) != "" || trim($filtroFecha_aux) != "" || trim($filtroExpediente) != "" || trim($filtroCaratula) != ""  || trim($filtroUsuario) != "" ){ 
		$estado_limpiarFiltros = ' class="habilitado"'; 
	}
	
	$Us_f = array_values(array_unique($Us_f)); // print_r($Us_f); exit;
	sort($Us_f);
	$Ti_f = array_values(array_unique($Ti_f));
	sort($Ti_f); // print_r($Ti_f); exit;
	$Co_f = array_values(array_unique($Co_f)); 
	sort($Co_f); // print_r($Co_f); exit;
	$Fe_f = array_values(array_unique($Fe_f)); // print_r($Fe_f);
	$Ex_f = array_values(array_unique($Ex_f));
	sort($Ex_f); // print_r($Ex_f);
		
	//$Filt = array($Us_f,$Ti_f,$Co_f,$Fe_f,$Ex_f); //print_r($Filt); exit;	
	//$nfiltro = "";
	//$op = "";
	
	$opcion_coincide = 0;
	$filtros = '<tr>';
		if ( isset($_SESSION['SC[nivel]']) && $_SESSION['SC[nivel]'] > 39 ){	
			$filtros.= '<th>';
				if ( $filtroUsuario != "" ){ $clase = 'filtro_seleccionado'; }
				else { $clase = ""; }
				list($fitro_opcion,$op_co) = armar_opciones($filtroUsuario,$Us_f,"filtroUsuario",$clase,"Usuario",$aaaa,$accion);
				$filtros.= $fitro_opcion;
				$opcion_coincide = $opcion_coincide + $op_co;
			$filtros.= '</th>';				
		}
	
		$filtros.= '<th>';
			if ( $filtroTipo != "" ){ $clase = 'filtro_seleccionado'; }
			else{ $clase = ""; }
			list($fitro_opcion,$op_co) = armar_opciones($filtroTipo,$Ti_f,"filtroTipo",$clase,"Tipo",$aaaa,$accion);
			$filtros.= $fitro_opcion; 
			$opcion_coincide = $opcion_coincide + $op_co;
		$filtros.= '</th>';
	
		$filtros.= '<th>';
			if ( $filtroCompetencia != "" ){ $clase = 'filtro_seleccionado'; }
			else{ $clase = ""; }
			list($fitro_opcion,$op_co) = armar_opciones($filtroCompetencia,$Co_f,"filtroCompetencia",$clase,"Competencia",$aaaa,$accion);
			$filtros.= $fitro_opcion; 
			$opcion_coincide = $opcion_coincide + $op_co;
		$filtros.= '</th>';
	
		$filtros.= '<th>';
			if ( $filtroFecha_aux != "" ){ $clase = 'filtro_seleccionado'; }
			else{ $clase = ""; }
			list($fitro_opcion,$op_co) = armar_opciones($filtroFecha_aux,$Fe_f,"filtroFecha",$clase,"Fecha",$aaaa,$accion);
			$filtros.= $fitro_opcion; 
			$opcion_coincide = $opcion_coincide + $op_co;
		$filtros.= '</th>';
		
		$filtros.= '<th>';
			if ( $filtroExpediente != "" ){ $clase = 'filtro_seleccionado'; }
			else{ $clase = ""; }
			list($fitro_opcion,$op_co) = armar_opciones($filtroExpediente,$Ex_f,"filtroExpediente",$clase,"Expediente",$aaaa,$accion);
			$filtros.= $fitro_opcion; 
			$opcion_coincide = $opcion_coincide + $op_co;
		$filtros.= '</th>';
	
		$filtros.= '<th colspan="3"><input type="text" id="filtroCaratula" placeholder="Car&aacute;tula" onkeyup="listar_causas(\''.$aaaa.'\',\'fechA\',\''.$accion.'\')"></th>';
		if ( trim($filtroCaratula) != "" ){ $opcion_coincide++; }
		
		$filtros.= '<th>';
			$filtros.= '<button ';
			if ( $opcion_coincide == 0 ){ $filtros.= 'disabled '; }
				$filtros.= 'onclick="$(\'#lista-causas\').empty(); listar_causas(\''.$aaaa.'\',\'fechA\',\''.$accion.'\')" '.$estado_limpiarFiltros.'>';
				$filtros.= '<i class="fa-solid fa-filter-circle-xmark"></i>';
			$filtros.= '</button>';
		$filtros.= '</th>';
	
	$filtros.= '</tr>';
	
	
	
	//echo $filtros. " - ". $opcion_coincide; exit;
	/*for ($i = 0; $i < count($Filt); $i++){				
		$filtros.= '<th>';
		$filtros.= '<select onChange="listar_causas(\''.$aaaa.'\',\'fechA\',\''.$accion.'\')" ';
		switch($i){			
			case 0: 				
				$filtros.= 'id="filtroUsuario" '; 
				if ( $filtroUsuario != "" ){ $filtros.= 'class="filtro_seleccionado" '; }
				$nfiltro="Usuario";
			break;
			case 1: 
				$filtros.= 'id="filtroTipo" '; 
				if ( $filtroTipo != "" ){ $filtros.= 'class="filtro_seleccionado" '; }
				$nfiltro="Tipo"; 
			break;
			case 2: 
				$filtros.= 'id="filtroCompetencia" '; 
				if ( $filtroCompetencia != "" ){ $filtros.= 'class="filtro_seleccionado" '; }
				$nfiltro = "Competencia"; 
			break;
			case 3: 
				$filtros.= 'id="filtroFecha" '; 
				if ( $filtroFecha_aux != "" ){ $filtros.= 'class="filtro_seleccionado" '; }
				$nfiltro="Fecha"; 
			break;
			case 4: 
				$filtros.= 'id="filtroExpediente" '; 
				if ( $filtroExpediente != "" ){ $filtros.= 'class="filtro_seleccionado" '; }
				$nfiltro="Expediente"; 
			break;
		}		
		//$filtros.= '"';
		$filtros.= '>';
		
				
		$filtros.= '<option value="">'.$nfiltro.'</option>'; // echo $filtros; exit;
	
		$v1 = "";
		foreach($Filt[$i] as $vl){ //echo $vl." - ".$filtroUsuario; exit;
			$filtros.= '<option ';
			
			if ( $vl == $filtroTipo || $vl == $filtroCompetencia || $vl == $filtroFecha_aux || $vl == $filtroExpediente   ) { 
				//$filtros.= 'selected="selected" ';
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
	//echo $filtros; exit;
	//$filtros.= '<th colspan="2"><input type="text" id="filtroCaratula" placeholder="Car&aacute;tula" value="'.$filtroCaratula.'" onkeyup="ingresar_filtro_caratula(\''.$aaaa.'\',\'fechA\',\''.$accion.'\')"></th>';
	$filtros.= '<th colspan="3"><input type="text" id="filtroCaratula" placeholder="Car&aacute;tula" onkeyup="listar_causas(\''.$aaaa.'\',\'fechA\',\''.$accion.'\')"></th>';
	
	$filtros.= '<th>';
	$filtros.= '<button onclick="$(\'#lista-causas\').empty(); listar_causas(\''.$aaaa.'\',\'fechA\',\''.$accion.'\')" '.$estado_limpiarFiltros.'>';
	$filtros.= '<i class="fa-solid fa-filter-circle-xmark"></i></button>';
	$filtros.= '</th>';
	
	$filtros.= '</tr>';
	*/
	return $filtros;	
}

function armar_opciones($valor_filtrado,$Vector,$filtroName,$clase,$valor_inicial,$aaaa,$accion){
	
	$coincide = 0;
	
	$opciones = '<select onChange="listar_causas(\''.$aaaa.'\',\'fechA\',\''.$accion.'\')" ';
		$opciones.= 'id="'.$filtroName.'" '; 
		$opciones.= 'class="'.$clase.'" '; 
	$opciones.= '>';
		$opciones.= '<option value="">'.$valor_inicial.'</option>';
			foreach($Vector as $ve){ //echo $ve." - ".$filtroName; exit;
				$opciones.= '<option ';
				$opciones.= 'value="'.$ve.'">'; 
				//$opciones.= $ve;
					switch($ve){								
						case "S1": $opciones.= "Sala Primera"; break;
						case "S2": $opciones.= "Sala Segunda"; break;
						case "ORI": $opciones.= "Originaria"; break;
						case "Ext": $opciones.= "Extraordinaria"; break;
						case "A": $opciones.= "Auto"; break;
						case "S": $opciones.= "Sentencia"; break;
						case "CP": $opciones.= "En Pleno"; break;
						case "P": $opciones.= "Plenario"; break;
						default: $opciones.= $ve; break;				
					} // switch
				
				$opciones.= '</option>';
				if ( $ve === $valor_filtrado ) { $coincide = 1; }
			}
	$opciones.= '</select>';
				
	return array ($opciones,$coincide);
	
}
?>
