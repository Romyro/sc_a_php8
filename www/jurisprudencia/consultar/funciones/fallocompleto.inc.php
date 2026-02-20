<?php

class ADODB_webs {
	var $id; 	// unique id for pager (defaults to 'adodb')
	var $db; 	// ADODB connection object
	var $query; 	// sql used
	var $result;	// recordset generated
	var $fallo;
	var $ta;	
	
	function ADODB_esTexto(&$db,$fallo,$ta){
		$w = "";
		$total = 0;
		$query = "SELECT expediente, f_completo FROM ".strtolower($ta)."_fallos ";
		$query.= "WHERE fallo LIKE '".$fallo."' "; //echo $query; exit;
		
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
		$total = $result->RecordCount(); //echo "total ".$total; exit;
		if($total==1){
			$f = $result->fields['f_completo']; 
			$e = $result->fields['expediente']; 
		}		//echo $w; exit;		
		echo normalHtml($f)."@@".$e;		
	}	
	
	function ADODB_esWeb(&$db,$fallo,$ta){		
		$w = "";
		$total = 0;
		$query = "SELECT web FROM ".strtolower($ta)."_fallos ";
		$query.= "WHERE fallo LIKE '".$fallo."' ";
		
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
		$total = $result->RecordCount(); //echo "total ".$total; exit;
		if($total==1){$w = $result->fields['web']; }		//echo $w; //exit;		
		return $w;		
	}	
}

?>
