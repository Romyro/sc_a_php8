<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;
?>
<?php


if ($funcion == "buscaVoz"){ 
	
	$sale = "";
	$Vo = array(); 
	$voz = trim($voz);
	
	$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '";
	///echo "metodo: $metodo<br>"; 
	//echo "voz: $voz<br>"; //exit;	
	switch($metodo){
		
		case "1": //que contenga 			
			$pos = strpos($voz, " ");			
			if ( $pos === false ) { array_push($Vo, $voz); }				
			else { $Vo = explode(' ',$voz); }				
			//print_r($Vo); exit;		
			$lV = count($Vo); 
			$sql.= "%".$Vo[0]."%' ";
			for($i=1;$i<$lV;$i++){
				$sql.= "AND Termino LIKE '%".$Vo[$i]."%' ";
			}
			break;
		case "2": //que comience
			$sql.= $voz."%' "; break;		
		case "3": //que sea igual
			$sql.= $voz."' "; break;
			
	} // switch
	
	$sql.= "ORDER BY Termino ASC"; //echo $sql; exit;	
	$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg()); 
	$can = $res->RecordCount(); //echo $can; exit;
	if ( $can > 0){
		while( !$res->EOF ) { 
			$termino = $res->fields['Termino'];
			$sale.= '<a href="javascript:void(0)" class="listavoces" onclick="busTesauro(\''.$termino.'\')" >'.$termino.'</a>';			
			$res->MoveNext();	
		} // while
	} //($can>0)	
	
	echo utf8_encode($sale);
	
			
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
			$lin = '<a href="javascript:void(0)" onclick="busTesauro(\''.$sec.'\')" >'.$sec.'</a>';	
			$agrega = $lin.'<a href="javascript:void(0)" class="agrega" onclick="agregaT(\''.$sec.'\')"><i class="fa-solid fa-square-plus"></i></a>';
				
			switch($cod){
				case "MA": $ma = '<div class="te_materia"><span>Materia: </span> '.$agrega.'</div>'; break;				
				case "TG": $tg.= '<div class="te_generico"><span>Gen&eacute;rico: </span>'.$agrega.'</div>'; break;
				
				case "UP": $up.= $lin; break;
				
				case "TE": $te.= '<div class="te_especifico">'.$agrega.'</div>'; break;
				case "TRD": $trd.= '<div class="te_reldocu">'.$agrega.'</div>'; break;		
				case "DA": $da.= '<div class="te_asociados">'.$agrega.'</div>'; break;	
				case "TR": $tr.= '<div class="te_relacionado">'.$agrega.'</div>'; break;	
				case "USE": $use.= '<div class="te_use">'.$agrega.'</div>'; break;							
				case "DT": $dt = '<div class="te_dt">'.$agrega.'</div>'; break;
			}//switch($cod)			
			$res->MoveNext();
		}//while(!$res->EOF)
				
			
		if ( $ma != "" ) { $listado.= $ma; }
		if ( $tg != "" ) { $listado.= $tg; }		
		
		if( $use == "" ) {			
			$listado.= $dt; 
		} else {			
			$listado.= '<div class="te_use"><span class="nolink">'.$sec.'</span></div>';
			$listado.= '<div class="determinado"><span>Use: </span></div>'.$use.'';
		}			
		
			
		if ( $up != "" ) { $listado.= '<div class="te_usadopor"><span>Usado Por: </span>'.$up.'</div>'; }
			
		if ( $da != "" ) { $listado.= '<div class="te_asociados"><span>Descriptores Asociados</span></div>'.$da; }
		
		if ( $te != "" ){ 
			$listado.= '<div class="te_especifico"><span>T&eacute;rmino/s Espec&iacute;fico/s</span></div>'.$te;
		} 
		
		
		
		if ($tr != "" ){ 
			$listado.= '<div class="te_relacionado"><span>T&eacute;rmino/s Relacionado/s</span></div>'.$tr; 
		}
		if ( $trd != "" ) {
			$listado.= '<div class="te_reldocu"><span>T&eacute;rmino/s Relacionado/s Documentalmente</span></div>'.$trd;
		} 
		
	}//($can>0)
	
	$db->Close();
	
	//echo utf8_encode($can."@@".$listado);		
	echo utf8_encode($listado);
}


?>