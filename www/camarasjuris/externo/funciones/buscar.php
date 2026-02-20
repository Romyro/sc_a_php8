<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
include('adodb-paginar.inc.php');
include('basicas.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

//$db->debug = true;

?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
} //exit;
//$funcion="sqlJ";

if($funcion=="sqlJ"){ 
	
	$can="0";
	
	$L = array();
	
	$sql = "SELECT f.id_fallo, f.tribunal, f.fecha, f.numero, f.caratula, f.juez, f.www, f.ubicacion,
			s.id_sumario, s.voces, s.sumario
			FROM cam_fallos AS f, cam_sumarios AS s 
			WHERE f.id_fallo = s.id_fallo ";
	
	if(isset($libre) AND ($libre!="")){
		$libre = trim($libre);
		$pos = strpos($libre, ' ');
		if($pos !== false){$L = explode(' ',$libre); }
		else{array_push($L,$libre); }
		for($i=0; $i < count($L); $i++){
			$sql.= "AND (";
			  $sql.= "f.numero LIKE '%".$L[$i]."%' OR 
			  		  f.caratula LIKE '%".$L[$i]."%' OR 
					  f.juez LIKE '".$L[$i]."%' OR 
					  s.sumario LIKE '%".$L[$i]."%'";
			  if(isset($tesauro) AND ($tesauro == "")){
				  $sql.= "OR s.voces LIKE '%".$L[$i]."%'";
			  } // if(isset($tesauro) AND ($tesauro == "")
			$sql.= ") ";
		} // for $i		
	} // if isset($libre) AND ($libre!="")
	
	
	if(isset($tesauro) AND ($tesauro!="")){
		$te = explode("-",$tesauro);
		$longT = count($te);		
		for($i=0;$i<$longT;$i++){
			$sql.= " AND (s.voces LIKE '".trim($te[$i])." -%' 
					OR s.voces LIKE '%- ".trim($te[$i])." -%' 
					OR s.voces LIKE '%- ".trim($te[$i])."') ";			
		}	
	} 
	
	
	if(isset($tribunal) AND ($tribunal!="")){
		$sql.= "AND f.tribunal LIKE '".$tribunal."' ";
	}
	
	$sql.= "ORDER BY f.fecha DESC ";
		
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	
	echo utf8_encode($sql)."@@".utf8_encode($can);
}

if($funcion=="buscaJ"){
	//echo "hola";
	if(0){
	$rs = &$db->Execute($sql);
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
	//echo $sql; exit;
	$sql = stripslashes($sql);
	$sql = str_replace("&gt;",">", $sql);
	$sql = str_replace("&lt;","<", $sql); //echo $t; exit;
	$pager = new ADODB_Pager($db,$sql,$next_p,$encontrados,$tesauro,$libre);
	$pager->showPageLinks = false;
	$pager->linksPerPage = 10;
	//$pager->cache = 600;
	$pager->Render($mostrar);
}


?>