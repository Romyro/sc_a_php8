<?php error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
include('formatosJ.php');
include('terminos2.php');
include('ip.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;

if($funcion=="alta"){
	$ip = getRealIpAddr();
	if($ip!=""){
		$alta = date('YmdHis');	
		$query = "INSERT INTO corte_sumarios(id_fallo, voces, sumario, mantiene, modifica, alta, ip) ";
		$query.= "VALUES('$id_fallo', '$voces', '$sumario', '$mantiene', '$modifica', '$alta', '$ip')";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$afectados = $db->Affected_Rows(); //echo $afectados; exit;
		if($afectados==1){
			//actualizar terminos2 con las voces de tesauro usadas			
			if($voces!=""){$vv = abmTerminos2($db,$voces,"alta",""); }			
			//buscar todos los sumarios del fallo
			$que = "SELECT * FROM corte_sumarios ";
			$que.= "WHERE id_fallo LIKE '".$id_fallo."' ";
			$que.= "ORDER BY alta DESC ";
			$res = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
			$esSumario = armarS($db,$res,"ver");
			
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
		if($voces!=""){$vv = abmTerminos2($db,$voces,"modifica",$id_sumario); }
		$alta = date('YmdHis');	
		$query = "UPDATE corte_sumarios SET voces = '$voces',
									  sumario = '$sumario',
									  mantiene = '$mantiene',
									  modifica = '$modifica',
									  alta = '$alta', 
									  ip = '$ip' ";
		$query.="WHERE id_sumario = '$id_sumario'";	
		$query.="AND id_fallo = '$id_fallo' "; //echo $query; exit;
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
		$afectados = $db->Affected_Rows(); //echo $afectados; exit;
		if($afectados==1){			
			//consultar todos los sumarios
			$sql = "SELECT * FROM corte_sumarios WHERE id_fallo = '$id_fallo' ";
			$sql.= "ORDER BY alta DESC ";
			$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
			$can = $res->RecordCount(); 
			if($can > 0){
				$esSumario = armarS($db,$res,"ver");
			}//($can > 0)
		}//($afectados==1)
	}
	echo utf8_encode($esSumario);
}

if($funcion=="borrar"){	
	$afecta=0; $esSumario="a";
	//actualizar terminos2 con las voces de tesauro usadas			
	$sql22 = "SELECT voces FROM corte_sumarios WHERE id_sumario = ".$id_sumario." ";
	$res22 = $db->Execute($sql22) or die("ERROR en: $sql22." . $db->ErrorMsg());
	$can22 = $res22 ->RecordCount(); 		
	if($can22>0){
		$voces = $res22->fields['voces'];
		if($voces!=""){
				$vv = abmTerminos2($db,$voces,"borra",$id_sumario); 
		}
	}	
			
	$query = "DELETE FROM corte_sumarios WHERE id_sumario = ".$id_sumario." ";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afecta = $db->Affected_Rows(); 
	if($afecta==1){
		//consultar todos los sumarios
		$sql = "SELECT * FROM corte_sumarios WHERE id_fallo = '$id_fallo' ";
		$sql.= "ORDER BY alta DESC ";
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());		
		$can = $res->RecordCount(); 		
		if($can > 0){$esSumario = armarS($db,$res,"ver"); }//($can > 0)	
		else{$esSumario==""; }
	}
	echo utf8_encode($esSumario);
}

if($funcion=="editarS"){
	$sonSum = "";
	$sql = "SELECT * FROM corte_sumarios WHERE id_sumario LIKE '".$id_sumario."' "; 
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	if($can==1){$sonSum = armarS($db,$res,"editar"); }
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
	$can = $res->RecordCount(); 
	if($can==1){
		$id_fallo = $res->fields['id_fallo'];			
		$sql2 = "SELECT * FROM corte_fallos WHERE id_fallo LIKE '".$id_fallo."' "; 
		$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); 
		if($can2 > 0){
			$f = armarFallo($db,$res2,"asociado");
			$s = armarSumarios($db,$res,"asociado"); 
			$sf = $f.$s;
		}//($can2 > 1)
	}//($can==1)	
	echo utf8_encode($sf);	
}

?>