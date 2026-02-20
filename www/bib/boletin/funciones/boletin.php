<?php error_reporting(E_ALL);
header("Content-Type: text/html;charset=utf-8");//PARA BUENA VISUALIZACIÓN
include("../../../biblioteca/interno/adodb/adodb.inc.php");
include('../../../Connections/bibli.php');
include('formato.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
} //exit;
?>
<?php
$intervalo = 30;

if($funcion=="disponibles"){
	$hoy = date("Ymd");
	$fmax = $fmin = $dias = "";
	
	$sql = "SELECT MAX(DISTINCT fecha) AS fmax 
			FROM(
				SELECT f.fecha FROM bol_fallo AS f 
				UNION 
				SELECT d.fecha FROM bol_doctrina AS d
				) AS c
			WHERE c.fecha <= '".$hoy."' ";
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo $sql; exit;
	if($can > 0){
		if(isset($res->fields['fmax'])){$fmax = $res->fields['fmax']; } 
		//echo $fmax; exit;
		$fmin = date("Ymd",strtotime($fmax."- ".$intervalo." days")); 
		
		$fmax = date('Ymd', strtotime($fmax));
		
		//$dateDifference = abs(strtotime($fmin) - strtotime($fmax));
		//$years  = floor($dateDifference / (365 * 60 * 60 * 24));
		//$months = floor(($dateDifference - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));
		//$days   = floor(($dateDifference - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 *24) / (60 * 60 * 24));
		//echo $years." year,  ".$months." months and ".$days." days"; exit;
				
		$dias = (strtotime($fmax)-strtotime($fmin))/86400;
		$dias = abs($dias);
 		$dias = floor($dias);
	}// $can > 0
	
	echo $fmin."@@".date('Y,m,d', strtotime($fmax))."@@".$dias; exit;
}


if($funcion=="buscarBoletin"){
	// Variables que recibe la funcion
	// $fecha : formato dd/mm/YY
	$accion = "amarBoletin";
	$sale = $saled = $salef_1 = $salef_2 = $salef_3 = $salef_4 = "";

	$F = explode("/", $fecha);
	
	$eldia = '<h1>'.$fecha.'</h1><br>';
	
	$fecha = $F[2].$F[1].$F[0];
	
	// Doctrina
	$sqld = "SELECT d.id_doctrina, d.fecha AS dfecha, d.titulo AS dtitulo, d.autor AS dautor, d.texto AS dtexto, 
			 d.editorial AS deditorial, d.enlace AS denlace 
			 FROM bol_doctrina AS d 
			 WHERE d.fecha = '".$fecha."' "; //echo $sqld; return;
	$resd = $db->Execute($sqld) or die("Error: $sqld. " . $db->ErrorMsg());
	$cand = $resd->RecordCount(); 
	
	// Doctrina
	if($cand > 0){
		$sale.= '<h2>DOCTRINA - Artículos: '.$cand.'</h2>';
		$sale.= armarDoctrina($db,$resd,$cand,$accion);
	}
	
	// Fallos - Jurisprudencia
	$canf = 0;		
	$sqlf = "SELECT f.id_fallo, f.fecha AS ffecha, f.numero AS fnumero, f.caratula AS fcaratula, f.origen AS forigen, 
			 f.voces AS fvoces, f.texto AS ftexto, f.editorial AS feditorial, f.enlace AS fenlace 
			 FROM bol_fallo AS f 
			 WHERE f.fecha = '".$fecha."' "; 
 	
	// 	Fallos de Mendoza proporcionados por Tribunales de origen
	$sqlf_1 = $sqlf;
	$sqlf_1.= "AND f.editorial LIKE 'mo'  
			   ORDER BY f.alta ASC	"; //echo $sqlf_1; exit;
	$resf_1 = $db->Execute($sqlf_1) or die("Error: $sqlf_1. " . $db->ErrorMsg());
	$canf_1 = $resf_1->RecordCount(); 		
	
	// 	Fallos de Mendoza publicados por Editoriales
	$sqlf_2 = $sqlf;
	$sqlf_2.= "AND f.editorial LIKE 'me'  
			   ORDER BY f.id_fallo ASC	"; //echo $sqlf_1; exit;
	$resf_2 = $db->Execute($sqlf_2) or die("Error: $sqlf_2. " . $db->ErrorMsg());
	$canf_2 = $resf_2->RecordCount(); 
	
	// 	Fallos de Mendoza publicados por Editoriales
	$sqlf_4 = $sqlf;
	$sqlf_4.= "AND f.editorial LIKE 'mj'  
			   ORDER BY f.id_fallo ASC	"; //echo $sqlf_1; exit;
	$resf_4 = $db->Execute($sqlf_4) or die("Error: $sqlf_4. " . $db->ErrorMsg());
	$canf_4 = $resf_4->RecordCount(); 				
	
	// Fallos que no son de Mendoza publicados por editoriales
	$sqlf_3 = $sqlf;
	$sqlf_3.= "AND f.editorial NOT LIKE 'mo'  
			   AND f.editorial NOT LIKE 'me' 
			   AND f.editorial NOT LIKE 'mj'
			   ORDER BY f.id_fallo ASC	"; //echo $sqlf_1; exit;
	$resf_3 = $db->Execute($sqlf_3) or die("Error: $sqlf_3. " . $db->ErrorMsg());
	$canf_3 = $resf_3->RecordCount(); 	
	
	
	//$canf = $canf_1 + $canf_2 + $canf_3 + $canf_4;
	
	
	if($canf_1 > 0){
		$salef_1 = '<h4>Fallos de Mendoza Proporcionados por los Tribunales de Origen';
		if($canf != $canf_1){$salef_1.= ': '.$canf_1; }
		$salef_1.= '</h4>';
		$salef_1.= armarFallo($db,$resf_1,$canf_1,$accion); 
	}	
	
	if($canf_4 > 0){
		$salef_4 = '<h4>Fallos de Mendoza Publicados por Jurisprudencia';
		if($canf != $canf_4){$salef_4.= ': '.$canf_4; }
		$salef_4.= '</h4>';
		$salef_4.= armarFallo($db,$resf_4,$canf_4,$accion); 
	}	
 
 	
	if($canf_2 > 0){
		$salef_2 = '<h4>Fallos de Mendoza Publicados por Editoriales';
		if($canf != $canf_2){$salef_2.= ': '.$canf_2; }
		$salef_2.= '</h4>';		
		$salef_2.= armarFallo($db,$resf_2,$canf_2,$accion); 
	}
 
	if($canf_3 > 0){
		$salef_3 = '<h3>FALLOS PUBLICADOS POR EDITORIALES'; 
		if($canf != $canf_3){$salef_3.= ': '.$canf_3; }
		$salef_3.= '</h3>';		
		$salef_3.= armarFallo($db,$resf_3,$canf_3,$accion); 
	}	
	
	
	$canf = $canf_1 + $canf_2 + $canf_3 + $canf_4;
	if($canf > 0){		
		$sale.= '<h2>JURISPRUDENCIA - Fallos: '.$canf.'</h2>';
		if($canf_1 > 0 || $canf_2 > 0 || $canf_4 > 0){
			$sale.= '<h3>FALLOS DESTACADOS DE MENDOZA';
			if($canf != ($canf_1 + $canf_2 + $canf_4)){$sale.= ': '.($canf_1 + $canf_2 + $canf_4); }
			$sale.= '</h3>';
		}		
		$sale.= $salef_1;
		$sale.= $salef_2;
		$sale.= $salef_4;
		$sale.= $salef_3;
	}
	
	if($cand > 0  || $canf > 0){$sale = $eldia.$sale; }
	
	echo utf8_encode($sale);
	
}

?>
