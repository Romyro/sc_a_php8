<?php
// session_start();
session_set_cookie_params(21600); // 6 horas en segundos

// $_SESSION['jur_ip'] - ip del usuario 
// $_SESSION['jur_cargar'] - valores: 1 autorizado - 0 no autorizado;
// $_SESSION['jur_idU'] - campo id_usuario, tabla: jurisp_users
// $_SESSION['jur_usuario'] - campo usuario, tabla: jurisp_users
// $_SESSION['jur_tribunal'] - campo tribunal, tabla: jurisp_users	
// $_SESSION['jur_apellido'] - campo apellido, tabla: jurisp_users					
// $_SESSION['jur_nombre'] - campo nombre, tabla: jurisp_users		
// $_SESSION['jur_email'] - campo email, tabla: jurisp_users	

// Formato de $_SESSION['jur_tribunal']
// un numero para circunscripcion 
// tres caracteres para instancia
// dos caracteres para numero

/*
if ( $_SESSION['jur_tribunal'] != ""){}

function esTribunal(){
	$t_cir = $t_num = 0;
	$t_inst = "";
	$nombreTri = "";
	
	$t_cir = intval(substr($_SESSION['jur_tribunal'],0,1));
	
	switch(substr($_SESSION['jur_tribunal'],1,3)){
		case "SC_": $t_inst = "SUPREMA CORTE DE JUSTICIA "; break;
		case "CC_": $t_inst = "CÁMARA EN LO CIVIL, COMERCIAL Y MINAS "; break;
		case "CF_": $t_inst = "CÁMARA DE FAMILIA "; break;
		case "CT_": $t_inst = "CÁMARA DEL TRABAJO "; break;		
	}
	
	$t_num = intval(substr($_SESSION['jur_tribunal'],4,2));
	//$cir = substr($_SESSION['jur_tribunal'],0,1);
//	$num = intval(substr($_SESSION['jur_tribunal'],4,2));
//	echo $num;
	switch( intval(substr($_SESSION['jur_tribunal'],4,2)) ){
		case 0: $nombreTri = ""; break;
		default: 
			$nombreTri = intval(substr($_SESSION['jur_tribunal'],4,2)); 
			$nombreTri.= "º ";
		break;
	}
	
	if ( $t_inst === "SC_" ){
		$nombreTri = $t_inst;
		if ( $t_num  == "1" ) { $nombreTri.= " - SALA PRIMERA"; }
		if ( $t_num  == "2" ) { $nombreTri.= " - SALA SEGUNDA"; }
	} else {
		if ( $t_num > 0 ) { 
			$nombreTri = $t_num. "º ". $t_inst;
			$nombreTri.= " ".$t_cir."º Circ. Judicial"; 
		} 
		else { $nombreTri = $t_inst." Todas"; }
		
	}
	
	
	
	//echo "cir: ".$cir."<br>";
//	echo "ins: ".substr($_SESSION['jur_tribunal'],1,3)."<br>";
//	echo "num: ".substr($_SESSION['jur_tribunal'],4,2)."<br>";
	return $nombreTri;
}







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
	
if ( !isset($_SESSION['jur_tribunal']) ) {
	header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/usuarios/index.php");
	exit;
} else if( $_SESSION['jur_tribunal'] === "" ) { $msg = "USUARIO NO AUTORIZADO<br>"; }


if ( !isset($_SESSION['jur_apellido']) || $_SESSION['jur_apellido'] === "" ) {  }
if ( !isset($_SESSION['jur_nombre']) || $_SESSION['jur_nombre'] === "" ) {  }
if ( !isset($_SESSION['jur_email']) || $_SESSION['jur_email'] === "" ) {  }	



if ( isset($msg) && $msg != "" ){
	echo $msg; exit;
}

// Verificar si ya hay una sesión activa
*/
?>