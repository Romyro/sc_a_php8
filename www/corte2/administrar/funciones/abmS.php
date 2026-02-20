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
} //exit;
?>
<?php

if($funcion=="alta"){
	$ip = getRealIpAddr();
	if($ip!=""){
		$alta = date('YmdHis');	
		/*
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
		
		$query = "INSERT INTO cor_sumarios(fallo, materia, voces, texto, alta, ip, sumensc) ";
		$query.= "VALUES('$id_fallo', '$materia', '$voces', '$sumario', '$alta', '$ip', '$sumensc')";*/	
		$query = "INSERT INTO cor_sumarios(fallo, materia, voces, texto, alta, ip) ";
		$query.= "VALUES('$id_fallo', '$materia', '$voces', '$sumario', '$alta', '$ip')";
		//echo $query; exit;		
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$afectados = $db->Affected_Rows(); //echo $afectados; exit;
		if($afectados==1){			
			//Buscar el MAXIMO sumario
			$sql = "SELECT sumario FROM cor_sumarios ";
			$sql.= "WHERE sumario = (SELECT MAX(sumario) FROM cor_sumarios)";
			$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());
			$smaximo = $res->fields['sumario'];	//echo $smaximo.'<br>';
			//Modificar campo relacionados en tabla cor_fallos	
			$sql = "SELECT relacionados FROM cor_fallos WHERE id LIKE '".$id_fallo."' ";
			//echo "sql: ".$sql."<br>";
			$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());
			$relacionados = $res->fields['relacionados'];	//echo "relacionados: ".$relacionados.'<br>';
			
			if($relacionados==""){$relacionados = $smaximo; }
			else{$relacionados.= '-'.$smaximo; }
			//echo "relacionados: ".$relacionados.'<br>'; //exit;
			$sql = "UPDATE cor_fallos SET relacionados = '$relacionados' "; 
			$sql.= "WHERE id = '$id_fallo'"; //echo $sql."<br>"; //exit;
			$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());		
			$afe = $db->Affected_Rows();	//echo $afe.'<br>'; exit;
				
			//buscar todos los sumarios del fallo
			$que = "SELECT * FROM cor_sumarios ";
			$que.= "WHERE fallo LIKE '".$id_fallo."' ";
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
		$query = "UPDATE cor_sumarios SET materia = '$materia', voces = '$voces', ";
		$query.= "texto = '$sumario', alta = '$alta', ip = '$ip' ";
		$query.= "WHERE sumario = '$id_sumario' ";	
		$query.= "AND fallo = '$id_fallo' "; //echo $query; exit;		
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
		$afectados = $db->Affected_Rows();
		if($afectados==1){			
			//MODIFICAR tabla sc_sumarios
			/*$sql2 = "UPDATE sc_sumarios SET voces = '$voces', materia = '$materia', "; 
			$sql2.= "texto = '$sumario', alta = '$alta', ip = '$ip' ";
			$sql2.= "WHERE sumario = '$sumensc'"; //echo $sql2; exit;			
			$res2 = $db->Execute($sql2) or die("Error en consulta: $sql2. " . $db->ErrorMsg());	*/
			//Buscar todos los sumarios
			$sql = "SELECT * FROM cor_sumarios WHERE fallo = '$id_fallo' "; //echo $sql; exit;			
			$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
			$can = $res->RecordCount(); 		
			if($can > 0){$esSumario = armarSumarios($db,$res,"alta"); }//($can > 0)
		}//($afectados==1)
	}
	echo utf8_encode($esSumario);
}

if($funcion=="borrar"){		
	//Buscar $sumensc	
	/*$sql = "SELECT sumensc FROM cor_sumarios WHERE id_sumario = ".$id_sumario." ";
	$res = $db->Execute($sql) or die("ERROR en: $sql" . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	if($can==1){$sumensc = $res->fields['sumensc'];	}
	
	$sql = "DELETE FROM sc_sumarios WHERE sumario = ".$sumensc." ";	
	$res = $db->Execute($sql) or die("ERROR en: $sql" . $db->ErrorMsg()); 
	*/
	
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

if($funcion=="editarS"){
	$sonSum = "";
	$sql = "SELECT * FROM cor_sumarios WHERE sumario LIKE '".$id_sumario."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit; 
	if($can==1){$sonSum = armarSumarios($db,$res,"editar"); }
	//echo utf8_encode($sonSum);	
	echo $sonSum;	
}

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
?>