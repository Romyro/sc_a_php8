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
	
	$sql = "SELECT sf.fallo, sf.fecha, sf.expediente, sf.actor, sf.magistrados, 
			sf.instancia, sf.sala, sf.competencia, sf.tipo, sf.libro, sf.fojas,  			
			sf.web, sf.alta AS altaF,
			cf.id AS cor_id, cf.falloensc			
			FROM sc_fallos AS sf 
			LEFT JOIN cor_fallos AS cf ON sf.fallo = cf.falloensc 			
			WHERE sf.fallo LIKE '".$fallo."' ";				
		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
		
	if ( $can == 1 ) { 
		
		list($el_fallo,$f_invalido) = registros($db,$res,$can,"verF"); //echo 'f_invalido= '.$f_invalido; exit;
		$sale.= $el_fallo; 		
		///$sale.= 'f_invalido= '.$f_invalido;
		$sale.= "@@";			
		$sql2 = "SELECT ss.fallo, ss.sumario, ss.materia, ss.voces, ss.texto, 			
				 ss.idem, ss.idem_fecha, ss.mantieneF, ss.mantieneS, 
				 ss.voto, ss.adhiereV, ss.disidente, ss.adhiereD, 
				 ss.minoria, ss.adhiereM, ss.ampliatorio, ss.adhiereA, ss.otrovoto, ss.adhiereO, 
				 ss.alta AS altaS,  
				 cs.sumario AS cor_sumario, cs.sumensc				 
				 FROM sc_sumarios AS ss 
				 LEFT JOIN cor_sumarios AS cs ON ss.sumario = cs.sumensc 
				 WHERE ss.fallo LIKE '".$fallo."' 
				 ORDER BY ss.sumario ASC ";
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
		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();	
	
	$sale = $can."@@";
	
	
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

?>
