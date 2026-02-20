<?php
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('ip2.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
//Todos los campos de la tabla unidades:
//mfn, inventario, autor, titulo, editorial, aaaa, 
//observaciones, tomo, revista, ubicacion, tema_referencia,
//pagina, repetido, relaciona_a, paginas, observacion, 
//edicion, isbn, origen, valor, estado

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
if($funcion=="datosIni"){
	//Buscar mayor mfn cargado
	$query = "SELECT mfn FROM unidades ";
	$query.= "WHERE mfn = (SELECT MAX(mfn) FROM unidades)";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$mfn = $result->fields['mfn'];	
	if($mfn>0){
		//Buscar mayor inventario cargado
		$query = "SELECT inventario FROM unidades ";
		$query.= "WHERE inventario = (SELECT MAX(inventario) FROM unidades)";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$inventario = $result->fields['inventario'];
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		if($inventario>0){
			echo $mfn."@@".$inventario;
		}else{//($inventaro>0)
			echo "ERROR@@Error en consulta de inventario, función: datosIni";
		}//($inventaro>0)
	}else{//(mfn>0)
		echo "ERROR@@Error en consulta de mfn, función: datosIni";
	}//(mfn>0)	
}

if($funcion=="modificaDu"){		
	if($ubicacion!=""){
		$ubicacion = trim($ubicacion);
		$ubicacion = strtoupper($ubicacion);
		$ubicacion.="."; //agrego punto al final 
		do{$ubicacion=str_replace("..",".",$ubicacion);}while(strpos($ubicacion,"..")!== false);
	}
	
	$ip = getRealIpAddr();
	
	$query = "UPDATE unidades SET aaaa = '$aaaa' ";	
	$query.= ", tomo = '$tomo' ";
	$query.= ", edicion = '$edicion' ";
	$query.= ", ubicacion = '$ubicacion' ";
	$query.= ", origen = '$origen' ";
	$query.= ", valor = '$valor' ";	
	$query.= ", ip = '$ip' ";	
	$query.= "WHERE mfn = '$mfn' ";
	//echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
	echo $afectados;
	
}



if($funcion=="actualizaDu"){
	if(!isset($aaaa)){$aaaa="";}
	if(!isset($tomo)){$tomo="";}
	if(!isset($edicion)){$edicion="";}
	if(!isset($ubicacion)){$ubicacion="";}	
	if(!isset($origen)){$origen=""; }
	if(!isset($valor)){$valor=""; }
	if(!isset($inventario)){$inventario="0"; }
	$msg = "";	
	$mfnFinal = "";
	$hayDupli=0;
//**********************************************************
// BUSCAR el mfn mínimo para no tomar los temarios
//**********************************************************
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";	
	if(isset($inventario) AND $inventario!=0){$query.= "WHERE inventario LIKE '".$inventario."') "; } 
	if(isset($mfn)){$query.= "WHERE mfn LIKE '".$mfn."')"; }else{$mfn=""; }
	if(isset($relaciona_a)){$query.= "WHERE inventario LIKE '".$relaciona_a."')"; }//echo $query; exit;			
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	if($result->RecordCount()>0){
		$mfn = $result->fields['mfn']; 
		$mfnFinal = $mfn;
		$inventario = $result->fields['inventario'];
		$repetido = $result->fields['repetido']; $repetido = strtolower($repetido);
		$relaciona_a = $result->fields['relaciona_a']; 
		$vmfs=$mfn;		  
		$continua = "no";
		$invs = "";		
		$duplicados = "";
		$dupli = "";
//**********************************************************
// BUSCAR DUPLICADOS		
//**********************************************************
		if($repetido=="s" OR $relaciona_a > 0){
			$continua = "si";
			$inv = $inventario;
			$rel_a = $relaciona_a;
			$rep = $repetido;			
			do{		
//Recorrer hacia abajo
				$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$que.= "WHERE inventario LIKE '".$rel_a."' ";		
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$inv = $res->fields['inventario'];
				$mf = $res->fields['mfn'];
				if($inv=="0" OR $inv==""){$inv=""; $mf="";}
				else{
					if($vmfs==""){$vmfs = $mf; }
					else{$vmfs.= " ".$mf; }
				}
			$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
			$rel_a = $res->fields['relaciona_a'];
			if($rep=="s" OR $rel_a > 0){$continua = "si";}
			else{$continua = "no"; } 									
			}while($continua=="si");			
		}//($repetido=="s" OR $relaciona_a > 0)
			  
		if($repetido=="s" OR $relaciona_a > 0){
		$continua = "si";
		$inv = $inventario;
		$rel_a = $relaciona_a;
		$rep = $repetido;			
		do{//Recorrer hacia arriba
			$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
			$que.= "WHERE relaciona_a LIKE '".$inv."' ";				
			$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
			$inv = $res->fields['inventario'];
			$mf = $res->fields['mfn'];
			if($inv=="0" OR $mf==""){$inv=""; $mf="";}
			else{
				if($vmfs==""){$vmfs = $mf; }
				else{$vmfs.= " ".$mf;}
			}
			$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
			$rel_a = $res->fields['relaciona_a'];
			if($rep=="s" OR $rel_a > 0){$continua = "si";}
			else{$continua = "no"; } 									
		}while($continua=="si");			
		}//($repetido=="s" OR $relaciona_a > 0)
									
		if($repetido=="s" OR $relaciona_a > 0){
			//vectorizar y ordenar
			$v_mf = explode(" ",$vmfs);
			sort($v_mf);
			//foreach ($v_mf as $key => $val){echo "v_mf[" . $key . "] = " . $val . "\n"; } exit;			
			$mfnInicio = $v_mf[0]; //PRIMER ELEMENTO			
			$count = count($v_mf); //echo $count; exit;
			$hayDupli = $count;
			$c = $count-1; 
			$mfnFinal = $v_mf[$c]; ///ULTIMO ELEMENTO/echo $mfnFinal; exit;
			
		}//($repetido=="s" OR $relaciona_a > 0)
	}//($result->RecordCount()>0)	
// FIN			
	switch($accion){
		case "elimina": //echo $hayDupli; exit;
			if($hayDupli>1){
				$invA=0; $invB=0; $af=0;			
				if($relaciona_a > 0){//Apunta a algún registro
					//Buscar el registro al que apunta
					$que = "SELECT mfn, inventario FROM unidades ";
					$que.= "WHERE inventario LIKE '".$relaciona_a."' "; 
					$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
					$invA = $res->fields['inventario']; //$invA = inventario al que apunta
					$mfA = $res->fields['mfn']; //$mfA = mfn al que apunta									
				}//$relaciona_a > 0)
					
				//Buscar los registros que lo apuntan
				$que = "SELECT mfn, inventario, relaciona_a FROM unidades ";
				$que.= "WHERE relaciona_a LIKE '".$inventario."' "; 
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$invB = $res->fields['inventario']; //$invB = inventario que lo apunta
				$mfB = $res->fields['mfn']; //$mfA = mfn que lo apunta	
				if($res->RecordCount() > 0){
					//Modifico el registro que apuntaba al que quiero desvincular
					if($mfB==0){$repetido=""; }
					else{$repetido="s"; }
					$qu = "UPDATE unidades SET relaciona_a = '$invA' ";
					$qu.= "WHERE mfn = '$mfB' ";//echo $qu; exit;
					$re = $db->Execute($qu) or die("Error:  $qu. " . $db->ErrorMsg());
					$af = $db->Affected_Rows(); //echo $af; 
				}
				
				//Ahora modifico el registro que quiero desvincular
				if($af==0){
					//Modifico el campo repetido del que apunta porque sería el primer registro
					$qu = "UPDATE unidades SET repetido = '' ";
					$qu.= "WHERE inventario LIKE '".$relaciona_a."' "; 		
					$re = $db->Execute($qu) or die("Error:  $qu. " . $db->ErrorMsg());
					$af = $db->Affected_Rows(); 			
				}
				$qu = "UPDATE unidades SET relaciona_a = '0', ";
				$qu.= "repetido = '' ";
				$qu.= "WHERE mfn LIKE '".$mfn."' "; 		
				$re = $db->Execute($qu) or die("Error:  $qu. " . $db->ErrorMsg());
				$af = $db->Affected_Rows(); 					
				$msg = "Desvinculación Exitosa.";			
			}else{//($hayDupli>1)
				$msg = "La unidad no tiene duplicados relacionados.";
			}
			
		break;
		
		case "alta":
		  //Buscar mayor mfn cargado
		  $query = "SELECT mfn FROM unidades ";
		  $query.= "WHERE mfn = (SELECT MAX(mfn) FROM unidades)";
		  $result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		  $mfn = $result->fields['mfn'];
		  if($mfn>0){
			  //Buscar mayor inventario cargado
			  $mfn = $mfn + 1;
			  $query = "SELECT inventario FROM unidades ";
			  $query.= "WHERE inventario = (SELECT MAX(inventario) FROM unidades)";
			  $result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			  $inventario = $result->fields['inventario'];
			  $inventario = $inventario + 1;
			  $alta = date('YmdHis');			  
			  $ip = getRealIpAddr();
			  
			  if($inventario>0){			  				  
				  $query = "INSERT INTO unidades (mfn, inventario, aaaa, tomo, revista, ";
				//  $query = "INSERT INTO unidades (inventario, aaaa, tomo, revista, ";
				  $query.= "edicion, ubicacion, origen, valor, repetido, relaciona_a, alta, ip) ";
				  $query.= "VALUES('$mfn', '$inventario', '$aaaa', '$tomo', '$revista', ";
				  //$query.= "VALUES('$inventario', '$aaaa', '$tomo', '$revista', ";
				  $query.= "'$edicion', '$ubicacion', '$origen', '$valor', 's', '0', '$alta', '$ip')";
				  //echo $query; exit;
				  $result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
				  $afectados = $db->Affected_Rows();
				  if($afectados!=1){
					  $msg.= "ERROR ALTA en tabla unidades. Función: alta.\n";				
				  }else{//($afectados!=1)
					  //Modificar el campo repetido del inventario original
					  $msg.= "\nALTA EXITOSA DEL DUPLICADO.\n";						  
					  $query = "UPDATE unidades SET relaciona_a = '$inventario' ";
					  $query.= "WHERE mfn LIKE '".$mfnFinal."' ";	//echo $query; exit;				  
					  $result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
					  $afecta = $db->Affected_Rows(); 
					  if($afecta!=1){
						  $msg.= "ERROR modificacion campo repetido del mfn original.\n";	
					  }
				  }	//($afectados!=1)					  
			  }else{//($inventario>0)
			  	$msg.= "ERROR: no se pudo leer el último inventario cargado.\n";
			  }//($inventario>0)
		  }else{//($mfn>0)	
		  	$msg.= "ERROR: no se pudo leer el último mfn cargado.\n";
		  }//($mfn>0)	
		break; //case alta
	}//switch
	echo utf8_encode($msg."@@".$mfn."@@".$inventario); 
}

if($funcion=="editablesDu"){
	$dup=""; $dups=""; $cantD = 0; $mfnInicio = ""; $mfnOriginal;
//**********************************************************
// BUSCAR DUPLICADOS		
//**********************************************************
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";	  
	if(isset($mfn)){$query.= "WHERE mfn LIKE '".$mfn."')"; }
	if(isset($invent)){$query.= "WHERE inventario LIKE '".$invent."')"; }
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant.'<br>'; 
	if($result->RecordCount()>0){
		$mfn = $result->fields['mfn']; $mfnOriginal = $mfn;
		$mfnFinal = $mfn;
		$inventario = $result->fields['inventario'];
		$repetido = $result->fields['repetido']; $repetido = strtolower($repetido);
		$relaciona_a = $result->fields['relaciona_a']; 
		$vmfs=$mfn;		  
		$continua = "no";
		$invs = "";		
		$duplicados = "";
		$dupli = "";
		if($repetido=="s" OR $relaciona_a > 0){
			$continua = "si";
			$inv = $inventario;
			$rel_a = $relaciona_a;
			$rep = $repetido;			
			do{		
				//Recorrer hacia abajo
				$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$que.= "WHERE inventario LIKE '".$rel_a."' ";		
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$inv = $res->fields['inventario'];
				$mf = $res->fields['mfn'];
				if($inv=="0" OR $inv==""){$inv=""; $mf="";}
				else{
					if($vmfs==""){$vmfs = $mf; }
					else{$vmfs.= " ".$mf; }
				}
				$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
				$rel_a = $res->fields['relaciona_a'];
				if($rep=="s" OR $rel_a > 0){$continua = "si";}
				else{$continua = "no"; } 									
			}while($continua=="si");			
		}//($repetido=="s" OR $relaciona_a > 0)
			  
		if($repetido=="s" OR $relaciona_a > 0){
			$continua = "si";
			$inv = $inventario;
			$rel_a = $relaciona_a;
			$rep = $repetido;			
			do{		
				//Recorrer hacia arriba
				$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$que.= "WHERE relaciona_a LIKE '".$inv."' ";				
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$inv = $res->fields['inventario'];
				$mf = $res->fields['mfn'];
				if($inv=="0" OR $mf==""){$inv=""; $mf="";}
				else{
					if($vmfs==""){$vmfs = $mf; }
					else{$vmfs.= " ".$mf;}
				}
				$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
				$rel_a = $res->fields['relaciona_a'];
				if($rep=="s" OR $rel_a > 0){$continua = "si";}
				else{$continua = "no"; } 									
			}while($continua=="si");			
		}//($repetido=="s" OR $relaciona_a > 0)
									
		if($repetido=="s" OR $relaciona_a > 0){
			//vectorizar y ordenar
			$v_mf = explode(" ",$vmfs);
			sort($v_mf);
			//foreach ($v_mf as $key => $val){echo "v_mf[" . $key . "] = " . $val . "\n"; } exit;			
			$mfnInicio = $v_mf[0]; //PRIMER ELEMENTO			
			$count = count($v_mf);//ULTIMO ELEMENTO
			$c = $count-1;
			$mfnFinal = $v_mf[$c]; //echo $mfnFinal; exit;
			
			//Mostrar los duplicados con el link para modificar o eliminar
			for($i=1;$i<$count;$i++){
				$mf = $v_mf[$i]; //echo $mfn; 
				$que = "SELECT * FROM unidades WHERE mfn LIKE '".$mf."' ";
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());	
				$cantD = $res->RecordCount(); //echo $cantD; exit;
				while(!$res->EOF){
					$in = $res->fields['inventario'];
					$aa = $res->fields['aaaa'];
					$to = $res->fields['tomo'];
					$ed = $res->fields['edicion'];
					$ub = $res->fields['ubicacion'];
					$or = $res->fields['origen'];
					$va = $res->fields['valor'];
					$re = $res->fields['repetido'];
					$re_a = $res->fields['relaciona_a'];
					
					$dup = armaDu($mf,$in,$aa,$to,$ed,$ub,$or,$va,$re,$re_a,$conLink,$mfnInicio);
					$dups.= $dup;
					$res->MoveNext();
				}
			}//for
		}//($repetido=="s" OR $relaciona_a > 0)		
		//echo $cantD; exit;
		if($cantD==0){
			$mfnInicio=$mfnOriginal; 
			$dups = '<div class="elLink"><hr>Sin Duplicados<hr></div>';
		}
			//Mostrar el principal a los que pertenecen los duplicados
			$que = "SELECT * FROM unidades WHERE mfn LIKE '".$mfnInicio."' "; //echo $que; exit;
			$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());					
			$mfn = $result->fields['mfn']; //echo $mfn; exit;
			$inventario = $result->fields['inventario'];
			$autor = $result->fields['autor']; 
			$titulo = $result->fields['titulo'];
			$editorial = $result->fields['editorial'];
			$aaaa = $result->fields['aaaa'];
			$observaciones = $result->fields['observaciones'];
			$tomo = $result->fields['tomo'];
			$revista = $result->fields['revista']; 		
			$ubicacion = $result->fields['ubicacion'];
			$tema_referencia = $result->fields['tema_referencia'];
			$pagina = $result->fields['pagina']; //echo $pagina; exit;
			$paginas = $result->fields['paginas'];
			$observacion = $result->fields['observacion'];
			$edicion = $result->fields['edicion'];
			$isbn = $result->fields['isbn'];
			$origen = $result->fields['origen'];
			$valor = $result-> fields['valor'];			
			$estado = $result-> fields['estado'];
			$vacio = "";
			$unidad = laUnidad($mfn,$inventario,$autor,$titulo,$editorial,$aaaa,$observaciones,$tomo,$revista,$ubicacion,$tema_referencia,$pagina,$vacio,$paginas,$observacion,$edicion,$isbn,$origen,$valor);
			echo utf8_encode($unidad."<br>".$dups."@@".$mfnInicio);	
	}else{//($result->RecordCount()>0)
		echo utf8_encode("ERROR");
	}//($result->RecordCount()>0)					
// FIN		
}

if($funcion=="editarU"){
	$datos = "";
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE mfn=(SELECT MIN(mfn)FROM unidades ";
	$query.= "WHERE inventario LIKE '".$inventario."') ";	//echo $query; exit;
	//$query.= "ORDER BY mfn DESC "; 
	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount();
	if($cant>0){
		$ubicacion = $result->fields['ubicacion'];	
		if($nivel == "R" AND $ubicacion>0){
			$datos.= "0@@Acceso Denegado a Libros."; 
			echo utf8_encode($datos); exit;
		}
	
		if($nivel == "L" AND $ubicacion=="R"){
			$datos.= "0@@Acceso Denegado a Revistas."; 
			echo utf8_encode($datos); exit;
		}
		
		$mfn = $result->fields['mfn'];
		   $datos.= $mfn;
		$inventario = $result->fields['inventario'];
		   $datos.= "@@".$inventario;
		$autor = $result->fields['autor'];
		   $datos.= "@@".$autor;		
		$titulo = $result->fields['titulo'];
		   $datos.= "@@".$titulo;		
		$editorial = $result->fields['editorial'];
		   $datos.= "@@".$editorial;		
		$aaaa = $result->fields['aaaa'];
		   $datos.= "@@".$aaaa;		
		$observaciones = $result->fields['observaciones']; // echo $observaciones; exit;
		   $datos.= "@@".$observaciones;		
		$tomo = $result->fields['tomo'];
		   $datos.= "@@".$tomo;		
		$revista = $result->fields['revista'];
		   $datos.= "@@".$revista;		
		$ubicacion = $result->fields['ubicacion'];	
		   $datos.= "@@".$ubicacion;		
		   
		$tema_referencia = $result->fields['tema_referencia'];
		   $datos.= "@@".$tema_referencia;		
		$pagina = $result->fields['pagina'];
		   $datos.= "@@".$pagina;		
		$repetido = $result->fields['repetido'];
		   $datos.= "@@".$repetido;		
		$relaciona_a = $result->fields['relaciona_a'];
		   $datos.= "@@".$relaciona_a;		
		$paginas = $result->fields['paginas'];
		   $datos.= "@@".$paginas;		
		$observacion = $result->fields['observacion'];
		   $datos.= "@@".$observacion;		
		$edicion = $result->fields['edicion'];
		   $datos.= "@@".$edicion;		
		$isbn = $result->fields['isbn'];
		   $datos.= "@@".$isbn;		
		$origen = $result->fields['origen'];
		   $datos.= "@@".$origen;
		$valor = $result->fields['valor'];
		   $datos.= "@@".$valor;		
		$estado = $result->fields['estado'];
		   $datos.= "@@".$estado;				
	}//($cant>0)
	echo utf8_encode($datos);
}


if($funcion=="modifica"){
	if(!isset($autor)){$autor=""; }
	if(!isset($titulo)){$titulo=""; }
	if(!isset($editorial)){$editorial=""; }
	if(!isset($aaaa)){$aaaa=""; }			
	if(!isset($tomo)){$tomo=""; }
	if(!isset($revista)){$revista=""; }
	if(!isset($baja)){$baja=""; }
	if(!isset($ubicacion)){$ubicacion=""; }
	if(!isset($tema_referencia)){$tema_referencia=""; }
	if(!isset($pagina)){$pagina=""; }
	if(!isset($observaciones)){$observaciones=""; }	
	if(!isset($repetido)){$repetido=""; }
	if(!isset($relaciona_a)){$relaciona_a=""; }
	if(!isset($paginas)){$paginas=""; }
	if(!isset($observacion)){$observacion=""; }
	if(!isset($edicion)){$edicion=""; }
	if(!isset($isbn)){$isbn=""; }
	if(!isset($origen)){$origen=""; }
	if(!isset($valor)){$valor=""; }
	if(!isset($estado)){$estado=""; }
	
//Todos los campos de la tabla unidades:
//mfn, inventario, autor, titelo, editorial, aaaa, 
//observaciones, tomo, revista, ubicacion, tema_referencia,
//pagina, repetido, relaciona_a, paginas, observacion, 
//edicion, isbn, origen, valor, estado
	
	$ip = getRealIpAddr();	
	//$modifica="";
	$sqlAux = "SELECT modifica FROM unidades WHERE mfn = '$mfn'";
	$resAux = $db->Execute($sqlAux) or die("Error en consulta: $sqlAux. " . $db->ErrorMsg());
	$modifica = $resAux->fields['modifica'];
	if($modifica!=""){$modifica.= " | ".$ip.": ".date('Y/m/d H:i'); }
	else{$modifica= $ip.": ".date('Y/m/d H:i'); }
	$modi = date('YmdHis');
	//$modifica.= $modiAux.date('Y/m/d H:i'); 
	$query = "UPDATE unidades SET inventario = '$inventario' ";
	$query.= ", modifica = '$modifica' ";
	$query.= ", modi = '$modi' ";
	if($autor!=""){$query.= ", autor = '$autor' "; }
	if($titulo!=""){$query.= ", titulo = '$titulo' "; }
	if($editorial!=""){$query.= ", editorial = '$editorial' "; }
	if($aaaa !=""){$query.= ", aaaa = '$aaaa' ";	 }	
	if($observaciones !="0"){$query.= ", observaciones = '$observaciones' "; }
	if($tomo !=""){$query.= ", tomo = '$tomo' ";	 }
	if($revista !=""){$query.= ", revista = '$revista' ";	 }
	if($ubicacion !=""){$query.= ", ubicacion = '$ubicacion' "; }
	if($tema_referencia !=""){$query.= ", tema_referencia = '$tema_referencia' "; }
	if($pagina !=""){$query.= ", pagina = '$pagina' ";	 }
	if($repetido !=""){$query.= ", repetido = '$repetido' ";	 }
	if($relaciona_a !=""){$query.= ", relaciona_a = '$relaciona_a' "; }
	if($paginas !=""){$query.= ", paginas = '$paginas' ";	 }
	if($observacion !=""){$query.= ", observacion = '$observacion' "; }		
	if($edicion !=""){$query.= ", edicion = '$edicion' "; }
	if($isbn !=""){$query.= ", isbn = '$isbn' ";	 }
	//if($origen !=""){$query.= ", origen = '$origen' "; }
	$query.= ", origen = '$origen' ";
	//if($valor !=""){$query.= ", valor = '$valor' "; }
	$query.= ", valor = '$valor' ";
	$query.= ", ip = '$ip' ";
	if($estado !=""){$query.= ", estado = '$estado' "; }	
	$query.= "WHERE mfn = '$mfn'";
	//echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
	echo $afectados;
}

if($funcion=="alta"){
	$afectados=0;	
	//Buscar mayor mfn cargado
	$query = "SELECT mfn FROM unidades ";
	$query.= "WHERE mfn = (SELECT MAX(mfn) FROM unidades)";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$mfn = $result->fields['mfn']; //echo $mfn; exit;
	if($mfn>0){
		//Buscar mayor inventario cargado
		$mfn = $mfn + 1;
		$query = "SELECT inventario FROM unidades ";
		$query.= "WHERE inventario = (SELECT MAX(inventario) FROM unidades)";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$inventario = $result->fields['inventario']; //echo $inventario; exit;
		if($inventario>0){
			//Insertar en unidades
			$inventario = $inventario + 1;
			$alta = date('YmdHis');
			if(!isset($autor)){$autor=""; }
			if(!isset($titulo)){$titulo=""; }
			if(!isset($editorial)){$editorial=""; }
			if(!isset($aaaa)){$aaaa="0"; }			
			if(!isset($tomo)){$tomo=""; }
			if(!isset($revista)){$revista=""; }
			//if(!isset($baja)){$baja=""; }
			if(!isset($ubicacion)){$ubicacion=""; }
			if(!isset($tema_referencia)){$tema_referencia=""; }
			if(!isset($pagina)){$pagina="0"; }
			if(!isset($observaciones)){$observaciones=""; }
			else{$observaciones = rip_tags($observaciones); } //sin etiquetas
			if(!isset($repetido)){$repetido=""; }
			if(!isset($relaciona_a)){$relaciona_a=""; }
			if(!isset($paginas)){$paginas=""; }
			if(!isset($observacion)){$observacion=""; }
			if(!isset($edicion)){$edicion=""; }
			if(!isset($isbn)){$isbn=""; }
			if(!isset($origen)){$origen=""; }
			if(!isset($valor)){$valor=""; }			
			$ip = getRealIpAddr();
			
			/*$query = "INSERT INTO unidades (mfn, inventario, autor, titulo, editorial, aaaa, ";
			$query.= "observaciones, tomo, revista, ubicacion, ";
			$query.= "tema_referencia, ";
			if($pagina>0){$query.= "pagina, "; }
			$query.= "repetido, ";
			if($relaciona_a > 0){$query.= "relaciona_a, "; }
			//if($paginas > 0){$query.= "paginas, "; }
			$query.= "paginas, "; 
			$query.= "observacion, ";
			if($edicion>0){$query.= "edicion, "; }
			$query.= "isbn, origen, valor, alta, ip)";
			$query.= "VALUES('$mfn', '$inventario', '$autor', '$titulo', '$editorial', '$aaaa', ";
			$query.= "'$observaciones', '$tomo', '$revista', '$ubicacion', ";
			$query.= "'$tema_referencia', ";
			//if($pagina>0){$query.= "'$pagina', "; }
			$query.= "'$pagina', ";
			$query.= "'$repetido', ";
			if($relaciona_a > 0){$query.= "'$relaciona_a', "; }
			if($paginas > 0){$query.= "'$paginas', "; }
			$query.= "'$observacion', ";
			if($edicion>0){$query.= "'$edicion', "; }
			$query.= "'$isbn', '$origen', '$valor', '$alta', '$ip')";			*/
			
			$query = "INSERT INTO unidades ";		
			$query.= "(mfn, inventario, autor, ";
			$query.= "titulo, editorial, aaaa, ";
			$query.= "observaciones, tomo, revista, ";
			$query.= "ubicacion, tema_referencia, pagina, ";
			$query.= "repetido, ";			
			if($relaciona_a > 0){$query.= "relaciona_a, "; }
			if($paginas > 0){$query.= "paginas, "; }
			$query.= "observacion, ";
			if($edicion>0){$query.= "edicion, "; }
			$query.= "isbn, origen, valor, alta, ip)";			
			$query.= "VALUES";
			$query.= "('$mfn', '$inventario', '$autor', ";
			$query.= "'$titulo', '$editorial', '$aaaa', ";
			$query.= "'$observaciones', '$tomo', '$revista', ";
			$query.= "'$ubicacion', '$tema_referencia', '$pagina', ";
			$query.= "'$repetido', ";
			if($relaciona_a > 0){$query.= "'$relaciona_a', "; }			
			if($paginas > 0){$query.= "'$paginas', "; }			
			$query.= "'$observacion', ";
			if($edicion>0){$query.= "'$edicion', "; }
			$query.= "'$isbn', '$origen', '$valor', '$alta', '$ip')";	
			//echo $query."ro"; exit;
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$afectados = $db->Affected_Rows();
			if($afectados!=1){echo "ERROR ALTA en tabla unidades: función:alta";				
			}else{echo $afectados; }				
			
		}else{//($inventaro>0)
			echo "ERROR@@Error en consulta de inventario, función: alta";
		}//($inventaro>0)
	}else{//(mfn>0)
		echo "ERROR@@Error en consulta de mfn, función: alta";
	}//(mfn>0)	
}

if($funcion=="repetirU"){
	$unidad="";
	$temario="";
	$tema="";	
	$mfnFinal = "";
	$mfnActual ="";
	$invActual = "";
	$vmfs="";
		
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";

	if(isset($mfn)){
		$query.= "WHERE mfn LIKE '".$mfn."')";
	}
	if(isset($inventario)){
		$query.= "WHERE inventario LIKE '".$inventario."')";
	}//echo $query; exit;
		
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); 
	if($cant>0){//al ser el menor mfn nos tiene que dar un solo registro que es la unidad
		$mfn = $result->fields['mfn']; //echo $mfn; exit;
		$vmfs=$mfn;
		$inventario = $result->fields['inventario'];
		$repetido = $result->fields['repetido']; $repetido = strtolower($repetido); 		
		$relaciona_a = $result->fields['relaciona_a'];
				
		//BUSCAR DUPLICADOS
		$continua = "no";
		$invs = "";		
		$duplicados = "";
		if($repetido=="s" OR $relaciona_a > 0){
			$continua = "si";
			$inv = $inventario;
			$rel_a = $relaciona_a;
			$rep = $repetido;			
			do{		
				//Recorrer hacia abajo
				$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$que.= "WHERE inventario LIKE '".$rel_a."' ";		
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$inv = $res->fields['inventario'];
				$mf = $res->fields['mfn'];
				if($inv=="0" OR $inv==""){$inv=""; $mf="";}
				else{
					if($vmfs==""){$vmfs = $mf; }
					else{$vmfs.= " ".$mf; }
				}
				$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
				$rel_a = $res->fields['relaciona_a'];
				if($rep=="s" OR $rel_a > 0){$continua = "si";}
				else{$continua = "no"; } 									
			}while($continua=="si");			
		}//($repetido=="s" OR $relaciona_a > 0)
		
		if($repetido=="s" OR $relaciona_a > 0){
			$continua = "si";
			$inv = $inventario;
			$rel_a = $relaciona_a;
			$rep = $repetido;			
			do{		
				//Recorrer hacia arriba
				$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$que.= "WHERE relaciona_a LIKE '".$inv."' ";				
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$inv = $res->fields['inventario'];
				$mf = $res->fields['mfn'];
				if($inv=="0" OR $mf==""){$inv=""; $mf="";}
				else{
					if($vmfs==""){$vmfs = $mf; }
					else{$vmfs.= " ".$mf;}
				}
				$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
				$rel_a = $res->fields['relaciona_a'];
				if($rep=="s" OR $rel_a > 0){$continua = "si";}
				else{$continua = "no"; } 									
			}while($continua=="si");			
		}//($repetido=="s" OR $relaciona_a > 0)
		
		if($repetido=="s" OR $relaciona_a > 0){
			//vectorizar y ordenar
			$v_mf = explode(" ",$vmfs);
			sort($v_mf);
			//foreach ($v_mf as $key => $val){echo "v_mf[" . $key . "] = " . $val . "\n"; } exit;
			//PRIMER ELEMENTO
			$mfnActual = $v_mf[0];
			//ULTIMO ELEMENTO
			$count = count($v_mf);
			$c = $count-1;
			$mfnFinal = $v_mf[$c];
			//Buscar todo los datos para $mfnActual;
			$query = "SELECT * FROM unidades ";
			$query.= "WHERE mfn LIKE '".$mfnActual."' ";
			$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
			$can = $result->RecordCount(); // echo $cant; exit;
			if($can>0){//al ser el menor mfn nos tiene que dar un solo registro que es la unidad				
				$invActual = $result->fields['inventario'];
				$autor = $result->fields['autor']; 
				$titulo = $result->fields['titulo'];
				$editorial = $result->fields['editorial'];
				$aaaa = $result->fields['aaaa'];
				$observaciones = $result->fields['observaciones'];
				$tomo = $result->fields['tomo'];
				$revista = $result->fields['revista']; //echo $revista; exit;
				$baja = $result->fields['baja'];
				$ubicacion = $result->fields['ubicacion'];
				$tema_referencia = $result->fields['tema_referencia'];
				$pagina = $result->fields['pagina']; //echo $pagina; exit;
				$paginas = $result->fields['paginas'];
				$observacion = $result->fields['observacion'];
				$edicion = $result->fields['edicion'];
				$isbn = $result->fields['isbn'];
				$origen = $result->fields['origen'];
				$valor = $result-> fields['valor'];
				$dupli = "";
				
				$unidad = armaUnidad($mfnActual,$invActual,$autor,$titulo,$editorial,$aaaa,$observaciones,$tomo,$revista,$ubicacion,$tema_referencia,$pagina,$dupli,$paginas,$observacion,$edicion,$isbn,$origen,$valor);
			}//($can>0)						
		}//($repetido=="s" OR $relaciona_a > 0)
	}//($cant>0)		
	echo utf8_encode($mfnFinal."@@".$invActual."@@".$unidad);
}

if($funcion=="editarDu"){
	$datos = ""; $unidades = "";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
//Buscar Datos de la Unidad principal	
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
	if(isset($inventario)){
		$query.= "WHERE inventario LIKE '".$inventario."')";
	}echo $query; exit;			
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); 
	if($cant>0){//al ser el menor mfn nos tiene que dar un solo registro que es la unidad
		$mf = $result->fields['mfn']; //echo $mfn; exit;
		$inventario = $result->fields['inventario'];
		$autor = $result->fields['autor']; 
		$titulo = $result->fields['titulo'];
		$editorial = $result->fields['editorial'];
		$aaaa = $result->fields['aaaa'];
		$observaciones = $result->fields['observaciones'];
		$tomo = $result->fields['tomo'];
		$revista = $result->fields['revista']; 		
		$ubicacion = $result->fields['ubicacion'];
		$tema_referencia = $result->fields['tema_referencia'];
		$pagina = $result->fields['pagina']; //echo $pagina; exit;
		$paginas = $result->fields['paginas'];
		$observacion = $result->fields['observacion'];
		$edicion = $result->fields['edicion'];
		$isbn = $result->fields['isbn'];
		$origen = $result->fields['origen'];
		$valor = $result-> fields['valor'];		
		$estado = $result-> fields['estado'];
		$dupli = "";
		
		$unidad = armaUnidad($mf,$inv,$autor,$titulo,$editorial,$aaaa,$observaciones,$tomo,$revista,$ubicacion,$tema_referencia,$pagina,$dupli,$paginas,$observacion,$edicion,$isbn,$origen,$valor);
		
		//Buscar Datos del Duplicado
		$query = "SELECT * FROM unidades ";
		$query.= "WHERE mfn LIKE '".$mfn."' ";				
		$res = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
		$in = $res->fields['inventario'];
		$datos.= "@@".$in;
		$aa = $res->fields['aaaa'];
		$datos.= "@@".$aa;
		$to = $res->fields['tomo'];
		$datos.= "@@".$to;
		$ed = $res->fields['edicion'];
		$datos.= "@@".$ed;
		$ub = $res->fields['ubicacion'];
		$datos.= "@@".$ub;
		$or = $res->fields['origen'];
		$datos.= "@@".$or;
		$va = $res->fields['valor'];
		$datos.= "@@".$va;		
	}//(cant>0)
	echo utf8_encode($unidad."@@".$datos);		
}

if($funcion=="bajaU"){
	if(!isset($mfn)){echo "ERROR"; exit; }
	$af=""; $afectados="";
	$qu = "UPDATE unidades SET estado = 'b' ";
	$qu.= "WHERE inventario = '$inventario' ";//echo $qu; exit;
	$re = $db->Execute($qu) or die("Error:  $qu. " . $db->ErrorMsg());
	$af = $db->Affected_Rows();// echo $af;
	if($af>0){
		$ya = date("Y-m-d H:i:s");// echo $ya; exit;		
		$query = "INSERT INTO uni_bajas (";
		$query.= "motivo, baja, mfn, inventario) ";
		$query.= "VALUES ('$motivos', '$ya', '$mfn', '$inventario')"; //echo $query; exit;
		$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
		$afectados = $db->Affected_Rows(); 		
	}
	echo $af."@@".$afectados."@@".$mfn;
}


if($funcion=="eliminaU"){
	$count = 0; $afectados = 0;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";	
	if(isset($invent)){$query.= "WHERE inventario LIKE '".$invent."')"; }//echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant.'<br>'; 
	if($result->RecordCount()>0){
		$mfn = $result->fields['mfn']; $mfnOriginal = $mfn;
		$mfnFinal = $mfn;
		$inventario = $result->fields['inventario'];
		$repetido = $result->fields['repetido']; $repetido = strtolower($repetido);
		$relaciona_a = $result->fields['relaciona_a']; 
		$vmfs=$mfn;		  
		$continua = "no";
		$invs = "";		
		$duplicados = "";
		$dupli = "";
		if($repetido=="s" OR $relaciona_a > 0){
			$continua = "si";
			$inv = $inventario;
			$rel_a = $relaciona_a;
			$rep = $repetido;			
			do{//Recorrer hacia abajo
				$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$que.= "WHERE inventario LIKE '".$rel_a."' ";		
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$inv = $res->fields['inventario'];
				$mf = $res->fields['mfn'];
				if($inv=="0" OR $inv==""){$inv=""; $mf="";}
				else{
					if($vmfs==""){$vmfs = $mf; }
					else{$vmfs.= " ".$mf; }
				}
				$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
				$rel_a = $res->fields['relaciona_a'];
				if($rep=="s" OR $rel_a > 0){$continua = "si";}
				else{$continua = "no"; } 									
			}while($continua=="si");			
		}//($repetido=="s" OR $relaciona_a > 0)
			  
		if($repetido=="s" OR $relaciona_a > 0){
			$continua = "si";
			$inv = $inventario;
			$rel_a = $relaciona_a;
			$rep = $repetido;			
			do{//Recorrer hacia arriba
				$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$que.= "WHERE relaciona_a LIKE '".$inv."' ";				
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$inv = $res->fields['inventario'];
				$mf = $res->fields['mfn'];
				if($inv=="0" OR $mf==""){$inv=""; $mf="";}
				else{
					if($vmfs==""){$vmfs = $mf; }
					else{$vmfs.= " ".$mf;}
				}
				$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
				$rel_a = $res->fields['relaciona_a'];
				if($rep=="s" OR $rel_a > 0){$continua = "si";}
				else{$continua = "no"; } 									
			}while($continua=="si");			
		}//($repetido=="s" OR $relaciona_a > 0)
									
		if($repetido=="s" OR $relaciona_a > 0){
			//vectorizar y ordenar
			$v_mf = explode(" ",$vmfs);
			$count = count($v_mf); echo $count; //exit;
			sort($v_mf);
			//foreach ($v_mf as $key => $val){echo "v_mf[" . $key . "] = " . $val . "\n"; } exit;			
			$mfnInicio = $v_mf[0]; //PRIMER ELEMENTO			
			$count = count($v_mf);//ULTIMO ELEMENTO
			$c = $count-1;
			$mfnFinal = $v_mf[$c]; //echo $mfnFinal; exit;			
		}//($repetido=="s" OR $relaciona_a > 0)	
		
	}else{//($result->RecordCount()>0)
		echo "ERROR";
	}//($result->RecordCount()>0)		
// FIN	
	if($count==0){
		$query = "DELETE FROM unidades WHERE inventario = '".$inventario."'";//echo $query; exit;	
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$afectados = $db->Affected_Rows();	
	}//($count==0)
	echo $count."@@".$invent."@@".$afectados;
}

if($funcion=="busInvC"){
	$cant = 0; $mfn=0; $invMenor= 0; $menor="false";
	//Buscar el mayor número de inventario cargado
	$query = "SELECT inventario FROM unidades ";
	$query.= "WHERE inventario =(SELECT MAX(inventario) FROM unidades) ";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$invMenor = $result->fields['inventario']; //echo $invMenor; exit;	
	if($inventario<$invMenor){		
		$menor = "true";
		$query = "SELECT mfn FROM unidades ";
		$query.= "WHERE inventario LIKE '".$inventario."' ";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$cant = $result->RecordCount();
		if($cant>0){$mfn = $result->fields['mfn']; }
	}
	echo $menor."@@".$cant."@@".$mfn;	
}

if($funcion=="grabaC"){
	if(!isset($inventario)){echo "ERROR"; exit; }
	$afectados=0; $mfn=0;
	//Buscar mayor mfn cargado
	$query = "SELECT mfn FROM unidades ";
	$query.= "WHERE mfn = (SELECT MAX(mfn) FROM unidades)";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$mfn = $result->fields['mfn'];
	if($mfn>0){
		$mfn = $mfn + 1; 
		$query = "INSERT INTO unidades (mfn, inventario, ubicacion) ";
		$query.= "VALUES('$mfn', '$inventario', '$ubicacion')";//echo $query; exit;
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$afectados = $db->Affected_Rows();		
	}//($mfn>0)
	echo $afectados."@@".$mfn;	
}


//***********************************************************
// CONSULTA 
//***********************************************************
if($funcion=="consBa"){
	$cant = 0; $baja = ""; $unidad = ""; $registro="";
	$query = "SELECT uni_bajas.motivo, uni_bajas.baja, uni_bajas.mfn, ";
	$query.= "unidades.inventario, unidades.autor, unidades.titulo, ";
	$query.= "unidades.editorial, unidades.aaaa, unidades.tomo, unidades.revista, ";
	$query.= "unidades.paginas, unidades.edicion, unidades.isbn, unidades.tema_referencia ";	
	$query.= "FROM uni_bajas, unidades ";
	$query.= "WHERE uni_bajas.mfn = unidades.mfn "; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount(); 
	if($cant > 0){
		while(!$result->EOF){
			$mot = $result->fields['motivo'];
			$baj = $result->fields['baja'];
			$mfn = $result->fields['mfn'];
			$inv = $result->fields['inventario'];
			$aut = $result->fields['autor'];
			$tit = $result->fields['titulo'];
			$edit= $result->fields['editorial'];
			$aaa = $result->fields['aaaa'];
			$tom = $result->fields['tomo'];
			$rev = $result->fields['revista'];
			$pags= $result->fields['paginas'];
			$edicion= $result->fields['edicion'];
			//$isb = $result->fields['isbn'];
			$isb = "";
			$temR= $result->fields['tema_referencia'];
			$obss= "";
			$ubi = "";
			$pag = "";
			$dup = "";
			$pags= "";
			$obs = "";
			$ori = "";
			$val = "";
			
			$baja = armaBajas($mfn,$mot,$baj);
			$unidad = armaUnidad($mfn,$inv,$aut,$tit,$edit,$aaa,$obss,$tom,$rev,$ubi,$temR,$pag,$dup,$pags,$obs,$edicion,$isb,$ori,$val);
			$registro.= '<div class="registroB"><div class=datodoble></div>'.$baja.$unidad.'</div>';

			$result->MoveNext();
		}
	}else{//($cant > 0)
		$registro = "No Hay Unidades Dadas de Baja";
	}//($cant > 0)	
	echo utf8_encode($registro);
}

function armaUnidad($mfn,$inv,$aut,$tit,$editorial,$aaa,$obss,$tom,$rev,$ubi,$temR,$pag,$dup,$pags,$obs,$edicion,$isb,$ori,$val){
	
	$unidad = ""; $fila="";
	
	if($tit!=""){
		$unidad.= '<div class="dato"><label class="mayor">'.strtoupper($tit).'</label></div>';
	}
	if($aut!=""){
		$unidad.= '<div class="dato"><label class="eti">Autor:</label>&nbsp;&nbsp;<label>'.$aut.'</label></div>';
	}
	if($temR!=""){
		$unidad.= '<div class="dato"><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label>'.$temR.'</label></div>';
	}
	if($editorial!=""){
		$unidad.= '<div class="dato"><label class="eti">Editorial:</label>&nbsp;&nbsp;<label>'.$editorial.'</label></div>';
	}	
	if($rev!=""){
		$unidad.= '<div class="dato"><label class="eti">N&deg; Revista:</label>&nbsp;&nbsp;<label>'.$rev.'</label></div>';
	}
	if($edicion!="" AND $edicion!="0"){
		$unidad.= '<div class="dato"><label class="eti">Edici&oacute;n:</label>&nbsp;&nbsp;<label>'.$edicion.'</label></div>';
	}
	if($isb!=""){
		$unidad.= '<div class="dato"><label class="eti">Isbn:</label>&nbsp;&nbsp;<label>'.$isb.'</label></div>';
	}
	if($obss!=""){
		$unidad.= '<div class="dato"><label class="eti">Observaciones:</label>&nbsp;&nbsp;<label>'.$obss.'</label></div>';
	}
	
	if($dup!="" AND $dup!="0"){
		$unidad.= $dup;
	}
	
	if($ori!="" AND $ori!="0"){
		$unidad.= '<div class="dato"><label class="eti">Origen:</label>&nbsp;&nbsp;<label>'.$ori;
		if($val!=""){
			if($val>0){
				$val= " $".$val;
			}else{$val=" ".$val; }
		}
		$unidad.= $val.'</label></div>';
	}		
	
	if($aaa!=""){
		$fila.= '<label class="eti">A&ntilde;o:</label>&nbsp;&nbsp;<label>'.$aaa.'&nbsp;&nbsp;|&nbsp;&nbsp;</label>';
	}
	
	if($tom!=""){
		$fila.='<label class="eti">Tomo:</label>&nbsp;&nbsp;<label>'.$tom.'&nbsp;&nbsp;|&nbsp;&nbsp;</label>';
	}
	
	$ubi=trim($ubi); //echo $ubi; exit;	
	if($ubi!=""){
		$ini = '<div class="centro">';
		$fin = '</div>';
		if($ubi=="R." OR $ubi=="R"){
			$unidad=$ini."DATOS DE LA REVISTA".$fin.$unidad;
			$ubi = "Sala de Lectura";
		}else{
			$unidad=$ini."DATOS DEL LIBRO".$fin.$unidad;
		}
	}
	
	$fila.='<label class="eti">Ubicaci&oacute;n:</label>&nbsp;&nbsp;<label>'.$ubi.'&nbsp;&nbsp;|&nbsp;&nbsp;</label>';
	
	$pags = trim($pags);
	if($pags!="0" AND $pags!=""){//$pags="-";}
		$fila.='<label class="eti">P&aacute;gs.:</label>&nbsp;&nbsp;<label>'.$pags.'&nbsp;&nbsp;|&nbsp;&nbsp;</label>';
	}
		
	$fila.='<label class="eti">Inv.:</label>&nbsp;&nbsp;<label>'.$inv.'</label>';
	$unidad.= '<div class="dato"><div class="datos">'.$fila.'</div></div>';
	$unidad.= '<div class="dato">&nbsp;</div>';
	//$unidad.= '<div class="dato">&nbsp;</div>';
	return $unidad;
}

function armaTemario($mfn,$aut,$tit,$temRef,$pag,$obs){
	$tema=""; $fila="";
	
	if($tit!=""){
		$tema.= '<div class="dato"><label class="mayor">'.strtoupper($tit).'</label></div>';
	}
	if($temRef!=""){
		$fila.= '<li><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label>'.$temRef.'</label></li>';		
	}
	if($aut!=""){
		$fila.= '<li><label class="eti">Autor:</label>&nbsp;&nbsp;<label>'.$aut.'</label></li>';		
	}
	if($pag!=""){
		$fila.= '<li><label class="eti">P&aacute;gina:</label>&nbsp;&nbsp;<label>'.$pag.'</label></li>';		
	}
	if($obs!=""){
		$fila.= '<li><label class="eti">Observaciones:</label>&nbsp;&nbsp;<label>'.$obs.'</label></li>';		
	}
	if($mfn!=""){
		$fila.= '<li><label class="eti">Mfn:</label>&nbsp;&nbsp;<label>'.$mfn.'</label></li>';		
	}
	
	if($fila!=""){
		$fila = '<div class="dato"><ul>'.$fila.'</ul></div>';
	}
	
	$tema.= $fila;
	
	$tema.='<div class="datodoble"></div>';
	
	return $tema;
	
}

/*
$db->Close();
*/

function linkDuplicado($in,$mf,$est){	
	switch($est){
		case "d": $estado = "Disponible"; break;
		case "p": $estado = "Prestado"; break;
		case "b": $estado = "Baja"; break;
		default: $estado=""; break;
	}
	$link = '&nbsp;&nbsp;&nbsp;<a href="#" onclick="buscaD(\''.$mf.'\'); return false; ">Invent.: '.$in;
	$link.= ' estado: '.$estado.'</a><br> ';
	return $link;	
}


function armaDu($mf,$in,$aa,$to,$ed,$ub,$or,$va,$re,$re_a,$conLink,$menor){
	$dato = ""; $link = "";
	if($aa!="" AND $aa!= "0"){
		$dato.='<li><label class="eti">A&ntilde;o:</label>&nbsp;&nbsp;<label>'.$aa.'</label></li>';
	}
	
	if($to!="" AND $to!= "0"){
		$dato.='<li><label class="eti">Tomo:</label>&nbsp;&nbsp;<label>'.$to.'</label></li>';
	}
	
	if($ed!="" AND $ed!= "0"){
		$dato.='<li><label class="eti">Edici&oacute;n:</label>&nbsp;&nbsp;<label>'.$ed.'</label></li>';
	}
	
	if($ub!=""){
		$dato.='<li><label class="eti">Ubicaci&oacute;n:</label>&nbsp;&nbsp;<label>'.$ub.'</label></li>';
	}
	
	if($or!=""){
		$dato.='<li><label class="eti">Origen:</label>&nbsp;&nbsp;<label>'.$or.'</label>';
		if($va!=""){$dato.= '&nbsp;&nbsp;<label>'.$or.'</label>'; }
		$dato.= '</li>';
	}
	
	if($in!=""){$fila.='<label class="eti">Inventario:</label>&nbsp;&nbsp;<label>'.$in.'</label>&nbsp;&nbsp;&nbsp;&nbsp;';}	
	if($mf!=""){
		$fila.='<label class="eti">Mfn:</label>&nbsp;&nbsp;<label>'.$mf.'</label>&nbsp;&nbsp;&nbsp;&nbsp;';
	}
	
	$dato.='<li>'.$fila.'</li>';
	
	if($conLink=="m"){
		$link = '<br><a href="#" onclick="editarDu(\''.$mf.'\',\''.$in.'\',\''.$menor.'\'); return false; ">MODIFICAR</a>';	
	}
	$link = '<div class="elLink">'.$link.'</div>';
	$dato.= $link;
	return "<hr>".$dato;
}



function laUnidad($mfn,$inv,$aut,$tit,$editorial,$aaa,$obss,$tom,$rev,$ubi,$temR,$pag,$dup,$pags,$obs,$edicion,$isb,$ori,$val){
	
	$unidad = ""; $fila="";
	
	if($tit!=""){
		$unidad.= '<div class="dato"><label class="mayor">'.strtoupper($tit).'</label></div>';
	}
	if($aut!=""){
		$unidad.= '<div class="dato"><label class="eti">Autor:</label>&nbsp;&nbsp;<label>'.$aut.'</label></div>';
	}
	if($temR!=""){
		$unidad.= '<div class="dato"><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label>'.$temR.'</label></div>';
	}
	if($editorial!=""){
		$unidad.= '<div class="dato"><label class="eti">Editorial:</label>&nbsp;&nbsp;<label>'.$editorial.'</label></div>';
	}	
	if($rev!=""){
		$unidad.= '<div class="dato"><label class="eti">N&deg; Revista:</label>&nbsp;&nbsp;<label>'.$rev.'</label></div>';
	}
	if($edicion!="" AND $edicion!="0"){
		$unidad.= '<div class="dato"><label class="eti">Edici&oacute;n:</label>&nbsp;&nbsp;<label>'.$edicion.'</label></div>';
	}
	if($isb!=""){
		$unidad.= '<div class="dato"><label class="eti">Isbn:</label>&nbsp;&nbsp;<label>'.$isb.'</label></div>';
	}
	if($obss!=""){
		$unidad.= '<div class="dato"><label class="eti">Observaciones:</label>&nbsp;&nbsp;<label>'.$obss.'</label></div>';
	}
	
	if($dup!="" AND $dup!="0"){
		$unidad.= $dup;
	}
	
	if($ori!="" AND $ori!="0"){
		$unidad.= '<div class="dato"><label class="eti">Origen:</label>&nbsp;&nbsp;<label>'.$ori;
		if($val!=""){
			if($val>0){
				$val= " $".$val;
			}else{$val=" ".$val; }
		}
		$unidad.= $val.'</label></div>';
	}		
	
	if($aaa!=""){
		$fila.= '<label class="eti">A&ntilde;o:</label>&nbsp;&nbsp;<label>'.$aaa.'&nbsp;&nbsp;|&nbsp;&nbsp;</label>';
	}
	
	if($tom!=""){
		$fila.='<label class="eti">Tomo:</label>&nbsp;&nbsp;<label>'.$tom.'&nbsp;&nbsp;|&nbsp;&nbsp;</label>';
	}
	
	$ubi=trim($ubi); //echo $ubi; exit;	
	if($ubi!=""){
		$ini = '<div class="centro">';
		$fin = '</div>';
		if($ubi=="R." OR $ubi=="R"){
			$unidad=$ini."DATOS DE LA REVISTA".$fin.$unidad;
			$ubi = "Sala de Lectura";
		}else{
			$unidad=$ini."DATOS DEL LIBRO".$fin.$unidad;
		}
	}
	
	$fila.='<label class="eti">Ubicaci&oacute;n:</label>&nbsp;&nbsp;<label>'.$ubi.'&nbsp;&nbsp;|&nbsp;&nbsp;</label>';
	
	$pags = trim($pags);
	if($pags!="0" AND $pags!=""){//$pags="-";}
		$fila.='<label class="eti">P&aacute;ginas:</label>&nbsp;&nbsp;<label>'.$pags.'&nbsp;&nbsp;|&nbsp;&nbsp;</label>';
	}
		
	$fila.='<label class="eti">Inventario:</label>&nbsp;&nbsp;<label>'.$inv.'</label>';
	$unidad.= '<div class="datos">'.$fila.'</div>';
	return $unidad;
}

function armaBajas($mfn,$motivo,$fechaB){
	$mo=""; $f=""; $mf="";
	//$b.= '<div class="dato">';
	//$b.= '<label class="eti">UNIDAD DADA DE BAJA</label><br>';
	if($mfn!=""){
		$mf = '<div class="dato" style="text-align:right; ">';
		$mf.= '<label class="eti">Mfn:&nbsp;&nbsp;</label><span class="baja">'.$mfn.'&nbsp;&nbsp;</span>';
		$mf.= '</div>';
	}
	
	if($motivo!=""){
		$motivo = strtoupper($motivo);
		$mo = '<div class="dato">';
		$mo.= '<label class="eti">Motivos:&nbsp;&nbsp;</label><span class="baja">'.$motivo.'</span>';
		$mo.= '</div>';
	}
	
	if($fechaB!='0000-00-00 00:00:00'){
		$fe = date("d/m/Y H:i:s", strtotime($fechaB));
		$f = '<div class="dato">';
		$f.= '<label class="eti">Fecha:&nbsp;&nbsp;</label><span class="baja">'.$fe.'</span>';
		$f.= '</div>';
	}	
	
	return $mf.$mo.$f;
}

function rip_tags($string) {  //http://php.net/manual/es/function.strip-tags.php 
    // ----- remove HTML TAGs -----
    $string = preg_replace ('/<[^>]*>/', ' ', $string);   
    // ----- remove control characters -----
    $string = str_replace("\r", '', $string);    // --- replace with empty space
    $string = str_replace("\n", ' ', $string);   // --- replace with space
    $string = str_replace("\t", ' ', $string);   // --- replace with space   
    // ----- remove multiple spaces -----
    $string = trim(preg_replace('/ {2,}/', ' ', $string));   
    return $string;
}
?>