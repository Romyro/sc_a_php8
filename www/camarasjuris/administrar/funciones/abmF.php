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
/*
if($funcion=="alta"){
	$ip = getRealIpAddr();
	$sala="";
	$scfalInsert=0; $scfalUpdate=0; $falloensc=0;
	$esFallo=""; $sonSumarios="";
	$Fecha = explode('/', $fecha);
	$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
	$fecha = $Y.$M.$D;
	$alta = date('YmdHis');
	if($tribunal=="SC1"){$sala="1"; }		
	if($tribunal=="SC2"){$sala="2"; }	
	if(isset($libro) AND $libro>0){
		if(isset($tipo)){
			if($tipo=="A"){$libro = "A".$libro; }
			else{$libro = "S".$libro; }		
		}
	}
	if($ip!=""){	
	
//*************************************************
//*** POR AHORA NO HASTA QUE SEPAN HACER FICHAS
//*************************************************
	
		//VERIFICAR LA EXISTENCIA DEL FALLO EN: sc_fallos
		/*$falloensc = existeFallo($db,$expediente,$fecha); //echo $falloensc; exit;		
		if($falloensc==0){//el fallo no existe en sc_fallos
			$falloensc = altaFensc($db,$tribunal,$fecha,$expediente,$actor,$juez,$tipo,$libro,$fojas,$www,$ip,$sala,$alta);					
		}	else{//($falloensc==0)
		f($falloensc>0){//el fallo existe en sc_fallos desde antes entonces lo modificamos 
				$scfalUpdate = modiFensc($db,$actor,$juez,$tipo,$libro,$fojas,$f_completo,$ip,$sala,$alta,$falloensc);		
			}
		}//($falloensc==0)
		*/
		//if($falloensc>0){//GRABAR EN cor_fallos
/*
			$afecta=0;
			$sql = "INSERT INTO cor_fallos (fecha, expediente, actor, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, f_completo, alta, ip, falloensc) ";
			$sql.= "VALUES('$fecha', '$expediente', '$actor', '$juez', '$tribunal', '$sala', '1', '$tipo', '$libro', '$fojas', '$www', '$alta', '$ip', '')";	//echo $sql; exit;
			$res= $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$afecta = $db->Affected_Rows();
			if($afecta==1){
				//buscar fallo con id_fallo maximo
				$sql2 = "SELECT * FROM cor_fallos ";
				$sql2.= "WHERE id = (SELECT MAX(id) FROM cor_fallos)";
				$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());
				$esFallo = armarFallo($db,$res2,"alta");
			}//($afecta==1)			
		//}//($falloensc>0)
		/*	
		}else{//($afectados==1)
			$id = ""; $tribunal = ""; $fecha = ""; $expediente = ""; $actor = "";
			$juez = ""; $fojas = ""; $libro = ""; $www = ""; $alta = ""; 	$ip = ""; $fallo = "";		
		}*/
/*	}//($ip!="")
	echo utf8_encode($esFallo."@@".$sonSumarios);
}
*/
if($funcion=="editarF"){
	$f = "";
	$sql = "SELECT * FROM cam_fallos WHERE id_fallo LIKE '".$id_fallo."' ";	
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can==1){$f = armarFS($db,$res,$accion); }//($can==1)	funciones/formatoL.inc.php
	echo utf8_encode($f);
}


if($funcion=="modificarF"){
	$ip = getRealIpAddr();
	$error=true;
	if(	
	   	$ip=="10.20.3.41" AND 
		isset($id_fallo) AND $id_fallo > 0 AND
	   	isset($falloencc) AND ($falloencc==0 OR $falloencc=="") AND	
	   	isset($tribunal) AND $tribunal != ""
	){$error=false; }
	if($error==true){}

	$F = explode('/', $fecha);
	$Y = $F[2]; $M = $F[1]; $D = $F[0];
	$fecha = $Y.$M.$D;
	$alta = date('YmdHis');
	$sql = "UPDATE cam_fallos SET fecha = '$fecha', numero = '$expediente', caratula = '$caratula', ";
	$sql.= "juez = '$juez', ubicacion = '$ubicacion', tribunal = '$tribunal', ";
	$sql.= "www = '$www', alta = '$alta', ip = '$ip' "; 
	$sql.= "WHERE id_fallo = '$id_fallo'"; //echo $sql."<br>"; exit;
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());		
	$afe = $db->Affected_Rows();//echo $afe.'<br>'; exit;
	//Consultar el fallo para mostrarlo
	$sql = "SELECT * FROM cam_fallos WHERE id_fallo LIKE '".$id_fallo."' ";//echo $sql2;
	$res = $db->Execute($sql) or die("Error in: $sql2. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can2."<br>"; exit;			
	if($can>0){$esFallo = armarFS($db,$res,"veF"); }			
	echo utf8_encode($esFallo);
}
/*
if($funcion=="eliminar"){
	$sc_s=0; $sc_f=0; $corte_s=0; $corte_f=0; 
	/*$sql = "DELETE FROM sc_sumarios WHERE fallo LIKE ".$falloensc." "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $query." . $db->ErrorMsg());
	$sc_s = $db->Affected_Rows(); */
	/*$sql = "DELETE FROM sc_fallos WHERE fallo LIKE ".$falloensc." ";
	$res = $db->Execute($sql) or die("ERROR en: $query." . $db->ErrorMsg());
	$sc_f = $db->Affected_Rows(); */
/*	$sql = "DELETE FROM cor_sumarios WHERE fallo LIKE ".$id_fallo." ";
	$res = $db->Execute($sql) or die("ERROR en: $query." . $db->ErrorMsg());
	$corte_s = $db->Affected_Rows(); 
	$sql = "DELETE FROM cor_fallos WHERE id LIKE ".$id_fallo." ";
	$res = $db->Execute($sql) or die("ERROR en: $query." . $db->ErrorMsg());
	$corte_f = $db->Affected_Rows(); 
	echo $corte_f."@@".$corte_s."@@".$sc_f."@@".$sc_s; 
}
*/

?>
