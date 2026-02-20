<?php
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
$intervalo = 25;
if($_GET[funcion]=="disponibles"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT DISTINCT dia_fecha FROM bol_diarios ";
	$query.= "WHERE dia_fecha > DATE_SUB(CURDATE(), INTERVAL ".$intervalo." DAY) ORDER BY dia_fecha DESC";
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	if($result->RecordCount()>0){
		while(!$result->EOF){
			$dia = $result->fields['dia_fecha'];			
			$ddd = date('Ymd', strtotime($dia));			
			$fecha = date('d/m/Y', strtotime($dia));				
			$antes .= "<a class='sidelink' href='javascript:cbiaDia(".$ddd.")'>".$fecha."</a><span class='hide'> | </span>";			
			$result->MoveNext();
		}//end while (!$result->EOF)	
		$antes = '<p><div class="sidelink2">Disponibles</div>'.$antes;		
		$antes.= "</p>";
		
		$queryM = "SELECT DISTINCT(dia_fecha) FROM bol_diarios ";
		$queryM.= "WHERE dia_fecha > DATE_SUB(CURDATE(), INTERVAL ".$intervalo." DAY) "; 
		$queryM.= "AND dia_fecha =(SELECT MAX(dia_fecha) FROM bol_diarios)";
		
		$resultM = $db->Execute($queryM) or die("ERROR en consulta: $query." . $db->ErrorMsg());
		$ult = $resultM->fields['dia_fecha'];			
		$ultimo = date('Ymd', strtotime($ult));		
				
		$quer = "SELECT dia_fecha FROM bol_diarios ";		
		$quer.= "WHERE dia_fecha =(SELECT MIN(dia_fecha) FROM bol_diarios ";
		$quer.= "WHERE dia_fecha > DATE_SUB(CURDATE(), INTERVAL ".$intervalo." DAY))";		
		$resul = $db->Execute($quer) or die("ERROR en consulta: $quer." . $db->ErrorMsg());
		$pri = $resul->fields['dia_fecha'];			
		$primero = date('Ymd', strtotime($pri));		
	}else{
		$antes=""; 
		$ultimo="";
		$primero="";
	}
	echo $antes."@@".$ultimo."@@".$primero;
}

//$funcion = "rango";
//$fecha = "20090421";
//$inicio = "20090408";
//$fin = "20090421";

if($_GET[funcion]=="rango"){
	$fecha = $_GET[fecha];
	$fecha = date('d/m/Y', strtotime($fecha));
	$inicio = $_GET[primero];
	$inicio = date('d/m/Y', strtotime($inicio));
	$fin = $_GET[ultimo];
	$fin = date('d/m/Y', strtotime($fin));
	//$fecha debe estar comprendida entre $inicio y $fin
	$limiteInf = compararFechas($fecha,$inicio);
//	echo "Limite Inferior: ".$limiteInf."<br>";
	if($limiteInf >= 0){
		$limiteSup = compararFechas($fin,$fecha);		
		//echo "Limite Superior: ".$limiteSup."<br>";
		if($limiteSup >= 0){
			$r = "1";
			$msg = "";
		}else{
			$r = "0";
			$msg = "<br><br><b>La fecha excede el l&iacute;mite superior.<br>";
			$msg.= "Consulte nuevamente.</b><br>";
		}
	}else{
		$r= "0";
		$msg = "<br><br><b>Fecha antigua. El bolet&iacute;n no est&aacute;disponible.<br>";
		$msg.= "Consulte nuevamente.</b><br>";
	}
	echo $r."@@".$msg;
}

function compararFechas($primera, $segunda){
//	echo "primera: ".$primera."<br>";
//	echo "segunda: ".$segunda."<br>";
	$valoresPrimera = explode ("/", $primera);     
	$valoresSegunda = explode ("/", $segunda);   
	$diaPrimera    = $valoresPrimera[0];    
	$mesPrimera  = $valoresPrimera[1];    
	$anyoPrimera   = $valoresPrimera[2];   
	$diaSegunda   = $valoresSegunda[0];  
	$mesSegunda = $valoresSegunda[1];   
	$anyoSegunda  = $valoresSegunda[2]; 
	$diasPrimeraJuliano = gregoriantojd($mesPrimera, $diaPrimera, $anyoPrimera);
	//echo "diasPrimeraJuliano: ".$diasPrimeraJuliano."<br>";
	$diasSegundaJuliano = gregoriantojd($mesSegunda, $diaSegunda, $anyoSegunda); 
	//echo "diasSegundaJuliano: ".$diasSegundaJuliano."<br>";
	if(!checkdate($mesPrimera, $diaPrimera, $anyoPrimera)){  
		return 0;  
	}elseif(!checkdate($mesSegunda, $diaSegunda, $anyoSegunda)){ 
		return 0;  
	}else{  
		return  $diasPrimeraJuliano - $diasSegundaJuliano;  
		//$rr = $diasPrimeraJuliano - $diasSegundaJuliano;  
		//echo "resta: ".$rr."<br>";
		//return $rr;
	}   
}  
?>