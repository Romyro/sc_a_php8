<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
$usuario="";
$clave="";

if($_GET['usuario'] && $_GET['clave']){
	$usuario = $_GET['usuario'];//echo $usuario."<br>";exit;
	$clave = $_GET['clave'];		
	$query = "SELECT * FROM ot_usuarios WHERE usuario LIKE '".$usuario."'  AND pass LIKE '".$clave."'"; 
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
	
	$tribunal=""; $rol="0";
	
	if($result==true){
		$cant = $result->RecordCount();
		if($cant==1){
			$instancia = $result->fields['instancia'];
			$circ = $result->fields['circ'];
			$rol = $result->fields['rol'];
			//Buscar en tribunales con estos datos.
			// PARA EL CASO DE DISCRIMINAR POR TRIBUNAL, ACTUALMENTE NO ES NECESARIO PERO SACARLO COMPLICA EL CODIGO
			$que = "SELECT * FROM tribunales ";
			$que.= "WHERE breve LIKE '".$instancia."' ";
			$que.= "AND circunscripcion LIKE '".$circ."'";
			$res = $db->Execute($que) or die("Error en consulta: $que. " . $db->ErrorMsg()); 
			if($res->RecordCount() == 1){
				$juzgado = $res->fields['juzgado'];
				$circ = $res->fields['circ'];	
				$circunscripcion = $res->fields['circunscripcion'];
				$breve = $res->fields['breve'];				
				$nombre = utf8_encode($juzgado." ".$circ);
			}else{				
				$circunscripcion = "";
				$breve = "";				
				$nombre = "";
			}
			$tribunal.= $circunscripcion."@@".$breve."@@".$nombre;
			//
			$msg = '1';			
		}else{$msg = '0';}
	}else{$msg= '2';}
	$db->Close();
}else{$msg = '2';}

echo $msg."@@".$rol."@@".$tribunal;
?>
