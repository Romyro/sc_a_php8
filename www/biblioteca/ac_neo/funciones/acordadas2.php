<?php
error_reporting(E_ALL);

include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
include("basicas.php"); 
include("adodb-paginador.inc.php");
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!");
?>
<html>
<head>
	<link href="/biblioteca/ac_neo/css/acordadas.css" rel="stylesheet" type="text/css" media="screen" />
</head>
</html>
<?php
if(isset($_GET['numero'])){$numero = $_GET['numero']; //echo "numero: ".$_GET['numero']."<br>";  
}else{$numero = ""; }

if(isset($_GET['orden'])){$orden = $_GET['orden']; //echo "orden: ".$orden."<br>";
}else{$orden = ""; }

if(isset($_GET['voces'])){$fun = $_GET['voces']; //echo "voces: ".$voces."<br>";  
}else{$voces = ""; }

if(isset($_GET['aaaa'])){$fun = $_GET['aaaa']; //echo "aaaa: ".$_GET['aaaa']."<br>"; 
}else{$aaaa = ""; }


if(isset($_GET['fun'])){$fun = $_GET['fun']; //echo "fun: ".$_GET['fun']."<br>"; 
}else{$fun = ""; }

if(isset($_GET['adodb_next_page'])){$fun = $_GET['adodb_next_page']; 
//echo "adodb_next_page: ".$_GET['adodb_next_page']."<br>";
}else{$adodb_next_page = ""; }

 
if(isset($_GET['sql'])){
	$sql = $_GET['sql']; 
	$sql = stripslashes($sql);  
}else{$sql = ""; } //echo "sql: ".$sql."<br>";

if(isset($_GET['total'])){
	$total = $_GET['total']; 
	//$total = stripslashes($sql);  
}else{$total = ""; } //echo "total: ".$total."<br>";
 
if($adodb_next_page!= "" AND $sql!="" AND $total!=""){
	ejecutar($db,$sql,$total,$voces,$adodb_next_page); 		
}



?>
<?php
//$db->debug = true;

if($fun=="buscar"){ //echo "fin"; exit;
	$cota = ""; $vocesV="";
	if($numero!="" AND $numero!=0){
		if($orden!=""){$numero.= " ".$orden; }
		$cota = "WHERE numero LIKE '".$numero."'" ;		
	}else{$cota = ""; }

	if($voces!=""){
		$voz = explode(" ", $voces);		
		$cantV = count($voz);
		if($cantV>0){
			foreach($voz as $valor){//echo $valor . "<br />"; 
				if($cota==""){$cota= "WHERE (thesauro LIKE '%".$valor."%' OR voces LIKE '%".$valor."%' OR sumario LIKE '%".$valor."%') ";}
				else{$cota.= "AND (thesauro LIKE '%".$valor."%' OR voces LIKE '%".$valor."%' OR sumario LIKE '%".$valor."%') "; }	
			}
		}
	}
		
	if($aaaa!="" AND $aaaa > 1938){
		if($cota==""){$cota= "WHERE YEAR(fecha) = '".$aaaa."' ";}
		else{$cota.= "AND YEAR(fecha) = '".$aaaa."' "; }	
	}//($aaaa!="" AND $aaaa > 1938)
	
	$sql = "SELECT * FROM acres ";
	$sql.= $cota; 
	$sql.= "ORDER BY fecha";//echo "<br>sql: ".$sql."<br>"; //exit;
	$result = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$total = $result->RecordCount(); 

  	if($total==0){echo "NO EXISTEN COINCIDENCIAS."; exit; }
  	else{ejecutar($db,$sql,$total,$voces,"0"); }
}//if($fun=="buscar")

 
function ejecutar($db,$sql,$total,$voces,$adodb_next_page){
	if (0) {
	$rs = &$db->Execute($sql);
	include_once('../toexport.inc.php');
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

	$pager = new ADODB_Pager($db,$sql,$total,$voces);
	$pager->showPageLinks = false;
	$pager->linksPerPage = 10;
	$pager->cache = 0; //valor 0, entonces no usa cache
	$pager->Render($rows=1);
}

	
?>