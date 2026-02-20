<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('deu_reg.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>

<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
} // exit;
?>

<?php


if($funcion=="buscaV"){
	// Variables que recibe la funcion
	// $idP, $idC, $inventario, $campo, $orden, $accion
	
	
	$salida = "";
	$hoy = date('Ymd');
	
	if($accion==="listado"){
		// Próximos	
		$sql = "SELECT p.id_prestamo, p.id_usuario, p.fecha AS fecp, p.inventario, p.ra, p.vence, 
				c.apellido, c.nombre, u.titulo, u.autor, u.ubicacion, u.repetido, 
				u.relaciona_a AS relaciona, 
				r.id_reclamo 
				FROM uni_prestamos AS p 
				LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
				LEFT JOIN unidades AS u ON p.inventario = u.inventario 
				LEFT JOIN uni_reclamos AS r ON p.id_prestamo = r.id_prestamo 
				WHERE (u.pagina = 0 OR u.pagina LIKE '' OR u.pagina IS NULL) 
				ORDER BY ".$campo." ".$orden;
		//echo $sql; exit;		
		
		// Hoy
		/*$sql = "SELECT p.id_prestamo, p.id_usuario, p.fecha AS fecp, p.inventario, p.ra, p.vence, 
				c.apellido, c.nombre, u.titulo, u.autor, u.ubicacion, u.repetido, 
				u.relaciona_a AS relaciona, 
				r.id_reclamo 
				FROM uni_prestamos AS p 
				LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
				LEFT JOIN unidades AS u ON p.inventario = u.inventario 
				LEFT JOIN uni_reclamos AS r ON p.id_prestamo = r.id_prestamo 
				WHERE (u.pagina = 0 OR u.pagina LIKE '' OR u.pagina IS NULL) 
				AND p.vence = '".$hoy."' 
				ORDER BY ".$campo." ".$orden;
				*/
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; 
		
		if($can == 0){$salida = "nada";}
		if($can > 0){$salida = sonRegistros($db,$res,$can,$accion); } 
		/*
		// Anteriores
		$sql = "SELECT p.id_prestamo, p.id_usuario, p.fecha AS fecp, p.inventario, p.ra, p.vence, 
				c.apellido, c.nombre, u.titulo, u.autor, u.ubicacion, u.repetido, 
				u.relaciona_a AS relaciona, 
				r.id_reclamo 
				FROM uni_prestamos AS p 
				LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
				LEFT JOIN unidades AS u ON p.inventario = u.inventario 
				LEFT JOIN uni_reclamos AS r ON p.id_prestamo = r.id_prestamo 
				WHERE (u.pagina = 0 OR u.pagina LIKE '' OR u.pagina IS NULL) 
				AND p.vence < '".$hoy."' 
				ORDER BY ".$campo." ".$orden;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; 
		
		if($can == 0){$salida.= "nada antes";}
		if($can > 0){$salida.= sonRegistros($db,$res,$can,$accion); } 
	*/
				
	} // $accion==="listado"
	
	echo utf8_encode($salida);
}

?>
