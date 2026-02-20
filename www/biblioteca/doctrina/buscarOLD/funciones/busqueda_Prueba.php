<?php
include("../../adodb/adodb.inc.php"); 
include("../../adodb/adodb-pager.inc.php");
include('../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>
<?php

foreach($_POST AS $clave => $valor) {
	//${$clave} = $valor;
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
//exit;
?>
<?php

if($funcion=="nada"){echo ""; }

// *************************************************************
// SIGUIENTES
// *************************************************************
if($funcion=="siguientes"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = trim($query); //echo $query."<br>"; exit;
	$trans = array("\\" => "");
	$query =  strtr($query, $trans); 
	$i=$desde; 
	$result = $db->SelectLimit($query, $mostrar, $desde) or die("Error:  $query. " . $db->ErrorMsg());	
	$cant = $result->RecordCount(); //echo $mostrar; exit;
	//$c = $cant;	
	if($cant>0){
		// Vectorizar el/los dato/s a buscar: sirve para resaltar
		$datos = explode(" ",$dato); 
		// Recuperar Datos		
		while(!$result->EOF){		
		  $mfn = $result->fields['mfn']; //echo $mfn.'<br>'; 
		  $inventario = $result->fields['inventario']; //echo $inventario.'<br>'; 
		  $autor = $result->fields['autor']; 
		  $titulo = $result->fields['titulo']; 
		  $editorial = $result->fields['editorial'];
		  $aaaa = $result->fields['aaaa'];
		  $observaciones = $result->fields['observaciones'];
		  $tomo = $result->fields['tomo'];
		  $revista = $result->fields['revista']; 		
		  $ubicacion = $result->fields['ubicacion']; //echo $ubicacion; exit;
		  $tema_referencia = $result->fields['tema_referencia']; 
		  $pagina = $result->fields['pagina']; // echo $pagina; exit;
		  $paginas = $result->fields['paginas']; //echo $paginas; exit;
		  $observacion = $result->fields['observacion'];
		  $edicion = $result->fields['edicion'];
		  $isbn = $result->fields['isbn'];
		  //$origen = $result->fields['origen'];
		  //$valor = $result-> fields['valor'];		
		  $estado = $result-> fields['estado'];	
		  $repetido = $result->fields['repetido']; $repetido = strtolower($repetido); //echo $repetido; exit;
		  $relaciona_a = $result->fields['relaciona_a'];
// ******************************************************************
// DUPLICADOS	
// ******************************************************************
		  $inventarioD="";  $vmfs=""; $duplicados="";
		  // Buscar mfn mínimo de ese inventario
		  $queryD = "SELECT mfn, inventario, repetido, relaciona_a  FROM unidades ";
		  $queryD.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
		  $queryD.= "WHERE inventario LIKE '".$inventario."') "; 
		  $resultD = $db->Execute($queryD) or die("Error: $queryD. " . $db->ErrorMsg());				
		  $inventarioD = $resultD->fields['inventario']; 
		  $repetidoD = $resultD->fields['repetido']; $repetidoD = strtolower($repetidoD);
		  $repD = $repetidoD;
		  $relacionaD = $resultD->fields['relaciona_a'];
		  $relD = $relacionaD;
		  
		  if($repetidoD=="s" OR $relacionaD > 0){//echo "repetidoD: ".$repetidoD." relacionaD: ".$relacionaD; exit;  	
			$continua="si"; 			
		  	do{//Recorrer hacia abajo
				$queD = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$queD.= "WHERE inventario LIKE '".$relD."' ";		 //echo $que; exit;
				$resD = $db->Execute($queD) or die("Error: $queD. " . $db->ErrorMsg());								
				$mfnD = $resD->fields['mfn'];
				$invD = $resD->fields['inventario'];
				$repD = $resD->fields['repetido']; $repD = strtolower($repD);
				$relD = $resD->fields['relaciona_a'];				
				if($invD=="0" OR $invD==""){$invD=""; }
				else{
					if($vmfs==""){$vmfs = $mfnD; }
					else{$vmfs.= " ".$mfnD; }
				}				
				if($repD=="s" OR $relD > 0){$continua = "si";}
				else{$continua = "no"; } 									
			  }while($continua=="si");			  
		  }//($repetidoD=="s" OR $relacionaD > 0)	  	  
		  
		  if($repetidoD=="s" OR $relacionaD > 0){
			$continua="si"; 			
		  	do{// Recorrer hacia arriba
				$queD = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$queD.= "WHERE relaciona_a LIKE '".$inventarioD."' "; 
				$resD = $db->Execute($queD) or die("Error: $queD. " . $db->ErrorMsg());								
				$mfnD = $resD->fields['mfn'];
				$inventarioD = $resD->fields['inventario'];
				$repD = $resD->fields['repetido']; $repD = strtolower($repD);
				$relD = $resD->fields['relaciona_a'];					
				if($inventarioD=="0" OR $inventarioD==""){$inventarioD=""; }
				else{
					if($vmfs==""){$vmfs = $mfnD; }
					else{$vmfs.= " ".$mfnD; }
				}				
				if($repD=="s" OR $relD > 0){$continua = "si";}
				else{$continua = "no"; } 											
			}while($continua=="si");			  
		  }//($repetidoD=="s" OR $relacionaD > 0)		  
		
		  if($repetidoD=="s" OR $relacionaD > 0){//echo "repetidoD: ".$repetidoD." relacionaD: ".$relacionaD; exit;  	
			  $vmfs = trim($vmfs);
			  $v_mf = explode(" ",$vmfs);
			  $count = count($v_mf);
			  //foreach ($v_mf as $key => $val){echo "v_mf[" . $key . "] = " . $val . "\n"; } exit;
			  
			  for($j=0;$j<$count;$j++){
				$mfnD = $v_mf[$j];
				if($mfnD!=$mfn){
					$queD = "SELECT inventario, estado, ubicacion FROM unidades ";
					$queD.= "WHERE mfn LIKE '".$mfnD."' ";
					$resD = $db->Execute($queD) or die("Error:  $que. " . $db->ErrorMsg());
					$invD = $resD->fields['inventario'];
					$estD = $resD->fields['estado'];
					$ubiD = $resD->fields['ubicacion'];
					$duplicado = linkDuplicado($invD,$mfnD,$estD,$ubiD);
					$duplicados.= $duplicado;
				}
			  }//end for  			  
			}//($repetido=="s" OR $relaciona_a > 0)
// FIN Duplicados				

// ******************************************************************
// ESTADO UNIDAD
// Cdo. se da de baja o prestamo cbia el estado de todos los 
// registros que pertenecen a ese inventario, ergo NO HACE FALTA
// otra consulta en la tabla unidades SI en las tablas 
// uni_bajas o uni_prestamos
// ******************************************************************
			$elEstado = "";
			
			if($estado=="b"){				
				$queryE = "SELECT id_baja, motivo, baja FROM uni_bajas ";
				$queryE.= "WHERE inventario LIKE '".$inventario."' "; //echo $queryE; exit;
				$resE = $db->_Execute($queryE) or die("Error: $queryE. " . $db->ErrorMsg());	
				$canE= $resE->RecordCount();
				if($canE==1){
					$elEstado.= '<b class="rojo">BAJA: </b>';
					$id_baja = $resE-> fields['id_baja'];
					$motivo = $resE-> fields['motivo']; $motivo = trim($motivo);
					$baja = $resE-> fields['baja']; 		
					
					if($baja!='0000-00-00 00:00:00'){
						$baja = date("d/m/Y H:i:s", strtotime($baja));
						$elEstado.= "el ".$baja." ";						
					}					
					
					if($motivo!=""){
						$motivo = strtoupper($motivo);
						$elEstado.= "por ".$motivo." ";												
					}				
				}else{
					$elEstado.='ERROR al leer el Estado. Tabla unidades campo estado = "b" ';
					$elEstado.='Tabla uni_bajas no existe el registro correspondiente al inventario';
				}
			}
// FIN Estado Unidad
  
// ******************************************************************
// DATOS UNIDAD
// ******************************************************************
		   $queryU = "SELECT * FROM unidades ";
		   $queryU.= "WHERE mfn NOT LIKE '".$mfn."' ";
		   $queryU.= "AND mfn=(SELECT MIN(mfn) FROM unidades ";
		   $queryU.= "WHERE inventario LIKE '".$inventario."') "; 			
		   $resU = $db->_Execute($queryU) or die("Error: $queryU. " . $db->ErrorMsg());			
		   $canU= $resU->RecordCount();  //echo $canU; exit;						
		   if($canU==1){// Al menos dos registros con el mismo inventario		
				$unidad = armaU($campo,$resU,$datos,$duplicados,$elEstado);
		   }else{//($canU==1) 
				//Es un registro unico con ese número de inventario				
				if($canU == 0){$unidad = armaU($campo,$result,$datos,$duplicados,$elEstado); }
		   }				
// FIN Datos Unidad

// ******************************************************************		  
// BUSCAR TODO: AUTOR, TEMA, TITULO
// ******************************************************************
			if($campo!="inventario" AND $campo!="ubicacion"){
				$i++;
				$navega = '<div class="navega">';
				$navega.= 'Resultado:&nbsp;'.$i.'&nbsp;de&nbsp;'.$total;
				$navega.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
				$navega.= '<a href="#navigation" title="Subir">Subir</a>';
				$navega.= '</div>';
				$navega.= '<div class="dato">&nbsp;&nbsp;</div>';
				if($ubicacion!="R" AND $ubicacion!="R." AND $ubicacion > 0){$respuesta=""; }
				else{
					$respuesta = armaR($titulo,$tema_referencia,$autor,$pagina,$datos); 
					$respuesta.= '<div class="dato">&nbsp;&nbsp;</div>';
				}				
				$unidades.= $navega.$respuesta.$unidad; 
			}
// FIN Buscar Todo: Autor, Tema, Título

// ******************************************************************		  
// BUSCAR POR INVENTARIO O UBICACION  
// ******************************************************************
			if($campo=="inventario" OR $campo=="ubicacion"){
				// Buscar Temario
				$temario="";
			  	$queT = "SELECT mfn, autor, titulo, observaciones, tema_referencia, pagina FROM unidades ";
			  	$queT.= "WHERE inventario LIKE '".$inventario."' ";
			  	$queT.= "AND mfn>(SELECT MIN(mfn) FROM unidades WHERE inventario LIKE '".$inventario."') ";
			  	$queT.= "ORDER BY pagina ASC ";   
			 	$resT = $db->Execute($queT) or die("Error: $queT. " . $db->ErrorMsg());
			  	$canT= $resT->RecordCount(); // echo $canT; exit;
			  	if($canT > 0){$temario = armaT($resT,$canT);}
				$unidades.= $unidad.$temario; 
				$total = 1;
			}//($campo=="inventario" OR $campo=="ubicacion")
//FIN Buscar por inventario o ubicacion
		  $result->MoveNext();		
		}//while(!$result->EOF)
//FIN Consultar todos los datos
	}else{//if($cant>0)
		$unidades = '<div class="dato">&nbsp;&nbsp;</div>';
		$unidades.= '<div class="dato"><b>No Existen Coincidencias<b></div>';
		$unidades.= '<div class="dato">&nbsp;&nbsp;</div>';
	}//if($cant>0)
	
	$db->Close(); 	
	$mostrados = $cant + $desde;
	echo utf8_encode($unidades."@@".$query."@@".$total."@@".$mostrados); 
}

// *************************************************************
// BUSCAR
// *************************************************************
if($funcion=="buscar"){
    $unidad=""; $i=0; $navega=""; $unidades=""; $respuesta=""; 
    
	$query = "SELECT * FROM unidades "; //echo $query; exit;
			
	if($campo!="inventario" AND $campo!="ubicacion"){
		$q = separar($dato,$campo);
	}	
	if($desde!="1936"){
		$queryA = " AND inventario IN (SELECT inventario ";
		$queryA.= "FROM unidades WHERE aaaa >= '".$desde."') ";	
	}else{$queryA = ""; }
//Armar query
	switch($campo){
		case "inventario": //buscar los datos de la unidad
			$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
			$query.= "WHERE inventario LIKE '".$dato."') "; break;		
		case "ubicacion":
			//$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
			$query.= "WHERE (ubicacion LIKE '".$dato.".') "; 
			$query.= "OR (ubicacion LIKE '".$dato."') "; break;		
		case "autor":	
			$query.= $q;
			$query.= $queryA;
			$query.= " ORDER BY inventario DESC "; 			
			break;		
		case "titulo":	
			$query.= $q; 
			$query.= $queryA;  
			$query.= " ORDER BY inventario DESC "; break;					
		case "tema":	
			$query.= $q; 
			$query.= $queryA;  
			$query.= " ORDER BY inventario DESC "; break;			
		case "todo": //autor, titulo, tema		
			$query.= $q; 
			$query.= $queryA;  
			$query.= " ORDER BY inventario DESC "; break;			
	} //echo $query; exit;		
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$r = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
	$total = $r->RecordCount(); //echo $total; exit;
	// get 5 rows, starting from row 0
	$result = $db->SelectLimit($query, $mostrar, 0) or die("Error:  $query. " . $db->ErrorMsg());	
	$cant = $result->RecordCount(); //echo $mostrar; exit;
	//$c = $cant;	
	//echo $cant; exit;
	if($cant>0){
		// Vectorizar el/los dato/s a buscar: sirve para resaltar
		$datos = explode(" ",$dato); 
		// Recuperar Datos		
		while(!$result->EOF){		
		  $mfn = $result->fields['mfn']; //echo $mfn.'<br>'; 
		  $inventario = $result->fields['inventario']; //echo $inventario.'<br>'; 
		  $autor = $result->fields['autor']; 
		  $titulo = $result->fields['titulo']; 
		  $editorial = $result->fields['editorial'];
		  $aaaa = $result->fields['aaaa'];
		  $observaciones = $result->fields['observaciones'];
		  $tomo = $result->fields['tomo'];
		  $revista = $result->fields['revista']; 		
		  $ubicacion = $result->fields['ubicacion']; //echo $ubicacion; exit;
		  $tema_referencia = $result->fields['tema_referencia']; 
		  $pagina = $result->fields['pagina']; // echo $pagina; exit;
		  $paginas = $result->fields['paginas']; //echo $paginas; exit;
		  $observacion = $result->fields['observacion'];
		  $edicion = $result->fields['edicion'];
		  $isbn = $result->fields['isbn'];
		  //$origen = $result->fields['origen'];
		  //$valor = $result-> fields['valor'];		
		  $estado = $result-> fields['estado'];	
		  $repetido = $result->fields['repetido']; $repetido = strtolower($repetido); //echo $repetido; exit;
		  $relaciona_a = $result->fields['relaciona_a'];
		  
// ******************************************************************
// DUPLICADOS	
// ******************************************************************
		  $inventarioD="";  $vmfs=""; $duplicados="";
		  // Buscar mfn mínimo de ese inventario
		  $queryD = "SELECT mfn, inventario, repetido, relaciona_a  FROM unidades ";
		  $queryD.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
		  $queryD.= "WHERE inventario LIKE '".$inventario."') "; 
		  $resultD = $db->Execute($queryD) or die("Error: $queryD. " . $db->ErrorMsg());				
		  $inventarioD = $resultD->fields['inventario']; 
		  $repetidoD = $resultD->fields['repetido']; $repetidoD = strtolower($repetidoD);
		  $repD = $repetidoD;
		  $relacionaD = $resultD->fields['relaciona_a'];
		  $relD = $relacionaD;
		  
		  if($repetidoD=="s" OR $relacionaD > 0){//echo "repetidoD: ".$repetidoD." relacionaD: ".$relacionaD; exit;  	
			$continua="si"; 			
		  	do{//Recorrer hacia abajo
				$queD = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$queD.= "WHERE inventario LIKE '".$relD."' ";		 //echo $que; exit;
				$resD = $db->Execute($queD) or die("Error: $queD. " . $db->ErrorMsg());								
				$mfnD = $resD->fields['mfn'];
				$invD = $resD->fields['inventario'];
				$repD = $resD->fields['repetido']; $repD = strtolower($repD);
				$relD = $resD->fields['relaciona_a'];				
				if($invD=="0" OR $invD==""){$invD=""; }
				else{
					if($vmfs==""){$vmfs = $mfnD; }
					else{$vmfs.= " ".$mfnD; }
				}				
				if($repD=="s" OR $relD > 0){$continua = "si";}
				else{$continua = "no"; } 									
			  }while($continua=="si");			  
		  }//($repetidoD=="s" OR $relacionaD > 0)	  	  
		  
		  if($repetidoD=="s" OR $relacionaD > 0){
			$continua="si"; 			
		  	do{// Recorrer hacia arriba
				$queD = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$queD.= "WHERE relaciona_a LIKE '".$inventarioD."' "; 
				$resD = $db->Execute($queD) or die("Error: $queD. " . $db->ErrorMsg());								
				$mfnD = $resD->fields['mfn'];
				$inventarioD = $resD->fields['inventario'];
				$repD = $resD->fields['repetido']; $repD = strtolower($repD);
				$relD = $resD->fields['relaciona_a'];					
				if($inventarioD=="0" OR $inventarioD==""){$inventarioD=""; }
				else{
					if($vmfs==""){$vmfs = $mfnD; }
					else{$vmfs.= " ".$mfnD; }
				}				
				if($repD=="s" OR $relD > 0){$continua = "si";}
				else{$continua = "no"; } 											
			}while($continua=="si");			  
		  }//($repetidoD=="s" OR $relacionaD > 0)		  
		
		  if($repetidoD=="s" OR $relacionaD > 0){//echo "repetidoD: ".$repetidoD." relacionaD: ".$relacionaD; exit;  	
			  $vmfs = trim($vmfs);
			  $v_mf = explode(" ",$vmfs);
			  $count = count($v_mf);
			  //foreach ($v_mf as $key => $val){echo "v_mf[" . $key . "] = " . $val . "\n"; } exit;
			  
			  for($j=0;$j<$count;$j++){
				$mfnD = $v_mf[$j];
				if($mfnD!=$mfn){
					$queD = "SELECT inventario, estado, ubicacion FROM unidades ";
					$queD.= "WHERE mfn LIKE '".$mfnD."' ";
					$resD = $db->Execute($queD) or die("Error:  $que. " . $db->ErrorMsg());
					$invD = $resD->fields['inventario'];
					$estD = $resD->fields['estado'];
					$ubiD = $resD->fields['ubicacion'];
					$duplicado = linkDuplicado($invD,$mfnD,$estD,$ubiD);
					$duplicados.= $duplicado;
				}
			  }//end for  			  
			}//($repetido=="s" OR $relaciona_a > 0)
// FIN Duplicados				

// ******************************************************************
// ESTADO UNIDAD
// Cdo. se da de baja o prestamo cbia el estado de todos los 
// registros que pertenecen a ese inventario, ergo NO HACE FALTA
// otra consulta en la tabla unidades SI en las tablas 
// uni_bajas o uni_prestamos
// ******************************************************************
			$elEstado="";
			if($estado=="b"){				
				$queryE = "SELECT id_baja, motivo, baja FROM uni_bajas ";
				$queryE.= "WHERE inventario LIKE '".$inventario."' ";
				$resE = $db->_Execute($queryE) or die("Error: $queryE. " . $db->ErrorMsg());	
				$canE= $resE->RecordCount();
				if($canE==1){
					$elEstado.= '<b class="rojo">BAJA:</b> ';
					$id_baja = $resE-> fields['id_baja'];
					$motivo = $resE-> fields['motivo']; $motivo = trim($motivo);
					$baja = $resE-> fields['baja']; 		
					
					if($baja!='0000-00-00 00:00:00'){
						$baja = date("d/m/Y H:i:s", strtotime($baja));
						$elEstado.= $baja.". ";						
					}					
					
					if($motivo!=""){
						$motivo = strtolower($motivo);
						$motivo = ucwords($motivo);
						$elEstado.= $motivo.". ";												
					}				
				}else{
					$elEstado.='ERROR al leer el Estado. Tabla unidades campo estado = "b" ';
					$elEstado.='Tabla uni_bajas no existe el registro correspondiente al inventario';
				}
			}
// FIN Estado Unidad
		  
// ******************************************************************
// DATOS UNIDAD
// ******************************************************************
		   $queryU = "SELECT * FROM unidades ";
		   $queryU.= "WHERE mfn NOT LIKE '".$mfn."' ";
		   $queryU.= "AND mfn=(SELECT MIN(mfn) FROM unidades ";
		   $queryU.= "WHERE inventario LIKE '".$inventario."') "; 			
		   $resU = $db->_Execute($queryU) or die("Error: $queryU. " . $db->ErrorMsg());			
		   $canU= $resU->RecordCount();  //echo $canU; exit;						
		   if($canU==1){// Al menos dos registros con el mismo inventario		
				$unidad = armaU($campo,$resU,$datos,$duplicados,$elEstado);
		   }else{//($canU==1) 
				//Es un registro unico con ese número de inventario				
				if($canU == 0){$unidad = armaU($campo,$result,$datos,$duplicados,$elEstado); }
		   }				
// FIN Datos Unidad

// ******************************************************************		  
// BUSCAR TODO: AUTOR, TEMA, TITULO
// ******************************************************************
			if($campo!="inventario" AND $campo!="ubicacion"){
				$i++;
				$navega = '<div class="navega">';
				$navega.= 'Resultado:&nbsp;'.$i.'&nbsp;de&nbsp;'.$total;
				$navega.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
				$navega.= '<a href="#navigation" title="Subir">Subir</a>';
				$navega.= '</div>';
				$navega.= '<div class="dato">&nbsp;&nbsp;</div>';
				
				if($ubicacion!="R" AND $ubicacion!="R." AND $ubicacion > 0){$respuesta=""; }
				else{
					$respuesta = armaR($titulo,$tema_referencia,$autor,$pagina,$datos); 
					$respuesta.= '<div class="dato">&nbsp;&nbsp;</div>';
				}				
				
				$unidades.= $navega.$respuesta.$unidad; 
			}
// FIN Buscar Todo: Autor, Tema, Título

// ******************************************************************		  
// BUSCAR POR UBICACION
// ******************************************************************
			if($campo=="ubicacion"){
				$i++;
				$navega = '<div class="navega">';
				$navega.= 'Resultado:&nbsp;'.$i.'&nbsp;de&nbsp;'.$total;
				$navega.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
				$navega.= '<a href="#navigation" title="Subir">Subir</a>';
				$navega.= '</div>';
				$navega.= '<div class="dato">&nbsp;&nbsp;</div>';
				//$respuesta = armaR($titulo,$tema_referencia,$autor,$pagina,$datos);
				//$respuesta.= '<div class="dato">&nbsp;&nbsp;</div>';
				$unidades.= $unidad;
			}
// FIN Buscar por ubicación


// ******************************************************************		  
// BUSCAR POR INVENTARIO
// ******************************************************************
			if($campo=="inventario"){
				// Buscar Temario
				$temario="";
			  	$queT = "SELECT mfn, autor, titulo, observaciones, tema_referencia, pagina FROM unidades ";
			  	$queT.= "WHERE inventario LIKE '".$inventario."' ";
			  	$queT.= "AND mfn>(SELECT MIN(mfn) FROM unidades WHERE inventario LIKE '".$inventario."') ";
			  	$queT.= "ORDER BY pagina ASC ";   
			 	$resT = $db->Execute($queT) or die("Error: $queT. " . $db->ErrorMsg());
			  	$canT= $resT->RecordCount(); // echo $canT; exit;
			  	if($canT > 0){$temario = armaT($resT,$canT);}
				$unidades.= $unidad.$temario; 
				
			}//($campo=="inventario")
//FIN Buscar por inventario o ubicacion


		  $result->MoveNext();		
		}//while(!$result->EOF)
//FIN Consultar todos los datos
	}else{//if($cant>0)
		$unidades = '<div class="dato">&nbsp;&nbsp;</div>';
		$unidades.= '<div class="dato"><b>No Existen Coincidencias<b></div>';
		$unidades.= '<div class="dato">&nbsp;&nbsp;</div>';
	}//if($cant>0)

	
	$db->Close(); 
	echo utf8_encode($unidades."@@".$query."@@".$total."@@".$cant); 
}//FIN FUNCION BUSCAR

function armaT($rst,$canT){
	$t=0; $naveg=""; $temas=""; $linea="";
	
	while(!$rst->EOF){
		$mfnT = $rst->fields['mfn']; 
		$autT = $rst->fields['autor']; $autT = trim($autT);
		$titT = $rst->fields['titulo']; $titT = trim($titT);
		$obsT = $rst->fields['observaciones']; $obsT = trim($obsT);
		$temT = $rst->fields['tema_referencia']; $temT = trim($temT);
		$pagT = $rst->fields['pagina']; $pagT = trim($pagT);
		
		$t++;
		$naveg = '<div class="navega">';
		$naveg.= 'Tema:&nbsp;'.$t.'&nbsp;de&nbsp;'.$canT;
		$naveg.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
		$naveg.= '<a href="#navigation" title="Subir">Subir</a>';
		$naveg.= '</div>';
		$naveg.= '<div class="dato">&nbsp;&nbsp;</div>';
		
		$temas.= $naveg;
		if($titT!=""){$temas.= '<div class="dato">'.strtoupper($titT).'</div>';	}
		if($temT!=""){$temas.= '<div class="dato"><label class="eti">Tema:&nbsp;</label>'.ucwords($temT).'</div>'; }
		if($obsT!=""){$temas.= '<div class="dato"><label class="eti">Observaciones:&nbsp;</label>'.$obsT.'</div>'; }
		if($autT!=""){
			$link = "";
			//Separar Autores
			$vAu = explode(";",$autT);
			$lon = count($vAu); 
			for($j=0;$j<$lon;$j++){
				$au = $vAu[$j]; 
				$au = trim($au); 
				$link.= '<a href="error.php" onclick="buscar(\'autor\',\'';
				$link.= $au; 
				$link.= '\',\'1936\'); return false; ">';
				$link.= $au; 
			  	$link.= '</a>&nbsp;|&nbsp;'; //echo $link; exit;
			}//for
			$linea = '<label class="eti">Autor:&nbsp;</label>';
			$linea.= $link;		
			//$linea.= '&nbsp;|&nbsp;';	
		}//($autT!="")
		if($pagT!=""){$linea.= '<label class="eti">P&aacute;gina:&nbsp;</label>'.$pagT;	}
		if($linea!=""){$temas.='<div class="dato">'.$linea.'</div>'; }  
		$temas.='<div class="dato">&nbsp;&nbsp;</div>';
		$rst->MoveNext();
	}//while(!$rst->EOF)
	return $temas;	
}

function armaR($tit,$tem,$aut,$pag,$datos){
	//echo "Titulo: ".$tit."<br>Tema: ".$tem."<br>Autor: ".$aut."<br>Pag.: ".$pag; exit;	
	//echo $datos; exit;
	$resp = "";
	$tit = trim($tit); $aut = trim($aut); $tem = trim($tem);
	if($tit!=""){$Ti=strtoupper($tit); } //Ti= titulo resaltado
	if($aut!=""){$A = strtoupper($aut); } //A= autor resaltado 
	if($tem!=""){$Te= ucwords($tem); }//Te= tema resaltado	
  //Resaltado							  
		foreach($datos as $d){
			$d = preg_quote($d); //echo $d; exit;
			if($tit!=""){$Ti= preg_replace("/($d)/i", '<span class="fondoTi">\1</span>', $Ti); }			
			if($aut!=""){$A = preg_replace("/($d)/i", '<span class="fondoA">\1</span>', $A); }
			if($tem!=""){$Te= preg_replace("/($d)/i", '<span class="fondoTe">\1</span>', $Te); }			
		}						
  //Fin Resaltado	  
  if($tit!=""){$resp.= '<div class="dato"><b>'.$Ti.'</b></div>';} 
  if($aut!=""){$resp.= '<div class="dato"><label class="eti">Autor:&nbsp;</label>'.$A.'</div>'; }
  if($tem!=""){$resp.= '<div class="dato"><label class="eti">Tema:&nbsp;</label>'.$Te.'</div>';}  
  if($pag!=""){$resp.= '<div class="dato"><label class="eti">P&aacute;g:&nbsp;</label>'.$pag.'</div>';}
  return $resp;  
}

function armaU($campo,$rst,$datos,$duplicados,$elEstado){		
	$tipo = ""; $uni=""; $fila="";
    $inventarioU = $rst->fields['inventario']; 
	$tituloU = $rst->fields['titulo']; $tituloU = strtoupper($tituloU);
	$autorU = $rst->fields['autor']; $autor = strtoupper($autorU);
	$temaU = $rst->fields['tema_referencia']; $temaU = ucwords($temaU);
	//$paginaU = $rst->fields['pagina'];
	$paginasU = $rst->fields['paginas'];
	$editorialU = $rst->fields['editorial']; $editorialU = ucwords($editorialU);
	$tomoU = $rst->fields['tomo'];
	$revistaU = $rst->fields['revista'];
	$edicionU = $rst->fields['edicion'];
	$aaaaU = $rst->fields['aaaa'];
	$ubicacionU = trim($rst->fields['ubicacion']); $ubicacionU = strtoupper($ubicacionU); 
	$estadoU = $rst->fields['estado'];
	//echo $ubicacionU; exit;
	
	if($ubicacionU=="R" OR $ubicacionU=="R."){$tipo = "REVISTA"; }
	else{$tipo = "LIBRO"; }
		
	if($campo=="inventario" OR $campo=="ubicacion"){
		$uni.= '<div class="tipo">'.$tipo.'</div>';
		if($tituloU!=""){$uni.= '<div class="titulo">'.$tituloU.'</div>'; }
		if($autorU!=""){$uni.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$autorU.'</div>'; }
		if($temaU!=""){$uni.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.$temaU.'</div>'; }
		if($duplicados!=""){$uni.= '<div class="dato"><label class="eti">Duplicados</label><br>'.$duplicados.'</div>';}		
		if($inventarioU!=""){$fila.= '<label class="eti">Inv.:&nbsp;</label>'.$inventarioU.'&nbsp;|&nbsp;';}	
		if($aaaaU!="" AND $aaaaU!="0000"){$fila.='<label class="eti">A&ntilde;o:&nbsp;</label>'.$aaaaU.'&nbsp;|&nbsp;';}
		if($editorialU!=""){$fila.= '<label class="eti">Edit.:&nbsp;</label>'.$editorialU.'&nbsp;|&nbsp;';}
		if($revistaU!=""){$fila.= '<label class="eti">Revista:&nbsp;</label>'.$revistaU.'&nbsp;|&nbsp;';}
		if($edicionU!=""){$fila.= '<label class="eti">Edici&oacute;n:&nbsp;</label>'.$edicionU.'&nbsp;|&nbsp;';}	
		if($tomoU!=""){$fila.= '<label class="eti">Tomo:&nbsp;</label>'.$tomoU.'&nbsp;|&nbsp;';}
		if($paginasU!=""){$fila.='<label class="eti">P&aacute;gs.:&nbsp;</label>'.$paginasU.'&nbsp;|&nbsp;';}
		if($ubicacionU=="R" OR $ubicacionU=="R."){
			$fila.='<label class="eti">Ubica.:&nbsp;</label><b>Sala de Lectura</b>';
		}else{
			$fila.='<label class="eti">Ubica.:&nbsp;</label><b>'.$ubicacionU.'</b>';
		}	
	}else{	//($campo=="inventario" OR $campo=="ubicacion")
		$Ti = $tituloU;
		$A = $autorU;
		$Te = $temaU;
  //Resaltado							
		foreach($datos as $d){
			$d = preg_quote($d); 
			$Ti= preg_replace("/($d)/i", '<span class="fondoTi">\1</span>', $Ti); //Ti= titulo resaltado			
			$A = preg_replace("/($d)/i", '<span class="fondoA">\1</span>', $A); //A= autor resaltado					
			$Te= preg_replace("/($d)/i", '<span class="fondoTe">\1</span>', $Te); //Te= tema resaltado
		}				
   //Fin Resaltado	
		$uni.= '<div class="dato" style="font-size:80%; "><span class="verde">'.$tipo.'</span></div>';		
		if($tituloU!=""){$uni.= '<div class="dato">'.$Ti.'</div>'; }
		if($autorU!=""){$uni.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$A.'</div>'; }
		if($temaU!=""){$uni.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.$Te.'</div>'; }
		if($duplicados!=""){$uni.= '<div class="dato"><label class="eti">Duplicados</label><br>'.$duplicados.'</div>';}
		
		if($inventarioU!=""){
			$fila.= '<label class="eti">Inv.:&nbsp;</label><a href="error.php" onclick="buscar(\'inventario\',\''.$inventarioU.'\',\'1936\'); return false; ">'.$inventarioU.'</a>&nbsp;|&nbsp;';
		}
		if($aaaaU!="" AND $aaaaU!="0000"){$fila.='<label class="eti">A&ntilde;o:&nbsp;</label>'.$aaaaU.'&nbsp;|&nbsp;';}
		if($editorialU!=""){$fila.= '<label class="eti">Edit.:&nbsp;</label>'.$editorialU.'&nbsp;|&nbsp;';}
		if($revistaU!=""){$fila.= '<label class="eti">Revista:&nbsp;</label>'.$revistaU.'&nbsp;|&nbsp;';}
		if($edicionU!=""){$fila.= '<label class="eti">Edici&oacute;n:&nbsp;</label>'.$edicionU.'&nbsp;|&nbsp;';}
		if($tomoU!=""){$fila.= '<label class="eti">Tomo:&nbsp;</label>'.$tomoU.'&nbsp;|&nbsp;';}
		if($paginasU!=""){$fila.='<label class="eti">P&aacute;gs.:&nbsp;</label>'.$paginasU.'&nbsp;|&nbsp;';}
		if($ubicacionU=="R" OR $ubicacionU=="R."){
			$fila.='<label class="eti">Ubica.:&nbsp;</label><b>Sala de Lectura</b>';
		}else{
			$fila.='<label class="eti">Ubica.:&nbsp;</label><b>'.$ubicacionU.'</b>';
		}			
	}
	$fila = '<div class="dato" style="text-align:left; " >'.$fila.'</div>';
	$fila.= '<div class="dato">&nbsp;&nbsp;</div>';
	
	if($elEstado!=""){
		$elEstado='<div class="dato"><span class="rojo">'.$elEstado.'</span></div>';	
	}
	
	return $uni.$elEstado.$fila;
}

function linkDuplicado($in,$mf,$est,$ubi){	
	switch($est){
		case "d": $estado = "Disponible"; break;
		case "p": $estado = "Prestado"; break;
		case "b": $estado = "Baja"; break;
		default: $estado=""; break;
	}
	$link = '&nbsp;&nbsp;&nbsp;<a href="error.php" onclick="buscar(\'inventario\',\''.$in.'\',\'1936\'); return false; ">Inv.: '.$in.' - Ubica.: '.$ubi.'</a><br> ';
	//$link.= ' estado: '.$estado.'</a><br> ';	
	return $link;	
}

function separar($s,$c){//$s= string, cadena; $c=campo para armar sql	
	$s = trim($s);
	$que = '  ';
	$por = ' ';
	while(strpos($s,"  ")){$s= str_replace($que,$por,$s); }
	$v = explode(" ",$s);
	$ln = count($v);
	$sql = "";	
	switch($c){
		case "autor":
		  $sql.= "WHERE (autor LIKE '".$v[0]."%' OR autor LIKE '% ".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
		  	$sql.= "AND ";
			$sql.= "(autor LIKE '".$v[$i]."%' OR autor LIKE '% ".$v[$i]."%') ";
		  }
		break;
		case "titulo": 
		  $sql.= "WHERE (titulo LIKE '".$v[0]."%' OR titulo LIKE '% ".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
		  	$sql.= " AND ";
			$sql.= "(titulo LIKE '".$v[$i]."%' OR titulo LIKE '% ".$v[$i]."%') ";
		  }
		break;
		case "tema": 
          $sql.= "WHERE (tema_referencia LIKE '".$v[0]."%' OR tema_referencia LIKE '% ".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
		  	$sql.= " AND ";
			$sql.= "(tema_referencia LIKE '".$v[$i]."%' OR tema_referencia LIKE '% ".$v[$i]."%') ";
		  }
		break;
		case "todo":
		  $sql.= "WHERE (CONCAT";
		  $sql.= "(autor,titulo,tema_referencia) LIKE '%".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
			$sql.= "AND (CONCAT";
			$sql.= "(autor,titulo,tema_referencia) LIKE '%".$v[$i]."%') ";			
		  }//for		
		break;
	} //echo $sql; exit;		
	return $sql;
}

?>