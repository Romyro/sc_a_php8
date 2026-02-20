<?php
error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
include('formatos.php');
include('ip.php');

header("Content-Type: text/html;charset=utf-8"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 

$db = NewADOConnection('mysql');
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//$db->debug = true;

foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
} //exit;
?>
<?php
if($funcion=="altaF"){
	$ip = getRealIpAddr();
	$antesCamF = 0;
	$F = explode('/', $fecha);	
	$fecha = $F[2].$F[1].$F[0];
	//VERIFICAR EXISTENCIA ANTERIOR DEL FALLO en cam_fallos
	$esAntes = antesCamF($db,$tribunal,$fecha,$numero,$accion); //$ca."@@".$fa."@@".$su
	$eA = explode('@@',$esAntes);
	if($eA[0]==0){//echo "SEGUIR"; 
		if($ip!=""){
			$grabo = 0;
			$grabo = altaF($db,$tribunal,$fecha,$numero,$caratula,$juez,$www,$ubicacion,$ip); 
			echo $grabo;
		}
	
	}//($esAntes==0)
	else{//echo "Existe otro.<br>";
		$antesCamF = 1;
		$c = $eA[0];
		$f = $eA[1];
		$s = $eA[2];
		echo utf8_encode($antesCamF."@@".$c."@@".$f."@@".$s);
	}//($esAntes==0)
}

function altaF($db,$tribunal,$fecha,$numero,$caratula,$juez,$www,$ubicacion,$ip){
	$alta = date('YmdHis');	
	$sq = "INSERT INTO cam_fallos (tribunal, fecha, numero, caratula, juez, ubicacion, www, alta, ip) ";
	$sq.= "VALUES('$tribunal', '$fecha', '$numero', '$caratula', '$juez', '$ubicacion', '$www', '$alta', '$ip')";	
	$re = $db->Execute($sq) or die("ERROR en: $sq." . $db->ErrorMsg());
	$af = $db->Affected_Rows();
	return $af;
}

if($funcion=="altaF2"){
	if($ip!=""){	
		//VERIFICAR LA EXISTENCIA DEL FALLO en cc_fallos
		/*
		$sqlj = "SELECT * FROM cc_fallos WHERE fecha = '".$fecha."' ";
		$sqlj.= "AND expediente LIKE '".$numero."' "; //echo $sqlj; exit;
		$resj = $db->Execute($sqlj) or die("Error in: $sqlj. " . $db->ErrorMsg());
		$canj = $resj->RecordCount(); //echo $canj; exit;
		if($canj==0){//el fallo no existía
			//Restringir la grabación a los que fichan bien
			if($tribunal!="2CC2" AND $tribunal!="1CC3"){	//echo "entro"; exit;
				//Al no existir lo grabamos en cc_fallos
				//Buscar fallo mayor
				$sqlj2 = "SELECT * FROM cc_fallos ";
				$sqlj2.= "WHERE id = (SELECT MAX(id) FROM cc_fallos)";
				$resj2 = $db->Execute($sqlj2) or die("Error in query: $sqlj2. " . $db->ErrorMsg());
				$canj2 = $resj2->RecordCount();
				$falloj2 = $resj2->fields['fallo'];	
				$falloj2++;			
				$circunscripcion = $tribunal[0];
				$instancia = substr($tribunal, 1);
				$ef = "";
				if($www!=""){$ef="w"; }
				$alta = date('YmdHis');				
				$quej = "INSERT INTO cc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, web, alta, ip, existefallo) ";
				$quej.= "VALUES('$falloj2', '$fecha', '$numero', '$caratula', '$juez', '$instancia', '$circunscripcion', '$ubicacion', '$www', '$alta', '$ip', '$ef')";	
				$resultj = $db->Execute($quej) or die("ERROR en: $quej." . $db->ErrorMsg());
				$afectadosj = $db->Affected_Rows();		
			}//($tribunal!="2CC1" AND $tribunal!="2CC2" AND $tribunal!="1CC5")			
		}else{//($canj==0)//si existía
			$falloj2 = $resj->fields['fallo'];				
		}//($canj==0)
	*/
		//VEMOS SI EL FALLO YA ESTÁ CARGADO en cam_fallos
		$sql1 = "SELECT * FROM cam_fallos WHERE fecha = '".$fecha."' ";
		$sql1.= "AND numero LIKE '".$numero."' "; //echo $sql1; exit;
		$res1 = $db->Execute($sql1) or die("Error in query: $sql1. " . $db->ErrorMsg());
		$cant = $res1->RecordCount(); //echo $cant; exit;
		if($cant>0){//el fallo ya existía
			$id_fallo = $res1->fields['id_fallo'];	
			$esFallo = armarFallo($db,$res1,"alta");
			//Buscar los sumarios que le corresponderían al fallo ya existente.
			$sql2 = "SELECT * FROM cam_sumarios WHERE id_fallo LIKE '".$id_fallo."' ";
			$sql2.= "ORDER BY id_sumario DESC ";
			$res2 = $db->Execute($sql2) or die("Error in query: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can2; exit;
			if($can2>0){
				$sonSumarios = armarSumarios($db,$res2,"alta");	
		    }			
			$esFallo = $esFallo."@@".$sonSumarios;
		}else{//no existe el fallo 
			$alta = date('YmdHis');				
			$query = "INSERT INTO cam_fallos (tribunal, fecha, numero, caratula, juez, ubicacion, www, alta, ip, falloencc) ";
			$query.= "VALUES('$tribunal', '$fecha', '$numero', '$caratula', '$juez', '$ubicacion', '$www', '$alta', '$ip', '$falloj2')";	
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$afectados = $db->Affected_Rows();
			
			if($afectados==1){
				//buscar fallo con id_fallo maximo
				$que = "SELECT * FROM cam_fallos ";
				$que.= "WHERE id_fallo = (SELECT MAX(id_fallo) FROM cam_fallos)";
				$res = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
				$esFallo = armarFallo($db,$res,"alta");
				$esFallo = $esFallo."@@".$sonSumarios;
			}else{//($afectados==1)
				$id = ""; $tribunal = ""; $fecha = ""; $numero = ""; $caratula = "";
				$juez = ""; $ubicacion = ""; $www = ""; $alta = ""; 	$ip = ""; $fallo = "";			
			}	
			
		}//($can1>0) 	
		
	}//($ip!="")
	
	echo utf8_encode($esFallo);
}


function antesCamF($db,$tr,$fe,$nu,$accion){
	$can = 0; $fa=""; $su="";
	$sql = "SELECT * FROM cam_fallos " ;
	$sql.= "WHERE tribunal LIKE '".$tr."' ";
	$sql.= "AND fecha = '".$fe."' ";
	$sql.= "AND numero LIKE '".$nu."' ";
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	if($can>0){
		$idF = $res->fields['id_fallo'];	
		$fa=armarF($db,$res,$accion);
		$sql2 = "SELECT * FROM cam_sumarios ";
		$sql2.= "WHERE cam_sumarios.id_fallo LIKE '".$idF."' ";
		$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
		$can2 = $res2->RecordCount();
		if($can2>0){$su = armarS($db,$res2,$accion); }
	}
	//echo $can."@@".$fa."@@".$su; exit;
	return $can."@@".$fa."@@".$su;
}

?>