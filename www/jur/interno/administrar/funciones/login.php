<?php
session_start();

include("../../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 





session_set_cookie_params(21600); // 6 horas en segundos

// $_SESSION['jur_ip'] - ip del usuario 
// $_SESSION['jur_cargar'] - valores: 1 autorizado - 0 no autorizado;
// $_SESSION['jur_idU'] - campo id_usuario, tabla: jurisp_users
// $_SESSION['jur_usuario'] - campo usuario, tabla: jurisp_users
// $_SESSION['jur_tribunal'] - campo tribunal, tabla: jurisp_users	
// $_SESSION['jur_apellido'] - campo apellido, tabla: jurisp_users					
// $_SESSION['jur_nombre'] - campo nombre, tabla: jurisp_users		
// $_SESSION['jur_email'] - campo email, tabla: jurisp_users	
// $_SESSION['jur_admin'] - campo admin, tabla: jurisp_users	


if ( !isset($_SESSION['jur_ip']) ||  $_SESSION['jur_ip'] === "" ) { $msg = "USUARIO NO AUTORIZADO<br>";  }

if ( !isset($_SESSION['jur_cargar']) || $_SESSION['jur_cargar'] === 0 ) {
	header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/usuarios/index.php");
	exit;
}

if ( !isset($_SESSION['jur_idU']) ) {	
	header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/usuarios/index.php");
	exit;	
} else if( $_SESSION['jur_idU'] === 0 || $_SESSION['jur_idU'] === "" ) { $msg = "USUARIO NO AUTORIZADO<br>"; }

if ( !isset($_SESSION['jur_usuario']) ) {
	header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/usuarios/index.php");
	exit;
} else if( $_SESSION['jur_usuario'] === "" ) { $msg = "USUARIO NO AUTORIZADO<br>"; }

if ( !isset($_SESSION['jur_admin']) ) {
	header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/usuarios/index.php");
	exit;
} else if( $_SESSION['jur_usuario'] === 0 ) { $msg = "USUARIO NO AUTORIZADO<br>"; }
/*	
if ( !isset($_SESSION['jur_tribunal']) ) {
	header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/usuarios/index.php");
	exit;
} else if( $_SESSION['jur_tribunal'] === "" ) { $msg = "USUARIO NO AUTORIZADO<br>"; }

*/
if ( !isset($_SESSION['jur_apellido']) || $_SESSION['jur_apellido'] === "" ) {  }
if ( !isset($_SESSION['jur_nombre']) || $_SESSION['jur_nombre'] === "" ) {  }
if ( !isset($_SESSION['jur_email']) || $_SESSION['jur_email'] === "" ) {  }	



if ( isset($msg) && $msg != "" ){
	echo $msg; exit;
}

// Verificar si ya hay una sesión activa

?>