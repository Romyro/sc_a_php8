<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
//print_r($_SESSION);
if ( !isset($_SESSION['SC[cargar]']) || !isset($_SESSION['SC[usuario]']) || !isset($_SESSION['SC[idU]'])  || !isset($_SESSION['SC[nivel]'])) {
	// Redirigir a la página de inicio de sesión
	header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_sc/index_sc.php");
	exit; // Asegura que el script se detenga después de la redirección
} else {	
    // Decodificar la cookie existente
    $datos = base64_decode($_COOKIE['sc_usuario']);
    list($usuario, $nivel) = explode("|", $datos);
    // Modificar los datos si es necesario
    $_SESSION['SC[usuario]'] = $usuario;
    $_SESSION['SC[nivel]'] = $nivel;
    // Volver a codificar y actualizar la cookie sin perder datos
    setcookie("sc_usuario", base64_encode($usuario . "|" . $nivel), time() + (4 * 60 * 60), "/jur/interno/", "wwwjuri.jus.mendoza.gov.ar", false, false);
	session_regenerate_id(true); // ðŸ"" Genera un nuevo ID y elimina el anterior para mayor seguridad
	$_SESSION['ultimo_acceso'] = time(); // Guarda el nuevo tiempo de referencia
}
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

if ( $funcion == "verFS" ) {
	// fallo, sumario, accion
	$sale = "";
	
	$sql = "SELECT f.id AS fallo, f.falloensc, f.fecha, f.expediente, f.actor, 
			f.magistrados, f.competencia, f.tipo, f.libro, f.fojas,  
			f.f_completo, 
			f.web, f.ip, f.alta, f.usuario AS usuarioF,
			sc_fallos.alta AS sc_fallos_alta, 
			COUNT(n.id_nota) AS cN 
			FROM cor_fallos AS f 
			LEFT JOIN sc_fallos ON f.falloensc = sc_fallos.fallo 			
			LEFT JOIN cor_notas AS n ON f.id = n.fallo
			WHERE f.id LIKE '".$fallo."' ";				
		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
		
	if ( $can == 1 ) { 
		
		list($el_fallo,$f_invalido) = registros($db,$res,$can,"verF"); //echo 'f_invalido= '.$f_invalido; exit;
		$sale.= $el_fallo; 		
		///$sale.= 'f_invalido= '.$f_invalido;
		$sale.= "@@";			
		$sql2 = "SELECT s.fallo, s.sumario, s.materia, s.voces, s.texto, s.sumensc,				
				 s.idem, s.idem_fecha, s.mantieneF, s.mantieneS, 
				 s.voto, s.adhiereV, s.disidente, s.adhiereD, 
				 s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA, s.otrovoto, s.adhiereO, 
				 s.usuario AS usuarioS, 
				 sc_sumarios.alta AS sc_sumarios_alta 
				 FROM cor_sumarios AS s 
				 LEFT JOIN sc_sumarios ON s.sumensc = sc_sumarios.sumario 
				 WHERE s.fallo LIKE '".$fallo."' 
				 ORDER BY s.sumario ASC ";
		$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
		$can2 = $res2->RecordCount(); //echo "<br>".$sql2."<br>can2".$can2; exit;	
		
		if ( $can2 == 0 ){
			$sale.= manejar_sumarios($fallo, $can2, $si_subido=0, $no_subido=0);
		} 
		
		if ( $can2 > 0 ){
			if ( $f_invalido == true ){  
				$sale.= registros($db,$res2,$can2,"verS_invalido"); 
			} else {
				$sale.= registros($db,$res2,$can2,"verS_valido");
			}
		} // $can2 > 0
		
		
		
		
		
		//if( $can2 > 0 ){
			//$sale.= '<div>Sumarios: '.$can2.'</div>';
			
			
			 				
		//}
		
				
	} // $can == 1
	
	
	echo utf8_encode($sale);
	
}

if ( $funcion == "buscarAntes" ) {
	// $numero, $fecha, $accion= "antesE"
	
	$sale = "";		
	// Restar 10 años a la fecha actual
	$fechaLimite = date('Ymd', strtotime('-10 years')); //echo $fechaLimite; exit;
	$pos = strpos($numero,"/");
	if( $pos !== false ) { 
		$Num = explode("/",$numero);
		$numero = $Num[0];
	}	
	
	if ( $fecha != "" ) { $fecha = str_replace("-", "", $fecha); } 

	
	$sql = "SELECT f.id AS fallo, f.fecha, f.expediente, f.actor, f.competencia, f.tipo 
			FROM cor_fallos AS f
			WHERE (f.expediente LIKE '".$numero."' OR f.expediente LIKE '".$numero."/%' ) ";
			if ( $fecha != "" ){ $sql.= "AND f.fecha = '".$fecha."' ";	}
	//$sql.= "AND f.fecha > '".$fechaLimite."' ";	 //echo $sql; exit;
	//$sql.= "LIMIT 1 ";		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();	
	
	$sale = $can."@@";
	
	/*if ( $can > 0 ){
		$sale.= registros($db,$res,$can,$accion);
	}*/
	
	if ( $can > 0 ) {
		if ( $can == 1 ){
			$sale.=  $res->fields["actor"];
			$sale.=  "@@".$res->fields["fallo"];
		}
		
		if ( $can > 1 ){
			$sale.= registros($db,$res,$can,$accion);
		}
	} // $can > 0
	echo utf8_encode($sale);

}



/**/
/*
function year_registros($db,$re,$ca,$accion,$aaaa,$filtroCompetencia,$filtroTipo,$filtroFecha_aux,$filtroExpediente,$filtroCaratula,$filtroUsuario){
	$registros = "";
	
	
	
	if ( $accion == "yearListar" ) { }
		
	// Filtros
	$Co_f = $Ti_f = $Fe_f = $Ex_f = $Us_f = array();
	
	while (!$re->EOF) {		
		
		// corte_fallos
		$fallo = $falloensc = $relacionados = $fecha = $expediente = $actor = "";
		$magistrados = $competencia = $tipo = $libro = $fojas = $web = "";	
		$usuarioF = "";	
		
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		if(isset($re->fields["falloensc"])){$falloensc = $re->fields["falloensc"]; } 
		//if(isset($re->fields["relacionados"])){$relacionados = $re->fields["relacionados"]; }	
		if(isset($re->fields['fecha'])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); }
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 
		//if(isset($re->fields["magistrados"])){$magistrados = $re->fields["magistrados"]; } 		
		if(isset($re->fields["competencia"])){$competencia = $re->fields["competencia"]; } 
		if(isset($re->fields["tipo"])){$tipo = $re->fields["tipo"]; } 
		//if(isset($re->fields["libro"])){$libro = $re->fields["libro"]; } 
		//if(isset($re->fields["fojas"])){$fojas = $re->fields["fojas"]; } 
		if(isset($re->fields["web"])){$web = $re->fields["web"]; }  
		if(isset($re->fields["usuarioF"])){$usuarioF = $re->fields["usuarioF"]; } 
		
		// corte_sumarios 
		$sumario = $materia = $voces = $texto = $sumensc = $estado = "";
		$mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO = "";
		$altaS = "";
		$usuarioS = "";
		
//		if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; } 
//		if(isset($re->fields["materia"])){$materia = $re->fields["materia"]; } 
//		if(isset($re->fields["voces"])){$voces = $re->fields["voces"]; } 
//		if(isset($re->fields["texto"])){$texto = $re->fields["texto"]; } 
		if(isset($re->fields["sumensc"])){$sumensc = $re->fields["sumensc"]; } 		
		if(isset($re->fields["estado"])){$estado = $re->fields["estado"]; }  
//		if(isset($re->fields["mantieneF"])){$mantieneF = $re->fields["mantieneF"]; } 
//		if(isset($re->fields["mantieneS"])){$mantieneS = $re->fields["mantieneS"]; } 
//		if(isset($re->fields["voto"])){$voto = $re->fields["voto"]; } 
//		if(isset($re->fields["adhiereV"])){$adhiereV = $re->fields["adhiereV"]; } 
//		if(isset($re->fields["disidente"])){$disidente = $re->fields["disidente"]; } 
//		if(isset($re->fields["adhiereD"])){$adhiereD = $re->fields["adhiereD"]; } 
//		if(isset($re->fields["minoria"])){$minoria = $re->fields["minoria"]; } 
//		if(isset($re->fields["adhiereM"])){$adhiereM = $re->fields["adhiereM"]; } 
//		if(isset($re->fields["ampliatorio"])){$ampliatorio = $re->fields["ampliatorio"]; } 
//		if(isset($re->fields["adhiereA"])){$adhiereA = $re->fields["adhiereA"]; } 
//		if(isset($re->fields["otrovoto"])){$otrovoto = $re->fields["otrovoto"]; } 
//		if(isset($re->fields["adhiereO"])){$adhiereO = $re->fields["adhiereO"]; } 
//		if(isset($re->fields["usuarioS"])){$usuarioS = $re->fields["usuarioS"]; } 
//		
//		if(isset($re->fields["altaS"])){$altaS = date("d/m/Y",strtotime($re->fields['altaS'])); }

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
		
		
		// Competencia
		$comp = ""; 
		switch($competencia) {
			case "S1": $comp = "Sala Primera"; break;
			case "S2": $comp = "Sala Segunda"; break;
			case "ORI": $comp = "Originaria"; break;
			case "EXT": $comp = "Extraordinaria"; break;
		} // switch
		
		// Tipo de Resolucion
		$tipoR = "";
		switch($tipo){
			case "A": $tipoR = '<span title="Auto">'.$tipo.'</span>'; break;
			case "S": $tipoR = '<span title="Sentencia">'.$tipo.'</span>'; break;
			case "CP": $tipoR = '<span title="En Pleno">'.$tipo.'</span>'; break;
			case "P": $tipoR = '<span title="Plenario">'.$tipo.'</span>'; break;
		}
				
//		
// $accion == "yearListar"		
//
		if ( $accion == "yearListar" ) { 		
			$registros.= '<tr onclick="verFS(\''.$fallo.'\',\''.$sumario.'\',\'verFS\')">';
				$registros.= '<td class="izq">'.$comp.'</td>';
				$registros.= '<td class="cen">'.$tipoR.'</td>';
				$registros.= '<td class="cen">'.$fecha.'</td>';
				$registros.= '<td class="cen">'.$expediente.'</td>';
				$registros.= '<td class="izq">'.trim($actor).'</td>';
				$registros.= '<td class="cen">'.$cS.'</td>';
				$registros.= '<td class="cen">'.$cS_subidos.'</td>';
				$registros.= '<td class="cen">';	
					if ( $cS_diferencia == 0 ) { $registros.= '<span class="sisubi">'.$cS_diferencia.'</span>'; }
					if ( $cS_diferencia > 0 ) { $registros.= '<span class="nosubi">'.$cS_diferencia.'</span>'; }
				$registros.= '</td>';
			$registros.= '</tr>';
		} //  $accion == "yearListar"

		
		$re->MoveNext();		
	} // while
	
	// Filtros
	//$Co_f = $Ti_f = $Fe_f = $Ex_f
	//$filtroCompetencia $filtroTipo $filtroFecha $filtroExpte

	$Co_f = array_values(array_unique($Co_f)); 
	sort($Co_f); // print_r($Co_f); exit;
	$Ti_f = array_values(array_unique($Ti_f));
	sort($Ti_f); // print_r($Ti_f); exit;
	$Fe_f = array_values(array_unique($Fe_f)); // print_r($Fe_f);
	$Ex_f = array_values(array_unique($Ex_f));
	sort($Ex_f); // print_r($Ex_f);
	$Us_f = array_values(array_unique($Us_f)); // print_r($Us_f); exit;
	sort($Us_f);
	$Filt = array($Co_f,$Ti_f,$Fe_f,$Ex_f);
	$filtros = "";
	$nfiltro = "";
	$op = "";
	
	for ($i = 0; $i < count($Filt); $i++){
		//$filt_seleccionado = "";
	
		$filtros.= '<td>';
		$filtros.= '<select onChange="yearListar(\''.$aaaa.'\',\'fechA\')" id="';
		switch($i){
			case 0: 
				$filtros.= 'filtroCompetencia'; 
				$nfiltro = "Competencia"; 
			break;
			case 1: 
				$filtros.= 'filtroTipo'; 
				$nfiltro="Tipo"; 
			break;
			case 2: 
				$filtros.= 'filtroFecha'; 
				$nfiltro="Fecha"; 
			break;
			case 3: 
				$filtros.= 'filtroExpediente'; 
				$nfiltro="Expediente"; 
			break;
		}		
		$filtros.= '">';
		
		//$filtros.= '<option value=""'.$filt_seleccionado.'>'.$nfiltro.'</option>';
		$filtros.= '<option value="">'.$nfiltro.'</option>';
		
		foreach($Filt[$i] as $vl){
			$filtros.= '<option ';
			
			if ( $vl == $filtroCompetencia || $vl == $filtroTipo || $vl == $filtroFecha_aux || $vl == $filtroExpediente ) { 
				$filtros.= 'selected="selected" '; 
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
		$filtros.= '</td>';	
	}
	
	$filtros.= '<td><input type="text" id="filtroCaratula" placeholder="Car&aacute;tula" value="'.$filtroCaratula.'"></td>';
	
	$filtros.= '<td colspan="2">';
	$filtros.= '<select onChange="yearListar(\''.$aaaa.'\',\'fechA\')" id="filtroUsuario">';
	$filtros.= '<option value="">Usuario</option>';	
	
	for ( $i = 0; $i < count($Us_f); $i++ ){	
		$filtros.='<option ';
		if (  $Us_f[$i] != "" && $Us_f[$i] == $filtroUsuario ) { $filtros.= 'selected="selected" '; }
		$filtros.= 'value="'.$Us_f[$i].'">'.$Us_f[$i].'</option>';	
	}
	if ( $filtroUsuario == "" || $filtroUsuario == 's/u' ) {
		$filtros.= '<option ';
		if ( $filtroUsuario == 's/u' ) { $filtros.= 'selected="selected"'; }
		$filtros.= 'value="s/u">-Sin Usuario-</option>';	
	}
	
	$filtros.= '</select>';
	$filtros.= '</td>';	
		
	$filtros.= '<td>&nbsp;</td>';
			
	return $filtros."@@".$registros;	
}
*/

?>
