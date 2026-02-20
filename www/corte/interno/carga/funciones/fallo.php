<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include("basicas.php"); 
include('ip.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
}
?>
<?php
if($funcion=="buscaFallo"){
	//fecha; numero; tipo;
	if($id==""){
		$fe = explode("/",$fecha);
		$fecha = $fe[2].$fe[1].$fe[0];	
		//$query = "SELECT * FROM cor_fallos WHERE ";
		$query = "SELECT id, sala FROM cor_fallos WHERE ";
		$query.= "fecha = '".$fecha."' AND ";
		$query.= "expediente = $numero AND ";
		$query.= "tipo LIKE '".$tipo."'"; // echo $query; exit;
		$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
		$id = $result->fields['id'];	
		$sala = $result->fields['sala'];	
		//echo //$fallo = (int)$fallo;
		echo $result->RecordCount()."@".$id."@".$sala;
		//exit;
	}else{//$id==""
		$query = "SELECT * FROM cor_fallos WHERE ";
		$query.= "id = '".$id."'";//echo $query; exit;
		$result = $db->Execute($query) or die("Error in:  $query. " . $db->ErrorMsg());
		if($result->RecordCount()==1){
			//$id = $result->fields['id'];
			//$fallo = $result->fields['fallo'];
			$edicion = "edicion";
			//$encontrados = $result->RecordCount();
			$id = $result->fields['id'];	
			$fecha = $result->fields['fecha'];
			$fecha = date('d/m/Y', strtotime($fecha));				
			$numero = $result->fields['expediente'];
			$caratula = $result->fields['actor'];
			$magistrados = $result->fields['magistrados'];
			$sala = $result->fields['sala'];
			$libro = $result->fields['libro'];
			$fojas = $result->fields['fojas'];
			$tipo = $result->fields['tipo'];
			$observaciones = $result->fields['observaciones'];
			
			$registro = $edicion."@";
			$registro.= $id."@";
			$registro.= $fecha."@";
			$registro.= $numero."@";
			$registro.= $caratula."@";
			$registro.= $magistrados."@";
			$registro.= $sala."@";
			$registro.= $libro."@";
			$registro.= $fojas."@";
			$registro.= $tipo."@";					
			$registro.= $observaciones;
			echo utf8_encode($registro);			
		}else{echo "";}
	}//$id==""
}

if($funcion=="grabaFallo"){
	//fecha tipo numero caratula magistrados sala libro fojas
	$ip = getRealIpAddr();
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$alta = date('YmdHis');
	//calcular nº de fallo que correspondería;
	$query = "SELECT fallo FROM cor_fallos ";
	$query.= "WHERE fallo = (SELECT MAX(fallo) FROM cor_fallos)";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$fallo = $result->fields['fallo'];	
	$fallo = (int)$fallo;
	$fallo= $fallo + 1;
	//echo $fallo;
	$query = "INSERT INTO cor_fallos (fecha, fallo, tipo, expediente, actor, magistrados, sala, libro, fojas, ";	
	if(isset($observaciones)){$query.= "observaciones, "; }
	$query.= "alta) ";
	
	$query.= "VALUES ('$fecha', '$fallo', '$tipo', '$numero', '$caratula', '$magistrados', '$sala', '$libro', '$fojas', ";
	if(isset($observaciones)){$query.= "'$observaciones', "; }
	$query.= "'$alta') ";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
	if($afectados == 1){
		//consultar campo id
		$query = "SELECT id FROM cor_fallos WHERE id = (SELECT MAX(id) FROM cor_fallos)";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$id = $result->fields['id'];	
	}
	echo $afectados."@".$id;
	
}

if($funcion=="muestraFallo"){
	//funcion id
	$query = "SELECT * FROM cor_fallos WHERE id = '".$id."'";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	
	$id = $result->fields['id'];
	$fallo = $result->fields['fallo'];
	$fecha = $result->fields['fecha'];
	$fecha = date('d/m/Y', strtotime($fecha));	
	$numero = $result->fields['expediente'];
	$magistrados = $result->fields['magistrados'];
	$caratula = $result->fields['actor'];
	$sala = $result->fields['sala'];
	$libro = $result->fields['libro'];
	$fojas = $result->fields['fojas'];
	$tipo = $result->fields['tipo'];
	$observaciones = $result->fields['observaciones'];
	$registro = formaFallo($id,$fallo,$fecha,$numero,$caratula,$magistrados,$caratula,$sala,$libro,$fojas,$tipo,$observaciones);	
	echo utf8_encode($registro);
}

function formaFallo($id,$fallo,$fecha,$numero,$caratula,$magistrados,$caratula,$sala,$libro,$fojas,$tipo,$observaciones){
	$expediente = "<span class='respu'>".$numero." - ".$caratula."</span><br>";	
	$fecha = "<span class='eti'>Fecha: </span><span class='respu'>".$fecha." - </span>";
	$ubicacion = "<span class='eti'>Ubicación: </span><span class='respu'>".$libro."-".$fojas."</span>";
	$magistrados = "<span class='eti'>Magistrados: </span><span class='respu'>".$magistrados."</span><br>";
	$sala = "Sala: ".$sala;
	switch($tipo){
		case "S": $ti = "<span class='respu'>SENTENCIA - ".$sala."</span><br>"; break;
		case "A": $ti = "<span class='respu'>AUTO - ".$sala."</span><br>"; break;
		case "CP": $ti = "<span class='respu'>CORTE EN PLENO</span><br>"; break;
		case "P": $ti = "<span class='respu'>PLENARIO</span><br>"; break;
		default: $ti = "";
	}
	if($observaciones!=""){$observaciones = "<br><span class='eti'>Observaciones: </span> <span class='respu'>".$observaciones."</span><br>"; }
	$fallo = $expediente.$fecha.$ti.$magistrados.$ubicacion.$observaciones;
	
	return $fallo;
}

if($funcion=="valModFal"){
	/*if($fecha1==$fecha2){echo "f1=f2";}
	else{echo " f1#f2";}
	if($numero1==$numero2){echo " n1=n2";}
	else{echo " n1#n2";}
	if($tipo1==$tipo2){echo " t1=t2";}
	else{echo " t1#t2";}
	*/
	if(($fecha1==$fecha2) AND ($tipo1==$tipo2) AND ($numero1==$numero2)){
		echo "0";
	}else{
		$fe1 = explode("/",$fecha1);
		$fecha1 = $fe1[2].$fe1[1].$fe1[0];			
		$query = "SELECT * FROM cor_fallos WHERE ";
		$query.= "fecha = '".$fecha1."' AND ";
		$query.= "expediente = $numero1 AND ";
		$query.= "tipo LIKE '".$tipo1."'"; // echo $query; //exit;
		$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
		$cant = $result->RecordCount();
		//$id = $result->fields['id'];	
		//echo //$fallo = (int)$fallo;
		echo $cant;
	}
}

if($funcion=="modFal"){
	//id; fecha; tipo; numero; caratula; magistrados; sala; libro; fojas
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];			
	$query = "UPDATE cor_fallos SET fecha = '$fecha',
									tipo = '$tipo',
	                                expediente = '$numero',
									actor = '$caratula',
									magistrados = '$magistrados',
									sala = '$sala',
									libro = '$libro', ";
	if(isset($observaciones)){$query.= "observaciones ='$observaciones', "; }								
	$query.= "fojas = '$fojas' ";									  
	$query.="WHERE id = '$id'";
	//echo "\n".$query."\n";	exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows(); 
	//Si afectados=0 es porque el usuario no ha modificado los datos preexistentes
	echo $afectados;	
}	
	
if($funcion=="incluyeSum"){
	//id, sumario
	//traer el contenido del campo relacionados correspondiente al fallo
	$query = "SELECT relacionados FROM cor_fallos ";
	$query.= "WHERE id = '$id'";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	if($result->RecordCount()==1){
		$relacionados = $result->fields['relacionados'];
		if($relacionados==""){$relacionados = $sumario;			
		}else{$relacionados .= "-".$sumario;}
		$query = "UPDATE cor_fallos SET relacionados = '$relacionados' ";
		$query.="WHERE id = '$id'";
		//echo $query; exit;
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
		$afectados = $db->Affected_Rows(); 
		echo $afectados;
	}else{//($result->RecordCount()==1)
		echo "";
	}
}
if($funcion=="buscaRelacion"){	
	// id;
	$query = "SELECT relacionados FROM cor_fallos ";
	$query.= "WHERE id = '$id'";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	if($result->RecordCount()==1){
		//ver contenido de relacionados
		$relacionados = $result->fields['relacionados'];
		if($relacionados==""){
			//borrar directamente
			$query = "DELETE FROM cor_fallos WHERE id = '".$id."'";
			$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
			$registros = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete ) 
		}else{//($relacionados=="")
			$registros = 2;
		}//($relacionados=="")		
	}else{//($result->RecordCount()==1)
		$registros = 0;
	}////($result->RecordCount()==1)
	echo $registros;
}


$db->Close();

?>

