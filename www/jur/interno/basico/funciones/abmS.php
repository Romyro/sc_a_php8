<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('abm.inc.php');
include('ip.php');
include('optimizar3.php');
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
	// accion, fallo, sumario, materia, voces, texto, tipoVotoS, voto, adhiereV, 
	// disidente, adhiereD, ampliatorio, adhiereA, otrovoto, adhiereO
	
//	$usuario = $_SESSION['Jur[usuario]'];
	$usuario = "";
	
	$sale = "";
	$ip = getRealIpAddr();	
	
	$alta = date('YmdHis');
	
	$afe = 0;
	$neo_sumario = 0;
	$afe_relacionados = 0;
	
	// Reemplazar en $texto comillas simples
	if ( $accion == "altaS" || $accion == "modificaS" ) {
		$texto = str_replace("'", '"', $texto);	
	}
	
	
	if ( $accion == "altaS" ) {	
		
		$sql = "INSERT INTO cor_base_sumarios (
				materia, voces, texto, fallo,
				voto, adhiereV, disidente, adhiereD, 
				ampliatorio, adhiereA, otrovoto, adhiereO,
				alta, ip, usuario 
				) ";
		$sql.= "VALUES (
				'$materia', '$voces', '$texto', '$fallo', 
				'$voto', '$adhiereV', '$disidente', '$adhiereD',  
				'$ampliatorio', '$adhiereA', '$otrovoto', '$adhiereO', 
				'$alta', '$ip', '$usuario' 
				)";	//echo $sql; exit;
				
		$res= $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$afe = $db->Affected_Rows();
		
		if( $afe == 1 ) {						
			// Buscar sumario grabado con sumario maximo 
			$sql2 = "SELECT s.sumario AS neo_sumario
					 FROM cor_base_sumarios AS s ";
			$sql2.= "WHERE s.sumario = (SELECT MAX(sumario) FROM cor_base_sumarios) 
					 AND s.alta = '".$alta."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount();				
			
			if ( $can2 == 1 ){
				if ( isset($res2->fields["neo_sumario"]) ) { $neo_sumario = $res2->fields["neo_sumario"]; }	
				
				if ( $neo_sumario > 0 ){
					// 1 - Cargar en cor_base_fallos.relacionados el nuevo sumario	
					// 2 - Vverificar votos con jueces firmantes del fallo, campo cor_base_fallos.magistrados					
					$sql3 = "SELECT cor_base_fallos.relacionados AS relacionaS, cor_base_fallos.magistrados AS magistS 
							 FROM cor_base_fallos 
							 WHERE fallo LIKE '".$fallo."' ";
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
					$can3 = $res3->RecordCount();
					
					// 1 - Cargar en cor_base_fallos.relacionados el nuevo sumario
					$relacionaS = "";
					if ( isset($res3->fields["relacionaS"]) ) { $relacionaS = $res3->fields["relacionaS"]; }	
					if ( $relacionaS == "" ) { $relacionaS = $neo_sumario; }
					else { $relacionaS.= "-".$neo_sumario; }					
					
					// 2 - Vverificar votos con jueces firmantes del fallo, campo cor_base_fallos.magistrados
					$magistS = "";
					if ( isset($res3->fields["magistS"]) ) { $magistS = $res3->fields["magistS"]; }						
					$jueces_verificados = verificarVotos($magistS,$voto,$adhiereV,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otrovoto,$adhiereO);
					
					$sql3 = "UPDATE cor_base_fallos 
							 SET relacionados = '$relacionaS',
							 magistrados = '$jueces_verificados'  
							 WHERE cor_base_fallos.fallo LIKE '".$fallo."' "; //echo $sql3; exit;
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
					$afe_relacionados =  $db->Affected_Rows();					
				} // $neo_sumario > 0			
			} // $can2 == 1	
		} // $afe == 1
		
		/// Optimizar cor_base_voces
		//- Actualizar tabla cor_base_voces - Despúes de grabar sumario nuevo
		$acVo = actualizarVoces($db,$fallo,$sumario,"",$voces,$accion);
		
		echo $afe."@@".$neo_sumario."@@".$afe_relacionados;
		exit;		
	} //  $accion == "altaS"
		
	
	if ( $accion == "modificaS" ) {		
		
		/// Optimizar cor_base_voces
		/// Antes de modificar: obtener el valor del campo voces 	
		$voces_anteriores = vocesAnteriores($db,$fallo,$sumario); // optimizar.php
		
		
		$sql = "UPDATE cor_base_sumarios SET materia = '$materia', 
				voces = '$voces', 
				texto = '$texto', 
				fallo = '$fallo', 
				voto = '$voto', 
				adhiereV = '$adhiereV', 
				disidente = '$disidente',
				adhiereD = '$adhiereD', 
				ampliatorio = '$ampliatorio',
				adhiereA = '$adhiereA',
				otrovoto = '$otrovoto',
				adhiereO = '$adhiereO',
				usuario = '$usuario' 
				WHERE sumario LIKE '".$sumario."' ";				
		//echo $sql; exit;
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
		$afe = $db->Affected_Rows();
		
		if ( $afe == 1 ){
			
			// Verificar votos con jueces firmantes del fallo, campo cor_base_fallos.magistrados
			$sql2 = "SELECT cor_base_fallos.magistrados AS magistS 
					 FROM cor_base_fallos 
					 WHERE fallo LIKE '".$fallo."' ";
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount();
			$magistS = "";
			if ( isset($res2->fields["magistS"]) ) { $magistS = $res2->fields["magistS"]; }						
			$jueces_verificados = verificarVotos($magistS,$voto,$adhiereV,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otrovoto,$adhiereO);
			//echo $jueces_verificados; exit;
			
			if (  $jueces_verificados != "" && $magistS != $jueces_verificados ){
				$sql3 = "UPDATE cor_base_fallos 
						 SET magistrados = '$jueces_verificados'  
						 WHERE cor_base_fallos.fallo LIKE '".$fallo."' "; //echo $sql3; exit;
				$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
				$afe_magistrados =  $db->Affected_Rows();						
			}
			
			/// Optimizar cor_base_voces
			if ( $voces_anteriores != $voces ){				
				//- Actualizar tabla cor_base_voces - Despúes de modificar sumario
				$acVo = actualizarVoces($db,$fallo,$sumario,$voces_anteriores,$voces,$accion);				
			}
		}
		
		echo $afe."@@"; exit;
	} // $accion == "modificaS"
	
	
		
	if ( $accion == "eliminaS" ) {
		
		/// Optimizar cor_base_voces
		//- Antes de eliminar: obtener el valor del campo voces 	
		$voces_anteriores = vocesAnteriores($db,$fallo,$sumario); // optimizar.php
		
			
		$sql = "DELETE FROM cor_base_sumarios WHERE fallo LIKE '".$fallo."' 
				AND sumario LIKE '".$sumario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		
		if ( $afe == 1 ){
			
			/// Actualizar tabla cor_base_voces - Despúes de grabar sumario nuevo
			$acVo = actualizarVoces($db,$fallo,$sumario,$voces_anteriores,"",$accion);
			
			// Eliminar de cor_base_fallos.relacionados el sumario
			$sql2 = "SELECT f.relacionados AS relacionaS
					 FROM cor_base_fallos AS f
					 WHERE f.fallo LIKE '".$fallo."' ";
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount();
			if ( $can2 == 1 ) {
				
				
				$relacionaS = "";
				if ( isset($res2->fields["relacionaS"]) ) { $relacionaS = $res2->fields["relacionaS"]; }
				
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
					
					$sql3 = "UPDATE cor_base_fallos SET relacionados = '$neoRelacionaS' 
							 WHERE cor_base_fallos.fallo LIKE '".$fallo."' ";  echo $sql3; exit;
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());
					$afe_relacionados =  $db->Affected_Rows();	
					
							
				} // $relacionaS != ""
				
			} // $can2 == 1			
		} //  $afe == 1
		
		echo $afe."@@".$afe_relacionados;
		exit;			
	} //$accion == "eliminaS"
	
	
	if ( $accion == "editaS" ) {
		$sql = "SELECT s.sumario, s.materia, s.voces, s.texto, s.fallo, 
				s.voto, s.adhiereV, s.disidente, s.adhiereD, 
				s.ampliatorio, s.adhiereA, s.otrovoto, s.adhiereO 
				FROM cor_base_sumarios AS s 
				WHERE s.fallo LIKE '".$fallo."' 
				AND s.sumario LIKE '".$sumario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
		$can = $res->RecordCount();
		$sale = $can."@@";
		if ( $can == 1 ) { $sale.= registros($db,$res,$can,$accion); }
		echo utf8_encode($sale);
		exit;	
	} // $accion == "editaS"
	
	//$sale = $afe."@@".$neo_sumario;
	
}


function verificarVotos($magistS,$voto,$adhiereV,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otrovoto,$adhiereO){
	
	$args = func_get_args();
    $args_aux = array();
	$J_aux = array();
	$M_aux = array();

    // Aplicar las transformaciones a cada argumento
    foreach ($args as $arg) {
        $arg_aux = str_replace(" - ", "-", $arg);
        $arg_aux = str_replace(" -", "-", $arg_aux);
        $arg_aux = str_replace("- ", "-", $arg_aux);
		
		if ( $arg_aux != "" ) {
            if (strpos($arg_aux, "-") !== false) {
                // Si contiene "-", separarlo y agregar cada parte
                $partes = explode("-", $arg_aux);
                foreach ($partes as $parte) {
                    array_push($J_aux,trim($parte));
                }
            } else {
                // Si no contiene "-", agregar el argumento completo
                array_push($J_aux,trim($arg_aux));
            }
        }		
    } // foreach
  
	//print_r($J_aux);
	
	for ( $i_aux = 0; $i_aux < count($J_aux); $i_aux++ ){
		if ( !in_array($J_aux[$i_aux], $M_aux) ) { array_push($M_aux, $J_aux[$i_aux]); } 
	}
	
	$verificacion =  implode(" - ", $M_aux);
	//echo $magistS_aux.'<br>'.$verificacion;
	return $verificacion;
}




?>
