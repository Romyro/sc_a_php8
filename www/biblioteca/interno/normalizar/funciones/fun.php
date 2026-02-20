<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
//include("formato.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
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
// Biblioteca Martín Zapata
// BUSCAR INVENTARIOS VACIOS Y COTEJAR CON COPIAS DE SEGURIDAD ANTERIORES
//***************************************************************************************************
$losInv = "";

$sql = "SELECT DISTINCT unidades.inventario FROM unidades ORDER BY unidades.inventario ";
$losInv.= "<br>".$sql."<br>";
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

/* noooo
if($lista!=""){
	$sq = "SELECT * FROM uni_bajas ";
	$sq.= "WHERE uni_bajas.inventario IN($lista) ";
	echo $sq."<br> <br>";
}
$consulta = 'SELECT * FROM unidades_090317 ';
$consulta.= "WHERE unidades_090317.inventario IN (".$lista.")"; 
Fin noooo */

$sonInv.= "<div>";
$sonInv.= "Inventarios Inexistentes en Total: <b>".$total."</b><br>".$faltan."<hr>".$consulta."<br>"; 
$sonInv.= "</div><hr>";
//exit;

//***************************************************************************************************


//***************************************************************************************************
// Biblioteca Martín Zapata
// BUSCAR UBICACIONES VACIAS
//***************************************************************************************************
$sonUbi = "";

$sql = "SELECT DISTINCT CAST( unidades.ubicacion AS INT) as ubicacion FROM unidades 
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
$sonUbi.= "<hr><div>Ubicaciones Inexistentes para libros : <b>".$total."</b><br>".$faltan."<br>".$sql."<br>&nbsp;<br>".$consulta."</div><hr>"; 




//***************************************************************************************************
// Biblioteca Martín Zapata
// BUSCAR UBICACIONES VACIAS PARA EL APARTADO LABORAL 
// O SEA UBICACION COMIENZA CON LETRA L Y SIGUE NUMERO
//***************************************************************************************************

$sonUbL = "";

$sql = 'SELECT MAX(CAST(SUBSTRING(u.ubicacion, 2) AS INTEGER)) as um 
		FROM unidades AS u 
		WHERE u.ubicacion LIKE "L%"';
$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
$can = $res->RecordCount();
if(isset($res->fields['um'])){echo '<br>Máxima ubicación laboral: '.$res->fields['um'].'<br>'.$sql.'<br>....<br>'; }
	

$sql = 'SELECT DISTINCT SUBSTRING(u.ubicacion, 2) as ul
		FROM unidades AS u 
		WHERE u.ubicacion LIKE "L%" 
		ORDER BY CAST(ul AS INTEGER) ASC ';


//$sonUbL.= "<br>".$sql."<br>";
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
		$ubi = $res->fields['ul'];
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

//$consulta = '<hr><hr>SELECT * FROM unidades ';
//$consulta.= "WHERE unidades.ubicacion IN (".$lista.")"; 
$sonUbL.= "<hr><div>Ubicaciones Inexistentes para apartado LABORAL : <b>".$total."</b><br>".$faltan."<br>".$sql."<br>&nbsp;<br>".$consulta."</div><hr>";




echo $sonInv." ".$sonUbi." ".$sonUbL;
exit;

//***************************************************************************************************








/*
//Anexo Calle San Martín

$sql = "SELECT DISTINCT ax_unidades.inventario FROM ax_unidades ORDER BY ax_unidades.inventario ";
$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
$can = $res->RecordCount(); //echo $can; exit;
$nant = "";
$dif = 0;
$faltan = "";
if($can > 0){
	while(!$res->EOF){
		$inv = $res->fields['inventario'];
		if($inv == 0){$nant = $inv; }
		if($inv > 0){
			$dif = $inv - $nant;
			if($dif > 1){
				for($i=1;$i<$dif; $i++){
					$faltan.= $nant + $i;
					$faltan.="<br>";
				}
			}			
		}
		$nant = $inv;
		$res->MoveNext();	
						
	}//while(!$res->EOF)
}//($can > 0)

echo $faltan; exit;

*/

if($funcion=="sonRelaciones"){









}
?>