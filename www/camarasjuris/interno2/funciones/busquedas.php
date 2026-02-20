<?php
error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
include('formatos.php');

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
if($funcion=="buscarF"){
	if($accion=="buscaIniN" OR $accion=="buscaIniF"){
		$accion = "altaF";
	}
	$can=0;
	$fa="";
	$su="";
	$sql = "SELECT * FROM cam_fallos ";
	if($accion=="altaF"){
		$sql.= "WHERE cam_fallos.tribunal LIKE '".$tribunal."' ";
		$sql.= "AND cam_fallos.numero LIKE '".$numero."' "; 
		if($fecha!=""){
			$F=explode("/",$fecha);
			$fecha = $F[2].$F[1].$F[0]; 
			$sql.= "AND cam_fallos.fecha = '".$fecha."' ";
		}
	}//($accion=="altaF")
	
	if($accion=="editaF"){$sql.= "WHERE cam_fallos.id_fallo LIKE '".$idF."' "; }

	//echo $sql."<br>"; //exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can."<br>"; exit;	
	if($can==1){
		if($accion=="altaF" OR $accion=="editaF"){		
			$idF = $res->fields['id_fallo'];	
			$fa=armarF($db,$res,$accion); 
			if($accion=="altaF"){
				if($fa!=""){
					$sql2 = "SELECT * FROM cam_sumarios ";
					$sql2.= "WHERE cam_sumarios.id_fallo LIKE '".$idF."' ";
					$res2 = $db->Execute($sql2) or die("Error in sql2: $sql2. " . $db->ErrorMsg());	
					$can2 = $res2->RecordCount();
					if($can2>0){
						$su = armarS($db,$res2,$accion);
					}//($can2>0)
				}//($fa!="")
			}//($accion=="altaF")
		}//($accion=="altaF" OR $accion=="editaF")
	}//($can==1)
	echo utf8_encode($can."@@".$fa."@@".$su);
}

?>