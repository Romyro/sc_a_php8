<?php error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php");
include('../../../Connections/bibli.php');
include('formatos.php');
include('ip.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
} //exit;
?>
<?php
if($funcion=="alta"){
	$ip = getRealIpAddr();
	if($ip!=""){
		$alta = date('YmdHis');	
		//GRABAR EN sc_sumarios
		$query = "INSERT INTO sc_sumarios(materia, voces, texto, fallo, alta, ip, origen) ";
		$query.= "VALUES('$materia', '$voces', '$sumario', '$falloensc', '$alta', '$ip', '1')";	//echo $query; exit;
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		//Buscar el sumario grabado
		$sql = "SELECT sumario FROM sc_sumarios WHERE materia LIKE '".$materia."' ";
		$sql.= "AND voces LIKE '".$voces."' ";
		$sql.= "AND texto LIKE '".$sumario."' ";
		$sql.= "AND fallo LIKE '".$falloensc."' ";
		$sql.= "AND alta = '".$alta."' ";
		$sql.= "AND ip LIKE '".$ip."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;
		if($can>0){$sumensc=$res->fields['sumario']; }
		else{echo "ERROR GRAVE"; exit; }//echo $sumensc; exit;		
		$query = "INSERT INTO corte_sumarios(id_fallo, materia, voces, texto, alta, ip, sumensc) ";
		$query.= "VALUES('$id_fallo', '$materia', '$voces', '$sumario', '$alta', '$ip', '$sumensc')";	//echo $query; exit;		
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$afectados = $db->Affected_Rows(); //echo $afectados; exit;
		if($afectados==1){					
			//buscar todos los sumarios del fallo
			$que = "SELECT * FROM corte_sumarios ";
			$que.= "WHERE id_fallo LIKE '".$id_fallo."' ";
			$que.= "ORDER BY alta DESC ";
			$res = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
			$esSumario = armarSumarios($db,$res,"alta");			
		}else{//($afectados==1)
			$id = ""; $tribunal = ""; $fecha = ""; $numero = ""; $caratula = "";
			$juez = "";	$www = ""; $alta = ""; 	$ip = ""; $fallo = "";
		}
		echo utf8_encode($esSumario);	
	}else{echo ""; }
}

if($funcion=="modifica"){
	$afectados = 0;
	$esSumario = "";
	$ip = getRealIpAddr();
	if($ip!=""){
		$alta = date('YmdHis');	
		$query = "UPDATE corte_sumarios SET materia = '$materia', voces = '$voces', ";
		$query.= "texto = '$sumario', alta = '$alta', ip = '$ip' ";
		$query.= "WHERE id_sumario = '$id_sumario' ";	
		$query.= "AND id_fallo = '$id_fallo' "; //echo $query; exit;		
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
		$afectados = $db->Affected_Rows();
		if($afectados==1){			
			//MODIFICAR tabla sc_sumarios
			$sql2 = "UPDATE sc_sumarios SET voces = '$voces', materia = '$materia', "; 
			$sql2.= "texto = '$sumario', alta = '$alta', ip = '$ip' ";
			$sql2.= "WHERE sumario = '$sumensc'"; //echo $sql2; exit;			
			$res2 = $db->Execute($sql2) or die("Error en consulta: $sql2. " . $db->ErrorMsg());	
			//Buscar todos los sumarios
			$sql = "SELECT * FROM corte_sumarios WHERE id_fallo = '$id_fallo' "; //echo $sql; exit;			
			$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
			$can = $res->RecordCount(); 		
			if($can > 0){$esSumario = armarSumarios($db,$res,"alta"); }//($can > 0)
		}//($afectados==1)
	}
	echo utf8_encode($esSumario);
}

if($funcion=="borrar"){		
	//Buscar $sumensc	
	$sql = "SELECT sumensc FROM corte_sumarios WHERE id_sumario = ".$id_sumario." ";
	$res = $db->Execute($sql) or die("ERROR en: $sql" . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	if($can==1){$sumensc = $res->fields['sumensc'];	}
	
	$sql = "DELETE FROM sc_sumarios WHERE sumario = ".$sumensc." ";	
	$res = $db->Execute($sql) or die("ERROR en: $sql" . $db->ErrorMsg()); 
	
	$query = "DELETE FROM corte_sumarios WHERE id_sumario = ".$id_sumario." ";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afecta = $db->Affected_Rows();
	if($afecta==1){
		//consultar todos los sumarios
		$sql = "SELECT * FROM corte_sumarios WHERE id_fallo = '$id_fallo' ";
		$sql.= "ORDER BY alta DESC ";
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());		
		$can = $res->RecordCount(); 		
		if($can > 0){$esSumario = armarSumarios($db,$res,"alta"); }//($can > 0)	
		else{$esSumario=""; }
	}
	echo utf8_encode($esSumario);	
}

if($funcion=="editarS"){
	$sonSum = "";
	$sql = "SELECT * FROM corte_sumarios WHERE id_sumario LIKE '".$id_sumario."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit; 
	if($can==1){$sonSum = armarSumarios($db,$res,"editar"); }
	echo utf8_encode($sonSum);	
}

if($funcion=="buscaS"){
	$s="";
	$sql = "SELECT * FROM corte_sumarios WHERE id_sumario LIKE '".$id_sumario."' "; 
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit; 
	if($can==1){$s = armarSumarios($db,$res,"editar"); }
	echo utf8_encode($s);	
}

if($funcion=="buscaSF"){
	$s=""; $f=""; $sf="";
	
	$sql = "SELECT * FROM corte_sumarios WHERE id_sumario LIKE '".$id_sumario."' "; 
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
?>