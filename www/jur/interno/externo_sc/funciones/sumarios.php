<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('registros.inc.php');
include('logico_sc.php');
include('../../carga_sc/funciones/logico_cor.php');
include('voces_sc.php');
include('../../carga_sc/funciones/voces_cor.php');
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
	
	// $cor_sumario corresponde a cor_sumarios.sumario
			
	$sale = "";
	$ip = getRealIpAddr();	
	$alta = date('YmdHis');
	$afe = 0; // modifificaciones de sc_sumarios
	$afe2 = 0; // modificaciones de cor_sumarios
	$neo_sumario = 0;
	$afe_relacionados = 0;
	
	$modifica_sc_voces = "";
	$voces_antes_sc = "";	
	
	$logico = $logico_c = 0;
	
	$modifica_cor_voces = "";
	$voces_antes_cor = "";	
	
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
		
	if ( $accion == "modificaS" ) {
		$texto = str_replace("'", '"', $texto);	
	}
	
	
	if ( $accion == "editaS" ) {
		$sql = "SELECT ss.sumario, ss.fallo, 
		        ss.materia, ss.voces, ss.texto, 
				ss.idem, ss.idem_fecha, ss.mantieneF, ss.mantieneS, 
				ss.voto, ss.adhiereV, ss.disidente, ss.adhiereD, ss.minoria,
				ss.ampliatorio, ss.adhiereA, ss.otrovoto, ss.adhiereO 
				FROM sc_sumarios AS ss ";
		$sql.= "WHERE ss.fallo LIKE '".$fallo."' ";
		$sql.= "AND ss.sumario LIKE '".$sumario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
		$can = $res->RecordCount();
		$sale = $can."@@";
		if ( $can == 1 ) { $sale.= registros($db,$res,$can,$accion); }
		echo utf8_encode($sale);
		exit;	
	} // $accion == "editaS"
	
		
	if ( $accion == "modificaS" ) {
		$logico = logico_sc($db,$fallo,$sumario,$accion); //echo $logico; exit;
		
		$voces_antes_sc = sc_voces_antes($db,$sumario);
		//echo $voces_antes_sc; exit;
		//echo "sumario: ".$sumario." - voces_antes: ".$voces_antes."<br>";
		//echo $accion."<br>"; exit;
		
		$sql = "UPDATE sc_sumarios SET materia = '$materia', 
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
		//echo $sql."<br>";
		
		if ( $afe == 0 ){
			$logico = deshacer_logicoS_sc($db,$logico,$fallo,$sumario);
		}
		
		if ( $afe == 1 ) {
			$modifica_sc_voces = sc_voces_comparar($db,$voces_antes_sc,$voces,$accion);
			//echo $modifica_sc_voces; exit;			
			$logico_c = logico_cor($db,"",$cor_sumario,"modificaS_sc");
			
			$voces_antes_cor = cor_voces_antes($db,$cor_sumario);
			
			$sql2 = "UPDATE cor_sumarios SET materia = '$materia', 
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
					WHERE sumario LIKE '".$cor_sumario."' ";		
			
			//echo $sql2; exit;
			
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$afe2 = $db->Affected_Rows();
			
			if ( $afe2 == 0 ){
				$logico_c = deshacer_logicoS_cor($db,$logico_c,"",$cor_sumario);
			}
			if ( $afe2 == 1 ){
				$modifica_cor_voces = cor_voces_comparar($db,$voces_antes_cor,$voces,$accion);
			}
			//			
		} // $afe == 1
		
		echo $afe."@@".$afe2."@@"."sc_voces: ".$modifica_sc_voces."\ncor_voces: ".$modifica_cor_voces; exit;
	} // $accion == "modificaS"
	
	
	
	if ( $accion == "eliminaS" ) {
		
		$logico = logico_sc($db,$fallo,$sumario,$accion);
		
		$voces_antes_sc = sc_voces_antes($db,$sumario);
		$modifica_sc_voces = sc_voces_comparar($db,$voces_antes_sc,"",$accion);	
		//echo $modifica_sc_voces; exit;
			
		$sql = "DELETE FROM sc_sumarios WHERE fallo LIKE '".$fallo."' 
				AND sumario LIKE '".$sumario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		
		if ( $afe == 1 ){			
			// En cor_sumarios.sumensc poner en blanco pero no eliminar de cor_sumarios 
			$logico_c = logico_cor($db,"",$cor_sumario,"eliminaS_sc");
			$sql2 = "UPDATE cor_sumarios SET sumensc = ''
					 WHERE sumario = ".$cor_sumario; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());
			$afe2 = $db->Affected_Rows();
			if ( $afe2 == 0 ){
				$logico_c = deshacer_logicoS_cor($db,$logico_c,"",$cor_sumario);
			}
			// Actualizar sc_voces
			$modifica_sc_voces = sc_voces_comparar($db,$voces_antes_sc,"",$accion);		
			
			// Eliminar de sc_fallos.relacionados el sumario
			$sql2 = "SELECT sc_fallos.relacionados AS relacionaS
					 FROM sc_fallos 
					 WHERE fallo LIKE '".$fallo."' ";
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount(); //echo $sql2." ".$can2; //exit;
			if ( $can2 == 1 ) {
				// Eliminar sumario de sc_fallos.relacionados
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
					//echo "sumario: ".$sumario."<br>";					
					if (($key = array_search($sumario, $R)) !== false) { unset($R[$key]); }
    				
					$neoRelacionaS = implode("-", $R); //echo $neoRelacionaS."<br>"; //exit;
					$sql3 = "UPDATE sc_fallos SET relacionados = '$neoRelacionaS' 
							 WHERE sc_fallos.fallo LIKE '".$fallo."' ";  //echo $sql3; //exit;
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());
					$afe_relacionados =  $db->Affected_Rows();	
					//echo "<br>afe_relacionados ".$afe_relacionados;						
				} // $relacionaS != ""						
					
			} // $can2 == 1			
		} else {
			$logico = deshacer_logicoS_sc($db,$logico,$fallo,$sumario);
		} //  $afe == 1
		
		echo $afe."@@".$afe_relacionados."@@".$modifica_sc_voces."@@".$afe2;
		exit;			
	} //$accion == "eliminaS"
	
	
}

?>
