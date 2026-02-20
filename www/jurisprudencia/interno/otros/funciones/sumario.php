<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
/*include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');*/
include("basicas.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
} //exit;
?>
<?php
//FUNCION ARMAS
function armaS($sum,$mat,$voz,$tex,$idf,$accionS){
	$sum = utf8_encode($sum);
	$mat = utf8_encode($mat);
	$voz = utf8_encode($voz);
	$tex = utf8_encode($tex);
	$idf = utf8_encode($idf);
	
	if($mat==""){$mat="SIN CONSIGNAR"; }
	$m='<div class="derecha">'.strtoupper($mat).'</div>';
	
	if($voz==""){$voz="SIN CONSIGNAR";}
	$v= '<span class="voces">'.strtoupper($voz).'<br></span>';
	if($tex==""){$voz="SIN CONSIGNAR";}
	$t='<span class="texto">'.$tex.'</span><br>';
	$s='<span class="eti1">Sumario: '.$sum.'</span><br>&nbsp;';
	$reg="";
	
	switch($accionS){
		case "borrar":
			$l='<div class="derecha"><a href="datosFS.php" onclick="elimina(\''.$sum.'\'); return false" >Eliminar</a></div>';
			$reg = '<p>'.$m.$v.$t.$s.$l.'</p><hr>';
		break;
		case "modificar":
			$l='<div class="derecha"><a href="datosFS.php" onclick="modifica(\''.$sum.'\'); return false" >Modificar</a></div>';
			$reg = '<p>'.$m.$v.$t.$s.$l.'</p><hr>';
		break;
		case "editar":
			$reg=$mat."@@".$voz."@@".$tex; //echo $reg; exit;
		break;
		default: 
			$l="";
			$reg = '<div class="sum">'.$m.$v.$t.$s.$l.'</div>';
		break;		
	}
	
	return $reg; 
}

//FUNCION BUSCA
if($funcion=="buscaS"){
	if(isset($accionS)){
		if($accionS==""){echo "ERROR accionS"; exit;}
	}else{"ERROR accionS"; exit;}	
	
	if(isset($id_fallo)){
		$sqlFallo = "AND id_fallo LIKE '".$id_fallo."' ";
	}else{$sqlFallo = ""; }
	
	if(isset($sumario)){
		$sqlSumario = "AND sumario LIKE '".$sumario."' ";
	}else{$sqlSumario=""; }
	
	//if($accionS=="buscar" OR $accionS=="borrar"){
		$query = "SELECT * FROM ot_sumarios ";
		$query.= "WHERE sumario > 0 ";		
		$query.= $sqlFallo; 
		$query.= $sqlSumario; //echo $query; exit;	
	//}//($accionS=="buscar")
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$total = $result->RecordCount(); //echo $total; exit;	
	$regs = "";
	
	if($total > 0){
		while(!$result->EOF){
			$sum = $result->fields['sumario'];
			$mat = $result->fields['materia'];
			$voz = $result->fields['voces'];
			$tex = $result->fields['texto'];		
			$idf = $result->fields['id_fallo'];
			//echo $id; exit;
			$reg = armaS($sum,$mat,$voz,$tex,$idf,$accionS);
			$regs.= $reg;
			$result->MoveNext();
		}//while		
	}	
	echo $regs."@@".$total;
}

if($funcion=="actualizaS"){
	if($accionS){
		if($accionS==""){echo "ERROR accionS"; exit;}
	}else{"ERROR accionS"; exit;}	
	
	if(isset($materia)){$caratula=strtoupper($materia);}
	if(isset($voces)){$origen=strtoupper(sinGuiones($voces));}
	if(isset($texto)){$texto=sinGuiones($texto);}
	if(!$sumario){$sumario="";}
	
	if($accionS=="cargar"){
		$query = "INSERT INTO ot_sumarios(materia, voces, texto, id_fallo) ";
		$query.= "VALUES ('$materia', '$voces', '$texto', '$id_fallo')"; //echo $query; exit;
	}//($accionS=="cargar")
	if($accionS=="editar"){ 
		$query = "UPDATE ot_sumarios SET ";
		$query.= "id_fallo = '$id_fallo'";
		if(isset($materia)){$query.= ", materia='$materia'";}
		if(isset($voces)){$query.= ", voces='$voces'";}
		if(isset($texto)){$query.= ", texto='$texto'";}
		$query.= " WHERE id_fallo = '$id_fallo'"; 
		$query.= " AND sumario = '$sumario'"; //echo $query; exit;
	}//($accionS=="modificar")
	if($accionS=="borrar"){
		$query = "DELETE FROM ot_sumarios WHERE sumario = '".$sumario."' ";		
	}//($accionS=="borrar")

	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
	if($afectados == 1){
		if($accionS=="cargar"){
			//Consultar campo sumario
			$query = "SELECT sumario FROM ot_sumarios WHERE sumario = (SELECT MAX(sumario) FROM ot_sumarios)";
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$sumario = $result->fields['sumario'];	
		}//($accionF=="cargar")
	}//($afectados == 1)
	
	$db->Close();
	
	echo $afectados."@@".$sumario;
}


?>

