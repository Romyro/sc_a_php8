<?php error_reporting(E_ALL);
/*header("Content-Type: text/html;charset=utf-8");//PARA BUENA VISUALIZACIÓN
include("../../../biblioteca/interno/adodb/adodb.inc.php");
include('../../../Connections/bibli.php');
include('formato.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); */
?>
<?php 
/*foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
} //exit;*/
?>
<?php
//echo $_SERVER['SERVER_NAME'];
$Ip = "";
function getRealIpAddr(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // echo share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
	//echo $_SERVER['SERVER_NAME']; exit;
	//print_r ($_SERVER);
	//exit;
	
	//return "";; 
	//echo $ip; exit;
  	if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }
}
?>
<?php

function armarFallo($db,$re,$ca,$acc){

	$Ip = getRealIpAddr();
	$resulta = "";	
		
	while(!$re->EOF){
		$gratis = false;
		$clase = "fallo";
		$origen = $editor = $enlace = $href = "";	
		// bol_fallo
		$id_fallo = $ffecha = $fnumero = $fcaratula = $forigen = $fvoces = $ftexto = $feditorial = $fenlace = ""; 
		
		if(isset($re->fields['id_fallo'])){$id_fallo = $re->fields['id_fallo']; } 
		if(isset($re->fields['ffecha'])){$ffecha = $re->fields['ffecha']; } 
		if(isset($re->fields['fnumero'])){$fnumero = $re->fields['fnumero']; } 
		if(isset($re->fields['fcaratula'])){$fcaratula = $re->fields['fcaratula']; } 
		if(isset($re->fields['forigen'])){$forigen = $re->fields['forigen']; } 
		if(isset($re->fields['fvoces'])){$fvoces = $re->fields['fvoces']; } 
		if(isset($re->fields['ftexto'])){$ftexto = $re->fields['ftexto']; } 
		if(isset($re->fields['feditorial'])){$feditorial = $re->fields['feditorial']; } 
		if(isset($re->fields['fenlace'])){$fenlace = $re->fields['fenlace']; } 
		
		switch(strtoupper(trim($feditorial))){
			case "MO":
				$clase.= " siacceso";
				$editor = "";
				$gratis = true;
			break;
			case "ME": 
				$clase.= " noacceso";
				$forigen = $forigen;
				//$editor = " - Publicado por Editorial citada";
				$gratis = false;
			break;
			case "MJ": 
				$clase.= " siacceso";
				$forigen.= " - Publicado por Departamento de Jurisprudencia";
				$editor = "";
				$gratis = true;
			break;
			default: 
				$clase.= " noacceso";
				$editor = $feditorial;
				$gratis = false;
			break;			
		}//switch
		
		$resulta.= '<div id="'.$id_fallo.'" class="'.$clase.'">';
			$resulta.= '<div class="voces">'.strip_tags($fvoces,"<br>").'</div>';
			$resulta.= '<div class="causa">';
				if($fnumero != ""){$resulta.= $fnumero.' - '; }
				$resulta.= $fcaratula;
			$resulta.= '</div>';
			$resulta.= '<div class="origen"><span class="eti">Origen: </span>'.$forigen.'</div>';
			if($editor != "" ){$resulta.= '<div class="editor"><span class="eti">Editorial: </span>'.$editor.'</div>'; }
						
			if($fenlace == ""){$href ='href="http://wwwjuri.jus.mendoza.gov.ar/bib/boletin/fallo.php?id='.$id_fallo.'"'; }
			else{$href ='href="'.$fenlace.'"'; }		
				
			$resulta.= '<div class="enlace der">';
			
				$resulta.= '<a target="_blank" title="Texto Completo" ';
					if($gratis == true){$resulta.= $href; }
					else{
						if($Ip != ''){$resulta.= $href; }
						else{$resulta.= 'href="#" onClick="alert(\'\nSolo para usuarios del Poder Judicial.\n\'); return false;"'; }
					}
				$resulta.= '>Fallo</a>' ;
			
			$resulta.= '</div>';
			
		$resulta.= '</div>';
		
		$re->MoveNext();	
	} // while
	
	return $resulta;
}


function armarDoctrina($db,$re,$ca,$acc){
	$Ip = getRealIpAddr();
	//$Ip = "";
	$resulta = "";
	
	while(!$re->EOF){	
		$href = "";
		$gratis = false;
		$clase = "doctrina";
		$editor = "";
		//bol_doctrina
		$id_doctrina = $dfecha = $dtitulo = $dautor = $dtexto = $deditorial = $denlace = "";
		
		if(isset($re->fields['id_doctrina'])){$id_doctrina = $re->fields['id_doctrina']; } 
		if(isset($re->fields['dfecha'])){$dfecha = date('d/m/Y',strtotime($re->fields['dfecha'])); } 
		if(isset($re->fields['dtitulo'])){$dtitulo = trim($re->fields['dtitulo']); } 
		if(isset($re->fields['dautor'])){$dautor = trim($re->fields['dautor']); }  
		if(isset($re->fields['dtexto'])){$dtexto = $re->fields['dtexto']; }  
		if(isset($re->fields['deditorial'])){$deditorial = trim($re->fields['deditorial']); } 
		if(isset($re->fields['denlace'])){$denlace = trim($re->fields['denlace']); } 
		
		
		
		if($acc == "amarBoletin"){
		
			if(strtoupper($deditorial) == "LI"){
				$clase.= " siacceso";
				$editor = "";
				$gratis = true;
			}else{
				$clase.= " noacceso";
				$editor = $deditorial;
				$gratis = false;
			}
			
			
			$resulta.= '<div id="'.$id_doctrina.'" class="'.$clase.'">';
				$resulta.= '<div class="titulo">'.$dtitulo.'</div>';
				$resulta.= '<div class="autor"><span class="eti">Autor/s: </span>'.$dautor.'</div>';			
				if($editor != ""){$resulta.= '<div class="editor"><span class="eti">Editorial: </span>'.$deditorial.'</div>'; }
				
				
				if($denlace == ""){$href = 'href="http://wwwjuri.jus.mendoza.gov.ar/bib/boletin/doctrina.php?id='.$id_doctrina.'"'; }
				else{$href ='href="'.$denlace.'"'; }
							
				$resulta.= '<div class="enlace der">';
					$resulta.= '<a target="_blank" title="Texto Completo" ';
					
						if($gratis == true){$resulta.= $href; }
						else{
							if($Ip != ''){$resulta.= $href; }
							else{$resulta.= 'href="#" onClick="alert(\'\nSolo para usuarios del Poder Judicial.\n\'); return false;"'; }
						}
									
					$resulta.= '>Doctrina</a>';
				$resulta.= '</div>';
			$resulta.= '</div>';
					
		} // $acc == amarBoletin
		
		$re->MoveNext();	
	} // while
	
	return $resulta;
	
}
?>
