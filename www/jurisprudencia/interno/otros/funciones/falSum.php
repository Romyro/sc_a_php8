<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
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
//BUSCAR FALLO Y SUMARIOS DEPENDIENTES
if($funcion=="busFaSu"){
	if(isset($circunscripcion)){
		if($circunscripcion==""){echo "ERROR cirunscricpción sin consignar."; exit; }
		else{$sqlCircunscripcion= "AND circunscripcion LIKE '".$circunscripcion."' ";}
	}else{echo "ERROR cirunscricpción sin consignar."; exit;}
	
	if(isset($instancia)){
		if($instancia==""){echo "ERROR instancia sin consignar."; exit; }
		else{$sqlInstancia= "AND instancia LIKE '".$instancia."' ";}
	}else{echo "ERROR instancia sin consignar."; exit;}
	
	if(isset($expediente)){
		if($expediente==""){echo "ERROR var expediente vacío."; exit;}
		else{$sqlExpediente = "AND expediente LIKE '".$expediente."' "; }
	}else{$sqlExpediente = ""; }
	
	$query = "SELECT * FROM ot_fallos ";
	$query.= "WHERE id_fallo > 0 ";
	$query.= $sqlExpediente; 
	$query.= $sqlCircunscripcion;
	$query.= $sqlInstancia; //echo $query; exit;
//Ejecutar Consulta en tabla ot_fallos
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$total = $result->RecordCount();
	//echo $total; exit;
	$regs = "";	
	if($total > 0){
		while(!$result->EOF){
			$id = $result->fields['id_fallo'];
			$rel = $result->fields['relacionados']; //echo $rel; exit;
			$fec = $result->fields['fecha'];
			$exp = $result->fields['expediente'];		
			$car = $result->fields['caratula'];
			$mag = $result->fields['magistrados'];
			$tip = $result->fields['tipo'];
			$ori = $result->fields['origen'];		
			$obs = $result->fields['observaciones'];
			//echo $id; exit;
			//$regF = armaF($id,$rel,$fec,$exp,$car,$mag,$tip,$ori,$obs,);
			
			
			
			
			$regs.= $reg;
			$result->MoveNext();
		}//while		
	}
//Cierra BD
	$db->Close();
//Devolver Resultado
	echo $regs;
}
/*

//FUNCION RELACIONASF
if($funcion=="RelacionaSF"){
	$sql = "SELECT relacionados FROM ot_fallos ";
	$sql.= "WHERE id_fallo LIKE '".$id_fallo."'";
	$res = $db->Execute($sql) or die("Error: $sql. ". $db->ErrorMsg());
	if($res->RecordCount()==1){
		$relacionados = $res->fields['relacionados'];
		if($relacionados==""){$relacionados = $sumario;}
		else{$relacionados.="-".$sumario;}
		//AGREGAR NUEVO SUMARIO EN CAMPO RELACIONADOS DE TABLA FALLOS
		$sql = "UPDATE ot_fallos SET relacionados = '$relacionados' ";
		$sql.= "WHERE id_fallo LIKE '".$id_fallo."'"; 
		$res = $db->Execute($sql) or die("Error: $sql. ". $db->ErrorMsg());
		$modFallos = $db->Affected_Rows(); 
		//FIN AGREGAR NUEVO SUMARIO EN CAMPO RELACIONADOS DE TABLA FALLOS
		echo true;
	}else{echo false;}
}

//FUNCION ARMAF
function armaF($sqlFallo,$accionF,$id,$fec,$exp,$car,$mag,$tip,$ori,$obs,$rel){
	$fec = utf8_encode($fec);
	$exp = utf8_encode($exp);
	$car = utf8_encode($car);
	$mag = utf8_encode($mag);
	$tip = utf8_encode($tip);
	$ori = utf8_encode($ori);
	$obs = utf8_encode($obs);
	$rel = utf8_encode($rel);
	
	$reg = "";
	
	$e='<span class="eti2">';
	if($exp!=""){
		$e.= $exp;
		if($car!=""){
			$e.= " - ".$car;
			$e.= '</span><br>';
		}
	}else{$e="";}
	
	$fec = date('d/m/Y', strtotime($fec)); 
	$f='<span class="eti1">Fecha: </span>';
	if($fec!=""){$f.='<span class="eti2">'.$fec.'</span>'; 
	}else{$f="";}
	
	$t='<span class="eti1">Tipo: </span>';
	if($tip!=""){
		switch($tip){
			case "A": $t.= '<span class="eti2">Auto</span><br>'; break;
			case "S": $t.= '<span class="eti2">Sentencia</span><br>'; break;
			case "P": $t.= '<span class="eti2">Plenario</span><br>'; break;
			case "CP": $t.= '<span class="eti2">Corte en Pleno</span><br>'; break;
			default: $t = ""; break;
		}
	}
	
	if($f!=""){$f.= " - ".$t;}
	else{$f=$t;}
	
	$o='<span class="eti1">Origen: </span>';
	if($ori!=""){$o.='<span class="eti2">'.$ori.'</span><br>'; 	
	}else{$o="";}
	
	$ob='<span class="eti1">Observaciones: </span><br>';
	if($obs!=""){$ob.='<span class="eti2">'.$obs.'</span><br>'; 	
	}else{$ob="";}
	
	if($accionF=="buscar"){
		$reg.= '<p class="reg">'.$e.$f.$o.$ob;		
		$reg.= '</p>';
		$reg.= "@@".$rel; 
	}	
		
	if($accionF=="modificar" AND $sqlFallo==""){
		$reg.= '<p class="reg">'.$e.$f.$o.$ob;
		$reg.='<div class="derecha"> ';
		$reg.= '<a href="datosFal.php" onclick="irModF(\''.$id.'\'); return false" >Modificar</a>';
		$reg.='</div> ';
		$reg.= '</p><hr>';
	}	
	
	
	if($accionF=="eliminar"){
		$reg.= '<p class="reg">'.$e.$f.$o.$ob;
		$reg.='<div class="derecha"> ';
		$reg.= '<a href="datosFal.php" onclick="borraF(\''.$id.'\'); return false" >Eliminar</a>';
		$reg.='</div> ';
		$reg.= '</p><hr>';
	}	
	
	
	if($accionF=="modificar" AND $sqlFallo!=""){
		$reg = $fec."@@".$exp."@@".$car."@@".$mag."@@".$tip."@@".$ori."@@".$obs;
	}
	
	return $reg;
}

//FUNCION BUSCA
if($funcion=="buscaF"){
	if(isset($accionF)){
		if($accionF==""){echo "ERROR accionF"; exit;}
	}else{"ERROR accionF"; exit;}	
	
	if(isset($id_fallo)){
		$sqlFallo = "AND id_fallo LIKE '".$id_fallo."' ";
	}else{$sqlFallo = ""; }
	
	if(isset($expediente)){
		$sqlExpediente = "AND expediente LIKE '".$expediente."' ";
	}else{$sqlExpediente = ""; }
	
	$query = "SELECT * FROM ot_fallos ";
	$query.= "WHERE circunscripcion LIKE '".$circunscripcion."' ";
	$query.= "AND instancia LIKE '".$instancia."' ";
	$query.= $sqlExpediente; 
	$query.= $sqlFallo;
	//echo $query; exit;
//EJECUTAR CONSULTA
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$total = $result->RecordCount();
	//echo $total; exit;
	$regs = "";	
	if($total > 0){
		while(!$result->EOF){
			$id = $result->fields['id_fallo'];
			$rel = $result->fields['relacionados']; //echo $rel; exit;
			$fec = $result->fields['fecha'];
			$exp = $result->fields['expediente'];		
			$car = $result->fields['caratula'];
			$mag = $result->fields['magistrados'];
			$tip = $result->fields['tipo'];
			$ori = $result->fields['origen'];		
			$obs = $result->fields['observaciones'];
			//echo $id; exit;
			$reg = armaF($sqlFallo,$accionF,$id,$fec,$exp,$car,$mag,$tip,$ori,$obs,$rel);
			$regs.= $reg;
			
			$result->MoveNext();
		}//while		
	}
	

//CIERRA BD
	$db->Close();
//DEVUELVE RESULTADO
	//if($accionF=="modificar"){
		echo $regs;
	//}
}

//FUNCION ACTUALIZA
if($funcion=="actualizaF"){
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];	
	$alta = date('YmdHis');
	if(isset($caratula)){$caratula=strtoupper($caratula);}
	if(isset($origen)){$origen=strtoupper($origen);}
	if(isset($magistrados)){$magistrados=strtoupper($magistrados);}
	
	if($accionF=="cargar"){
		$query = "INSERT INTO ot_fallos(circunscripcion, instancia, fecha, expediente, caratula, magistrados, tipo, origen, observaciones, alta) ";
		$query.= "VALUES ('$circunscripcion', '$instancia', '$fecha', '$expediente', '$caratula', '$magistrados', '$tipo', '$origen', '$observaciones', '$alta')";  //echo $query; exit;
	}//($accionF=="cargar")
	if($accionF=="modificar"){ 
			$query = "UPDATE ot_fallos SET fecha = '$fecha', ";
			$query.= "expediente = '$expediente', ";
			$query.= "caratula = '$caratula', ";
			$query.= "magistrados = '$magistrados', ";
			$query.= "tipo = '$tipo', ";
			$query.= "origen = '$origen', ";
			$query.= "observaciones = '$observaciones', ";
			$query.= "alta = '$alta' ";
			$query.= "WHERE id_fallo = '$id_fallo'"; //echo $query; exit;
	}//($accionF=="modificar")
		
	if($accionF=="eliminar"){
		$query = "DELETE FROM ot_fallos WHERE id_fallo = '".$id_fallo."' "; //		echo $query; exit;
	}//($accionF=="eliminar")
	

	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
	if($afectados == 1){
		if($accionF=="cargar"){
			//Consultar campor id_fallo
			$query = "SELECT id_fallo FROM ot_fallos WHERE id_fallo = (SELECT MAX(id_fallo) FROM ot_fallos)";
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$id_fallo = $result->fields['id_fallo'];	
		}else{//($accionF=="cargar")
			$id_fallo = "";
		}//($accionF=="cargar")
		
		if(isset($accionS)){
			if($accionS=="eliminar"){
				//eliminar los sumarios asociados al fallo
				$query = "DELETE FROM ot_sumarios WHERE id_fallo = '".$id_fallo."' ";
				$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			}
		}//(isset($accionS)
	}//($afectados == 1)
	
	$db->Close();
	
	echo $afectados."@@".$id_fallo;
}
*/


?>


