<?php error_reporting(E_ALL);
include("../../adodb/adodb.inc.php"); 
//include("tohtml.inc.php");
include("adodb-pager.inc.php");
include('../../../../Connections/conex.php');
include('formato.php');
include('ip.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
} //exit;

?>
<?php
//$funcion="buscar"; $mostrar=1;

if($funcion=="armaBus"){
	$can=0; 
	$vale = 0;
	$sql = 'SELECT cor_fallos.id, cor_fallos.falloensc, cor_fallos.relacionados, cor_fallos.fecha, ';
	$sql.= 'cor_fallos.expediente, cor_fallos.actor, cor_fallos.magistrados, cor_fallos.sala, '; 
	$sql.= 'cor_fallos.tipo, cor_fallos.libro, cor_fallos.fojas, cor_fallos.f_completo, ';
	$sql.= 'cor_fallos.existefallo, ';
	$sql.= 'cor_sumarios.sumario, cor_sumarios.materia, cor_sumarios.voces, cor_sumarios.texto, ';
	$sql.= 'cor_sumarios.fallo, cor_sumarios.sumensc, cor_sumarios.estado, cor_sumarios.alta  ';
	$sql.= 'FROM cor_fallos cor_fallos, cor_sumarios cor_sumarios ';
	$sql.= 'WHERE cor_fallos.id = cor_sumarios.fallo ';
//TESAURO
	if($voces!=""){
		$vale=1;
		$V = explode("-",$voces);
		$l = count($V);
		for($i=0;$i<$l;$i++){$sql.= 'AND cor_sumarios.voces LIKE "%'.trim($V[$i]).'%" '; }
	}//($voces!="")
//LIBRE
	if($libre!=""){
		$vale=1;
		$V = explode(" ",$libre);
		$l = count($V);
		for($i=0;$i<$l;$i++){
			$sql.= "AND (cor_sumarios.voces LIKE '%".trim($V[$i])."%' ";
			$sql.= "OR cor_sumarios.texto LIKE '%".trim($V[$i])."%') "; 
		}
	}//($libre!="")		
//MATERIA
	if($materia!="0"){$vale=1; $sql.= "AND cor_sumarios.materia LIKE '".$materia."' "; }
//NUMERO
	if($numero>0){$vale=1; $sql.= "AND cor_fallos.expediente LIKE '".$numero."' "; }
//CARATULA
	if($actor!=""){
		$vale=1;
		$V = explode(" ",$actor);
		$l = count($V);
		for($i=0;$i<$l;$i++){$sql.= "AND cor_fallos.actor LIKE '%".trim($V[$i])."%' "; }
	}//($actor!="")
//FECHA
	if($cota!="0" AND $fecha!=""){
		$vale=1;
		$F = explode("/",$fecha); $fecha = $F[2].$F[1].$F[0];
		if($cota=='='){$sql.= "AND cor_fallos.fecha = '".$fecha."' "; }
		else{$sql.= "AND cor_fallos.fecha ".$cota." '".$fecha."' "; }
	}
//PREOPINANTE
	if($preopinante!=""){$vale=1; $sql.= "AND cor_fallos.magistrados LIKE '".$preopinante."%' "; }
//TIPO
	if($tipo!="0"){$vale=1; $sql.= "AND cor_fallos.tipo LIKE '".$tipo."' "; }
//SALA
	if($sala!="0"){$vale=1; $sql.= 'AND cor_fallos.sala LIKE "'.$sala.'" '; }
//ORDENAR POR FECHA DESC
	$sql.= "ORDER BY cor_fallos.fecha DESC "; //echo $sql; exit;
//EJECUTAR CONSULTA
	if($vale==1){
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount();
		if($can>0){buscar($db,$sql,$mostrar,$can,""); 
		}else{echo 0; }		
	}else{echo 0; }	
}

if($funcion=="mueve"){	
	$sql = stripslashes($sql); //echo $sql; exit;
	//$sql = str_replace("&gt;",">", $sql);
	//$sql = str_replace("&lt;","<", $sql); //echo $sql;  //exit;
	buscar($db,$sql,$mostrar,$cant,$next_p);
}


function buscar($db,$sql,$mostrar,$cant,$next_p){
//$db->debug = true;
//echo $mostrar; exit;
if (0) {
	include_once('toexport.inc.php');
	print "<pre>";
	print rs2csv($rs); # return a string
	
	print '<hr />';
	$rs->MoveFirst(); # note, some databases do not support MoveFirst
	print rs2tab($rs); # return a string
	
	print '<hr />';
	$rs->MoveFirst();
	rs2tabout($rs); # send to stdout directly
	print "</pre>";
	}

	$pager = new ADODB_Pager($db,$sql,$next_p,$cant,$mostrar);
	$pager->showPageLinks = false;
	//$pager->linksPerPage = 10;
	//$pager->cache = 60;
	$pager->Render($rows=$mostrar);
}







?>