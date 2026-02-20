<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
//Todos los campos de la tabla unidades:
//mfn, inventario, autor, titulo, editorial, aaaa, 
//observaciones, tomo, revista, baja, ubicacion, 
//tema_referencia, pagina, repetido, relaciona_a, 
//paginas, observacion, edicion, isbn, origen, valor 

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
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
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

if($funcion=="actualizaDu"){
	if(!isset($aaaa)){$aaaa="";}
	if(!isset($tomo)){$tomo="";}
	if(!isset($edicion)){$edicion="";}
	if(!isset($ubicacion)){$ubicacion="";}	
	if(!isset($origen)){$origen=""; }
	if(!isset($valor)){$valor=""; }
	
	$msg = "";
	$inventario="0";
	switch($accion){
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
			  
			  if($inventario>0){				  
				  $query = "INSERT INTO unidades (mfn, inventario, aaaa, tomo, ";
				  $query.= "edicion, ubicacion, origen, valor, repetido, relaciona_a) ";
				  $query.= "VALUES('$mfn', '$inventario', '$aaaa', '$tomo', ";
				  $query.= "'$edicion', '$ubicacion', '$origen', '$valor', 's', '0')";
				  //echo $query; exit;
				  $result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
				  $afectados = $db->Affected_Rows();
				  if($afectados!=1){
					  $msg.= "ERROR ALTA en tabla unidades. Función: alta.\n";				
				  }else{//($afectados!=1)
					  //Modificar el campo repetido del inventario original
					  $msg.= "\nALTA EXITOSA DEL DUPLICADO.\n";	
					  $query = "UPDATE unidades SET relaciona_a = '$inventario' ";
					  $query.= "WHERE mfn = '$originalMfn' ";
					 // $query.= "AND mfn = '$originalMfn' "; //echo $query; exit;
					  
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
		break;
	}//switch
	echo utf8_encode($msg."@@".$mfn); 
}

/*
if($funcion=="editarU"){
	$datos = "";
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE inventario LIKE '".$inventario."' ";	
	$query.= "ORDER BY mfn DESC ";
	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount();
	if($cant>0){
		$mfn = $result->fields['mfn'];
		  $datos.= $mfn;
		$inv = $result->fields['inventario'];
		 $datos.= "@@".$inv;
		$aut = $result->fields['autor'];
		  $datos.= "@@".$aut;
		$tit = $result->fields['titulo'];
		  $datos.= "@@".$tit;
		$edi = $result->fields['editorial'];
		  $datos.= "@@".$edi;	
		$aaa = $result->fields['aaaa'];
		  $datos.= "@@".$aaa;
		$tom = $result->fields['tomo'];
		  $datos.= "@@".$tom;
		$rev = $result->fields['revista'];
		  $datos.= "@@".$rev;
		$ubi = $result->fields['ubicacion'];
		  $datos.= "@@".$ubi;
		$obs = $result->fields['observacion']; 
		  $datos.= "@@".$obs;
		$pag = $result->fields['paginas'];	
		  $datos.= "@@".$pag;	
		$edicion = $result->fields['edicion'];
		  $datos.= "@@".$edicion;		
		$isbn = $result->fields['isbn'];
		  $datos.= "@@".$isbn;	
		$tema = $result->fields['tema'];
		  $datos.= "@@".$tema;			
		$observacionU = $result->fields['observacion'];
		  $datos.= "@@".$tema;	
		$origen = $result->fields['origen'];
		  $datos.= "@@".$origen;		
		$valor = $result->fields['valor'];
		  $datos.= "@@".$valor;			
		
	}//($cant>0)
	echo utf8_encode($datos);
}
*/
/*
if($funcion=="modifica"){
	if(!isset($revista)){$revista="";}
	if(!isset($autor)){$autor="";}	
	if(!isset($edicion)){$edicion="";}
	if(!isset($aaaa)){$aaaa="";}
	if(!isset($paginas)){$paginas="";}
	if(!isset($numrevista)){$numrevista="";}
	
	$query = "UPDATE unidades SET titulo = '$titulo', ";
	$query.= "autor = '$autor', ";
	$query.= "editorial = '$editorial', ";
	$query.= "edicion = '$edicion', ";
	$query.= "aaaa = '$aaaa', ";	
	$query.= "tomo = '$tomo', ";		  
	$query.= "revista = '$numrevista', ";		  
	$query.= "ubicacion = '$ubicacion', ";		  
	$query.= "paginas = '$paginas', ";	
	$query.= "isbn = '$isbn', ";	
	$query.= "observacion = '$observacion', ";
	$query.= "origen = '$origen', ";
	$query.= "valor = '$valor' ";
	
	$query.="WHERE inventario = '$inventario'";
	//echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
	echo $afectados;
}
*/


if($funcion=="alta"){
	$afectados=0;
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
		if($inventario>0){
			//Insertar en unidades
			$inventario = $inventario + 1;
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
			
			$query = "INSERT INTO unidades (mfn, inventario, autor, titulo, editorial, aaaa, ";
			$query.= "observaciones, tomo, revista, baja, ubicacion, ";
			$query.= "tema_referencia, pagina, repetido, relaciona_a, ";
			$query.= "paginas, observacion, edicion, isbn, origen, valor)";
			$query.= "VALUES('$mfn', '$inventario', '$autor', '$titulo', '$editorial', '$aaaa', ";
			$query.= "'$observaciones', '$tomo', '$revista', '$baja', '$ubicacion', ";
			$query.= "'$tema_referencia', '$pagina', '$repetido', '$relaciona_a', ";
			$query.= "'$paginas', '$observacion', '$edicion', '$isbn', '$origen', '$valor')";			
			//echo $query; exit;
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

if($funcion=="buscaUSolo"){
	$unidad="";
	//$temario="";
	//$tema="";	
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";

	if(isset($mfn)){
		$query.= "WHERE mfn LIKE '".$mfn."')";
	}
	if(isset($inventario)){
		$query.= "WHERE inventario LIKE '".$inventario."')";
	}
	//echo $query; exit;
		
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); // echo $cant; exit;
	if($cant>0){//al ser el menor mfn nos tiene que dar un solo registro que es la unidad
		$mfn = $result->fields['mfn']; //echo $mfn; exit;
		$inventario = $result->fields['inventario'];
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
		$repetido = $result->fields['repetido'];
		$relaciona_a = $result->fields['relaciona_a'];
		$paginas = $result->fields['paginas'];
		$observacion = $result->fields['observacion'];
		$edicion = $result->fields['edicion'];
		$isbn = $result->fields['isbn'];
		$origen = $result->fields['origen'];
		$valor = $result-> fields['valor'];
		
		$unidad = armaUnidad($mfn,$inventario,$autor,$titulo,$editorial,$aaaa,$observaciones,$tomo,$revista,$baja,$ubicacion,$tema_referencia,$pagina,$repetido,$relaciona_a,$paginas,$observacion,$edicion,$isbn,$origen,$valor);
	}
	echo utf8_encode($mfn."@@".$unidad);
	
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
	$cant = $result->RecordCount(); // echo $cant; exit;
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



if($funcion=="buscaUni"){
	$unidad="";
	$temario="";
	$tema="";	
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";

	if(isset($mfn)){
		$query.= "WHERE mfn LIKE '".$mfn."')";
	}
	if(isset($inventario)){
		$query.= "WHERE inventario LIKE '".$inventario."')";
	}
	//echo $query; exit;
	
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); // echo $cant; exit;
	if($cant>0){//al ser el menor mfn nos tiene que dar un solo registro que es la unidad
		$mfn = $result->fields['mfn']; //echo $mfn; exit;
		$inventario = $result->fields['inventario'];
		$autor = $result->fields['autor']; 
		$titulo = $result->fields['titulo'];
		$editorial = $result->fields['editorial'];
		$aaaa = $result->fields['aaaa'];
		$observaciones = $result->fields['observaciones'];
		$tomo = $result->fields['tomo'];
		$revista = $result->fields['revista']; //echo $revista; exit;
		//$baja = $result->fields['baja'];
		$ubicacion = $result->fields['ubicacion'];
		$tema_referencia = $result->fields['tema_referencia'];
		$pagina = $result->fields['pagina']; //echo $pagina; exit;
		$repetido = $result->fields['repetido']; $repetido = strtolower($repetido); 
		//echo "<br>repetido ".$repetido;
		$relaciona_a = $result->fields['relaciona_a'];		
		//echo "<br>relaciona_a ".$relaciona_a;
		//BUSCAR DUPLICADOS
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
				//$est = $res->fields['estado'];
				if($inv=="0" OR $inv==""){$inv=""; $mf="";}
				else{
					if($invs==""){$invs.= $inv."@".$mf; }
					else{$invs.= " ".$inv."@".$mf; }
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
				if($inv=="0" OR $inv==""){$inv=""; $mf="";}
				else{
					if($invs==""){$invs.= $inv."@".$mf; }
					else{$invs.= " ".$inv."@".$mf; }
				}
				$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
				$rel_a = $res->fields['relaciona_a'];
				if($rep=="s" OR $rel_a > 0){$continua = "si";}
				else{$continua = "no"; } 									
			}while($continua=="si");			
		}//($repetido=="s" OR $relaciona_a > 0)
		
		if($repetido=="s" OR $relaciona_a > 0){
			//echo "<br>invs ".$invs."<br>";
			$invs = trim($invs);
			$v_invs = explode(" ",$invs);
			$count = count($v_invs);
			for($i=0;$i<$count;$i++){
				$vec = explode("@",$v_invs[$i]);
				$in = $vec[0];
				$mf = $vec[1];
				$que = "SELECT estado FROM unidades ";
				$que.= "WHERE inventario LIKE '".$in."' ";
				$que.= "AND mfn LIKE '".$mf."' ";
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());
				$est = $res->fields['estado'];
				//echo "que: ".$que."<br>";	echo "est: ".$est."<br>";
				$duplicado = linkDuplicado($in,$mf,$est);
				$duplicados.= $duplicado;
			}
			$dupli = '<div class="dato">';
			$dupli.= '<label class="eti">Duplicados</label><br>'.$duplicados.'</div>';
		}//($repetido=="s" OR $relaciona_a > 0)
		
		//echo $dupli; exit;
				
		$paginas = $result->fields['paginas'];
		$observacion = $result->fields['observacion'];
		$edicion = $result->fields['edicion'];
		$isbn = $result->fields['isbn'];
		$origen = $result->fields['origen'];
		$valor = $result-> fields['valor'];
		
		$unidad = armaUnidad($mfn,$inventario,$autor,$titulo,$editorial,$aaaa,$observaciones,$tomo,$revista,$ubicacion,$tema_referencia,$pagina,$dupli,$paginas,$observacion,$edicion,$isbn,$origen,$valor);
		
		//CONSULTAR LOS TEMARIOS ASOCIADOS
		$query = "SELECT mfn, autor, titulo, observaciones, tema_referencia, pagina FROM unidades ";
		$query.= "WHERE mfn NOT LIKE '".$mfn."' ";
		$query.= "AND inventario LIKE '".$inventario."' ";
		$query.= "ORDER BY mfn ASC ";//echo $query; exit;
	
		$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
		$can= $result->RecordCount(); // echo $can; exit;
		if($can > 0){
			while(!$result->EOF){	
			  $mfn = $result->fields['mfn']; //echo $mfn; exit;
			  $autor = $result->fields['autor'];
			  $titulo = $result->fields['titulo'];
			  $observaciones = $result->fields['observaciones'];
			  $temR = $result->fields['tema_referencia'];
			  $pagina = $result->fields['pagina']; 	
			  
			  $temario = armaTemario($mfn,$autor,$titulo,$temR,$pagina,$observaciones);
			  $tema.= $temario;
			  
			  $result->MoveNext();
			}//while
			$tema = '<div class="centro"><b>Temario: '.$can.' Encontrados</b></div>' . $tema;
		}//($can > 0)
		
	}//($cant>0)
	
	if($unidad!="" AND $tema!=""){
		echo utf8_encode($unidad."<br>".$tema);
	}else{echo utf8_encode($unidad.$tema); }
}
		
		


/*
if($funcion=="elimina"){
	$query = "DELETE FROM unidades WHERE inventario = '".$inventario."'";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$reg1 = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete ) 
	
	$query = "DELETE FROM temarios WHERE inventario = '".$inventario."'";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$reg2 = $db->Affected_Rows();
	
	echo $reg1."@@".$reg2;
}

*/
/*
if($funcion=="eliminableU"){
	$unidad="";
	$temario="";
	$tema="";	
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE inventario LIKE '".$inventario."' ";
	$query.= "ORDER BY inventario DESC ";
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); // echo $cant; exit;
	if($cant>0){
			
		$mfn = $result->fields['mfn']; //echo $mfn; exit;
		$inventario = $result->fields['inventario'];
		$titulo = $result->fields['titulo'];
		$autor = $result->fields['autor'];
		$editorial = $result->fields['editorial'];
		$edicion = $result->fields['edicion'];
		$aaaa = $result->fields['aaaa'];
		$tomo = $result->fields['tomo'];
		$revista = $result->fields['revista']; //echo $revista; exit;
		$ubicacion = $result->fields['ubicacion'];
		//$repetido= $result->fields['repetido']; 
		$repetido = "";
		$paginas = $result->fields['paginas']; //echo $paginas; exit;
		$isbn = $result->fields['isbn'];
		$obs = $result->fields['observacion']; //echo $obs; exit;
		$origen = $result->fields['origen'];
		$valor = $result-> fields['valor'];
		
		$unidad = armaUnidad($mfn,$inventario,$titulo,$autor,$editorial,$edicion,$aaaa,$tomo,$revista,$ubicacion,$repetido,$paginas,$isbn,$obs,$origen,$valor);
		
		$link = '<br><a href="#" onclick="eliminaU(\''.$inventario.'\'); return false; ">ELIMINAR</a>';
		$link = '<div class="elLink">'.$link.'</div>';
		$unidad.= $link;
		
		///Mostrar temas que corresponden a la unidad
		$query = "SELECT * FROM temarios ";
		$query.= "WHERE inventario LIKE '".$inventario."' ";
		$query.= "AND pagina > 0 ";
		$query.= "ORDER BY pagina ";
		$res = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
		$can = $res->RecordCount();
		if($can>0){
			while(!$res->EOF){
				$mfn= $res->fields['mfn'];
				$inventario= $res->fields['inventario'];
				$autor= $res->fields['autor'];
				$titulo= $res->fields['titulo'];
				$temaRef= $res->fields['tema_referencia'];
				$pagina= $res->fields['pagina'];
				$observaciones= $res->fields['observaciones'];
				$temario = armaTemario($mfn,$autor,$titulo,$temaRef,$pagina,$observaciones);
				$tema.= $temario;
				$res->MoveNext();
			}
			$tema = '<div class="centro"><b>Temario: '.$can.' Encontrados</b></div>' . $tema;			
		}
		if($unidad!="" AND $tema!=""){
			echo utf8_encode($unidad."<br>".$tema);
		}else{ echo utf8_encode($unidad.$tema); }
	}else{ echo $unidad; }
	$db->Close();
}
*/
function armaUnidad($mfn,$inv,$aut,$tit,$editorial,$aaa,$obss,$tom,$rev,$ubi,$temR,$pag,$dup,$pags,$obs,$edicion,$isb,$ori,$val){
	//echo $rel_a; exit;
	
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
		$fila.= '<label class="eti">A&ntilde;o:</label>&nbsp;&nbsp;<label>'.$aaa.'&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</label>';
	}
	
	if($tom!=""){
		$fila.='<label class="eti">Tomo:</label>&nbsp;&nbsp;<label>'.$tom.'&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</label>';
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
	
	$fila.='<label class="eti">Ubicaci&oacute;n:</label>&nbsp;&nbsp;<label>'.$ubi.'&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</label>';
	
	$pags = trim($pags);
	if($pags!="0" AND $pags!=""){//$pags="-";}
		$fila.='<label class="eti">P&aacute;ginas:</label>&nbsp;&nbsp;<label>'.$pags.'&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</label>';
	}
		
	$fila.='<label class="eti">Inventario:</label>&nbsp;&nbsp;<label>'.$inv.'</label>';
	$unidad.= '<div class="datos">'.$fila.'</div>';
	return $unidad;
}

function armaTemario($mfn,$aut,$tit,$temRef,$pag,$obs){
	$tema=""; $fila="";
	
	if($tit!=""){
		$tema.= '<div class="dato"><label class="mayor">'.strtoupper($tit).'</label></div>';
	}
	if($temRef!=""){
		$fila.= '<li><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label>'.$temRef.'</label></li>';
		//$tema.= '<div class="dato"><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label>'.$temRef.'</label></div>';
	}
	if($aut!=""){
		$fila.= '<li><label class="eti">Autor:</label>&nbsp;&nbsp;<label>'.$aut.'</label></li>';
		//$tema.= '<div class="dato"><label class="eti">Autor:</label>&nbsp;&nbsp;<label>'.$aut.'</label></div>';
	}
	if($pag!=""){
		$fila.= '<li><label class="eti">P&aacute;gina:</label>&nbsp;&nbsp;<label>'.$pag.'</label></li>';
		//$tema.= '<div class="dato"><label class="eti">P&aacute;gina:</label>&nbsp;&nbsp;<label>'.$pag.'</label></div>';
	}
	if($obs!=""){
		$fila.= '<li><label class="eti">Observaciones:</label>&nbsp;&nbsp;<label>'.$obs.'</label></li>';
		//$tema.= '<div class="dato"><label class="eti">Observaciones:</label>&nbsp;&nbsp;<label>'.$obs.'</label></div>';
	}
	if($mfn!=""){
		$fila.= '<li><label class="eti">Mfn:</label>&nbsp;&nbsp;<label>'.$mfn.'</label></li>';
		//$tema.= '<div class="dato"><label class="eti">Mfn:</label>&nbsp;&nbsp;<label>'.$mfn.'</label></div>';
	}
	
	if($fila!=""){
		$fila = '<div class="dato"><ul>'.$fila.'</ul></div>';
	}
	
	$tema.= $fila;
	
	
	$tema.='<div class="dato"><hr></div>';
	
	return $tema;
	
}
/*
	$query = "INSERT INTO unidades (fecha, numero, caratula, ";
	$query.= "juez, instancia, circunscripcion, tipo, ";
	$query.= "materia, voces, web, alta) ";
	$query.= "VALUES ('$fecha', '$numero', '$caratula', ";
	$query.= "'$juez', '$instancia', '$circunscripcion', '$tipo', ";
	$query.= "'$materia', '$voces', '$web', '$alta')";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
*/

/*
if($funcion=="buscaFal"){
	//fecha; numero; tribunal=$breve."@".$circunscripcion."@".$id;
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$tri = explode("@",$tribunal);
	$instancia = $tri[0];
	$circunscripcion = $tri[1];
	$id_tribunal = $tri[2];
	$query = "SELECT * FROM jc_fallos WHERE ";
	$query.= "numero LIKE '".$numero."' ";
	$query.= "AND fecha = '".$fecha."' ";
	$query.= "AND instancia LIKE '".$instancia."' ";
	$query.= "AND circunscripcion LIKE '".$circunscripcion."' ";//echo $query;exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount();
	$id_fallo = $result->fields['id_fallo'];
	echo $cant."@".$id_fallo;	
}

if($funcion=="grabaFal"){
	//fecha;tribunal;numero;caratula;juez;tipo;materia;voces;web;
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$tri = explode("@",$tribunal);
	$instancia = $tri[0];
	$circunscripcion = $tri[1];
	$id_tribunal = $tri[2];
	$alta = date('YmdHis');
	$query = "INSERT INTO jc_fallos (fecha, numero, caratula, ";
	$query.= "juez, instancia, circunscripcion, tipo, ";
	$query.= "materia, voces, web, alta) ";
	$query.= "VALUES ('$fecha', '$numero', '$caratula', ";
	$query.= "'$juez', '$instancia', '$circunscripcion', '$tipo', ";
	$query.= "'$materia', '$voces', '$web', '$alta')";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
	if($afectados==1){
		//consulto el id del nuevo fallo grabado,
		$query = "SELECT id_fallo FROM jc_fallos ";
		$query.= "WHERE id_fallo = (SELECT MAX(id_fallo) FROM jc_fallos)";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$id_fallo = $result->fields['id_fallo'];	
	}else{$id_fallo="";}
	echo $afectados."@".$id_fallo;	
}


//	$fecha = date('d/m/Y', strtotime($fecha));
	


if($funcion=="modificaFal"){
	//id_fallo;fecha;tribunal;numero;caratula;juez;tipo;materia;voces;web;
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$tri = explode("@",$tribunal);
	$instancia = $tri[0];
	$circunscripcion = $tri[1];
	$id_tribunal = $tri[2];
	$alta = date('YmdHis');
	$query = "UPDATE jc_fallos SET fecha = '$fecha', ";
	$query.= "numero = '$numero', ";
	$query.= "caratula = '$caratula', ";
	$query.= "alta = '$alta' ";		  
	$query.="WHERE id_fallo = '$id_fallo'";
	//echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
	echo $afectados."@".$id_fallo;;
}

if($funcion=="eliminaFal"){
	//id, sumario
	$query = "DELETE FROM jc_fallos WHERE id_fallo = '".$id_fallo."'";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete ) 
	echo $registros;
}
$db->Close();
*/

function linkDuplicado($in,$mf,$est){	
	switch($est){
		case "d": $estado = "Disponible"; break;
		case "p": $estado = "Prestado"; break;
		case "b": $estado = "Baja"; break;
		default: $estado=""; break;
	}
	//$link = '<br><a href="#" onclick="eliminaU(\''.$inventario.'\'); return false; ">ELIMINAR</a>';
	//	$link = '<div class="elLink">'.$link.'</div>';
	$link = '&nbsp;&nbsp;&nbsp;<a href="#" onclick="buscaD(\''.$mf.'\'); return false; ">Invent.: '.$in;
	$link.= ' estado: '.$estado.'</a><br> ';
	return $link;	
}

?>