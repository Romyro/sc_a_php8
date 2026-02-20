<?php
header('Content-Type: text/html; charset=UTF-8');
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include("ip.php");
include("basicas.php"); 
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){
	//${$clave} = $valor;
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n"; 
} // exit;

if($funcion=="borraF"){
	$ip = getRealIpAddr();
	if($ip==""){
		header('Location: usuario.php');
		exit;
	}
	//fallo, sTribunal
	$tri = explode("@@", $sTribunal);
	$ta = $tri[2];	
	$cantF="";
	$relacionados="";
	//CONSULTAR SUMARIOS RELACIONADOS
	$query = "SELECT relacionados FROM ".$ta."_fallos ";
	$query.= "WHERE fallo LIKE '".$fallo."' "; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cantF = $result->RecordCount();
	if($cantF==1){
		$relacionados = $result->fields['relacionados']; 
		//BORRAR DE TABLA RELACIONES 
		/*
		$queRel = "DELETE FROM ".$ta."_relaciones ";
		$queRel.= "WHERE fallo LIKE '".$fallo."' ";
		$resRel = $db->Execute($queRel) or die("ERROR en: $queRel." . $db->ErrorMsg());
		$afecRel= $db->Affected_Rows(); //(filas afectadas)			
		//FIN BORRAR DE TABLA RELACIONES
		*/
		//BORRAR DE TABLA FALLOS
		$query = "DELETE FROM ".$ta."_fallos WHERE fallo = '".$fallo."' ";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$afecFal = $db->Affected_Rows(); //(filas afectadas)
		//FIN BORRAR DE FALLOS
	}//($cantF==1)
	echo utf8_encode($cantF."@@".$relacionados."@@".$afecRel."@@".$afecFal);
}

if($funcion=="grabaTexto"){
	//texto, sTribunal, fallo, tipo
	//sTribunal, fallo, web
	
	$tri = explode("@@", $sTribunal);
	$instancia = $tri[0];	
	if($instancia=="SC1"){$sala = "1";
	}else{
		if($instancia=="SC2"){$sala = "2";
		}else{$sala = "0";}
	}		
	$circunscripcion = $tri[1];	
	$ta= $tri[2];//echo $ta; exit;
	if(isset($texto)){
		switch($tipo){
			case "3": $ti = "m"; break;
			case "4": $ti = "v"; break;
			case "5": $ti = "s"; break;
		}
		
		$query = "UPDATE ".$ta."_fallos SET existefallo ='$ti', ";
		$query.= "f_completo = '$texto' ";
		$query.= "WHERE fallo = '$fallo'";
	}
	if(isset($web)){
		$query = "UPDATE ".$ta."_fallos SET existefallo ='w', ";
		$query.= "f_completo = '', ";
		$query.= "web = '$web' ";
		$query.= "WHERE fallo = '$fallo'";
	}
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(total de filas afectadas)
	echo $afectados;
}

if($funcion=="modificaF"){
	$ip = getRealIpAddr();
	if($ip==""){
		header('Location: ../usuario.php');
		exit;
	}

	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$tri = explode("@@", $sTribunal);
	$instancia = $tri[0];
	
	if($instancia=="SC1"){$sala = "1";
	}else{
		if($instancia=="SC2"){$sala = "2";
		}else{$sala = "0";}
	}		
	$circunscripcion = $tri[1];	
	$ta= $tri[2]; 
	$actor = normaliza($actor);
	$actor = strtoupper($actor);
	$demandado = normaliza($demandado);
	$demandado = strtoupper($demandado);
	$objeto = normaliza($objeto);
	$objeto = strtoupper($objeto);
	$magistrados=normaliza($magistrados);
	$magistrados=strtoupper($magistrados);
	$query = "UPDATE ".$ta."_fallos SET fecha ='$fecha', ";
	$query.= "expediente = '$expediente', ";
	$query.= "actor = '$actor', ";
	$query.= "demandado = '$demandado', ";
	$query.= "objeto = '$objeto', ";
	$query.= "magistrados = '$magistrados', ";
	$query.= "instancia = '$instancia', ";
	$query.= "circunscripcion = '$circunscripcion', ";
	$query.= "tipo = '$tipo', ";
	$query.= "libro = '$libro', ";
	$query.= "fojas = '$fojas', ";
	$query.= "ip = '$ip' ";
	if($sala=="1" OR $sala=="2"){$query.= ", sala = '$sala'";}
	$query.= " WHERE fallo = '$fallo'";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(total de filas afectadas)
	echo utf8_encode($afectados."@@".$fallo);
}

if($funcion=="verificaFal"){
	//$fecha $expediente $sTribunal
	if(isset($sTribunal)){
		$tri = explode("@@", $sTribunal);
		$instancia = $tri[0]; //echo $instancia; exit;
		$circunscripcion = $tri[1];	
		$ta= $tri[2];	
		
		//if($ta!="sc"){
			$sqlInstancia = "AND instancia LIKE '".$instancia."' ";
			$sqlCircunscripcion = "AND circunscripcion LIKE '".$circunscripcion."' ";
		//}else{
		//	$sqlInstancia = "";
		//	$sqlCircunscripcion = "";
		//}
		
		$sqlTribunal = $sqlInstancia.$sqlCircunscripcion;		
	}else{exit;}
	
	if(isset($fecha)){
		$fe = explode("/",$fecha);
		$fecha = $fe[2].$fe[1].$fe[0];
	}else{exit;} 
	
	$query = "SELECT fallo, fecha, expediente, actor, demandado, objeto ";
	$query.= "FROM ".$ta."_fallos ";
	$query.= "WHERE fecha = '".$fecha."' ";
	$query.= "AND expediente LIKE '".$expediente."' "; 
	$query.= $sqlTribunal; //echo $query; //exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantF = $result->RecordCount();
	$resulta = "";
	//if($cantF == 0){SI SE PUEDE MODIFICAR, no existe uno con misma fecha y expediente}
	//if($cantF > 1){//ERROR GRAVE, NO tendrían que existir más de un fallo con misma fecha y expediente}
	
	if($cantF == 1){//NO SE PUEDE MODIFICAR, ya existe uno con misma fecha y expediente
		$fallo = $result->fields['fallo'];		
		$fec = $result->fields['fecha']; 
		$fec = date('d/m/Y', strtotime($fec));
		$exp = $result->fields['expediente'];
		$act = $result->fields['actor'];
		$dem = $result->fields['demandado'];
		$obj = $result->fields['objeto'];		
		
		//Arma fallo que existe previamente
		$caratula = $act;
		if($dem!=""){$caratula.= " ".$dem;}
		if($obj!=""){$caratula.= " ".$obj;}
		$expte = $exp." - ".strtoupper($caratula);
		$resulta = $expte."@@".$fec."@@".$fallo;
	}//($cantF == 1)	
	
	echo utf8_encode($cantF."@@".$resulta);
}


if($funcion=="buscaF"){
	//accion, fallo; fecha; expediente; sTribunal; 	
	
	//echo "fallo: ".$fallo."<br>";
	//echo "sTribunal: ".$sTribunal."<br>"; exit;
	
	// Parche
	$competencia = "";
	// Fin parche
	
	if(isset($fallo)){
		$sqlFallo = "AND fallo LIKE '".$fallo."' ";
	}else{
		$fallo="";
		$sqlFallo="";
	}

	if(isset($sTribunal)){
		$tri = explode("@@", $sTribunal);
		$instancia = $tri[0];// echo "instancia: ".$instancia; exit;
		if($instancia=="SC1"){$sala = "1"; }
		if($instancia=="SC2"){$sala = "2";}	
		if($instancia=="ORI"){$sala = "%%"; $competencia = "ORI";}	
		$circunscripcion = $tri[1];	
		$ta= $tri[2];	
	}
	
	if(isset($fecha)){
		$fe = explode("/",$fecha);
		$fecha = $fe[2].$fe[1].$fe[0];
		$sqlFecha = "AND fecha = '".$fecha."' ";
	}else{$sqlFecha = ""; } 
	
	if(isset($expediente)){$sqlExpediente = "AND expediente LIKE '".$expediente."' ";
	}else{$sqlExpediente="";}
	
	if($ta!="sc"){
		if(isset($sTribunal)){
			$sqlInstancia = "AND instancia LIKE '".$instancia."' ";
			$sqlCircunscripcion = "AND circunscripcion LIKE '".$circunscripcion."' ";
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
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM ".$ta."_fallos ";
	if($ta==="sc"){
		$query.= "WHERE (sc_fallos.sala LIKE '2' OR sc_fallos.competencia LIKE 'ORI') ";
	}else{$query.= "WHERE id > 0 "; }
	$query.= $sqlFallo;
	$query.= $sqlFecha;
	$query.= $sqlExpediente;
	$query.= $sqlTribunal; //echo $query; exit;
	
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantF = $result->RecordCount(); //echo $cantF; exit;
	$esFallo = "";
	$campos = "";
	$cantS = "";
	$sonSumarios = "";
	$todas="";
	
	if($cantF==0){$fallo=="";}
	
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
			if(isset($result->fields['competencia'])){$comp = $result->fields['competencia'];}	
			else{$comp = "";}
			if(isset($result->fields['permiso'])){$per=$result->fields['permiso'];}	
			else{$per="";}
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
			
			// Parche
				if ($comp != ""){$tri.= " - COMP. ORIGINARIA"; }
			// Fin parche
			
			//FIN BUSCAR NOMBRE DEL TRIBUNAL
			
			if($accion=="editarF"){
				$fec = date('d/m/Y', strtotime($fec));
				$campos = $fec."@@".$exp."@@".$act."@@".$dem."@@".$obj."@@".$mag."@@".$tip."@@".$lib."@@".$foj."@@".$ta;
			}
			
			if($accion=="acotarF"){
				$eFa="1";
				$web="1";
				$esFallo = esFallo($fallo,$rel,$fec,$exp,$act,$dem,$act,$obj,$mag,$tri,$tip,$lib,$foj,$eFa,$web,$ta);
			}
			
			if($accion=="buscarFS" OR $accion=="buscarF" OR $accion=="mostrarF"){
				$esFallo.= esFallo($fallo,$rel,$fec,$exp,$act,$dem,$act,$obj,$mag,$tri,$tip,$lib,$foj,$eFa,$web,$ta);
				
			}			
						
			if($accion=="buscarFS"){
				//BUSCAR SUMARIOS CORRESPONDIENTES
				if($rel!=""){			
					//$que = "SELECT * FROM ".$ta."_sumarios, ".$ta."_relaciones ";
					//$que.= "WHERE ".$ta."_sumarios.sumario = ".$ta."_relaciones.sumario ";
					//$que.= "AND ".$ta."_relaciones.fallo LIKE '".$fallo."' "; 
					//$que.= "ORDER BY ".$ta."_sumarios.sumario"; //echo $query; exit;
					$que = "SELECT * FROM ".$ta."_sumarios WHERE ".$ta."_sumarios.fallo LIKE ".$fallo;
					$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());
					$cantS = $res->RecordCount();
					$sonSumarios = "";
					
					if($cantS > 0){						
						while (!$res->EOF){
							$sumario = $res->fields['sumario'];//echo $sumario; exit;
							$materia = $res->fields['materia'];
							$thesauro = $res->fields['thesauro'];
							$voces = $res->fields['voces'];
							$texto = $res->fields['texto'];		
							$origen = $res->fields['origen'];	
							$resultadoS = armaSumario($sumario,$materia,$thesauro,$voces,$texto);
							if($origen!="1"){$linkS = linkS($sumario,$fallo,$ta); }
							else{$linkS = '<div id="linkS"><b>Sumario cargado por el Tribunal de origen</b>.</div>'; }
							//$sonSumarios.= $resultadoS."<br>".$linkS."<br>";			
							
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
								$todas = '<div id="sonNormas" style="font-size: 80%; margin-top:1%; padding-top:1%;" ><b>Referencias Normativas</b><br>'.$todas.'</div>';					
							}				
							//FIN BUSCAR REFERENCIAS NORMATIVAS DEL SUMARIO
							
							$sonSumarios.= '<div class="esSum" >'.$resultadoS.$todas.$linkS.'</div>';									
							$res->MoveNext();
						}//while		
					}			
				}else{//($rel!="")
					$cantS="0";
					$sonSumarios="";
				}//($rel!="")
				//FIN BUSQUEDA DE SUMARIOS CORRESPONDIENTES				
			}//($accion=="buscarFS")			
			$result->MoveNext();			
		}//while (!$result->EOF)		
	}//($cantF > 0)
	
	switch($accion){
		case "buscarF": echo $cantF."@@".$fallo."@@".$per; break;
		case "buscarFS": echo utf8_encode($cantF."@@".$esFallo."@@".$cantS."@@".$sonSumarios."@@".$per); break;
		case "mostrarF": echo utf8_encode($cantF."@@".$esFallo); break;
		case "editarF": echo utf8_encode($cantF."@@".$campos); break;
		case "acotarF": echo utf8_encode($cantF."@@".$esFallo); break;
	}	

}



if($funcion=="borraResolu"){
	//$fallo $ta, 
	
	$query = "UPDATE ".$ta."_fallos SET existefallo ='n', ";
	$query.= "f_completo = '', ";
	$query.= "web = '' ";
	$query.= "WHERE fallo = '$fallo'";	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(total de filas afectadas)
	echo $afectados;
}


if($funcion=="cargaF"){
	$ip = getRealIpAddr();
	if($ip==""){
		header('Location: ../usuario.php');
		exit;
	}

	//fecha; expediente; sTribunal
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$tri = explode("@@", $sTribunal);
	$instancia = $tri[0];
	$alta = date('YmdHis'); 
	
	/*if($instancia=="SC1"){$sala = "1";
	}else{
		if($instancia=="SC2"){$sala = "2";
			
		}else{$sala = "0";}
	}	*/
	$competencia = "";
	
	if($instancia=="SC1"){ $sala = "1"; }
	if($instancia=="SC2"){ $sala = "2"; }
	if($instancia=="ORI"){
		$sala = "0";
		$competencia = "ORI";
		$instancia = "SC";
	}
	
	$circunscripcion = $tri[1];	
	$ta= $tri[2]; 
	
	//BUSCAR ULTIMO FALLO GRABADO
	$query = "SELECT fallo FROM ".$ta."_fallos ";
	$query.= "WHERE id = (SELECT MAX(id) FROM ".$ta."_fallos)"; //echo  $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$fallo = $result->fields['fallo'];	//echo $fallo; exit;
	//$fallo = trim($fallo);
	//settype($fallo, "int");	
	$fallo = $fallo + 1; 
	//settype($fallo, "string");
	//FIN BUSCAR ULTIMO FALLO GRABADO
	$actor = normaliza($actor);
	$actor = strtoupper($actor);
	$demandado = normaliza($demandado);
	$demandado = strtoupper($demandado);
	$objeto = normaliza($objeto);
	$objeto = strtoupper($objeto);
	$magistrados=normaliza($magistrados);
	$magistrados=strtoupper($magistrados);
	//INSERTAR NUEVO FALLO
	$query = "INSERT INTO ".$ta."_fallos (fallo, fecha, expediente, actor, demandado, objeto, ";
	$query.= "magistrados, instancia, ";
	
	if ( $competencia != "" ) { $query.= "competencia, "; }
	$query.= "circunscripcion, tipo, libro, fojas, alta, ip";
	if($sala=="1" OR $sala=="2"){
		$query.= ", sala)";
	}else{ $query.= ")"; }	
	$query.= "VALUES ('$fallo', '$fecha', '$expediente', '$actor', '$demandado', '$objeto', ";	
	$query.= "'$magistrados', '$instancia', ";	
	if ( $competencia != "" ) { $query.= "'$competencia', "; }
	$query.= "'$circunscripcion', '$tipo', '$libro', '$fojas', '$alta', '$ip' ";
	if($sala=="1" OR $sala=="2"){
		$query.= ", '$sala')";
	}else{ $query.= ")"; }	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(total de filas afectadas)
	//FIN INSERTAR NUEVO FALLO
		
	echo $afectados."@@".$fallo;
}

function esFallo($fallo,$rel,$fec,$exp,$act,$dem,$act,$obj,$mag,$tri,$tip,$lib,$foj,$eFa,$web,$ta){
	$fecha = date('d/m/Y', strtotime($fec));
	$caratula = $act;
	if($dem!=""){$caratula.= " ".$dem;}
	if($obj!=""){$caratula.= " ".$obj;}
	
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
	
	if($eFa!="1" AND $web!="1"){
		if($eFa=="s" OR $eFa=="v" OR $eFa=="m"){
			$f='"'.$fallo.'"';
			$t='"'.$ta.'"';
			$link = "<a href='javascript:abrirFallo(".$f.",".$t.")'>Ver Fallo</a>";
		}else{
			if($eFa=="w"){
				$linkv = "<a href='".$web."' target='_blank' >Ver Fallo - Listas</a>";				
				$linkb = '<a onclick="borraResolu(\''.$fallo.'\',\''.$ta.'\')" href="#" >Elimina Fallo</a>';
				$link = $linkv."&nbsp;&nbsp;&nbsp;".$linkb;
			}else{
				if($eFa=="" OR $eFa=="n"){
					//$d = "cargaTex.php?fallo=".$fallo."&ta=".ta;
					$fa='"'.$fallo.'"';
					$tab='"'.$ta.'"';
					//$link = "<a href='javascript:grabResolu(".$fa.",".$tab.")'>Grabar Resolución</a>";
					$link = '<a href="#" onclick="javascript:grabResolu()" >Grabar Resoluci&oacute;n</a>';
					//$link = '<a href="'.$d.'">Grabar Resolución</a>';
				}
			}
		}
	}else{//($eFa!="1" AND $web!="1")
		$link="";
	}//($eFa!="1" AND $web!="1")
	
	$resulta = "<p>".$expte."<br>";
	$resulta.= '<span class="eti">Fecha: </span><span class="dato">'.$fecha;
	$resulta.= '&nbsp;&nbsp;-&nbsp;&nbsp;'.$ti."</span><br>";
	$resulta.= '<span class="eti">Ubicaci&oacute;n: </span><span class="dato">'.$ubicacion."</span><br>";
	$resulta.= '<span class="eti">Magistrados: </span><span class="dato">'.$mag."</span><br>";	
	$resulta.= '<span class="eti">Tribunal:&nbsp;&nbsp;</span><span class="dato">'.$tri.'</span><br>';	
	$resulta.= '<span class="eti">Fallo:&nbsp;&nbsp;</span><span class="dato">'.$fallo.'</span><br>';
	$resulta.= '</p>';
	$resulta.= '<div class="esLink">'.$link.'</div>';
	return $resulta;
}

function armaSumario($sumario,$materia,$thesauro,$voces,$texto){
	if($materia==""){$materia="-";}
	$vo = "";
	$vo = trim($thesauro);
	if($vo!=""){$vo.= " - "; }
	if($voces!=""){$vo.= trim($voces);}
	$texto = trim($texto);
	
	$resulta = '<div class="mat">'.strtoupper($materia).'</div>';
	$resulta.= '<div class="voz">'.strtoupper($vo).'</div>';
	$resulta.= '<span class="textoS">'.$texto.'</span><br>';
	$resulta.= '<span class="eti" style="font-size:80%;" >Sumario: '.$sumario.'<br></span>';	
	return $resulta;
}

function linkS($sumario,$fallo,$ta){
	$s="'".$sumario."'";
	$f="'".$fallo."'";
	$t="'".$ta."'";
	
	$linkM = '<a href="javascript:modificaSum('.$s.')">Modificar Sumario</a>';
	$linkB = '<a href="javascript:eliminaSum('.$s.','.$f.','.$t.')">Eliminar Sumario</a>';
	$linkS = "<div id='linkS' >".$linkM."     -     ".$linkB."</div>";
	return $linkS;
}

function armaNormas($descripcion,$numero,$articulo){
	$n = $descripcion;
	if($numero!= "" AND $numero!="0"){$n.= " ".$numero." - ";}
	if($articulo!="" AND $articulo!="0"){$n.= " Art.: ".$articulo;}
	$resulta = '<span class="normas">'.$n.'</span><br>';
	return $resulta;
}
?>

