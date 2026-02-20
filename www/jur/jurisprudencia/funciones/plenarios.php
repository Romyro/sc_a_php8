<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
//include('idems.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>



<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} // exit;



if ( $funcion == "losPlenarios" ){
	// $fecha, $caratula, $resolutivo $orden, $campo
	

   $salida = "";

	$sql = "SELECT p.id_plenario, p.fecha, p.causa, p.caratula, p.magistrados, p.cuestion, p.resuelve, p.www, p.tipo 
			FROM sc_plenarios AS p 
			WHERE p.tipo LIKE 'P' ";
	
	if(	$fecha != ""){
		//$F = explode("-", $fecha);		
		$fecha =  str_replace("-", "", $fecha);
		$sql.= "AND p.fecha = '".$fecha."' "; 
	}
	
	if(	$caratula != ""){$sql.= "AND p.caratula LIKE '%".$caratula."%' "; }		
	
	if(	$resolutivo != ""){$sql.= "AND p.resuelve LIKE '%".$resolutivo."%' "; }		
		
	$sql.= "ORDER BY p.".$campo." ".$orden;		
	//echo $sql; //exit;	
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); 


	if ( $can > 0 ) {
		$salida = armarTabla($db,$res,$can);
	}
	
	echo $can."@@".utf8_encode($salida); 


	
}

function armarTabla($db,$rs,$ca){
	
	$sale = '<table>'; 	
	$sale.= '<tbody>';
	
	$i = 0;
	
	while (!$rs->EOF) {	
		$i++;	
		// sc_plenarios
		$id_plenario = $fecha = $causa = $caratula = $magistrados = $cuestion = $resuelve = $www = $tipo = "";
		$ti = "";
				
		if(isset($rs->fields['id_plenario'])){$id_plenario = $rs->fields['id_plenario']; }		
		if(isset($rs->fields['fecha'])){$fecha = date("d/m/Y",strtotime($rs->fields['fecha'])); }
		if(isset($rs->fields['causa'])){$causa = $rs->fields['causa']; } //número de expediente
		if(isset($rs->fields['caratula'])){$caratula = $rs->fields['caratula']; }	
		if(isset($rs->fields['magistrados'])){$magistrados = $rs->fields['magistrados']; }		
		if(isset($rs->fields['cuestion'])){$cuestion = $rs->fields['cuestion']; }		
		if(isset($rs->fields['resuelve'])){$resuelve = $rs->fields['resuelve']; }
		if(isset($rs->fields['www'])){$www = $rs->fields['www']; }	
		if(isset($rs->fields['tipo'])){$tipo = $rs->fields['tipo']; }
		
		
		if ( strtoupper($tipo) == "P" ){ $ti = "Plenario"; }
		else {
			if ( strtoupper($tipo) == "CP" ){ $ti = "Corte en Pleno"; }
		}
		
		$sale.= '<tr>';
			$sale.= '<td class="numeral" data-label="#">'.$i.'</td>';
			$sale.= '<td class="fec" data-label="Fecha:">'.$fecha.'</td>';
			$sale.= '<td class="car" data-label="Causa:">'.$caratula.'</td>';
			$sale.= '<td class="res" data-label="Resolutivo:">';
				if ( $cuestion != "" ) { $sale.= '<span class="cuestion">'.$cuestion.'<br></span><br>'; }
				$sale.= $resuelve;
			$sale.= '</td>';
			$sale.= '<td class="ojo" data-label="Ver Texto" onClick="window.open(\''.$www.'\',\'_blank\')">
						<i class="fa-solid fa-gavel"></i>
						<br><span class="tooltip_v">Texto</span>
					 </td>';
		$sale.= '</tr>';
		
		
		
		$rs->MoveNext();
	} // while
	
	$sale.= '</tbody>';
	$sale.= '</table>';
	
	return $sale;

}
?>