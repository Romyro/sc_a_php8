<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../adodb/adodb.inc.php");
include('../../../Connections/bibli.php');
include('formatoL.inc.php');
//include('terminos2.php');
include('ip.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
}// exit;
?>
<?php
if($funcion=="editarS"){
	$sonSum = "";
	$sql = "SELECT * FROM cam_sumarios WHERE id_sumario LIKE '".$id_sumario."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit; 
	if($can==1){$sonSum = armarFS($db,$res,"editarS"); }
	echo utf8_encode($sonSum);	
}

if($funcion=="modificarS"){
	$ip = getRealIpAddr();
 	$error=true;
	$esSumario = "";
	if(	
	   	$ip=="10.20.3.41" AND 
		isset($id_sumario) AND $id_sumario > 0 AND
	   	isset($sumencc) AND ($sumencc==0 OR $sumencc=="") AND	
	   	isset($materia) AND $materia != "" AND
		isset($voces) AND $voces != "" AND
		isset($sumario) AND $sumario != "" AND
		isset($id_fallo) AND $id_fallo > 0
	){$error=false; }
	if($error==true){}	

	if($ip!=""){
		$alta = date('YmdHis');	
		$query = "UPDATE cam_sumarios SET materia = '$materia', voces = '$voces', ";
		$query.= "sumario = '$sumario', alta = '$alta', ip = '$ip' ";
		$query.= "WHERE id_sumario = '$id_sumario' ";	
		$query.= "AND id_fallo = '$id_fallo' "; //echo $query; exit;		
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
		$afectados = $db->Affected_Rows(); 
		if($afectados==1){ //echo $afectados; exit;			
			//Buscar sumario
			$sql = "SELECT * FROM cam_sumarios WHERE id_sumario = '$id_sumario' "; //echo $sql; exit;			
			$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
			$can = $res->RecordCount(); 		 //echo $can; exit;
			if($can > 0){$esSumario = armarFS($db,$res,"veS"); }//($can > 0)
		}//($afectados==1)		
	}
	echo utf8_encode($esSumario);	
}
/*
if($funcion=="borrar"){		
	//Buscar $sumensc	
	
	
	//Consultar campo fallo de cor_sumarios ante de borrar
	$sql = "SELECT fallo FROM cor_sumarios WHERE sumario = ".$id_sumario." ";
	$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());
	$fa = $res->fields['fallo'];
	
	$query = "DELETE FROM cor_sumarios WHERE sumario = ".$id_sumario." ";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afecta = $db->Affected_Rows();
	if($afecta==1){$i = 0; $rela="";
		//Modificar campo relacionados de cor_fallos
		$sql = "SELECT relacionados FROM cor_fallos WHERE id LIKE '".$fa."' ";
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());
		$relacionados = $res->fields['relacionados'];	//echo "relacionados: ".$relacionados.'<br>';
		$Relacionados = explode("-",$relacionados);	
		$Long = count($Relacionados);
		//$key = array_search($id_sumario, $array); echo $key;
		for($i=0;$i<$Long;$i++){
			$e = $Relacionados[$i];
			if($e!=$id_sumario){
				if($rela==""){$rela=$e; }
				else{$rela.= "-".$e; } 
			}
		}
			
			//echo "relacionados: ".$relacionados.'<br>'; //exit;
		$sql = "UPDATE cor_fallos SET relacionados = '$rela' "; 
		$sql.= "WHERE id = '$fa'"; //echo $sql."<br>"; //exit;
		$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());		
		$afe = $db->Affected_Rows();
			
			
			
		//consultar todos los sumarios
		$sql = "SELECT * FROM cor_sumarios WHERE fallo = '$id_fallo' ";
		$sql.= "ORDER BY alta DESC ";
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());		
		$can = $res->RecordCount(); 		
		if($can > 0){$esSumario = armarSumarios($db,$res,"alta"); }//($can > 0)	
		else{$esSumario=""; }
	}
	echo utf8_encode($esSumario);	
}

*/


/*
if($funcion=="buscaS"){
	$s="";
	$sql = "SELECT * FROM cor_sumarios WHERE id_sumario LIKE '".$id_sumario."' "; 
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit; 
	if($can==1){$s = armarSumarios($db,$res,"editar"); }
	echo utf8_encode($s);	
}

if($funcion=="buscaSF"){
	$s=""; $f=""; $sf="";
	
	$sql = "SELECT * FROM cor_sumarios WHERE id_sumario LIKE '".$id_sumario."' "; 
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit; 
	if($can==1){
		$id_fallo = $res->fields['id_fallo'];			
		$sql2 = "SELECT * FROM cam_fallos WHERE id_fallo LIKE '".$id_fallo."' "; 
		$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); //echo $can2; exit; 
		if($can2 > 0){
			$f = armarFallo($db,$res2,"asociado"); //echo $f; exit;
			$s = armarSumarios($db,$res,"asociado"); 
			$sf = $f.$s;
		}//($can2 > 1)
		
	}//($can==1)
	
	echo utf8_encode($sf);	
}
*/
?>