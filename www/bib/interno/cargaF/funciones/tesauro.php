<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
//include('ip.php');
//include('funciones.php');
//include('dev_reg.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>

<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
} // exit;
?>

<?php

if($funcion=="busT"){
	$voz= trim($voz);
	$voz= strtoupper($voz);
	$d=""; 
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
//	$sql = "SELECT DISTINCT Termino FROM thesauro ";// FROM ".$tabla."_sumarios ";
//	$sql.= "WHERE Termino LIKE '".$voz."%' ";
//	$sql.= "ORDER BY Termino "; 
	
	$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino NOT IN(";
	$sql.= "SELECT Termino FROM thesauro ";
	$sql.= "WHERE thesauro.CodRelacion LIKE 'USE') ";
	$sql.= "AND Termino LIKE '".$voz."%' ";
	$sql.= "ORDER BY Termino "; 
	//echo $sql; exit;
	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can." - ".$sql; exit;
		
	if($can > 0){		
		while(!$res->EOF){
			$tesauro = $res->fields['Termino']; //echo $tesauro."<br>"; //exit;			
			$t = '<a href="#" onclick="eliT(\''.$tesauro.'\')" >'.$tesauro.'</a>';
			$d.= $t."";
			$res->MoveNext();
		}//while		
	}	
	$db->Close();
	echo utf8_encode($d);	
}




if($funcion=="buscaVoz"){
	$sql = ""; $listado = ""; $can=0;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	switch($metodo){
		case "1": //que comience
			$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."%' ";	break;
		case "2": //que sea igual
			$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."' ";	break;		
		case "3": //que contenga
			//$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '%".$voz."%' "; break;
			$Voz = explode(' ',$voz);
			$lV = count($Voz); //echo $lV; exit;
			$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '%".$Voz[0]."%' ";
			for($i=1;$i<$lV;$i++){
				$sql.= "AND Termino LIKE '%".$Voz[$i]."%' ";  //echo $sql; exit;
			}
			break;
		default: exit;		
	}
	$sql.= "ORDER BY Termino"; //echo utf8_encode($sql); exit;	
	$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg()); 
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){
		while(!$res->EOF){ 
			$termino = $res->fields['Termino'];
			$listado.= '<a onclick="busTesauro(\''.$termino.'\')" >'.$termino.'</a><br>';			
			$res->MoveNext();	
		}//while
	}//($can>0)	
	$db->Close();
	echo utf8_encode($can."@@".$listado);
}


if($funcion=="busTesauro"){		
	$sql = ""; $can=0; $listado=""; $lin="";
	$dt=""; //término determinado
	$use=""; //use por
	$ma=""; //materia
	$tg=""; //término genérico;
	$da=""; //descriptores asociados
	$tr=""; //términos relacionados
	$trd=""; //términos relacionados documentalmente
	$up=""; //usado por
	$te=""; //términos específicos
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$sql = "SELECT CodRelacion, SecTermino FROM thesauro WHERE Termino LIKE '".$termino."' ";
	$sql.= "ORDER BY SecTermino "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg()); 	
	$can = $res->RecordCount(); //echo $can; exit; 
	if($can>0){		
		while(!$res->EOF){ 
			$cod = $res->fields['CodRelacion'];
			$sec = $res->fields['SecTermino']; //echo $cod." ".$sec; exit;
			$lin = '<a onclick="busTesauro(\''.$sec.'\')" >'.$sec.'</a>';			
			switch($cod){
				case "MA": $ma = '<span class="eti">Materia: </span> '.$lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a>'; break;				
				case "TG": $tg.= '<span class="eti">Gen&eacute;rico: </span>'.$lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a>'; break;
				case "UP": $up.= '<li><span class="eti">Usado Por: </span>'.$lin.'</li>'; break;
				case "TE": $te.= '<li class="conestilo">'.$lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a></li>'; break;
				case "TRD": $trd.= '<li class="conestilo">'.$lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a></li>'; break;		
				case "DA": $da.= '<li class="conestilo">'.$lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a></li>'; break;	
				case "TR": $tr.= '<li class="conestilo">'.$lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a></li>'; break;	
				case "USE": $use.= $lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a>'; break;							
				case "DT": $dt = $sec; break;
			}//switch($cod)			
			$res->MoveNext();
		}//while(!$res->EOF)
				
			
		if($ma!=""){$listado.= '<div class="materia">'.$ma.'</div>';}
		if($tg!=""){$listado.= '<div class="generico">'.$tg.'</div>';}
		if($use==""){
			$listado.='<div class="determinado">';
			$listado.='<a onclick="busTesauro(\''.$dt.'\')" >'.$dt.'</a> <a class="agrega" onclick="agregaT(\''.$dt.'\')">Agregar</a></div>'; 
		}else{
			$listado.='<div class="determinado"><span class="nolink">'.$dt.'</span></div>';
			$listado.='<div class="determinado"><span class="eti">Use: </span> '.$use.'</span>';
		}		
		//if($up!=""){$listado.= '<ul class="usadopor">'.$up.'</ul>'; }
	
		if($da!=""){$listado.= '<ul class="asociados"><li><span class="eti">Descriptores Asociados</span></li>'.$da.'</ul>'; }
		
		if($te!=""){$listado.= '<ul class="especifico"><li class="titu"><span class="eti">T&eacute;rmino/s Espec&iacute;fico/s</span></li>'.$te.'</ul>';} 
		if($tr!=""){$listado.='<ul class="relacionado"><li class="titu"><span class="eti">T&eacute;rmino/s Relacionado/s</span></li>'.$tr.'</ul>';}
		if($trd!=""){$listado.='<ul class="reldoc"><li class="titu"><span class="eti">T&eacute;rmino/s Relacionado/s Documentalmente</span></li>'.$trd.'</ul>';} 
		
	}//($can>0)
	
	$db->Close();
	
	echo utf8_encode($can."@@".$listado);		
}

?>
