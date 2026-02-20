<?php error_reporting(E_ALL);
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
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
?>
<?php
if($funcion=="carga"){
	$fealta = date('YmdHis');	
	$query = "INSERT INTO bib_clientes (apellido, nombre, tipodoc, ";
	$query.= "dni, cargo, categoria, dom_lab, ";
	$query.= "tel_lab, mail_lab, dom_part, telf_part, ";
	$query.= "telm_part, mail_part, observaciones, fealta) ";
	$query.= "VALUES('$apellido', '$nombre', '$tipo', ";
	$query.= "'$dni', '$cargo', '$categoria', '$dom_lab', ";
	$query.= "'$tel_lab', '$mail_lab', '$dom_part', '$telf_part', ";
	$query.= "'$telm_part', '$mail_part', '$observaciones', '$fealta')";	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows();
	if($afectados==1){
		//buscar cliente con id_usuario maximo
		$que = "SELECT id_usuario FROM bib_clientes ";
		$que.= "WHERE id_usuario = (SELECT MAX(id_usuario) FROM bib_clientes)";
		$res = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
		$ide = $res->fields['id_usuario'];	
	}else{//($afectados==1)
		$ide = $afectados;
	}
	echo $ide;	
}


if($funcion=="modifica"){
	$fealta = date('YmdHis');	
	$query = "UPDATE bib_clientes SET apellido = '$apellido',
									  nombre = '$nombre',
									  tipodoc = '$tipo',
									  dni = '$dni',
									  cargo = '$cargo', 
									  categoria = '$categoria',
									  dom_lab = '$dom_lab',
									  tel_lab = '$tel_lab',
									  mail_lab = '$mail_lab',
									  dom_part = '$dom_part',
									  telf_part = '$telf_part', 
									  telm_part = '$telm_part', 						  
									  mail_part = '$mail_part', 
									  observaciones = '$observaciones',
									  fealta = '$fealta' ";
	$query.="WHERE id_usuario = '$id'";	//echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows();
	echo $id;
}
?>