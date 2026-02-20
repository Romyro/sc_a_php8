<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $vale) {
	//${$clave} = $vale;
	${$clave} = utf8_decode($vale);
	//echo $clave." = ".$vale."\n";
}
//exit;	
?>
<?php

if($funcion=="paginar"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT mfn ";
	$query.= "FROM b_unidades ";
	$query.= "WHERE inventario IN(SELECT DISTINCT inventario FROM b_unidades) ";
	$query.= "ORDER BY inventario "; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	
	if($cant >0){
		while(!$result->EOF){		
			$mfn = $result->fields['mfn'];
									
			$que = "UPDATE b_temas SET pagina = '0' ";
			$que.= "WHERE mfn = '$mfn' ";
			$res = $db->Execute($que) or die("Error en consulta: $que. " . $db->ErrorMsg());	
			$afectados = $db->Affected_Rows();
			//if($afectados != 1){echo "ERROR: inventario: ".$inv."<br>"; }
										
			$result->MoveNext();
		}
	}	
	echo "<br>FIN<br>";
}




if($funcion=="normalizar"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT relaciona_a ";
	$query.= "FROM b_unidades ";
	$query.= "WHERE relaciona_a > 0 ";
	//$query.= "ORDER BY inventario ";//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	
	if($cant >0){
		while(!$result->EOF){		
			$inv = $result->fields['relaciona_a'];
						
			$que = "UPDATE b_unidades SET repetido = 'S' ";
			$que.= "WHERE inventario = '$inv' ";
			$res = $db->Execute($que) or die("Error en consulta: $que. " . $db->ErrorMsg());	
			$afectados = $db->Affected_Rows();
			//if($afectados != 1){echo "ERROR: inventario: ".$inv."<br>"; }
										
			$result->MoveNext();
		}
	}	
	echo "<br>FIN<br>";
}



if($funcion=="actualizar"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT inventario, cantidad, padre  ";
	$query.= "FROM b_repetidos ";
	$query.= "ORDER BY inventario ";//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	
	if($cant >0){
		while(!$result->EOF){		
			$inv = $result->fields['inventario'];
			$cantidad = $result->fields['cantidad'];
			$padre = $result->fields['padre'];
			
			$que = "UPDATE b_unidades SET cantidad = '$cantidad' ";
			$que.= ", cantidad = '$cantidad' ";
			$que.= ", padre = '$padre' ";
			$que.= "WHERE inventario = '$inv' ";
			$res = $db->Execute($que) or die("Error en consulta: $que. " . $db->ErrorMsg());	
			$afectados = $db->Affected_Rows();
			if($afectados != 1){echo "ERROR: inventario: ".$inv."<br>"; exit; }
										
			$result->MoveNext();
		}
	}	
	echo "<br>FIN<br>";
}






if($funcion=="buscar"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT mfn, inventario, repetido, relaciona_a  ";
	$query.= "FROM b_unidades WHERE b_unidades.relaciona_a > 0 ";
	$query.= "AND b_unidades.repetido NOT LIKE 'S' ";
	//$query.= "AND inventario > 0 "; 
	//$query.= "AND inventario < 5000";//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	
	if($cant >0){
		while(!$result->EOF){			
			$mfn = $result->fields['mfn'];
			$inv = $result->fields['inventario'];
			//$tit = $result->fields['titulo'];
			$rel = $result->fields['relaciona_a'];
			$padre = $inv;			
			//echo "Padre: ".$padre." - Relaciona_a: ".$rel."....<br><br>"; 
			buscarHijos($db,$padre,$rel,'0');
			//echo "Padre: ".$padre." - Relaciona_a: ".$rel;
			//echo "<br>hijos: ".$h; exit;								
			$result->MoveNext();
		}
	}	
	echo "<br>FIN<br>";
}

function buscarHijos($db,$padre,$rel,$hijos){ 
	echo "Padre: ".$padre." - Relaciona_a: ".$rel.", hijos: ".$hijos."<br>"; 
	$que = "SELECT * FROM b_unidades WHERE inventario LIKE '".$rel."'"; //echo $que; exit;
	$res = $db->Execute($que) or die("ERROR en: $que." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can > 0 ){ 
		$hijos = $hijos + 1;		
		$inv2 = $res->fields['inventario'];
		$qu = "UPDATE b_unidades SET padre = '$padre' ";
		$qu.= "WHERE inventario = '$inv2' "; //echo $qu; exit;
		$re = $db->Execute($qu) or die("Error:  $qu. " . $db->ErrorMsg());
		$qu = "UPDATE b_unidades SET cantidad = '$hijos' ";
		$qu.= "WHERE inventario = '$padre' ";  //echo $rel." - ".$qu."<br><br>"; //exit;
		$re = $db->Execute($qu) or die("Error:  $qu. " . $db->ErrorMsg());
		
		$rel2 = $res->fields['relaciona_a']; //echo $rel2; exit;
		if($rel2 > 0 AND $rel2!=""){ echo "LLAMADA A FUNCION. HIJOS: ".$hijos." <br>"; //exit;
			buscarHijos($db,$padre,$rel2,$hijos);
		}
	}
	/*$qu = "UPDATE b_repetidos SET cantidad = '$hijos' ";
	$qu.= "WHERE inventario = '$padre' ";  //echo $rel." - ".$qu."<br><br>"; //exit;
	$re = $db->Execute($qu) or die("Error:  $qu. " . $db->ErrorMsg());*/
	//echo $hijos; exit;
	return;
}
?>