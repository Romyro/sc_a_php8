<?php
include("../../../adodb/adodb.inc.php"); 
include('../../../../../Connections/bibli.php');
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
// BUSCAR
// *************************************************************
if($funcion=="buscar"){
	$i=0; $unidad=""; $tema=""; $estad=""; $lineas = "";
	$query = "SELECT * FROM unidades ";
	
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
			$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
			$query.= "WHERE (ubicacion LIKE '".$dato.".') "; 
			$query.= "OR (ubicacion LIKE '".$dato."')) "; break;		
		case "autor":			
			$query.= $q;
			$query.= $queryA; 
			$query.= " ORDER BY inventario DESC "; break;		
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
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	if($cant>0){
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
		  $origen = $result->fields['origen'];
		  //$valor = $result-> fields['valor'];		
		  $estado = $result-> fields['estado'];	
		  $repetido = $result->fields['repetido']; $repetido = strtolower($repetido); 	
		  $relaciona_a = $result->fields['relaciona_a'];
		
		  if($campo=="todo" OR $campo=="autor" OR $campo=="tema" OR $campo=="titulo"){
		  	$i++; $lineas=""; $linea="";
			
			$queryU = "SELECT ubicacion, aaaa FROM unidades ";
			$queryU.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
			$queryU.= "WHERE inventario LIKE '".$inventario."') "; //echo $queryU; exit;
			$resU = $db->Execute($queryU) or die("Error: $queryU. " . $db->ErrorMsg());
			$canU= $resU->RecordCount();  //echo $canU; exit;
			while(!$resU->EOF){
				$ub = $resU->fields['ubicacion']; //echo $mfn; exit;
				$aa = $resU->fields['aaaa'];
				$linea = armaLinea($campo,$mfn,$inventario,$autor,$titulo,$tema_referencia,$i,$cant,$estado,$pagina,$ub, $aa); //echo $linea; exit;				
				$lineas.= $linea;
				$resU->MoveNext();
			}			
		  }//($campo=="todo" OR $campo=="autor" OR $campo=="tema" OR $campo=="titulo")
		 
		  $result->MoveNext();
		}//while(!$result->EOF){
		
		echo $lineas; exit;
		if($campo=="inventario" OR $campo=="ubicacion"){
			$unidad="";
			$temario="";
//**********************************************************
// ESTADO
//**********************************************************  
			switch($estado){
			  case "d": $estad = "Disponible"; break;
			  case "p": $estad = '<label class="eti"><span class="naranja">Prestado</span></label>'; 
				  $queE = "SELECT * FROM uni_prestamos WHERE inventario LIKE '".$inventario."' ";
				  $resE = $db->Execute($queE) or die("Error: $queE. " . $db->ErrorMsg());
				  $canE= $resE->RecordCount(); // echo $can; exit;
				  if($canE>0){
					  $id_prestamo = $resE->fields['id_prestamo'];									
					  $fechaP = $resE->fields['fecha']; $fechaB = date("d/m/Y H:i:s", strtotime($fechaP));
					  $estad.= '<span class="naranja">&nbsp;'.$fechaB.'</span>';
					  $apenom = $resE->fields['apenom'];
					  $estad.= '<span class="naranja">&nbsp;a:&nbsp;'.strtoupper($apenom).'</span>';
					  $domicilio = $resE->fields['domicilio'];
					  $estad.= '<span class="naranja">&nbsp;-&nbsp;'.$domicilio.'</span>';
					  $telefono = $resE->fields['telefono'];
					  $estad.= '<span class="naranja">&nbsp;-&nbsp;'.$telefono.'</span>';
				  }				
			  break;
			  
			  
			  case "b": $estad = '<label class="eti"><span class="rojo">Dado de Baja:</span></label>'; 
				  $queE = "SELECT * FROM uni_bajas WHERE inventario LIKE '".$inventario."' "; 
				  $resE = $db->Execute($queE) or die("Error: $queE. " . $db->ErrorMsg());
				  $canE= $resE->RecordCount(); // echo $can; exit;
				  if($canE>0){
					  $id_baja = $resE->fields['id_baja'];				
					  $fechaB = $resE->fields['baja']; $fechaB = date("d/m/Y H:i:s", strtotime($fechaB));
					  $estad.= '<span class="rojo">&nbsp;'.$fechaB.'</span>';
					  $motivo = $resE->fields['motivo'];
					  $estad.= '<label class="eti">&nbsp;-&nbsp;<span class="rojo">Motivo: </span></label><span class="rojo">'.$motivo."</span>";
				  }			
			  break;
			}
// FIN ESTADO
			
				  
//**********************************************************
// Buscar Duplicados		
//**********************************************************
			$vmfs=$mfn; $continua = "no"; $invs = "";	$duplicados = ""; $dupli = "";
			if($repetido=="s" OR $relaciona_a > 0){
			  $continua = "si"; $inv = $inventario;				
			  $rel_a = $relaciona_a; $rep = $repetido;			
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
			  $continua = "si"; $inv = $inventario;
			  $rel_a = $relaciona_a; $rep = $repetido;			
			  do{	//Recorrer hacia arriba					  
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
			  $vmfs = trim($vmfs);
			  $v_mf = explode(" ",$vmfs);
			  $count = count($v_mf);
			  //foreach ($v_mf as $key => $val){echo "v_mf[" . $key . "] = " . $val . "\n"; } echo $mfn; exit;
			  for($i=0;$i<$count;$i++){
				$mf = $v_mf[$i];
				if($mf!=$mfn){
					$que = "SELECT inventario, estado FROM unidades ";
					$que.= "WHERE mfn LIKE '".$mf."' ";
					//$que.= "AND mfn NOT LIKE '".$mfn."' ";
					$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());
					$in = $res->fields['inventario'];
					$est = $res->fields['estado'];
					$duplicado = linkDuplicado($in,$mf,$est);
					$duplicados.= $duplicado;
				}
			  }
			  $dupli = '<div class="dato">';
			  $dupli.= '<label class="eti">Duplicados</label><br>'.$duplicados.'</div>';						
			}//($repetido=="s" OR $relaciona_a > 0)
// Fin Duplicados
			
			
			
			
			$unidad = armaUnidad($mfn,$inventario,$autor,$titulo,$editorial,$aaaa,$observaciones,$tomo,$revista,$ubicacion,$tema_referencia,$pagina,$dupli,$paginas,$observacion,$edicion,$isbn,$estad);
			//Buscar Temario
			$temarios = "";
			$queryT = "SELECT mfn, autor, titulo, tema_referencia, pagina, observacion ";
			$queryT.= "FROM unidades WHERE inventario LIKE '".$inventario."' ";
			$queryT.= "AND mfn NOT LIKE '".$mfn."' ";
			$queryT.= "ORDER BY pagina "; //echo $queryT; exit;
			$resT = $db->Execute($queryT) or die("Error: $queryT. " . $db->ErrorMsg());
			$canT = $resT->RecordCount();
			if($canT > 0){
				$t=0;
				while(!$resT->EOF){
					$mfnT = $resT->fields['mfn'];
					$autorT = $resT->fields['autor'];
					$tituloT = $resT->fields['titulo'];
					$temaReT = $resT->fields['tema_referencia'];
					$paginaT = $resT->fields['pagina'];
					$observacionT = $resT->fields['observacion'];
					$t++;
					$temario = armaTemario($mfnT,$autorT,$tituloT,$temaReT,$paginaT,$observacionT,$canT,$t);
					$temarios.= $temario;
					
					$resT->MoveNext();
				}//while(!$resT->EOF){
			}//($canT > 0)
			$lineas = $unidad.$temarios;
			
			
		}//($campo=="inventario" OR $campo=="ubicacion")
	}//($cant>0)
	$db->Close(); echo utf8_encode($lineas);
}


function separar($s,$c){//$s= string, cadena; $c=campo para armar sql	
	$s = trim($s);
	//$s = str_replace("  "," ",$s);
	$que = '  ';
	$por = ' ';
	while(strpos($s,"  ")){
 		$s= str_replace($que,$por,$s);
	}
	//$s = strtr($s, "  ", " ");
	$v = explode(" ",$s);
	$ln = count($v);
	$sql = "";	
	switch($c){
		case "autor":
		  $sql.= "WHERE autor LIKE '%".$v[0]."%' ";
		  for($i=1;$i<$ln;$i++){$sql.= "AND autor LIKE '%".$v[$i]."%' "; }
		break;
		case "titulo": 
		  $sql.= "WHERE titulo LIKE '%".$v[0]."%' ";
		  for($i=1;$i<$ln;$i++){$sql.= " AND titulo LIKE '%".$v[$i]."%'"; }
		break;
		case "tema": 
          $sql.= "WHERE tema_referencia LIKE '%".$v[0]."%' ";
		  for($i=1;$i<$ln;$i++){$sql.= " AND tema_referencia LIKE '%".$v[$i]."%'"; }
		break;
		case "todo":
		  $sql.= "WHERE CONCAT";
		  $sql.= "(autor,titulo,tema_referencia) LIKE '%".$v[0]."%'"; 
		  for($i=1;$i<$ln;$i++){
			$sql.= " AND CONCAT";
			$sql.= "(autor,titulo,tema_referencia) LIKE '%".$v[$i]."%'"; 				
		  }//for		
		break;
	} //echo $sql; exit;	
	//$sql.= " ORDER BY inventario ";
	return $sql;
}


function armaUnidad($mfn,$inv,$aut,$tit,$editorial,$aaa,$obss,$tom,$rev,$ubi,$temR,$pag,$dup,$pags,$obs,$edicion,$isb,$estado){
	//echo $rel_a; exit; 
	//echo $estado; exit;
	
	
	$unidad = ""; $fila="";
	
	if($tit!=""){$unidad.= '<div class="titulo">'.strtoupper($tit).'</div>'; }
	if($aut!=""){
		$unidad.= '<div class="dato"><label class="eti">Autor:</label>&nbsp;&nbsp;<label>'.$aut.'</label></div>'; }
	if($temR!=""){$temR = strtoupper($temR);
		$unidad.= '<div class="dato"><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label>'.$temR.'</label></div>'; }
	if($editorial!=""){
		$unidad.= '<div class="dato"><label class="eti">Editorial:</label>&nbsp;&nbsp;<label>'.$editorial.'</label></div>';}	
	if($rev!=""){
		$unidad.= '<div class="dato"><label class="eti">N&deg; Revista:</label>&nbsp;&nbsp;<label>'.$rev.'</label></div>';}
	if($edicion!="" AND $edicion!="0"){
		$unidad.= '<div class="dato"><label class="eti">Edici&oacute;n:</label>&nbsp;&nbsp;<label>'.$edicion.'</label></div>';}
	if($isb!=""){
		$unidad.= '<div class="dato"><label class="eti">Isbn:</label>&nbsp;&nbsp;<label>'.$isb.'</label></div>';}
	if($obss!=""){
		$unidad.= '<div class="dato"><label class="eti">Observaciones:</label>&nbsp;&nbsp;<label>'.$obss.'</label></div>';}
	
	
	if($dup!="" AND $dup!="0"){$unidad.= $dup; }
	
	if($estado!=""){
		$estad = linkEstado($inv, $mfn);
		$unidad.='<div id="estado_'.$mfn.'_'.$inv.'" class="dato">'.$estad.'</div>';
	} 
	
	$fila.='<label class="eti">Inventario:</label>&nbsp;&nbsp;<label>'.$inv.'&nbsp;&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;&nbsp;</label>';
	
	if($aaa!=""){
		$fila.= '<label class="eti">A&ntilde;o:</label>&nbsp;&nbsp;<label>'.$aaa.'&nbsp;&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;&nbsp;</label>';
	}
	
	if($tom!=""){
		$fila.='<label class="eti">Tomo:</label>&nbsp;&nbsp;<label>'.$tom.'&nbsp;&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;&nbsp;</label>';
	}
	
	$pags = trim($pags);
	if($pags!="0" AND $pags!=""){//$pags="-";}
		$fila.='<label class="eti">P&aacute;ginas:</label>&nbsp;&nbsp;<label>'.$pags.'&nbsp;&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;&nbsp;</label>';
	}
	
	$ubi=trim($ubi); //echo $ubi; exit;	
	if($ubi!=""){
		$ini = '<div class="tipo">';
		$fin = '</div>';
		if($ubi=="R." OR $ubi=="R"){
			$unidad=$ini."REVISTA".$fin.$unidad;
			$ubi = "Sala de Lectura";
		}else{$unidad=$ini."LIBRO".$fin.$unidad; }
	}
	
	$fila.='<label class="eti">Ubicaci&oacute;n:</label>&nbsp;&nbsp;<label><span class="verde"><b>'.$ubi.'</b></span>&nbsp;&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;&nbsp;</label>';	
		
	
	$unidad.= '<div class="dato">'.$fila.'</div>';
	
	

	return $unidad.'<div class="dato" ><label class="eti">&nbsp;</label>&nbsp;</div>';
	
}


function armaTemario($mfn,$aut,$tit,$temRef,$pag,$obs,$canT,$t){
	$tema='';
	$navega = '<div class="navega">Tema: '.$t.' de '.$canT.'&nbsp;&nbsp;|&nbsp;&nbsp;';
	$navega.= '<a href="#navigation" title="Subir">Subir</a></div>';
	$tema.=$navega;
	$tema.= '<br>';
	$fila=''; $fi='<div class="tema">';
	
	if($tit!=""){
		$tema.= '<div class="temas">';
		$tema.= '<div class="tema"><label class="mayor">'.strtoupper($tit).'</label></div>';
	}
	if($temRef!=""){$temRef=strtolower($temRef);
		$fila.= '<div class="tema"><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label class="tRef">'.ucwords($temRef).'</label></div>';
	}
	if($aut!=""){$link='';
		//separar autores;
		//Sacar los punto del string aut
		while(strpos($aut, '.') !== false)
		$aut = str_replace('.', '', $aut); 
		//Sacar las comas del string aut
		while(strpos($aut, ',') !== false)
    	$aut = str_replace(',', '', $aut); 
		
		$aut = trim($aut);
		$vAu = explode(";",$aut);
		$lon = count($vAu); //echo $lon; exit;
		for($j=0;$j<$lon;$j++){
			$au = $vAu[$j]; 
			$au = trim($au); 
			$link.= '<a href="error.php" onclick="buscar(\'autor\',\'';
			$link.= $au; //echo $link; exit;
			$link.= '\',\'1936\'); return false; ">';
			$link.= $au; 
			$link.= '</a><b>&nbsp;&nbsp;|&nbsp;&nbsp;</b>'; //echo $link; exit;
		} //echo $link; exit;
		$fi.= '<label class="eti">Autor:</label>&nbsp;&nbsp;<label>';
		$fi.= $link;
		$fi.= '</label>'; //echo $fila; exit;
	}
	if($pag!=""){
		$fi.= '<label class="eti">P&aacute;gina:</label>&nbsp;&nbsp;<label>'.$pag.'</label><b>&nbsp;&nbsp;|&nbsp;&nbsp;</b>';
	}
	
	$fila.= $fi.'</div>';
	
	if($obs!=""){
		$fila.= '<label class="eti">Observaciones:</label>&nbsp;&nbsp;<label>'.$obs.'</label><b>&nbsp;&nbsp;|&nbsp;&nbsp;</b>';
	}
		
	if($fila!=""){
		$fila.= '<div class="tema">&nbsp;</div>';
		$fila.= '</div>';
	}
	
	$tema.= $fila;	
	
	
	
	//$tema.='<div class="dato"><hr></div>';
	
	return $tema;
	
}

function linkDuplicado($in,$mf,$est){	
	switch($est){
		case "d": $estado = "Disponible"; break;
		case "p": $estado = "Prestado"; break;
		case "b": $estado = "Baja"; break;
		default: $estado=""; break;
	}
	$link = '&nbsp;&nbsp;&nbsp;<a href="error.php" onclick="buscar(\'inventario\',\''.$in.'\',\'1936\'); return false; ">Invent.: '.$in;
	$link.= ' estado: '.$estado.'</a><br> ';
	return $link;	
}

function armaLinea($campo,$mfn,$inv,$aut,$tit,$temR,$i,$cant,$estado,$pag,$ubi,$aaa){		
	$li = "";
	$aut = trim($aut);
	$tit = trim($tit);
	$temR = trim($temR);
	$abajo = "";
	$abajo1 = ''; //$abajo1 = '<span class="arriba">';
	$abajo2 = ''; //'</span>';
	switch($campo){
		case "autor": 
			$li.= trim($aut);	
			if($tit!=""){$abajo.= '<div class="dato"><label class="eti">T&iacute;tulo:&nbsp;&nbsp;</label>'.strtoupper($tit).'</div>'; }
			if($temR!=""){$abajo.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.ucwords($temR).'</div>'; }
		break;
		
		case "tema": $li.= strtoupper($temR);	
			if($tit!=""){$abajo.= '<div class="dato"><label class="eti">T&iacute;tulo:&nbsp;&nbsp;</label>'.strtoupper($tit).'</div>'; }
			if($aut!=""){$abajo.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$aut.'</div>'; }
		break;
		
		case "titulo": $li.= strtoupper($tit);							
			if($temR!=""){$abajo.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.ucwords($temR).'</div>'; }
			if($aut!=""){$abajo.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$aut.'</div>'; }
		break;
		
		case "todo": 
			if($tit!=""){$abajo.= '<div class="dato"><label class="eti">'.strtoupper($tit).'</label></div>'; }
			if($aut!=""){$abajo.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$aut.'</div>'; }			
			if($temR!=""){$abajo.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.ucwords($temR).'</div>'; }
		break;
	}	
	
	//$navega = '<div class="navega">Resultado: '.$i.' de '.$cant.'&nbsp;&nbsp;|&nbsp;&nbsp;';
	//$navega.= '<a href="#navigation" title="Subir">Subir</a></div>';	 
	 
	$navega="";
	
	//$link1 = '<a id="li'.$i.'" href="#" >';
	//$link2 = '</a>';
	$arriba = '<div class="dato"><label class="arriba">'.$li.'</label></div>';	
	
	if($estado!=""){
		if($estado=="d"){
			$estado=linkEstado($inv, $mfn);
			$abajo.= '<div id="estado_'.$mfn.'_'.$inv.'" class="dato"><label class="eti"><span class="rojo">'.$estado.'</span></label></div>';
		}
	}
	
	$fila = "";
	if($inv!=""){
		$fila.= '<label class="eti">Inv. n&deg;:</label>&nbsp;<a href="error.php" onclick="buscar(\'inventario\',\''.$inv.'\',\'1936\'); return false; ">'.$inv.'</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;';
	}
	if($aaa!=""){
		$fila.= '<label class="eti">A&ntilde;o:</label>&nbsp;'.$aaa.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;';
	}
	if($pag!="" AND $pag!="0"){
		$fila.= '<label class="eti">P&aacute;g.:</label>&nbsp;'.$pag.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;';
	}
	if($ubi!=""){
		if($ubi=="R" OR $ubi=="R."){$ubi="Sala de Lectura"; $tipo="Revista"; }
		else{$tipo="Libro"; }
		//$fila.= '<label class="eti">'.$tipo.'</label>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;';
		$fila.= '<label class="eti">Ubicaci&oacute;n:</label>&nbsp;<span class="verde"><b>'.$ubi.'</b></span>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;';		
	}
	
	
	if($fila!=""){$fila='<div class="dato">'.$fila.'</div>'; }
	
	$abajo.= $fila;	
	$linkVer="";
	//$linkVer = '<div class="ver"><a id="liV'.$i.'" href="#" onclick="buscarUT(\''.$mfn.'\',\''.$inv.'\',\''.$i.'\');  ">M&aacute;s</a></div>';
	
	$vacio = '<div class="dato">&nbsp;</div>';
	$linea = $arriba.$abajo;
	$linea = '<div id="d'.$i.'" class="registro">'.$linea.$vacio.'</div>';	
	$linea = $navega.$linea.$linkVer;
	return $linea;	
}

function linkEstado($inv, $mfn){
	$linea = "";
	$linea.= '<label class="eti"><span class="verde">Disponible:</span></label>';
	$linea.= '&nbsp;&nbsp;-&nbsp;&nbsp;';
	$linea.= '<a href="error.php" ';
	$linea.= 'onclick="agregaPres(\''.$mfn.'\',\''.$inv.'\'); return false; ">';
	$linea.= 'Prestar</a>';
	return $linea;
	
}

?>