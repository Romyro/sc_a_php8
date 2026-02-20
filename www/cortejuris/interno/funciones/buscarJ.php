<?php
error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
//include_once('../../funciones/adodb-paginar.inc.php');
include('../../../Connections/bibli.php');
include('formatosJ.php');
$db = NewADOConnection('mysql');
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//$db->debug = true;
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
} //exit;

if($funcion=="buscaJ"){//echo "hola";
	$fallo = ""; $hechos = ""; $reclamantes = ""; $sumarios = ""; $indemniza = ""; $agregar="";
	$sql = "SELECT * FROM corte_fallos WHERE id > 0 "; 
	if(isset($id_fallo)){$sql.= "AND id_fallo LIKE '".$id_fallo."' ";}
	if(isset($numero)){$sql.= "AND numero LIKE '".$numero."' "; } //echo $sql; exit;	
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){//$fallo = armarF($db,$res,$hechos,$accion) //formatosI.php
		$id_fallo = $res->fields['id_fallo'];
		$fallo = armarF($db,$res,"ver"); //formatosJ.php 
		
		if($accion=="verFS"){//Buscar Sumarios 
			$sql2 = "SELECT * FROM corte_sumarios WHERE id_fallo LIKE '".$id_fallo."' "; 
			$res2 = $db->Execute($sql2) or die("Error in sql: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount(); //echo $can2; exit;
			if($can2>0){$sumarios = armarS($db,$res2,"ver"); }//formatosJ.php 					
		}
		
		if($accion=="verFI"){//Buscar Hechos en tabla Indemniza
			$agregar = '<div id="agregaI" class="alineaI">';					
			//BUSCAR HECHOS
			$sql2 = "SELECT * FROM corte_indemniza WHERE id_fallo LIKE '".$id_fallo."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount(); //echo $can2; exit;
			if($can2>0){				
				$hecho = $res2->fields['hechos']; //echo $hecho; exit;
				$idi = $res2->fields['id_indemniza']; //echo $idi; exit;
				if($hecho!=""){			
					$hechos = armarH($db,$res2,"ver"); 
					/*$hechos.= '<div class="alineaD">';
					$hechos.= '<a onclick="editarHechos(\''.$idi.'\')" >Modificar Hechos</a>';
					$hechos.= '&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;';
					$hechos.= '<a onclick="eliminarHechos(\''.$idi.'\')" >Eliminar Hechos</a>';
					$hechos.= '</div>';			*/		
				}else{$hechos = ""; }				
			}//($can2>0) //hechos
						
			//BUSCAR RECLAMANTES
			$sql2 = "SELECT * FROM corte_reclamantes WHERE id_fallo LIKE '".$id_fallo."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount(); //echo $can2; exit;
			if($can2>0){$reclamantes = armaR($db,$res2,"ver"); } //formatosJ.php
		}//($accion=="verFI")	
	}//($can>0)
	
	echo utf8_encode($fallo."@@".$sumarios."@@".$hechos."@@".$reclamantes);
}
?>