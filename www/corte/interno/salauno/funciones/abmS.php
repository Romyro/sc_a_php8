<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('formato.php');
include('ip.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
} //exit;
?>
<?php
if($funcion=="altaS"){
	$ip = getRealIpAddr(); $d=""; $afe=0; $afe2=1;
	if(isset($sumario) AND $sumario!=""){$sumario = trim($sumario); }
	if($ip!=""){
		$alta = date('YmdHis');	
		$sql = "INSERT INTO cor_sumarios(fallo, materia, voces, texto, alta, ip) ";
		$sql.= "VALUES('$id_fallo', '$materia', '$voces', '$sumario', '$alta', '$ip')";
		//echo $sql; exit;		
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows(); //echo $afe; exit;
		if($afe==1){			
			//Buscar el MAXIMO sumario
			$sql = "SELECT sumario FROM cor_sumarios ";
			$sql.= "WHERE sumario = (SELECT MAX(sumario) FROM cor_sumarios)";
			$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());
			$smaximo = $res->fields['sumario'];	//echo $smaximo.'<br>';
			//Modificar campo relacionados en tabla cor_fallos	
			$sql = "SELECT relacionados FROM cor_fallos WHERE id LIKE '".$id_fallo."' ";
			//echo "sql: ".$sql."<br>";
			$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());
			$relacionados = $res->fields['relacionados'];	//echo "relacionados: ".$relacionados.'<br>';
			
			if($relacionados==""){$relacionados = $smaximo; }
			else{$relacionados.= '-'.$smaximo; }
			//echo "relacionados: ".$relacionados.'<br>'; //exit;
			$sql = "UPDATE cor_fallos SET relacionados = '$relacionados' "; 
			$sql.= "WHERE id = '$id_fallo'"; //echo $sql."<br>"; //exit;
			$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());		
			$afe2 = $db->Affected_Rows();	//echo $afe.'<br>'; exit;			
		}//($afe==1)
	}//($ip!="")
	$sql = "SELECT cor_fallos.id, cor_fallos.falloensc, cor_fallos.relacionados, cor_fallos.fecha, ";
	$sql.= "cor_fallos.expediente, cor_fallos.actor, cor_fallos.magistrados, cor_fallos.sala, "; 
	$sql.= "cor_fallos.tipo, cor_fallos.libro, cor_fallos.fojas, cor_fallos.f_completo, ";
	$sql.= "cor_fallos.existefallo, ";
	$sql.= "cor_sumarios.sumario, cor_sumarios.materia, cor_sumarios.voces, cor_sumarios.texto, ";
	$sql.= "cor_sumarios.fallo, cor_sumarios.sumensc, cor_sumarios.estado, cor_sumarios.alta  ";
	$sql.= "FROM cor_fallos cor_fallos ";
	$sql.= "LEFT JOIN cor_sumarios cor_sumarios ON cor_fallos.id = cor_sumarios.fallo ";
	$sql.= "WHERE cor_fallos.id LIKE '".$id_fallo."' ";
	$sql.= "ORDER BY cor_sumarios.alta DESC ";
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();
	if($can>0){
		$d = armarFS($db,$res,"elige");
	}//$can>0
	$db->Close();
	echo $afe."@@".$afe2."@@".$d;
}
		
if($funcion=="modificaS"){
	$ip = getRealIpAddr(); $d=""; $afe=0; $afe2=0;
	if($ip!=""){
		$alta = date('YmdHis');
		if(isset($sumario) AND $sumario!=""){$sumario = trim($sumario); }
		$sql = "UPDATE cor_sumarios SET materia = '$materia', voces = '$voces', ";
		$sql.= "texto = '$sumario', ipmodifica = '$ip', estado = '' ";
		$sql.= "WHERE sumario = '$id_sumario' ";			//echo $sql; exit;
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
		$afe = $db->Affected_Rows();
		if($afe==1){$afe2=1; }
	}//($ip!="")
	
	$sql = "SELECT cor_fallos.id, cor_fallos.falloensc, cor_fallos.relacionados, cor_fallos.fecha, ";
	$sql.= "cor_fallos.expediente, cor_fallos.actor, cor_fallos.magistrados, cor_fallos.sala, "; 
	$sql.= "cor_fallos.tipo, cor_fallos.libro, cor_fallos.fojas, cor_fallos.f_completo, ";
	$sql.= "cor_fallos.existefallo, ";
	$sql.= "cor_sumarios.sumario, cor_sumarios.materia, cor_sumarios.voces, cor_sumarios.texto, ";
	$sql.= "cor_sumarios.fallo, cor_sumarios.sumensc, cor_sumarios.estado, cor_sumarios.alta  ";
	$sql.= "FROM cor_fallos cor_fallos ";
	$sql.= "LEFT JOIN cor_sumarios cor_sumarios ON cor_fallos.id = cor_sumarios.fallo ";
	$sql.= "WHERE cor_fallos.id LIKE '".$id_fallo."' ";
	$sql.= "ORDER BY cor_sumarios.alta DESC ";
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();
	if($can>0){
		$d = armarFS($db,$res,"elige");
	}//$can>0
	$db->Close();
	echo $afe."@@".$afe2."@@".$d;
}

if($funcion=="eliminaS"){
	$ip = getRealIpAddr(); $afe=0; $afe2=0; $rela=""; $relacionados=""; $d=0; 
	if($ip!=""){
		$sql = "DELETE FROM cor_sumarios WHERE sumario = ".$id_sumario." "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		if($afe==1){
			//Consultar y Modificar campo cor_fallos.relacionados
			$sql = "SELECT relacionados FROM cor_fallos WHERE id LIKE '".$id_fallo."' ";
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$relacionados = $res->fields['relacionados']; 
			$Relacionados = explode("-",$relacionados);	
			$Long = count($Relacionados);
			for($i=0;$i<$Long;$i++){
				$e = $Relacionados[$i]; $e = trim($e);				
				if($e!=$id_sumario){
					if($rela==""){$rela=$e; }
					else{$rela.= "-".$e; } 
				}
			}			
			//echo "relacionados: ".$relacionados.'<br>'; //exit;
			$sql = "UPDATE cor_fallos SET relacionados = '$rela' "; 
			$sql.= "WHERE id = '$id_fallo'"; //echo $sql."<br>"; //exit;
			$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());		
			$afe2 = $db->Affected_Rows();	
		}//($afe==1)				
	}//($ip!="")
	
	$sql = "SELECT cor_fallos.id, cor_fallos.falloensc, cor_fallos.relacionados, cor_fallos.fecha, ";
	$sql.= "cor_fallos.expediente, cor_fallos.actor, cor_fallos.magistrados, cor_fallos.sala, "; 
	$sql.= "cor_fallos.tipo, cor_fallos.libro, cor_fallos.fojas, cor_fallos.f_completo, ";
	$sql.= "cor_fallos.existefallo, ";
	$sql.= "cor_sumarios.sumario, cor_sumarios.materia, cor_sumarios.voces, cor_sumarios.texto, ";
	$sql.= "cor_sumarios.fallo, cor_sumarios.sumensc, cor_sumarios.estado, cor_sumarios.alta  ";
	$sql.= "FROM cor_fallos cor_fallos ";
	$sql.= "LEFT JOIN cor_sumarios cor_sumarios ON cor_fallos.id = cor_sumarios.fallo ";
	$sql.= "WHERE cor_fallos.id LIKE '".$id_fallo."' ";
	$sql.= "ORDER BY cor_sumarios.alta DESC ";
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();
	if($can>0){$d = armarFS($db,$res,"elige");	}	

	$db->Close();
	echo $afe."@@".$afe2."@@".$d;
}
?>