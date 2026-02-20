<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('historial.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;
?>
<?php
if ( $funcion == "historico_abm_F" ){
	// id_abm_f, accion
	$sale = "";
	$sql = "SELECT id_abm_f AS fallo, f.falloensc, f.fecha, f.expediente, f.actor, 
			f.magistrados, f.competencia, f.tipo, f.libro, f.fojas,
			f.web, f.ip, f.alta, f.tarea
			FROM cor_fallos_abm2 AS f 
			WHERE f.id_abm_f LIKE '".$id_abm_f."' ";				
		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	if ( $can == 1 ) { 
		
		$sale = registros($db,$res,$can,$accion); 
	}
	echo utf8_encode($sale);
}


if ( $funcion == "historialFS" ) {
	// fallo, accion
	$sale = "";
	
	$sql = "SELECT f.id AS fallo, f.falloensc, f.fecha, f.expediente, f.actor, 
			f.magistrados, f.competencia, f.tipo, f.libro, f.fojas,  
			f.f_completo, 
			f.web, f.ip, f.alta, f.usuario AS usuarioF,
			sc_fallos.alta AS sc_fallos_alta 
			FROM cor_fallos AS f 
			LEFT JOIN sc_fallos ON f.falloensc = sc_fallos.fallo
			WHERE f.id LIKE '".$fallo."' ";				
		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
		
	if ( $can == 1 ) { 
		
		$sale = registros($db,$res,$can,"historialF"); 
		
		$sql2 = "SELECT cor_fallos_abm2.id_abm_f, 
			     cor_fallos_abm2.tarea, cor_fallos_abm2.alta AS cor_fallos_abm2_alta
				 FROM cor_fallos_abm2 
				 WHERE cor_fallos_abm2.fallo LIKE '".$fallo."' 
				 AND cor_fallos_abm2.tarea LIKE 'M' 
				 ORDER BY cor_fallos_abm2.alta ASC ";		

		$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
		$can2 = $res2->RecordCount(); //echo "<br>".$sql2."<br>can2= ".$can2; exit;	
		
		
		if ( $can2 > 0 ){ //echo "<br>".$sql2."<br>can2 = ".$can2; exit;
			$sale.= registros($db,$res2,$can2,"movimientosF");
			$sale.= '<div id="abm_Fallo"></div>';
		}
		
		
		
	/*	
				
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
		
		
		if ( $can2 == 0 ){//echo "<br>".$sql2."<br>can2".$can2; exit;	
			$sale.= '<div id="maneja_sumarios" class="menu_sumarios">';
				$sale.= '<div class="menu-left">';
					$sale.= '<span class="title">Sumarios: 0</span>';
				$sale.= '</div>';	
				$sale.= '<div class="menu-right">';
					$sale.= '<button onClick="neoS(\''.$fallo.'\')" class="nuevo_sumario">';
						$sale.= '<i class="fa-solid fa-file-lines"></i> Nuevo Sumario';
					$sale.= '</button>';
				$sale.= '</div>';
			$sale.= '</div>'; 
		}
		
		if( $can2 > 0 ){
			//$sale.= '<div>Sumarios: '.$can2.'</div>';
			$sale.= registros($db,$res2,$can2,"verS"); 				
		}	
		*/		
	} 
	
	
	echo utf8_encode($sale);
	
}

?>
