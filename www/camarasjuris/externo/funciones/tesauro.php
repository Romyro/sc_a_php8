<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php'); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
} //exit;


if($funcion == "buscar"){
	$V = array(); // voces;	
	$tabla = "";
		
	$sale = '<div>';
	$sale.= 'Cerrar&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="cierraT()" />|X|</a></span>';
	$sale.= '</div><hr>';
	
	$sale.= '<div id="internoT">';
	
	$sql = "SELECT DISTINCT t2.termino
			FROM terminos2 AS t2 
			WHERE t2.termino LIKE '%".$voz."%' "; 
			
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $sql." ".$can."<hr>"; //exit;
	
	if($can == 0){$sale.= "<br>Sin coincidencias<br>";  }
	
	while(!$res->EOF){		
		$voces = "";
		if(isset($res->fields['termino'])){$voces = trim($res->fields['termino']); } //echo $voces; exit;
		array_push($V,$voces); 		
		$res->MoveNext();	
	} // while
	
	
	sort($V); //	print_r($V); exit;

	for($i=0; $i<count($V); $i++){
		if($V[$i]!=""){
			$sql = "SELECT su.voces
				FROM cam_fallos AS fa
				LEFT JOIN cam_sumarios AS su ON fa.id_fallo = su.id_fallo ";
			$sql.= "WHERE (su.voces LIKE '".$V[$i]." -%' OR su.voces LIKE '%- ".$V[$i]." -%' OR su.voces LIKE '%- ".$V[$i]."') ";
			
			if(isset($tribunal) AND $tribunal != ""){$sql.= "AND fa.tribunal LIKE '".$tribunal."' "; }
			
			$can = 0;	
			$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
			$can = $res->RecordCount();  // echo $sql." ".$can."<hr>"; 
			
			if($can > 0){
				$tabla.= '<tr onclick="eliT(\''.$V[$i].'\'); return false" ><td>'.$V[$i].'</td><td style="width:5%; text-align:center; ">'.$can.'</td></tr>';
			}
		}
	} // for
	
	if($tabla!=""){
		$sale.= '<table>';
		$sale.= '<tr><th scope="col" style="width:95%; "></th><th scope="col" style="width:5%; text-align:center; "></th></tr>';
		$sale.= $tabla;
		$sale.= '</table>';
	}
		
	$sale.= '</div>';
	echo utf8_encode($sale); exit;
}













////////

if($funcion == "buscarTodaslasVoces"){
	$V = array(); // voces;
	$sale = $tabla = "";
	
	$sql = "SELECT su.voces 
			FROM cam_fallos AS fa
			LEFT JOIN cam_sumarios AS su ON fa.id_fallo = su.id_fallo ";
	$sql.= "WHERE (su.voces LIKE '".$voz." -%' OR su.voces LIKE '%- ".$voz." -%' OR su.voces LIKE '%- ".$voz."' "; 
	$sql.= "AND fa.tribunal LIKE '1CF1' ";
	
	
			
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); echo $sql." ".$can."<hr>";  //exit;
	
	if($can == 0){echo "sin coincidencias"; exit; }
	
	while(!$res->EOF){
		$voces = "";
		
		if(isset($res->fields['voces'])){$voces = trim($res->fields['voces']); } 
		
		if($voces!=""){
			$pos = strpos($voces,"-");
			if ($pos === false){
				$esta = array_search(trim($voces), $V);
				//echo $esta; exit;
				if($esta === false){array_push($V, trim($voces));}
			}else{
				$Aux = explode("-", $voces);
				for($i=0; $i<count($Aux); $i++){
					$esta = array_search(trim($Aux[$i]), $V);
					//echo $Aux[$i]." esta: ".$esta;  
					if($esta === false){array_push($V,trim($Aux[$i]));}
					
				} // for
			} // else
		} // $voces!=""
		
		
		$res->MoveNext();	
	} // while
	
	
	sort($V);
	//print_r($V);
	//exit;
	
	for($i=1; $i<count($V); $i++){
	//	echo $V[$i]."<br>";
		if($V[$i]!=""){
			$sql = "SELECT su.voces, COUNT(su.voces) AS CA 
				FROM cam_fallos AS fa
				LEFT JOIN cam_sumarios AS su ON fa.id_fallo = su.id_fallo ";
			$sql.= "WHERE su.voces LIKE '%".$V[$i]."%' ";
			
			
			
			$sql.= "AND fa.tribunal LIKE '1CF1' ";
			$sql.= "GROUP BY su.id_sumario "; //echo "<hr>".$sql; exit;
				
			$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
			$can = $res->RecordCount();  // echo $sql." ".$can."<hr>"; 
			
			$tabla.= '<tr><td>'.$V[$i].'</td><td>'.$can.'</td></tr>';
		}
	} // for
	
	if($tabla!=""){
		$sale = '<table>';
		$sale.= '<tr><th scope="col">Voz</th><th scope="col">Cant</th></tr>';
		$sale.= $tabla;
		$sale.= '</table>';
	}
	echo $sale; exit;
}


if($funcion=="sqlJ"){ 
	//ARMAR SQL SECUNDARIO SOLO PARA CONOCER CANTIDAD TOTAL DE REGISTROS DE LA CONSULTA $sqlSec		
	$can="0";
	$sql = "SELECT ";
	$sql.= "cam_fallos.id_fallo, cam_fallos.tribunal, cam_fallos.fecha, cam_fallos.numero, ";
	$sql.= "cam_fallos.caratula, cam_fallos.juez, cam_fallos.www, cam_fallos.ubicacion, cam_fallos.recurso, ";
	$sql.= "cam_sumarios.id_sumario, cam_sumarios.voces, cam_sumarios.sumario, cam_sumarios.mantiene, cam_sumarios.modifica ";
	$sql.= "FROM cam_fallos, cam_sumarios ";	
	$sql.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";
	if(isset($libre) AND ($libre!="")){
		$li = explode(" ",$libre);
		$longL = count($li);		
		for($i=0;$i<$longL;$i++){
			$sql.= ' AND CONCAT(cam_fallos.numero, cam_fallos.caratula, cam_fallos.juez, cam_sumarios.voces, cam_sumarios.sumario) LIKE "%'.$li[$i].'%" '; 
		}
	}
	if(isset($tesauro) AND ($tesauro!="")){
		$te = explode("-",$tesauro);
		$longT = count($te);		
		for($i=0;$i<$longT;$i++){
			$sql.= " AND (cam_sumarios.voces LIKE '".trim($te[$i])."%' "; 			
			$sql.= "OR cam_sumarios.voces LIKE '%-".trim($te[$i])."%') "; 
		}	
	} 
	
	if(isset($tribunal) AND ($tribunal!="")){
		$sql.= "AND tribunal LIKE '".$tribunal."' ";
	}
	
	
	
	//echo $sql; // exit;
	
	$sql.= "ORDER BY cam_fallos.fecha DESC ";
	
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can2; exit;
	
	$sql = normalHtml($sql);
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