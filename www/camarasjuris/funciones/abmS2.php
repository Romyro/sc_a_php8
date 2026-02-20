<?php error_reporting(E_ALL);
include("../../biblioteca/adodb/adodb.inc.php"); 
include('../../Connections/bibli.php');
include('formatos.php');
include('terminos2.php');
include('ip.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
//exit;

if($funcion=="alta"){
	$ip = getRealIpAddr();
	if($ip!=""){
		$alta = date('YmdHis');	
		//GRABAR EN cc_sumarios
		/*
		$query = "INSERT INTO cc_sumarios(materia, voces, texto, fallo, alta, ip, origen) ";
		$query.= "VALUES('$materia', '$voces', '$sumario', '$falloencc', '$alta', '$ip', '1')";	
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		//Buscar el sumario grabado
		$sql = "SELECT sumario FROM cc_sumarios WHERE materia LIKE '".$materia."' ";
		$sql.= "AND voces LIKE '".$voces."' ";
		$sql.= "AND texto LIKE '".$sumario."' ";
		if($falloencc>0){$sql.= "AND fallo LIKE '".$falloencc."' "; }
		$sql.= "AND alta = '".$alta."' ";
		$sql.= "AND ip LIKE '".$ip."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;
		if($can>0){$sumencc=$res->fields['sumario']; }
		else{echo "ERROR GRAVE"; exit; }//echo $sumencc; exit;		
		
		$query = "INSERT INTO cam_sumarios(id_fallo, materia, voces, sumario, mantiene, modifica, alta, ip, sumencc) ";
		$query.= "VALUES('$id_fallo', '$materia', '$voces', '$sumario', '$mantiene', '$modifica', '$alta', '$ip', '$sumencc')";	//echo $query; exit;		
		*/
		$query = "INSERT INTO cam_sumarios(id_fallo, materia, voces, sumario, mantiene, modifica, alta, ip) ";
		$query.= "VALUES('$id_fallo', '$materia', '$voces', '$sumario', '$mantiene', '$modifica', '$alta', '$ip')";	//echo $query; exit;	
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$afectados = $db->Affected_Rows(); //echo $afectados; exit;
		if($afectados==1){
			//actualizar terminos2 con las voces de tesauro usadas			
			if($voces!=""){$vv = abmTerminos2($db,$voces,"alta",""); }			
			//buscar todos los sumarios del fallo
			$que = "SELECT * FROM cam_sumarios ";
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
		//actualizar terminos2 con las voces de tesauro usadas			
		if($voces!=""){
			$vv = abmTerminos2($db,$voces,"modifica",$id_sumario); 
		}
		$alta = date('YmdHis');	
		$query = "UPDATE cam_sumarios SET voces = '$voces',
									  sumario = '$sumario',
									  mantiene = '$mantiene',
									  modifica = '$modifica',
									  materia = '$materia',
									  alta = '$alta', 
									  ip = '$ip' ";
		$query.="WHERE id_sumario = '$id_sumario'";	
		$query.="AND id_fallo = '$id_fallo' "; //echo $query; exit;		
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
		$afectados = $db->Affected_Rows();
		if($afectados==1){			
			//consultar $sumencc tabla cam_sumario todos los sumarios
			$sql = "SELECT sumencc FROM cam_sumarios WHERE id_sumario = '$id_sumario' ";
			$sql.= "AND id_fallo = '$id_fallo' "; 
			//echo $sql; exit;
			$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
			$can = $res->RecordCount(); 
			if($can==1){$sumencc = $res->fields['sumencc'];	}
			else{echo "ERROR GRAVE"; exit; }
			//echo $can; exit;
			//MODIFICAR tabla cc_sumarios
			/*
			$sql2 = "UPDATE cc_sumarios SET voces = '$voces', materia = '$materia', "; 
			$sql2.= "texto = '$sumario', alta = '$alta', ip = '$ip' ";
			$sql2.= "WHERE sumario = '$sumencc'"; //echo $sql2; exit;			
			$res2 = $db->Execute($sql2) or die("Error en consulta: $sql2. " . $db->ErrorMsg());	
			*/
			//Buscar todos los sumarios
			$sql = "SELECT * FROM cam_sumarios WHERE id_fallo = '$id_fallo' "; //echo $sql; exit;			
			$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
			$can = $res->RecordCount(); 		
			if($can > 0){$esSumario = armarSumarios($db,$res,"alta"); }//($can > 0)
		}//($afectados==1)
	}
	echo utf8_encode($esSumario);
}

if($funcion=="borrar"){	
	$afecta=0; $esSumario="a";
	//actualizar terminos2 con las voces de tesauro usadas			
	$sql22 = "SELECT voces FROM cam_sumarios WHERE id_sumario = ".$id_sumario." ";
	$res22 = $db->Execute($sql22) or die("ERROR en: $sql22." . $db->ErrorMsg());
	$can22 = $res22 ->RecordCount(); 		
	if($can22>0){
		$voces = $res22->fields['voces'];
		if($voces!=""){$vv = abmTerminos2($db,$voces,"borra",""); }
	}	
	//Buscar $sumencc	
	$sql = "SELECT sumencc FROM cam_sumarios WHERE id_sumario = ".$id_sumario." ";
	$res = $db->Execute($sql) or die("ERROR en: $sql" . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	if($can==1){$sumencc = $res->fields['sumencc'];	}
	else{echo "ERROR GRAVE"; exit; }	
	/*
	if($sumencc>18530 AND $sumencc!=19484 AND $sumencc!=19485 AND $sumencc!=19486 AND $sumencc!=19487 AND $sumencc!=19488){
		$sql = "DELETE FROM cc_sumarios WHERE sumario = ".$sumencc." ";	
		$res = $db->Execute($sql) or die("ERROR en: $sql" . $db->ErrorMsg()); //echo $sql; exit;
	}
	*/
	
	$query = "DELETE FROM cam_sumarios WHERE id_sumario = ".$id_sumario." ";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afecta = $db->Affected_Rows(); //(filas afectadas) 	
	if($afecta==1){
		//consultar todos los sumarios
		$sql = "SELECT * FROM cam_sumarios WHERE id_fallo = '$id_fallo' ";
		$sql.= "ORDER BY alta DESC ";
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());		
		$can = $res->RecordCount(); 		
		if($can > 0){$esSumario = armarSumarios($db,$res,"alta"); }//($can > 0)	
		else{$esSumario==""; }
	}
	echo utf8_encode($esSumario);	
}

if($funcion=="editarS"){
	$sonSum = "";
	$sql = "SELECT * FROM cam_sumarios WHERE id_sumario LIKE '".$id_sumario."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit; 
	if($can==1){$sonSum = armarSumarios($db,$res,"editar"); }
	echo utf8_encode($sonSum);	
}

if($funcion=="buscaS"){
	$s="";
	$sql = "SELECT * FROM cam_sumarios WHERE id_sumario LIKE '".$id_sumario."' "; 
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit; 
	if($can==1){$s = armarSumarios($db,$res,"editar"); }
	echo utf8_encode($s);	
}

if($funcion=="buscaSF"){
	$s=""; $f=""; $sf="";
	
	$sql = "SELECT * FROM cam_sumarios WHERE id_sumario LIKE '".$id_sumario."' "; 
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