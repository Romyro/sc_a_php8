<?php
error_reporting(E_ALL);
include("../../biblioteca/adodb/adodb.inc.php"); 
include_once('adodb-paginar.inc.php');
include('../../Connections/bibli.php');
include('formatosI.php');
$db = NewADOConnection('mysql');
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//$db->debug = true;
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
} //exit;

if($funcion="buscaFI"){ 
 	$f = ""; $id_indemniza = 0; 
	//BUSCA SI ESTA CARGADO EL FALLO en cam_indemniza
	$sql = "SELECT * FROM cam_indemniza WHERE id_indemniza > 0 ";
	if(isset($numero)){$sql.= "AND numero LIKE '".$numero."' ";	}
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){$id_indemniza = $res->fields['id_indemniza']; }
	
	//SI EL FALLO NO ESTÁ EN cam_indemniza LO BUSCA en cam_fallos
	if($can==0){
		$id_indemniza = 0;
		$sql = "SELECT * FROM cam_fallos WHERE id_fallo > 0 ";
		if(isset($numero)){$sql.= "AND numero LIKE '".$numero."' "; }		
		$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
		$can = $res->RecordCount();
	}
	
	if($can>0){		
		if($id_indemniza>0){
			$f = armarI($db,$res,$accion);
		}else{//($id_indemniza>0)
			$f = armarFalloI($db,$res,$accion);
		}//($id_indemniza>0)
	} 
	echo $id_indemniza."&&".$f;
}
/*	$indemniza = "";
	$fallo = "";
	$sql = "SELECT * FROM cam_lesiones ";
	$sql.= "WHERE tribunal LIKE '".$tribunal."' ";
	if(isset($fecha) AND $fecha!=""){
		$Fecha = explode('/', $fecha);
		$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
		$fecha = $Y.$M.$D;
		$sql.= "AND fecha = '".$fecha."' ";
	}	
	if(isset($numero)){$sql.="AND numero LIKE '".$numero."' "; }	
	$sql.= "ORDER BY fecha DESC "; //echo "sql: ".$sql; //exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){$indemniza = armarIndemniza($db,$res,"ver"); }
	if($can==0){
		$sql2 = "SELECT * FROM cam_fallos WHERE tribunal LIKE '".$tribunal."' ";
		if(isset($fecha) AND $fecha!=""){
			$Fecha = explode('/', $fecha);
			$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
			$fecha = $Y.$M.$D;
			$sql2.= "AND fecha = '".$fecha."' ";
		}	
		if(isset($numero)){$sql2.="AND numero LIKE '".$numero."' "; }	
		$sql2.= "ORDER BY fecha DESC "; //echo "sql2: ".$sql2; //exit;
		$res2 = $db->Execute($sql2) or die("Error in sql: $sql2. " . $db->ErrorMsg());	
		$can2 = $res2->RecordCount(); //echo $can2; //exit;
		if($can2>0){		
			$id_fallo = $res2->fields['id_fallo'];
			$fallo.= $id_fallo."@@";	//echo $fallo; exit;
			$fecha = $res2->fields['fecha'];	 $fecha = date("d/m/Y",strtotime($fecha)); 		
			$fallo.= $fecha."@@";	
			$numero = $res2->fields['numero'];	 		
			$fallo.= $numero."@@";	
			$caratula = $res2->fields['caratula']; 		
			$fallo.= $caratula."@@";		
			$www = $res2->fields['www'];	 		
			$fallo.= $www;	
		}//($can2>0)
	}//($can==0)
	echo utf8_encode($indemniza)."@@".utf8_encode($fallo);
	*/
//}



?>