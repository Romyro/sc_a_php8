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

if ( $funcion == "graba_nota" ) {
	// fallo, titulo, nota, accion
	$notas = "";
	
	$usuario = "";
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
	
	$alta = date('YmdHis');
	
	$sql = "INSERT INTO cor_notas (
			fallo, titulo, nota, usuario, alta
			) ";
	$sql.= "VALUES (
			'$fallo', '$titulo', '$nota', '$usuario', '$alta'
			)";	//echo $sql; exit;
	$res= $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
	$afe = $db->Affected_Rows();
	echo $afe;

}


if ( $funcion == "borra_nota" ){
	// fallo, id_nota, accion
	$notas = "";
	
	$sql = "DELETE FROM cor_notas 
			WHERE id_nota LIKE '".$id_nota."' 
			AND fallo LIKE '".$fallo."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$afe = $db->Affected_Rows();
	
	$notas = $afe;
	
	/*$sql = "SELECT n.id_nota, n.fallo, n.nota, n.usuario, n.alta  
			FROM cor_notas AS n 
			WHERE n.fallo LIKE '".$fallo."' ";				
		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	
	$notas.= $can."@@";	
	
	if ( $can > 0 ) { $notas.= registros_notas($db,$res,$can,"buscar"); }*/
		
	echo utf8_encode($notas);
	
}



if ( $funcion == "notas_fallo" ) {
	// fallo, sumario, accion
	$notas = "";
	
	$sql = "SELECT n.id_nota, n.fallo, n.titulo, n.nota, n.usuario, n.alta  
			FROM cor_notas AS n 
			WHERE n.fallo LIKE '".$fallo."' ";				
		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	
	$notas = $can."@@";	
	
	if ( $can > 0 ) { $notas.= registros_notas($db,$res,$can,$accion); }
		
	echo utf8_encode($notas);
	
}



function registros_notas($db,$re,$ca,$accion){
	$registros = "";
	
	
	while (!$re->EOF) {	
		
		$fallo = $id_nota = $nota = $usuarioN = $altaN = "";				
		$titulo = "Nota";
		
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		if(isset($re->fields["id_nota"])){$id_nota = $re->fields["id_nota"]; } 
		if(isset($re->fields["titulo"])){$titulo = $re->fields["titulo"]; } 
		if(isset($re->fields["nota"])){$nota = $re->fields["nota"]; } 
		if(isset($re->fields["usuario"])){$usuarioN = $re->fields["usuario"]; } 
		
		if ( isset($re->fields['alta']) ){
			if (!empty($re->fields['alta']) && $re->fields['alta'] !== "0000-00-00 00:00:00" && strtotime($re->fields['alta']) !== false ){
			$altaN = date("d/m/Y h:m",strtotime($re->fields['alta'])); 
			}			
		}
		
		if ( $accion == "buscar" ){
			$registros.= '<div class="post-it">';
				//$notas.= '';
				$registros.= '<h3>'.$titulo.'</h3>';
				$registros.= '<p class="nota-texto">'.$nota.'</p>';
				$registros.= '<div class="nota-info">';
					$registros.= '<span>Fecha: '.$altaN.'</span>';
					$registros.= '<br><span>Usuario: '.$usuarioN.'</span>';
				$registros.= '</div>';
				$registros.= '<button class="delete-note" onclick="borra_nota(\''.$fallo.'\',\''.$id_nota.'\')"><i class="fa-solid fa-xmark"></i> Borrar</button>';
			$registros.= '</div>';			
		} // $accion == "buscar" 
		
		
		$re->MoveNext();		
	
	} // while

	
	return $registros;
	
}
?>
