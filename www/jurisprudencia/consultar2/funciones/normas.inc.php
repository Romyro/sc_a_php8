<?php

class ADODB_normas {
	var $id; 	// unique id for pager (defaults to 'adodb')
	var $db; 	// ADODB connection object
	var $query; 	// sql used
	var $result;	// recordset generated
	var $sumario;
	var $ta;	
	
	function ADODB_BuscaNormas(&$db,$sumario, $ta){
		//echo "t: ".$ta; exit;
		//echo "sumario: ".$sumario." ta: ".$ta; //exit;
		//$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
		$n = ""; $ns = "";
		$total = 0;
		$query = "SELECT id, norma, descripcion, numero, articulo, inciso FROM ".$ta."_referencias ";
		$query.= "WHERE sumario LIKE '".$sumario."' ";
		//echo $query."<br>"; exit;
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
		$total = $result->RecordCount(); //echo "total ".$total; //exit;
		if($total>0){
			
			while(!$result->EOF){
				$n = '<span class="norma">';
				$id_n = $result->fields['id']; //echo "id: ".$id_n."<br>"; exit;			
				$des = $result->fields['descripcion'];
				if($des!=""){$n.= $des; } 
				$num = $result->fields['numero'];
				if($num!="0"){$n.= " n&deg;: ".$num; }			
				$art = $result->fields['articulo'];
				if($art!=""){$n.= " art.: ".$art; }
				$inc = $result->fields['inciso'];
				if($inc!=""){$n.= " inc.: ".$inc; }
				$n.='</span>';	
				$ns.= $n;	
				$result->MoveNext();
			}//while		
						
		}		
		return $ns;		
	}	
}

?>
