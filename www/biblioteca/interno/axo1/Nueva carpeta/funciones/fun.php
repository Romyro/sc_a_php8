<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../adodb/adodb.inc.php"); 
include('../../../../../Connections/bibli.php');

$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {	
	${$clave} =utf8_decode($valor);
//	echo $clave." = ".$valor."\n";
}//exit;
?>
<?php 
//***************************************************************************************************
// Biblioteca Anexo 
// BUSCAR INVENTARIOS VACIOS Y COTEJAR CON COPIAS DE SEGURIDAD ANTERIORES
//***************************************************************************************************

$sql = "SELECT DISTINCT inventario FROM
(SELECT axo_ejemplares.id_ejemplar AS ide, axo_ejemplares.inventario as inventario FROM axo_ejemplares
UNION
SELECT axo_unidades.id_ejemplar AS ide, axo_unidades.inventario as inventario FROM axo_unidades) as u
ORDER BY inventario ";
$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
$can = $res->RecordCount(); //echo $can; exit;
$nant = "";
$dif = 0;
$faltan = "";
$lista="";
$total = 0;
$consulta = "";
if($can > 0){
	while(!$res->EOF){
		$inv = $res->fields['inventario'];
		if($inv == 0){$nant = $inv; }
		if($inv > 0){
			$dif = $inv - $nant;
			if($dif > 1){
				for($i=1;$i<$dif; $i++){
					$total++;
					$faltan.= $nant + $i; //echo $faltan; exit;
					$i_falta = $nant + $i;
					if($lista==""){$lista.= "'".$i_falta."'";}
					else{$lista.= ", '".$i_falta."'"; }
					//echo $lista; exit;
					$faltan.="<br>";
				}
			}			
		}
		$nant = $inv;
		$res->MoveNext();	
						
	}//while(!$res->EOF)
}//($can > 0)

//$consulta = 'SELECT * FROM unidades_090317 ';
//$consulta.= "WHERE unidades_090317.inventario IN (".$lista.")"; 
echo "Inventarios Inexistentes en Total: <b>".$total."</b><br>".$faltan."<hr>".$consulta."<br>"; 
exit;
/*
//***************************************************************************************************


//***************************************************************************************************
// Biblioteca Martín Zapata
// BUSCAR UBICACIONES VACIAS
//***************************************************************************************************
/*$sql = "SELECT DISTINCT CAST( unidades.ubicacion AS INT) as ubicacion FROM unidades 
WHERE unidades.ubicacion > 0
AND unidades.ubicacion < 111111
ORDER  BY CAST( unidades.ubicacion AS INT)";
$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
$can = $res->RecordCount(); //echo $sql; exit;
$nant = 0;
$dif = 0;
$faltan = "";
$lista="";
$total = 0;
$consulta = "";
$u_faltan = 0;
if($can > 0){
	while(!$res->EOF){
		$ubi = $res->fields['ubicacion'];
		if($ubi == 0){$nant = $ubi; }
		if($ubi > 0){
			$dif = $ubi - $nant; //echo $dif; exit;
			if($dif > 1){
				for($i=1;$i<$dif; $i++){
					$total++;
					$faltan.= $nant + $i; //echo $faltan; exit;
					$u_falta = $nant + $i; //echo $u_falta; exit;
					if($lista==""){$lista.= "'".$u_falta."'";}
					else{$lista.= ", '".$u_falta."'"; }
					//echo $lista; exit;
					$faltan.="<br>"; //echo $faltan; exit;
				}
			}			
		}
		$nant = $ubi;
		$res->MoveNext();	
						
	}//while(!$res->EOF)
}//($can > 0)


$consulta = 'SELECT * FROM unidades ';
$consulta.= "WHERE unidades.ubicacion IN (".$lista.")"; 
echo "Ubicaciones Inexistentes en Total: <b>".$total."</b><br>".$faltan."<hr>".$consulta."<br>"; 
exit;
//***************************************************************************************************


*/

?>


