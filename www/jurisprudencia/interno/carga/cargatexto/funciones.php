<?php
//FALLOS
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){
	//${$clave} = $valor;
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n"; 
}  //exit;

if($funcion=="busca"){
	if($ano!="0"){
		if($mes!="0"){
			$fecha1 = $ano.$mes."01";
			$fecha2 = $ano.$mes."31";
		}else{
			$fecha1 = $ano."0101";
			$fecha2 = $ano."1231";
		}
	}else{
		$fecha1 = "20000101";
		$fecha2 = date('Ymd'); 
	}
	if($expediente!=""){
		$sqlExp = " AND expediente LIKE '".$expediente."' ";
	}else{$sqlExp ="";}
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM ".$tabla."_fallos ";
	$query.= "WHERE fecha >= '".$fecha1."' ";
	$query.= "AND (existefallo IS NULL OR existefallo LIKE 'n') ";
	/*$query.= "AND fecha <= '".$fecha2."' ";
	$query.= "AND existefallo NOT LIKE 's' ";
	$query.= "AND existefallo NOT LIKE 'w' ";
	$query.= "AND existefallo NOT LIKE 'm' ";
	$query.= "AND existefallo NOT LIKE 'v' ";	*/
	$query.= $sqlExp;	
	$query.= "ORDER BY fecha DESC "; //echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); // echo $cantF; exit;
	$links = "";
	if($cant > 0){		
		while(!$result->EOF){
			$id = $result->fields['id'];
			$fec = $result->fields['fecha'];
			$fec = date('d/m/Y', strtotime($fec));
			$exp = $result->fields['expediente'];
			$act = $result->fields['actor'];
			$dem = $result->fields['demandado'];
			$ins = $result->fields['instancia'];
			$cir = $result->fields['circunscripcion'];
			$exi = $result->fields['existefallo'];
			if($exi=="" OR $exi!=="n"){
				$link = armaLink($id,$fec,$exp,$act,$dem,$obj,$ins,$cir,$tabla);
				$links.= $link; 
			}
			$result->MoveNext();		
		}//end while
	}//($cant > 0)
	echo "Cantidad: ".$cant."<hr>##".$links;
}

function armaLink($id,$fec,$exp,$act,$dem,$obj,$ins,$cir,$ta){
	$f = "Fecha: ".$fec;
	$e = "Expte. ".$exp;
	$ca = $act." ".$dem." ".$obj; //caratula
	$i = "Instancia: ".$ins;
	$ci = "Circunscripcion: ".$cir;
	$link = '<a href="index.php" onclick="eslacarga('.$id.'); return false; ">Cargar</a>';
	$ver = $e." - ".$ca."<br>".$f."<br>".$i."<br>".$ci."<br>".$link."<hr>";
	return $ver;
}


if($funcion=="grabaTexto"){
	//texto, sTribunal, fallo, tipo
	//sTribunal, fallo, web
	
	if(isset($texto)){
		switch($tipo){
			case "3": $ti = "m"; break;
			case "4": $ti = "v"; break;
			case "5": $ti = "s"; break;
		}
		
		$query = "UPDATE ".$tabla."_fallos SET existefallo ='$ti', ";
		$query.= "f_completo = '$texto' ";
		$query.= "WHERE fallo = '$fallo'";
	}
	if(isset($web)){
		$query = "UPDATE ".$tabla."_fallos SET existefallo ='w', ";
		$query.= "f_completo = '', ";
		$query.= "web = '$web' ";
		$query.= "WHERE id = '$fallo'";
	}
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(total de filas afectadas)
	echo $afectados;
}

?>