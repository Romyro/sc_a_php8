<?php
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
$intervalo = 40;
if($_GET[funcion]=="disponibles"){


	$primero="";	
	$hoy = date("Y-m-d"); 
	//$hoy = "2019-12-19";
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "(SELECT DISTINCT fecha FROM bol_doctrina ";	
	//$query.= "WHERE fecha > DATE_SUB(CURDATE(), INTERVAL ".$intervalo." DAY))"; 
	$query.= "WHERE fecha > DATE_SUB('$hoy', INTERVAL ".$intervalo." DAY))"; 
	$query.= "UNION ";
	$query.= "(SELECT DISTINCT fecha FROM bol_fallo ";	
	//$query.= "WHERE fecha > DATE_SUB(CURDATE(), INTERVAL ".$intervalo." DAY)) "; 
	$query.= "WHERE fecha > DATE_SUB('$hoy', INTERVAL ".$intervalo." DAY))"; 
	$query.= "ORDER BY fecha DESC "; //	echo $query; exit;	
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());	
	$antes = "";
	if($result->RecordCount()>0){
		while(!$result->EOF){
			$dia = $result->fields['fecha'];	
			$ddd = date('Ymd', strtotime($dia));	
			$fecha = date('d/m/Y', strtotime($dia));				
			$antes.= "<li class='submenu'><a href='#' onclick='javascript:verDiario(".$ddd.")'>".$fecha."</a></li>";			
			$result->MoveNext();
		}//end while (!$result->EOF)
		$result->MoveFirst();
		$primero = $result->fields['fecha'];	
		$primero = date('Ymd', strtotime($primero));					
	}
	
	echo $antes."@@".$primero;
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