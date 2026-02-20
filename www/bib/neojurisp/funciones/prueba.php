<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
include('voces.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>

<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
//	echo $clave."=".$valor."<br>";	
} // exit;



if($funcion == "sc_jueces"){
	$msg = "";
	$subidos = 0;
	
	//$sql = "TRUNCATE TABLE sc_jueces";
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
	
		
	$sql = "SELECT GROUP_CONCAT(f.magistrados SEPARATOR ' - ') AS jue 
			FROM sc_fallos AS f ";
					
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	if ( $can == 1 ){
		$jue = $res->fields['jue'];
		$J = explode("-",$jue);
		$lo = count($J);
		
		for ( $i = 0; $i < $lo; $i++ ) {
			$j = $can2 = 0;
			$j = trim($J[$i]);
			$j =  addslashes($j);
			
			
			$sql2 = "SELECT * FROM sc_jueces WHERE sc_jueces.juez LIKE '".$j."' ";
			$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
			$can2 = $res2->RecordCount();
			
			//echo $sql2." - ". $can2; //exit;
			if ( $can2 == 0 ) {
				$sql3 = "INSERT INTO sc_jueces (juez) VALUES('$j')"; //echo $sql3; exit;
				$res3 = $db->Execute($sql3) or die("Error: $sql. " . $db->ErrorMsg());
				$afe = $db->Affected_Rows();
				if ( $afe == 0 ) { $msg.= '<br>Pos.: '.$i.' - Juez: '.$j; }	
				if ( $afe == 1 ) { $subidos++; }
				
				
			} // if
			
		} // for
		
	} // if
	
	if ( $msg != "") { $msg = "<br>ERROR al intentar grabar".$msg; }
	echo "Subidos: ".$subidos.$msg;

}




function sc_voces($db,$min,$max,$subidos,$mensaje){
	//echo "<br>min= ".$min;	
	//echo "<br>max= ".$max;
	$maximo = $min + 1000;
	$sq = "SELECT GROUP_CONCAT(s.voces SEPARATOR '-') AS vo 
		   FROM sc_sumarios AS s 
		   WHERE s.sumario >= ".$min."  
		   AND s.sumario < ".$maximo; 	
	$mensaje.="<br>".$sq;
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
	$ca = $re->RecordCount();
	
	if ( $ca == 1 ) {
		$vo = $re->fields['vo']; 
		$vo = trim($vo);
		$vo = str_replace(' -', '-', $vo);	
		$vo = str_replace('- ', '-', $vo);	
		
		//echo $vo; exit;
		$Vo = explode("-",$vo); //print_r($Vo); exit;
		$lo = count($Vo);
		for ( $i = 0; $i < $lo; $i++ ) {
			//$afe = $can2 = 0;
			$v = trim($Vo[$i]);
			$sq2 = "INSERT INTO sc_voces (voz) VALUES('$v')"; //echo $sq2; exit;
			$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());
			$afe = $db->Affected_Rows();
			if ( $afe == 0 ) { $mensaje.= '<br>Pos.: '.$i.' - Voz: '.$v; }	
			if ( $afe == 1 ) { $subidos++; }	
			
		} // for $i
	} // $ca == 1
	
	
	
	$mensaje.= "<br>subidos: ".$subidos;
	
	
	$min = $min + 1000;
	if ( $min <= $max ) {		
		return sc_voces($db,$min,$max,$subidos,$mensaje);				
	}
	else {return $mensaje; }
	

}


if($funcion == "sc_voces"){
	//echo "hola"; 
	$V = array();
	$msg = "";
	$subidos = 0;
	$maxs = 0; // valor sumario máximo
	$mins = 1; // valor sumario minimo
	
	$sql = "TRUNCATE TABLE sc_voces";
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
	
	$sql = "SELECT Max(s.sumario) AS maxs FROM sc_sumarios AS s ";	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount();	
	if ( $can == 1 ){ 
		$maxs = $res->fields['maxs']; 
		$msg.= "Sumario máximo: ".$maxs."<hr>";
		$msg.= sc_voces($db,$mins,$maxs,0,"");
	}
	
	echo $msg; exit;
	
	
	//exit;
	$sql = "SELECT GROUP_CONCAT(s.voces SEPARATOR '-') AS vo 
			FROM sc_sumarios AS s 
			WHERE s.sumario >= 1
			AND s.sumario < 10000";
	
	
	
	//WHERE s.sumario < 10000";
					
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	if($can == 1 ){
		$vo = $res->fields['vo']; 
		$vo = trim($vo);
		$vo = str_replace(' -', '-', $vo);	
		$vo = str_replace('- ', '-', $vo);	
		
		//echo $vo; exit;
		$Vo = explode("-",$vo); //print_r($Vo); exit;
		$lo = count($Vo);
		for ( $i = 0; $i < $lo; $i++ ) {
			$afe = $can2 = 0;
			$v = trim($Vo[$i]);
			//$sql2 = "SELECT * FROM sc_voces WHERE sc_voces.voz LIKE '".$v."' ";
//			$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
//			$can2 = $res2->RecordCount();
			
			//echo $sql2." - ". $can2; //exit;
			//if ( $can2 == 0 ) {
				
				$sql3 = "INSERT INTO sc_voces (voz) VALUES('$v')"; //echo $sql3; exit;
				$res3 = $db->Execute($sql3) or die("Error: $sql3. " . $db->ErrorMsg());
				$afe = $db->Affected_Rows();
				if ( $afe == 0 ) { $msg.= '<br>Pos.: '.$i.' - Voz: '.$v; }	
				if ( $afe == 1 ) { $subidos++; }
			//}
			
		}
		
	}
	//echo "de ".$lo." a ".count($V);
	if ( $msg != "") { $msg = "<br>ERROR al intentar grabar".$msg; }
	
	echo "Subidos: ".$subidos.$msg;
	//print_r($V); exit;
}


if($funcion == "sc_votos"){
	
	$mag = "";
	$Mag = array();
	
	/*$sql = "SELECT GROUP_CONCAT(f.magistrados SEPARATOR ' ') AS mag 
			FROM sc_fallos AS f 
			WHERE f.magistrados LIKE '%(%' ";
	*/
	$sql = "SELECT GROUP_CONCAT(f.magistrados SEPARATOR '-') AS mag 
			FROM sc_fallos AS f 
			WHERE f.fecha > '19840226' ";			
		
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	if ( $can == 1 ) {
		
		$mag = $res->fields['mag']; 
		$mag = trim($mag);
		$mag = str_replace(' -', '-', $mag);	
		$mag = str_replace('- ', '-', $mag);
		//$mag = str_replace('-', ' ', $mag);
		$mag = str_replace('  ', ' ', $mag);			
		//echo $mag; exit;	
		
		$Mag = explode("-",$mag); 
		sort($Mag);
		print_r(array_count_values($Mag)); exit;
		$lo = count($Mag);
		for ( $i = 0; $i < $lo; $i++ ) {
			
			
			
		} // for $i
		
	} // $can == 1
	
	
}


?>