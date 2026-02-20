<?php
error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
include('formatos.php');
header("Content-Type: text/html;charset=utf-8"); 

$db = NewADOConnection('mysql');
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//$db->debug = true;

foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
} //exit;
?>
<?php
if($funcion=="contarSumarios"){
	$can=0; 
	$Voces = array(); 	//print_r($Voces); exit;
	
	$sql = "SELECT cam_fallos.id_fallo, cam_fallos.tribunal, cam_fallos.fecha, ";
	$sql.= "cam_fallos.numero, cam_fallos.caratula, cam_sumarios.id_sumario, cam_sumarios.voces ";
	$sql.= "FROM cam_fallos, cam_sumarios ";
	$sql.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";	
	//echo $sql."<br>"; //exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can."<br>"; exit;		
	if($can>0){
		while(!$res->EOF){
			
			$voces="";
			$idF = $res->fields['id_fallo'];
			$idS = $res->fields['id_sumario'];
			$voces = $res->fields['voces'];	//echo $idS." ".$voces; exit;
			if($voces!=""){
				//PROCESAR VOCES
				
				$V = explode("-",$voces);
				for($i=0;$i<count($V);$i++){				
					//echo $V[$i]; 	exit;				
					if(!in_array(trim($V[$i]), $Voces)) {
						$valor = trim($V[$i])." 1";
						array_push($Voces, $valor);
						
						print_r($Voces); exit;
					}//if
					
					
				
					

   					
				}//for
				
				
			}//($voces!="")
			$res->MoveNext();
		}//(!$res->EOF)
	}//($can>0)
	asort($Voces);
	print_r($Voces); exit;
	echo utf8_encode(count($Voces));
}

?>