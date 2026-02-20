<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('registros.inc.php');
include('logico_cor.php');
include('voces_cor.php');
include('ip.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
}// exit;
?>
<?php
// SUMARIOS

if ( $funcion == "abmS" ){
	// DATOS ALTA 
	// $accion, $fallo, $sumario,
	// $materia, $voces, $texto, 
	// $mantieneF, $mantieneS, $textoIdem, $fechaIdem, 
	// $tipoVotoS, $voto, $minoria, $adhiereV
	// $disidente, $adhiereD, $ampliatorio, $adhiereA,
	// $otrovoto, $adhiereO
			
	$sale = "";
	$ip = getRealIpAddr();	
	$alta = date('YmdHis');
	$afe = 0;
	$neo_sumario = 0;
	$afe_relacionados = 0;
	
	$modifica_cor_voces = "";
	$voces_antes = "";	
	
	$usuario = $nivel = "";
	if ( isset($_SESSION['SC[usuario]']) &&  $_SESSION['SC[usuario]'] != "" ){ 
		$usuario = $_SESSION['SC[usuario]']; 
	} else {  
		//if ( isset($_COOKIE["SC"]["usuario"]) && $_COOKIE["SC"]["usuario"] != "" ) { $usuario = $_COOKIE["SC"]["usuario"]; }
		if ( isset($_COOKIE['sc_usuario'])) {
    		$datosCodificados = $_COOKIE['sc_usuario'];
    		$Datos = explode("|", base64_decode($datosCodificados)); // Decodifica y separa valores
    		$usuario = htmlspecialchars($Datos[0], ENT_QUOTES, 'UTF-8');
    		$nivel = htmlspecialchars($Datos[1], ENT_QUOTES, 'UTF-8');
		}
	}
		
	if ( $accion == "altaS" || $accion == "modificaS" ) {
		$texto = str_replace("'", '"', $texto);	
	}
	
	
	if ( $accion == "editaS" ) {
		$sql = "SELECT s.sumario, s.fallo, 
		        s.materia, s.voces, s.texto, 
				s.idem, s.idem_fecha, s.mantieneF, s.mantieneS, 
				s.voto, s.adhiereV, s.disidente, s.adhiereD, s.minoria,
				s.ampliatorio, s.adhiereA, s.otrovoto, s.adhiereO 
				FROM cor_sumarios AS s ";
		$sql.= "WHERE s.fallo LIKE '".$fallo."' ";
		$sql.= "AND s.sumario LIKE '".$sumario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
		$can = $res->RecordCount();
		$sale = $can."@@";
		if ( $can == 1 ) { $sale.= registros($db,$res,$can,$accion); }
		echo utf8_encode($sale);
		exit;	
	} // $accion == "editaS"
	
	
	
		
	if ( $accion == "altaS"  ) {	
		
		$sql = "INSERT INTO cor_sumarios (
				materia, voces, texto, fallo, 
				idem, idem_fecha, mantieneF, mantieneS, 
				voto, adhiereV, disidente, adhiereD, minoria,
				ampliatorio, adhiereA, otrovoto, adhiereO,
				alta, ip, usuario 
				) ";
		$sql.= "VALUES (
				'$materia', '$voces', '$texto', '$fallo',
				'$textoIdem', '$fechaIdem', '$mantieneF', '$mantieneS', 
				'$voto', '$adhiereV', '$disidente', '$adhiereD', '$minoria', 
				'$ampliatorio', '$adhiereA', '$otrovoto', '$adhiereO', 
				'$alta', '$ip', '$usuario' 
				)";	//echo $sql; exit;
				
		$res= $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$afe = $db->Affected_Rows();
		
		if( $afe == 1 ) {
			// Buscar sumario grabado con sumario maximo 
			$sql2 = "SELECT s.sumario AS neo_sumario
					 FROM cor_sumarios AS s ";
			$sql2.= "WHERE s.sumario = (SELECT MAX(sumario) FROM cor_sumarios) 
					 AND s.alta = '".$alta."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount();				
			
			if ( $can2 == 1 ){
				if ( isset($res2->fields["neo_sumario"]) ) { $neo_sumario = $res2->fields["neo_sumario"]; }	
				
				if ( $neo_sumario > 0 ){
					
					$logico = logico_cor($db,$fallo,$neo_sumario,$accion);					
					
					// Actualizar cor_voces
					$modifica_cor_voces = cor_voces_comparar($db,$voces_antes="",$voces,$accion);					
					
					// Cargar en cor_fallos.relacionados el nuevo sumario						
					$sql3 = "SELECT cor_fallos.relacionados AS relacionaS 
							 FROM cor_fallos 
							 WHERE id LIKE '".$fallo."' ";
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
					$can3 = $res3->RecordCount();
					$relacionaS = "";
					if ( isset($res3->fields["relacionaS"]) ) { $relacionaS = $res3->fields["relacionaS"]; }	
					if ( $relacionaS == "" ) { $relacionaS = $neo_sumario; }
					else { $relacionaS.= "-".$neo_sumario; }					
					
					$sql3 = "UPDATE cor_fallos SET relacionados = '$relacionaS' 
							 WHERE cor_fallos.id LIKE '".$fallo."' "; //echo $sql3; exit;
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
					$afe_relacionados =  $db->Affected_Rows();					
				} // $neo_sumario > 0			
			} // $can2 == 1
			
			
		} // $afe == 1
		echo $afe."@@".$neo_sumario."@@".$afe_relacionados."@@".$modifica_cor_voces;
		exit;		
	} //  $accion == "altaS"
		
	
	if ( $accion == "modificaS" ) {
		//echo $accion."<br>";		
		$logico = logico_cor($db,$fallo,$sumario,$accion);
		$voces_antes = cor_voces_antes($db,$sumario);
		//echo "sumario: ".$sumario." - voces_antes: ".$voces_antes."<br>";
		//echo $accion."<br>"; exit;
		
		$sql = "UPDATE cor_sumarios SET materia = '$materia', 
				voces = '$voces', 
				texto = '$texto', 
				idem = '$textoIdem', 
				idem_fecha = '$fechaIdem',					
				mantieneF = '$mantieneF', 
				mantieneS = '$mantieneS', 
				voto = '$voto', 
				adhiereV = '$adhiereV', 
				disidente = '$disidente',
				adhiereD = '$adhiereD', 
				minoria = '$minoria', 
				ampliatorio = '$ampliatorio',
				adhiereA = '$adhiereA',
				otrovoto = '$otrovoto',
				adhiereO = '$adhiereO'
				WHERE sumario LIKE '".$sumario."' ";				
		//echo $sql; exit;
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
		$afe = $db->Affected_Rows();
		
		if ( $afe == 1 ) {
			$modifica_cor_voces = cor_voces_comparar($db,$voces_antes,$voces,$accion);			
		}
		
		if ( $afe != 1){
			$logico = deshacer_logicoS_cor($db,$logico,$fallo,$sumario);
		}
		echo $afe."@@".$modifica_cor_voces; exit;
	} // $accion == "modificaS"
	
	
	
	if ( $accion == "eliminaS" ) {
		
		$logico = logico_cor($db,$fallo,$sumario,$accion);
		
		$voces_antes = cor_voces_antes($db,$sumario);
		//$modifica_cor_voces = cor_voces_comparar($db,$voces_antes,$voces="",$accion);	
		//echo $modifica_cor_voces; exit;
			
		$sql = "DELETE FROM cor_sumarios WHERE fallo LIKE '".$fallo."' 
				AND sumario LIKE '".$sumario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		
		
		if ( $afe == 1 ){
			// Actualizar cor_voces
			$modifica_cor_voces = cor_voces_comparar($db,$voces_antes,$voces="",$accion);		
			
			// Eliminar de cor_fallos.relacionados el  sumario
			$sql2 = "SELECT cor_fallos.relacionados AS relacionaS
					 FROM cor_fallos 
					 WHERE id LIKE '".$fallo."' ";
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount();
			if ( $can2 == 1 ) {
				$relacionaS = "";
				if ( isset($res2->fields["relacionaS"]) ) { $relacionaS = $res2->fields["relacionaS"]; }
				//echo $relacionaS."<br>";
				
				if ( $relacionaS != "" ) { 
					$R = array();
					$pos = strpos($relacionaS,"-");
					if ( $pos !== false ) { 			
						$R = explode("-", $relacionaS); 
					} else { 
						array_push($R, $relacionaS);
					}
										
					if (($key = array_search($sumario, $R)) !== false) { unset($R[$key]); }
    				
					$neoRelacionaS = implode("-", $R); //echo $neoRelacionaS; exit;
					$sql3 = "UPDATE cor_fallos SET relacionados = '$neoRelacionaS' 
							 WHERE cor_fallos.id LIKE '".$fallo."' ";  //echo $sql3; exit;
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());
					$afe_relacionados =  $db->Affected_Rows();	
											
				} // $relacionaS != ""				
			} // $can2 == 1			
		} else {
			$logico = deshacer_logicoS_cor($db,$logico,$fallo,$sumario);
		} //  $afe == 1
		
		echo $afe."@@".$afe_relacionados."@@".$modifica_cor_voces;
		exit;			
	} //$accion == "eliminaS"
	
	
}

?>
