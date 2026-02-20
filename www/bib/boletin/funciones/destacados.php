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


if($funcion == "verDestacados"){
	
	$destaca = "";
	
	$sql = "SELECT d.id_destacada, d.fecha, d.expediente, d.caratula, d.voces, d.texto, d.web 
			FROM bol_destacadas AS d 
			ORDER BY d.fecha DESC 
			LIMIT 4 ";
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo $sql; exit;
	if($can > 0){
		$destaca = armarDestacados($db,$res,$can);
	} // $can > 0
	echo utf8_encode($destaca); exit;

}



function armarDestacados($db,$re,$ca){

	$sale = "";
	
	while(!$re->EOF){
		
		$id_destacada = $fecha = $expediente = $caratula = $voces = $texto = $web = "";
		
		if(isset($re->fields['id_destacada'])){$id_destacada = $re->fields['id_destacada']; } 
		if(isset($re->fields['fecha'])){$fecha = date('d/m/Y',strtotime($re->fields['fecha'])); } 
		if(isset($re->fields['expediente'])){$expediente = $re->fields['expediente']; }  
		if(isset($re->fields['caratula'])){$caratula = $re->fields['caratula']; } 
		if(isset($re->fields['voces'])){$voces = $re->fields['voces']; } 
		if(isset($re->fields['texto'])){$texto = $re->fields['texto']; } 
		if(isset($re->fields['web'])){$web = $re->fields['web']; } 
				
		
		
		$sale.= '<div class="destaca_item"><a href="'.$web.'" target="_blank">
					<div class="row">
						<div class="c20 cen"><img class="declarajurada" src="../images/declarajurada.png"></div>
						<div class="c80">
							<p class="voz">'.$voces.'</p>
							<p>'.$caratula.'</p>';
							if ( $texto != "" ){ $sale.= '<p>'.trim($texto).'</p>';}
		       $sale.= '</div>
					</div>
				</a></div>';
		
		
		
		
		$re->MoveNext();	
	} // while
	return $sale;

}


?>
