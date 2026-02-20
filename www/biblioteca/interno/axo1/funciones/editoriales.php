<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
//include('formatos.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}//exit;
?>
<?php
if($funcion=="buscaEditorial"){
	$e = "";
	$id = "";
	$salida = "";
	$sql = "SELECT * FROM axo_editoriales ";
	$sql.= "WHERE axo_editoriales.editorial LIKE '".$editorial."%' ";	
	$sql.= "ORDER BY axo_editoriales.editorial "; //echo $sql; exit;
	
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){ 
		$salida='<div id="ueditoriales">';
		while(!$res->EOF){		
			$id = $res->fields['id_editorial'];
			$e = $res->fields['editorial'];
			//$salida.= '<li id="e'.$id.'"><a onclick="eligeE(\''.$id.'\',\''.$e.'\')">'.$e.'</a></li>';
			$salida.= '<li id="e'.$id.'"><a onclick="eligeE(\''.$id.'\',\''.$e.'\')">'.$e.'</a></li>';
			$res->MoveNext();			
		}//while(!$res->EOF)	//print_r($Inv);	
		$salida.='</div>';
	}
	echo $can."@@".$salida;	
}



if($funcion=="abmEditorial"){//esta funcion viene de la carga de editorial cuando se da de alta ejemplar.php

echo "CREAR LA FUNCION "; exit;


}



/////////////////////
if($funcion=="altaEditorial"){
	$can=0; $afe=0; $neo="";
	//PRIMERO BUSCAR QUE NO EXISTA LA EDITORIAL
	$sql = "SELECT * FROM ax_editoriales ";
	$sql.= "WHERE editorial LIKE '".$editorial."' ";
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can==0){
		//DAR DE ALTA
		$alta=date('YmdHis'); $a=""; 
		$sql = "INSERT INTO ax_editoriales (editorial, falta) ";
		$sql.= "VALUES ('$editorial', '$alta') ";	//echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe= $db->Affected_Rows();	
		if($afe==1){
			$sql = "SELECT * FROM ax_editoriales ";
			$sql.= "WHERE id_editorial = (SELECT MAX(id_editorial) FROM ax_editoriales) ";
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());			
			if($res->RecordCount()>0){
				$neo = armarEditorial($db,$res,$res->RecordCount(),"listar");
			}
		}
		
	}
	$db->Close();	
	echo $can."@@".$afe."@@".$neo;
}

if($funcion=="busca"){
	$can = 0; $e=""; 
	$sql = "SELECT * FROM ax_editoriales ";
	if($accion=="busca" OR $accion=="listar"){
		$sql.= "WHERE id_editorial > 0 ";
		if(isset($editorial) AND $editorial!=""){$sql.= "AND editorial LIKE '".$editorial."%' "; }
	}
	if($accion=="seleccion"){
		//$sql = "SELECT DISTINCT  FROM ax_editoriales ";
	}	
	$sql.= "ORDER BY editorial"; 
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){$e = armarEditorial($db,$res,$can,$accion); }	
	$db->Close();	
	echo utf8_encode($can."@@".$e);	
}

if($funcion=="alta"){
	$afectados=0; $a=""; 
	$query = "INSERT INTO ax_editoriales (editorial) ";
	$query.= "VALUES('$editorial')";	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows();
	if($afectados==1){
		$e = '<ul><li class="exitosa">GRABACIÓN EXITOSA</li><li>'.$editorial.'</li></ul>'; 
	}
	echo utf8_encode($afectados."@@".$e);	
}

if($funcion=="modifica"){
	$e=""; $afectados=0; 
	$sql = "UPDATE ax_editoriales SET editorial = '$editorial' ";
	$sql.= "WHERE id_editorial = '$id_editorial'";	//echo $sql; exit;
	$result = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows(); 
	if($afectados==1){
		$sql = "SELECT * FROM ax_editoriales WHERE id_editorial LIKE '".$id_editorial."' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can;
		if($can>0){$e = armarEditorial($db,$res,$can,$accion); }	
	}
	echo utf8_encode($afectados."@@".$e);	
}

if($funcion=="elimina"){
	$afecta=0; 
	$sql = "DELETE FROM ax_editoriales WHERE id_editorial = ".$id_editorial." "; //echo $sql; exit;	
	$result = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$afecta = $db->Affected_Rows(); 	
	echo utf8_encode($afecta);	
}

?>

