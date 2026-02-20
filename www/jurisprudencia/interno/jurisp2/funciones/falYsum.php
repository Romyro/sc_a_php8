<?php
//FALLOS
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include("basicas.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){
	//${$clave} = $valor;
	${$clave} = utf8_decode(trim($valor));
	//echo $clave." = ".$valor."\n";
} //exit;


function links($sumario,$fallo,$ta,$instancia,$circunscripcion){
	//$linkM = '<a href="sumEdita.php?sumario='.$sumario.'&fallo='.$fallo.'&tabla='.$tabla.'">Modificar Sumario</a>';	
	$s="'".$sumario."'";
	$f="'".$fallo."'";
	$t="'".$ta."'";
	$sT=$ta;
	$accionF = "mostrarF";
	$accionS = "borrarS=".$sumario;
	$di = "datosSum.php?accionF=".$accionF;
	$di.= "&accionS=".$accionS;
	//$di.= "&sumario=".$sumario;
	$di.= "&fallo=".$fallo;
	//$di.= "&instancia=".$instancia;
	//$di.= "&circunscripcion=".$circunscripcion;
	//$di.= "&ta=".$ta;
	$di.= "&sTribunal=".$instancia."-".$circunscripcion."-".$ta;
	
	$linkM = '<a href="javascript:modificaSum('.$s.')">Modificar Sumario</a>';
	//$linkB = '<a href="javascript:eliminaSum('.$s.','.$f.','.$tabla.')">Eliminar Sumario</a>';
	$linkB = '<a href="'.$di.'" >Eliminar Sumario</a>'; //echo $linkB; //exit;
	$linkss = "<div align='left' style='padding-right:2%; font-size:70%; '>".$linkM."     -     ".$linkB."</div>";
	return $linkss;
}

function armaNormas($descripcion,$numero,$articulo){
	$n = $descripcion;
	if($numero!= "" AND $numero!="0"){$n.= " - Ley ".$numero." -";}
	if($articulo!="" AND $articulo!="0"){$n.= " Art.: ".$articulo;}
	$resulta = '<span class="normas">'.$n.'</span><br>';
	return $resulta;
}

function armaSumario($sumario,$materia,$thesauro,$voces,$texto){
	if($materia==""){$materia="-";}
	$vo = trim($thesauro);
	if($voces!=""){$vo.= " - ".trim($voces);}
	$texto = trim($texto);
	
	$resulta = '<hr><div id="link"><br>'.strtoupper($materia).'</div><br>';
	$resulta.= '<span class="voces">'.strtoupper($vo).'</span><br>';
	$resulta.= '<span class="eti"  style="font-size:60%;" >Sumario: '.$sumario.'<br></span><br>';
	$resulta.= '<span class="textoS">'.$texto.'</span><br>';
	
	return $resulta;
}

if($funcion=="buscaFS"){
	//accionS, fallo; fecha; expediente; sTribunal
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	
	if(isset($sTribunal)){
		$tri = explode("@@", $sTribunal);
		$instancia = $tri[0];
		if($instancia=="SC1"){$sala = "1";
		}else{
			if($instancia=="SC2"){$sala = "2";}	
		}	
		$circunscripcion = $tri[1];	
		$ta= $tri[2]; //tabla 
		//echo $ta; exit;		
	}else{/*ERROR*/}
	
	if(isset($fallo)){
		$sqlFallo = "AND ".$ta."_fallos.fallo LIKE '".$fallo."' ";
	}else{$sqlFallo="";} //echo $sqlFallo; exit;
	
	if(isset($fecha)){
		$fe = explode("/",$fecha);
		$fecha = $fe[2].$fe[1].$fe[0];
		$sqlFecha = "AND ".$ta."_fallos.fecha = '".$fecha."' ";
	}else{$sqlFecha = ""; } 
	
	if(isset($expediente)){$sqlExpediente = "AND ".$ta."_fallos.expediente LIKE '".$expediente."' ";
	}else{$sqlExpediente="";}
	
	if($ta!="sc"){
		if(isset($sTribunal)){
			$sqlInstancia = "AND ".$ta."_fallos.instancia LIKE '".$instancia."' ";
			$sqlCircunscripcion = "AND ".$ta."_fallos.circunscripcion LIKE '".$circunscripcion."' ";
		}else{
			$sqlInstancia = "";
			$sqlCircunscripcion = "";
		}
		$sqlTribunal = $sqlInstancia.$sqlCircunscripcion;
	}else{//($ta!="sc")
		$sqlInstancia = "";
		$sqlCircunscripcion = "";
		$sqlTribunal = "";
	}//($ta!="sc")
		
	$query = "SELECT * FROM ".$ta."_fallos ";
	$query.= "WHERE ".$ta."_fallos.fallo > 0 ";
	$query.= $sqlFallo;
	$query.= $sqlFecha;
	$query.= $sqlExpediente;
	$query.= $sqlTribunal;
	//echo $query."<br>"; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantF = $result->RecordCount();
	
	if($cantF==1){
		$fallo = $result->fields['fallo'];
		$rel = $result->fields['relacionados'];// echo $rel; exit;
		$fec = $result->fields['fecha']; //date('d/m/Y', strtotime($fecha));
		$exp = $result->fields['expediente'];
		$act = $result->fields['actor'];
		$dem = $result->fields['demandado'];
		$obj = $result->fields['objeto'];
		$mag = $result->fields['magistrados'];
		$ins = $result->fields['instancia'];
		$cir = $result->fields['circunscripcion'];
		$tip = $result->fields['tipo'];
		$lib = $result->fields['libro'];
		$foj = $result->fields['fojas'];
		$eFa = $result->fields['existefallo'];
		$web = $result->fields['web'];
		
		//BUSCAR NOMBRE TRIBUNAL
		switch($ins){
			case "SC": $tri = "SUPREMA CORTE DE JUSTICIA"; break;
			case "SC1": $tri = "SUPREMA CORTE DE JUSTICIA - SALA UNO"; break;
			case "SC2": $tri = "SUPREMA CORTE DE JUSTICIA - SALA DOS"; break;
			default: //CONSULTAR TABLA TRIBUNALES
				$sql = "SELECT * FROM tribunales ";		
				$sql.= "WHERE breve LIKE '".$ins."' ";
				$sql.= "AND circunscripcion LIKE '".$cir."'";
				$res = $db->Execute($sql) or die("Error:  $sql. " . $db->ErrorMsg());
				if($res->RecordCount()==1){
					$juzgado = $res->fields['juzgado']; //echo $juzgado; exit;
					$circ = $res->fields['circ'];
					$tri = $juzgado." - ".$circ; //echo $tri; exit;
					//$tipo_trib = $res->fields['tipo_trib']; //echo $tipo_trib; exit;
				}else{
					$tri= "Error?";
				}//FIN CONSULTA TRIBUNAL				
			break;
		}						
		//BUSCAR SUMARIOS CORRESPONDIENTES
		if($rel!=""){			
			$que = "SELECT * FROM ".$ta."_sumarios, ".$ta."_relaciones ";
			$que.= "WHERE ".$ta."_sumarios.sumario = ".$ta."_relaciones.sumario ";
			$que.= "AND ".$ta."_relaciones.fallo LIKE '".$fallo."' "; 
			$que.= "ORDER BY ".$ta."_sumarios.sumario";//echo $query; exit;
			$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());
			$cantS = $res->RecordCount();
			if($cantS > 0){
				$sonSumarios = "";
				while (!$res->EOF){
					$sumario = $res->fields['sumario'];//echo $sumario; exit;
					$materia = $res->fields['materia'];
					$thesauro = $res->fields['thesauro'];
					$voces = $res->fields['voces'];
					$texto = $res->fields['texto'];				
					$resultadoS = armaSumario($sumario,$materia,$thesauro,$voces,$texto);
					//$links = links($sumario,$fallo,$tabla);
					//$sonSumarios.= $resultadoS."<br>".$links."<br>";			
					
					//BUSCAR REFERENCIAS NORMATIVAS DEL SUMARIO
					$qRef = "SELECT * FROM ".$ta."_referencias ";
					$qRef.= "WHERE sumario LIKE '".$sumario."' ";
					$qRef.= "ORDER BY descripcion, articulo";
					$rRef = $db->Execute($qRef) or die("ERROR en: $qRef." . $db->ErrorMsg());
					$cantRef = $rRef->RecordCount();
					$todas = "";
					if($cantRef > 0){			
						while (!$rRef->EOF){
							$id_norma = $rRef->fields['id'];
							$norma = $rRef->fields['norma'];
							$descripcion = $rRef->fields['descripcion'];
							$numero = $rRef->fields['numero'];
							$articulo = $rRef->fields['articulo'];
							$lasNormas = armaNormas($descripcion,$numero,$articulo);			
							$todas.= $lasNormas;			
							$rRef->MoveNext();
						}//while (!$rRef->EOF)				
						$todas = "<p>Referencias Normativas<br>".$todas."</p><br>";					
					}				
					//FIN BUSCAR REFERENCIAS NORMATIVAS DEL SUMARIO
					
					$links = links($sumario,$fallo,$ta,$instancia,$circunscripcion);
					$sonSumarios.= $resultadoS."<br>".$todas.$links."<br>";									
					$res->MoveNext();
				}//while		
			}			
		}else{//($rel!="")
			$cantS="0";
			$sonSumarios="";
		}//($rel!="")
		//FIN BUSQUEDA DE SUMARIOS CORRESPONDIENTES
	}
	$esFal = esFallo($fallo,$rel,$fec,$exp,$act,$dem,$act,$obj,$mag,$tri,$tip,$lib,$foj,$eFa,$web,$ta); 
	echo utf8_encode($cantF."@@".$esFal."@@".$cantS."@@".$sonSumarios); 
}

if($funcion=="buscaS"){
	//sTribunal, sumario
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$tri = explode("@@", $sTribunal);
	$instancia = $tri[0];
	$alta = date('YmdHis'); 
	if($instancia=="SC1"){$sala = "1";
	}else{
		if($instancia=="SC2"){$sala = "2";
		}else{$sala = "0";}
	}	
	$circunscripcion = $tri[1];	
	$ta= $tri[2];
	
	$query = "SELECT * FROM ".$ta."_sumarios ";
	$query.= "WHERE sumario LIKE '".$sumario."'";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cantS = $result->RecordCount();
	if($cantS==1){
		$mat = $result->fields['materia'];
		$tes = $result->fields['thesauro'];
		$voz = $result->fields['voces'];
		$tex = $result->fields['texto'];
		$fallo = $result->fields['fallo'];
		$elSum = armaSumario($sumario,$mat,$tes,$voz,$tex);
		
	}else{
		$cantS = "";
		$elSum = "";
	}
	echo utf8_encode($cantS."@@".$elSum);
}

if($funcion=="actualizaS"){
	//sTribunal, fallo, materia, tesauro, voces, texto, accion
	$tri = explode("@@", $sTribunal);
	$instancia = $tri[0];
	$alta = date('YmdHis'); 
	if($instancia=="SC1"){$sala = "1";
	}else{
		if($instancia=="SC2"){$sala = "2";
		}else{$sala = "0";}
	}	
	$circunscripcion = $tri[1];	
	$ta= $tri[2];
	
	if($accion=="grabar"){
		$query = "INSERT INTO ".$ta."_sumarios (materia, thesauro, voces, texto, fallo) ";
		$query.= "VALUES ('$materia', '$tesauro', '$voces', '$texto', '$fallo')"; 
	}else{//($accion=="grabar")
		if($accion=="modificar"){
			$query = "UPDATE ".$ta."_sumarios SET materia = '$materia', ";
			$query.= "thesauro = '$tesauro', ";
			$query.= "voces = '$voces', ";
			$query.= "texto = '$texto' ";
			$query.= "WHERE sumario = '$sumario'";
		}//($accion=="modificar")
	}//($accion=="grabar")
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afecS = $db->Affected_Rows(); //(total de filas afectadas por un insert o un delete)
	if($afecS==1){
		if($accion=="grabar"){		
			//CONSULTAR ULTIMO SUMARIO GRABADO
			$query = "SELECT sumario FROM ".$ta."_sumarios ";
			$query.= "WHERE sumario = (SELECT MAX(sumario) FROM ".$ta."_sumarios)"; //echo  $query; exit;
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$sumario = $result->fields['sumario'];	//echo $fallo; exit;
			//FIN CONSULTAR ULTIMO SUMARIO GRABADO
			
			if($sumario!=""){
				//RELACIONAR EN TABLA RELACIONES
				$query = "INSERT INTO ".$ta."_relaciones (fallo, sumario) ";
				$query.= "VALUES ('$fallo', '$sumario')";
				$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
				$relaciona = $db->Affected_Rows(); 
				//FIN RELACIONAR EN TABLA RELACIONES
				
				//AGREGAR SUMARIO AL CAMPO RELACIONADOS TABLA FALLO
				$sql = "SELECT relacionados FROM ".$ta."_fallos ";
				$sql.= "WHERE fallo LIKE '".$fallo."'";
				$res = $db->Execute($sql) or die("Error: $query. ". $db->ErrorMsg());
				if($res->RecordCount()==1){
					$relacionados = $res->fields['relacionados'];
					if($relacionados==""){$relacionados = $sumario;}
					else{$relacionados.="-".$sumario;}
					//AGREGAR NUEVO SUMARIO EN CAMPO RELACIONADOS DE TABLA FALLOS
					$sql = "UPDATE ".$ta."_fallos SET relacionados = '$relacionados' ";
					$sql.= "WHERE ".$ta."_fallos.fallo LIKE '".$fallo."'"; 
					$res = $db->Execute($sql) or die("Error: $query. ". $db->ErrorMsg());
					$modFallos = $db->Affected_Rows(); 
					//FIN AGREGAR NUEVO SUMARIO EN CAMPO RELACIONADOS DE TABLA FALLOS
				}else{$modFallos=="";}
			}else{//($sumario!="")
			}//($sumario!="")		
		}else{//($accion=="grabar")			
			if($accion=="modificar"){
				$relaciona = "";
				$modFallos = "";
			}//($accion=="modificar")
		}//($accion=="grabar")
	}else{//($afecS==1)
	}//($afecS==1)	
	
	echo $accion."@@".$afecS."@@".$sumario."@@".$relaciona."@@".$modFallos;
}

if($funcion=="cargaF"){
	//fecha; expediente; sTribunal
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$tri = explode("@@", $sTribunal);
	$instancia = $tri[0];
	$alta = date('YmdHis'); 
	
	if($instancia=="SC1"){$sala = "1";
	}else{
		if($instancia=="SC2"){$sala = "2";
		}else{$sala = "0";}
	}	
	$circunscripcion = $tri[1];	
	$ta= $tri[2]; //tabla
	//Conocer el último fallo grabado
	$query = "SELECT fallo FROM ".$ta."_fallos ";
	$query.= "WHERE id = (SELECT MAX(id) FROM ".$ta."_fallos)"; //echo  $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$fallo = $result->fields['fallo'];	//echo $fallo; exit;
	//$fallo = trim($fallo);
	//settype($fallo, "int");
	
	$fallo = $fallo +1; //echo $fallo; exit;
	settype($fallo, "string");
	
	$query = "INSERT INTO ".$ta."_fallos (fallo, fecha, expediente, actor, demandado, objeto, ";
	$query.= "magistrados, instancia, ";
	$query.= "circunscripcion, tipo, libro, fojas, alta";
	if($sala=="1" OR $sala=="2"){
		$query.= ", sala)";
	}else{ $query.= ")"; }
	
	$query.= "VALUES ('$fallo', '$fecha', '$expediente', '$actor', '$demandado', '$objeto', ";	
	$query.= "'$magistrados', '$instancia', ";
	$query.= "'$circunscripcion', '$tipo', '$libro', '$fojas', '$alta'";

	if($sala=="1" OR $sala=="2"){
		$query.= ", '$sala')";
	}else{ $query.= ")"; }
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete)
	
	/*if($afectados==1){
		//consulto el campo fallo del nuevo fallo grabado,
		$query = "SELECT fallo FROM ".$ta."_fallos ";
		$query.= "WHERE id = (SELECT MAX(id) FROM ".$ta."_fallos)";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$fallo = $result->fields['fallo'];			
		//GRABAR EN Tabla RELACIONES
		$afecRes=0;
		if($fallo > 0){
			$que = "INSERT INTO ".$ta."_relaciones (fallo, sumario) ";
			$que.= "VALUES ($fallo, '') ";
			$res = $db->Execute($que) or die("ERROR en: $que." .$db->ErrorMsg());
			$afecRes = $db->Affected_Rows();
		}
	}*/
	//echo utf8_encode($afectados."@@".$afecRes."@@".$fallo);
	echo utf8_encode($afectados."@@".$fallo);
}

function esFallo($fallo,$rel,$fec,$exp,$act,$dem,$act,$obj,$mag,$tri,$tip,$lib,$foj,$eFa,$web,$ta){
	$fecha = date('d/m/Y', strtotime($fec));
	$caratula = $act;
	if($dem!=""){
		$caratula.= " ".$dem;
		if($obj!=""){
			$caratula.= " ".$obj;
		}
	}
	$expte = "<span class='expte'>".$exp." - ".strtoupper($caratula)."</span>";
	
	switch($tip){
		case "A": $ti = "Auto"; break;
		case "S": $ti = "Sentencia"; break;		
		case "P": $ti = "Plenario"; break;		
		case "CP": $ti = "Corte en Pleno"; break;		
	}
	
	if($lib!="" AND $lib!= "000" AND $lib!="000"){
		if($foj!="" AND $foj!="000"){
			$ubicacion = "L".$lib."-".$foj;
		}else{$ubicacion = "No Indicada Por El Tribunal de Origen";}
	}else{$ubicacion = "No Indicada Por El Tribunal de Origen";}
	//$link = '<a href="'.$web.'" target="_blank">Ver Fallo</a>';
	
	//if($circ!=""){$circ = " - ".$circ;}
	
	if($eFa=="s" OR $eFa=="v" OR $eFa=="m"){
		$link = "<a href='javascript:abrirFallo(".$fallo.",".$ta.")'>Ver Fallo</a>";
	}else{
		if($eFa=="w"){
			$link = "<a href='".$web."' target='_blank' >Ver Fallo</a>";
		}else{
			if($eFa=="" OR $eFa=="n"){
				$link = "<a href='javascript:gabResolu(".$fallo.",".$ta.")'>Grabar Resolución</a>";
			}
		}
	}
	
	$resulta.= $expte."<br>";
	$resulta.= '<span class="eti">Fecha: </span><span class="dato">'.$fecha;
	$resulta.= '&nbsp;&nbsp;-&nbsp;&nbsp;'.$ti.'</span><br>';
	$resulta.= '<span class="eti">Ubicación: </span><span class="dato">'.$ubicacion."</span><br>";
	$resulta.= '<span class="eti">Magistrados: </span><span class="dato">'.$mag."</span><br>";	
	$resulta.= '<span class="eti">Tribunal:&nbsp;&nbsp;</span><span class="dato">'.$tri.'</span><br>';	
	$resulta.= '<span class="eti">Fallo:&nbsp;&nbsp;</span><span class="dato">'.$fallo.'</span><br>';
	$resulta.= '</p>';
	$resulta.= '<div id="link">'.$link.'</div><br>';
	return $resulta;
}
	
if($funcion=="buscaFal"){
	if(isset($sTribunal)){
		$tri = explode("@@", $sTribunal);
		$instancia = $tri[0];
		if($instancia=="SC1"){$sala = "1";
		}else{
			if($instancia=="SC2"){$sala = "2";}	
		}	
		$circunscripcion = $tri[1];	
		$ta= $tri[2]; //tabla 
		//echo $ta; exit;
		
	}else{echo "ERROR??"; exit;}
	
	if(isset($fallo)){
		$sqlFallo = "AND ".$ta."_fallos.fallo LIKE '".$fallo."' ";
	}else{$sqlFallo="";} //echo $sqlFallo; exit;
	
	if($ta!="sc"){
		if(isset($sTribunal)){
			$sqlInstancia = "AND ".$ta."_fallos.instancia LIKE '".$instancia."' ";
			$sqlCircunscripcion = "AND ".$ta."_fallos.circunscripcion LIKE '".$circunscripcion."' ";
		}else{
			$sqlInstancia = "";
			$sqlCircunscripcion = "";
		}
		$sqlTribunal = $sqlInstancia.$sqlCircunscripcion;
	}else{//($ta!="sc")
		$sqlInstancia = "";
		$sqlCircunscripcion = "";
		$sqlTribunal = "";
	}//($ta!="sc")
		
	$query = "SELECT * FROM ".$ta."_fallos ";
	$query.= "WHERE ".$ta."_fallos.fallo > 0 ";
	$query.= $sqlFallo;
	//$query.= $sqlFecha;
	//$query.= $sqlExpediente;
	//$query.= $sqlTribunal;
	//echo $query."<br>"; //exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantF = $result->RecordCount();
	$fallo = $result->fields['fallo'];
	if($cantF==1){
		$rel = $result->fields['relacionados'];// echo $rel; exit;
		$fec = $result->fields['fecha']; //date('d/m/Y', strtotime($fecha));
		$exp = $result->fields['expediente']; //echo $exp; exit;
		$act = $result->fields['actor'];
		$dem = $result->fields['demandado'];
		$obj = $result->fields['objeto'];
		$mag = $result->fields['magistrados'];
		$ins = $result->fields['instancia'];
		$cir = $result->fields['circunscripcion'];
		$tip = $result->fields['tipo'];
		$lib = $result->fields['libro'];
		$foj = $result->fields['fojas'];
		//$eFa = $result->fields['existefallo'];
		//$web = $result->fields['web'];
		
		//BUSCAR NOMBRE TRIBUNAL
		switch($ins){
			case "SC": $tri = "SUPREMA CORTE DE JUSTICIA"; break;
			case "SC1": $tri = "SUPREMA CORTE DE JUSTICIA - SALA UNO"; break;
			case "SC2": $tri = "SUPREMA CORTE DE JUSTICIA - SALA DOS"; break;
			default: //CONSULTAR TABLA TRIBUNALES
				$sql = "SELECT * FROM tribunales ";		
				$sql.= "WHERE breve LIKE '".$ins."' ";
				$sql.= "AND circunscripcion LIKE '".$cir."'";
				$res = $db->Execute($sql) or die("Error:  $sql. " . $db->ErrorMsg());
				if($res->RecordCount()==1){
					$juzgado = $res->fields['juzgado']; //echo $juzgado; exit;
					$circ = $res->fields['circ'];
					$tri = $juzgado." - ".$circ; //echo $tri; exit;
					//$tipo_trib = $res->fields['tipo_trib']; //echo $tipo_trib; exit;
				}else{
					$tri= "Error?";
				}//FIN CONSULTA TRIBUNAL				
			break;
		}				
	}
	
	$esFal = soloFal($fallo,$rel,$fec,$exp,$act,$dem,$act,$obj,$mag,$tri,$tip,$lib,$foj,$ta);
	echo utf8_encode($esFal); 
}

function soloFal($fallo,$rel,$fec,$exp,$act,$dem,$act,$obj,$mag,$tri,$tip,$lib,$foj,$ta){
	$fecha = date('d/m/Y', strtotime($fec));
	$caratula = $act;
	if($dem!=""){
		$caratula.= " ".$dem;
		if($obj!=""){
			$caratula.= " ".$obj;
		}
	}
	$expte = "<span class='expte'>".$exp." - ".strtoupper($caratula)."</span>";
	
	switch($tip){
		case "A": $ti = "Auto"; break;
		case "S": $ti = "Sentencia"; break;		
		case "P": $ti = "Plenario"; break;		
		case "CP": $ti = "Corte en Pleno"; break;		
	}
	
	if($lib!="" AND $lib!= "000" AND $lib!="000"){
		if($foj!="" AND $foj!="000"){
			$ubicacion = "L".$lib."-".$foj;
		}else{$ubicacion = "No Indicada Por El Tribunal de Origen";}
	}else{$ubicacion = "No Indicada Por El Tribunal de Origen";}
	//$link = '<a href="'.$web.'" target="_blank">Ver Fallo</a>';
	
	//if($circ!=""){$circ = " - ".$circ;}
	
	$resulta = $expte."<br>";
	$resulta.= '<span class="eti">Fecha: </span><span class="dato">'.$fecha;
	$resulta.= '&nbsp;&nbsp;-&nbsp;&nbsp;'.$ti."</span><br>";
	$resulta.= '<span class="eti">Ubicación: </span><span class="dato">'.$ubicacion."</span><br>";
	$resulta.= '<span class="eti">Magistrados: </span><span class="dato">'.$mag."</span><br>";	
	$resulta.= '<span class="eti">Tribunal:&nbsp;&nbsp;</span><span class="dato">'.$tri.'</span><br>';	
	$resulta.= '<span class="eti">Fallo:&nbsp;&nbsp;</span><span class="dato">'.$fallo.'</span><br>';
	$resulta.= '</p>';
	//$resulta.= '<div id="link">'.$link.'</div><br>';
	return $resulta;
}

if($funcion=="relacionFS"){
	if(isset($sTribunal)){
		$tri = explode("@@", $sTribunal);
		$instancia = $tri[0];		
		$circunscripcion = $tri[1];	
		$ta= $tri[2]; 
	}else{echo "ERROR??"; exit;}
	
	if(isset($fallo)){
		$sqlFallo = "AND ".$ta."_fallos.fallo LIKE '".$fallo."' ";
	}else{$sqlFallo = "";}
	
	if(isset($sumario)){
		$sqlSumario = "AND ".$ta."_sumarios.sumario LIKE '".$sumario."' ";
	}else{$sqlSumario = "";} //echo $sqlSumario ; exit;
	
	//VERIFICAR QUE EL SUMARIO NO ESTE YA ENLAZADO
	$query = "SELECT * FROM ".$ta."_fallos, ".$ta."_relaciones, ".$ta."_sumarios ";
	$query.= "WHERE ".$ta."_fallos.fallo = ".$ta."_relaciones.fallo ";
	$query.= "AND ".$ta."_relaciones.sumario = ".$ta."_sumarios.sumario ";
	$query.= $sqlFallo;
	$query.= $sqlSumario; //echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantFS = $result->RecordCount();
	if($cantFS == 0){//no relacionado
		//RELACIONAR EN TABLA RELACIONES
		$query = "INSERT INTO ".$ta."_relaciones (fallo, sumario) ";
		$query.= "VALUES ('$fallo', '$sumario')";
		$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
		$relaciona = $db->Affected_Rows(); 
		//FIN RELACIONAR EN TABLA RELACIONES
		if($relaciona== 1){
			//Consultar campo relaccionado de tabla fallos
			$sql = "SELECT relacionados FROM ".$ta."_fallos ";
			$sql.= "WHERE fallo LIKE '".$fallo."'";
			$res = $db->Execute($sql) or die("Error: $query. ". $db->ErrorMsg());
			if($res->RecordCount()==1){
				$relacionados = $res->fields['relacionados'];
				if($relacionados==""){$relacionados = $sumario;}
				else{$relacionados.="-".$sumario;}
				//AGREGAR NUEVO SUMARIO EN CAMPO RELACIONADOS DE TABLA FALLOS
				$sql = "UPDATE ".$ta."_fallos SET relacionados = '$relacionados' ";
				$sql.= "WHERE ".$ta."_fallos.fallo LIKE '".$fallo."'"; 
				$res = $db->Execute($sql) or die("Error: $query. ". $db->ErrorMsg());
				$modFallos = $db->Affected_Rows(); 
				//FIN AGREGAR NUEVO SUMARIO EN CAMPO RELACIONADOS DE TABLA FALLOS
			}else{//($res->RecordCount()==1)
				$modFallos==0; //echo "ERROR GRAVE"; exit;
			}
		}//($relaciona== 1)
	}else{//($cantFS == 0)
		if($cantFS==1){//($cantFS==1)
			$relaciona=0;
			$modFallos=0;
		}//($cantFS==1)
	}//($cantFS == 0)
	//FIN VERIFICAR QUE EL SUMARIO NO ESTE YA ENLAZADO		
	echo utf8_encode($cantFS."@@".$relaciona."@@".$modFallos);
}

function verF($fallo,$rel,$fec,$exp,$act,$dem,$act,$obj,$mag,$tri,$tip,$lib,$foj,$eFa,$web,$ta){
	$fecha = date('d/m/Y', strtotime($fec));
	$caratula = $act;
	if($dem!=""){
		$caratula.= " ".$dem;
		if($obj!=""){
			$caratula.= " ".$obj;
		}
	}
	$expte = "<span class='expte'>".$exp." - ".strtoupper($caratula)."</span>";
	
	switch($tip){
		case "A": $ti = "Auto"; break;
		case "S": $ti = "Sentencia"; break;		
		case "P": $ti = "Plenario"; break;		
		case "CP": $ti = "Corte en Pleno"; break;		
	}
	
	if($lib!="" AND $lib!= "000" AND $lib!="000"){
		if($foj!="" AND $foj!="000"){
			$ubicacion = "L".$lib."-".$foj;
		}else{$ubicacion = "No Indicada Por El Tribunal de Origen";}
	}else{$ubicacion = "No Indicada Por El Tribunal de Origen";}
	//$link = '<a href="'.$web.'" target="_blank">Ver Fallo</a>';
	
	//if($circ!=""){$circ = " - ".$circ;}
	
	if($eFa=="s" OR $eFa=="v" OR $eFa=="m"){
		$link = "<a href='javascript:abrirFallo(".$fallo.",".$ta.")'>Ver Fallo</a>";
	}else{
		if($eFa=="w"){
			$link = "<a href='".$web."' target='_blank' >Ver Fallo</a>";
		}else{
			if($eFa=="" OR $eFa=="n"){
				$link = "<a href='javascript:gabResolu(".$fallo.",".$ta.")'>Grabar Resolución</a>";
			}
		}
	}
	
	$resulta = '<p>'.$expte."<br>";
	$resulta.= '<span class="eti">Fecha: </span><span class="dato">'.$fecha;
	$resulta.= '&nbsp;&nbsp;-&nbsp;&nbsp;'.$ti."</span><br>";
	$resulta.= '<span class="eti">Ubicación: </span><span class="dato">'.$ubicacion."</span><br>";
	$resulta.= '<span class="eti">Magistrados: </span><span class="dato">'.$mag."</span><br>";	
	$resulta.= '<span class="eti">Tribunal:&nbsp;&nbsp;</span><span class="dato">'.$tri.'</span><br>';	
	$resulta.= '<span class="eti">Fallo:&nbsp;&nbsp;</span><span class="dato">'.$fallo.'</span><br>';
	$resulta.= '</p>';
	//$resulta.= '<div id="link">'.$link.'</div><br>';
	return $resulta;
}

if($funcion=="buscaFRel"){
	//sumario, sTribunal
	$tri = explode("@@", $sTribunal);
	$instancia = $tri[0];
	$circunscripcion = $tri[1];	
	$ta= $tri[2]; 
	$todosF = "";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM ".$ta."_fallos, ".$ta."_relaciones ";
	$query.= "WHERE ".$ta."_fallos.fallo = ".$ta."_relaciones.fallo ";
	$query.= "AND ".$ta."_relaciones.sumario LIKE '".$sumario."' " ; //echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantF = $result->RecordCount();
	if($cantF > 0){
		while (!$result->EOF){
			$fallo = $result->fields['fallo'];
			$rel = $result->fields['relacionados'];
			$fec = $result->fields['fecha']; //date('d/m/Y', strtotime($fecha));
			$exp = $result->fields['expediente'];
			$act = $result->fields['actor'];
			$dem = $result->fields['demandado'];
			$obj = $result->fields['objeto'];
			$mag = $result->fields['magistrados'];
			$ins = $result->fields['instancia'];
			$cir = $result->fields['circunscripcion'];
			$tip = $result->fields['tipo'];
			$lib = $result->fields['libro'];
			$foj = $result->fields['fojas'];
			$eFa = $result->fields['existefallo'];
			$web = $result->fields['web'];
			//BUSCAR NOMBRE DEL TRIBUNAL
			switch($ins){
				case "SC": $tri = "SUPREMA CORTE DE JUSTICIA"; break;
				case "SC1": $tri = "SUPREMA CORTE DE JUSTICIA - SALA UNO"; break;
				case "SC2": $tri = "SUPREMA CORTE DE JUSTICIA - SALA DOS"; break;
				default: 
					//consultar tribunales
					$sql = "SELECT * FROM tribunales ";		
					$sql.= "WHERE breve LIKE '".$ins."' ";
					$sql.= "AND circunscripcion LIKE '".$cir."'";
					$res = $db->Execute($sql) or die("Error:  $sql. " . $db->ErrorMsg());
					if($res->RecordCount()==1){
						$juzgado = $res->fields['juzgado']; //echo $juzgado; exit;
						$circ = $res->fields['circ'];
						$tri = $juzgado." - ".$circ; //echo $tri; exit;
					}else{$tri= "¿Error?";}
					//fin consultar tribunales
				break;
			}//switch($ins)
			//FIN BUSCAR NOMBRE DEL TRIBUNAL
			$esFal = verF($fallo,$rel,$fec,$exp,$act,$dem,$act,$obj,$mag,$tri,$tip,$lib,$foj,$eFa,$web,$ta); 	
			$todosF.= "<hr />".$esFal;
			$result->MoveNext();
		}//while (!$result->EOF)
	}//($cantF > 0)
	echo utf8_encode($cantF."@@".$todosF);
}

if($funcion=="editaS"){
	//sumario, sTribunal
	$tri = explode("@@", $sTribunal);
	$instancia = $tri[0];
	$circunscripcion = $tri[1];	
	$ta= $tri[2]; 
	
	$query = "SELECT * FROM ".$ta."_sumarios WHERE ";
	$query.= "sumario = '".$sumario."'";
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount();// echo $cant; exit;
	
	if($cant==1){		
		$sumario = $result->fields['sumario'];		
		$thesauro = $result->fields['thesauro'];
		$voces = $result->fields['voces'];
		$texto = $result->fields['texto'];
		$fallo = $result->fields['fallo'];		
		$materia = $result->fields['materia'];
	}else{//($cant==1)	
		$materia = "";
		$thesauro = "";
		$voces = "";
		$texto = "";
		$fallo = "";		
	}//($cant==1)
	
	$resultado = "";
	$resultado.= $cant;
	$resultado.= "@@".$materia;
	$resultado.= "@@".$thesauro;
	$resultado.= "@@".$voces;
	$resultado.= "@@".$texto;	
	
	echo utf8_encode($resultado);
}




?>

