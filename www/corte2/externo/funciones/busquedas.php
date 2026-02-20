<?php
error_reporting(E_ALL);
include("../../../jurisprudencia/adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
include("adodb-paginar.inc.php"); 
//include("basicas.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor."<br>";	
} //exit;
?>
<?php

if($funcion=="armarSql"){// Armar Sql y consultar solamente cantidad de registro de la búsqueda	
// Variables
	$tablaF = "cor_fallos";
	$tablaS = "cor_sumarios";
	$sqlF = "";
	$sqlS = "";
	$encontrados = 0;
	
// Voces 
	$sqlVoces="";	
	if($voces!=""){
		$vo = explode("-",$voces);
		$longV = count($vo);		
		for($i=0;$i<$longV;$i++){
			$sqlVoces.= "AND ".$tablaS.".voces LIKE '%".trim($vo[$i])."%' ";
		}//for
	}//echo $sqlVoces; exit;
	
// Libre busca en voces y texto
	$sqlLibre="";
	if($libre!=""){
		$li = explode(" ",$libre);
		$longL = count($li);	
		for($i=0;$i<$longL;$i++){
			$sqlLibre.= "AND (".$tablaS.".voces LIKE '%".$li[$i]."% '";
			$sqlLibre.= "OR ".$tablaS.".texto LIKE '%".$li[$i]."%') ";
		}//for
	}//echo $sqlLibre; exit;

// Materia
	$sqlMateria = "";
	if($materia!="0"){$sqlMateria.= "AND ".$tablaS.".materia LIKE '%".$materia."%' "; }
	//echo $sqlMateria; exit;
		
// Numero
	$sqlExpediente="";
	if($expediente > 0){$sqlExpediente = "AND ".$tablaF.".expediente LIKE '".$expediente."' "; }		
	//echo $sqlExpediente; exit;

// Carátula
	$sqlCaratula = "";
	if($caratula!=""){
		$ca = explode(" ",$caratula);
		$longC = count($ca);		
		for($i=0;$i<$longC;$i++){
			$sqlCaratula.= "AND ".$tablaF.".actor LIKE '%".trim($ca[$i])."%' ";
		}//for
	}//echo $sqlCaratula; exit;

// Juez	
	$sqlJuez="";
	if($juez!=""){$sqlJuez = "AND ".$tablaF.".magistrados LIKE '".trim($juez)."%' ";}
	//echo $sqlJuez; exit;

// Fecha	
	$sqlFecha=""; 
	if($cota!="0" AND $fecha!=""){
		$fe = explode("/",$fecha);
		$fecha = $fe[2].$fe[1].$fe[0];
		$sqlFecha = "AND ".$tablaF.".fecha ".$cota." '".$fecha."' ";
	}//echo $sqlFecha; exit;

// Ubicación	
	$sqlUbicacion=""; $sqlLibro=""; $sqlFojas="";
	if($ubi!="0"){
		if($libro!="000" AND $libro!=""){
			$sqlLibro= "AND ".$tablaF.".libro LIKE '".$ubi.$libro."' "; }
		if($fojas!="000" AND $fojas!=""){
			$sqlFojas= "AND ".$tablaF.".fojas LIKE '".$fojas."' ";}
		if($sqlLibro!="" OR $sqlFojas!=""){$sqlUbicacion = $sqlLibro.$sqlFojas; }
	}//echo "sqlUbicacion: ".$sqlUbicacion; exit;	

// Tipo (auto, sentencia, corte en pleno, plenario)
	$sqlTipo="";
	if($tipo!="0"){$sqlTipo.= "AND ".$tablaF.".tipo LIKE '".$tipo."' ";	}
	//echo $sqlTipo; exit;
	
	$sqlF = $sqlExpediente.$sqlCaratula.$sqlJuez.$sqlFecha.$sqlUbicacion.$sqlTipo;
	$sqlS = $sqlVoces.$sqlLibre.$sqlMateria;

	$sql = "SELECT * FROM ".$tablaF.",".$tablaS." ";
	$sql.= "WHERE ".$tablaF.".id = ".$tablaS.".fallo ";
	$sql.= "AND ".$tablaF.".sala LIKE '1' ";
	$sql.= $sqlF.$sqlS; //	echo $sql; //exit;
	$sql.= "ORDER BY ".$tablaF.".fecha DESC ";
	
	$rs2 = &$db->Execute($sql);		
	$encontrados = $rs2->RecordCount();
	echo utf8_encode($encontrados)."@@".utf8_encode($sql); 
}

if($funcion=="falloTexto"){
	/*include_once('../../../jurisprudencia/consultar/funciones/fallocompleto.inc.php');
 	$txt = new ADODB_webs(&$db,$fallo,$ta);	
	$txt->ADODB_esTexto(&$db,$fallo,$ta);*/
}

if($funcion=="buscar"){
	if(0){
	$rs = &$db->Execute($sql);
	include_once('funciones/toexport.inc.php');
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
	
	$sql = stripslashes($sql);
	$sql = str_replace("&gt;",">", $sql);
	$sql = str_replace("&lt;","<", $sql); //echo $t; exit;
	//echo $sql; exit;
	$pager = new ADODB_Pager($db,$sql,$next_p,$encontrados);
	$pager->showPageLinks = false;
	$pager->linksPerPage = 10;
	//$pager->cache = 600;
	$pager->Render($mostrar);
}




?>
