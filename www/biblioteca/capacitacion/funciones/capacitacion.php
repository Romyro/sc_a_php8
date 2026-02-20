<?php
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
header('Content-Type: text/html; charset=UTF-8'); 
//("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
mysql_query("SET NAMES 'utf8'");
?>
<?php
foreach($_POST AS $clave => $vale) {
	//${$clave} = $vale;
	${$clave} = utf8_decode($vale);
	//echo $clave." = ".$vale."\n";
}
//exit;	
?>
<?php



if($funcion=="incribir"){
	$can=0; $msg=""; $salida ="";
	
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	
	//buscar que no este inscripto
	$sql = "SELECT * FROM inscripciones WHERE dni LIKE '".$dni."'"; //echo $sql; 
	
	$res = $db->Execute($sql) or die("ERROR en $sql." . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
	
	
	if($can==0){//Grabar
		$alta = date('YmdHis');	
		$sql = "INSERT INTO inscripciones (dni, apellido, nombre, fuero, oficina,
		cargo, email, hora, alta, ip )";
		$sql.= "VALUES ('$dni', '$apellido', '$nombre', '$fuero', '$oficina',
		'$cargo', '$email', '$hora', '$alta', '$ip' )";
		$res = $db->Execute($sql) or die("ERROR en $sql." . $db->ErrorMsg());	
		$afe = $db->Affected_Rows();
		if($afe==1){
			$msg = 'INSCRIPCION EXITOSA' ; 
			$salida = 'DNI: '. $dni. '<br>';
			$salida.= $apellido . ', ' . $nombre .'<br>';
			$salida.= 'Inscripto para el día 29/11/2016 a las '. $hora.':00 hs.<br>';		
		}else{$msg='<span class="rojo">Error al Grabar</span>'; $salida=""; }		
	}
	if($can===1){
		$msg = '<span class="rojo">UD. YA ESTABA INSCRIPTO</span>';
		$salida = 'DNI: '.$res->fields['dni'].'<br>';
		$salida.= $res->fields['apellido']. ', ' .$res->fields['nombre'].'<br>';
		$salida.= 'Inscripción para el día 29/11/2016 a las '.$res->fields['hora'].':00 hs.<br>';		
	}
	echo $msg."@@".$salida;
}


function proper($cadena){	
	//echo $cadena; exit;
	//echo utf8_encode($cadena); exit;
	//https://www.sitepoint.com/title-case-in-php/
	//$cadena = utf8_encode($cadena);
	$cadena = mb_strtolower($cadena,'UTF-8'); //echo $cadena; exit;//return $cadena; exit;//
	//$cadena = strtolower($cadena);
	//$cadena =  mb_strtolower($cadena); echo $cadena; exit;
	$minusculas = array('a','ante','con','contra','de','desde','antes','para','por','sin','sobre','tras', 'del', 'la', 'las', 'lo', 'los', 'y', 'en', 'entre');
	$cadena = explode(' ', $cadena);
	foreach ($cadena as $key => $c){		
		if ($key == 0 OR !in_array($c, $minusculas)){
			$cadena[$key] = ucwords($c); // echo $cadena[$key]; exit;
			/*$mal = array('Interes','Indemnizacion','Computo','Interes','Codigo','Nacion');
			$bien = array('Interés','Indemnización','Cómputo','Interés','Código','Nación');
			$cadena = str_replace($mal,$bien,$cadena[$key]);*/
			//$cadena[$key] = mb_convert_case($c, MB_CASE_TITLE, "UTF-8");
		}
	}
	$salida = implode(' ', $cadena);
	/*$mal = array('Interes','Indemnizacion','Computo','Interes','Codigo','Nacion');
	$bien = array('Interés','Indemnización','Cómputo','Interés','Código','Nación');
	$sale = str_replace($mal,$bien,$salida);*/
//echo $sale; exit;
	return $salida;
/**/
}

?>

<?php

?>



<?php
/*
$mal=array('Interes','Indemnizacion','Computo','Interes','Codigo','Nacion');
$bien=array('Interés','Indemnización','Cómputo','Interés','Código','Nación');
$sale = str_replace($mal,$bien,$voces;);
echo $sale; exit;*/
?>
