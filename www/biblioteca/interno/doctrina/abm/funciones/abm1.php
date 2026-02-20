<?php
include("../../../adodb/adodb.inc.php"); 
include('../../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $vale){//${$clave} = $vale;	
	${$clave} = utf8_decode($vale); //echo $clave." = ".$vale."\n";	
} //exit;	
?>
<?php
if($funcion=="buscaU"){//BUSCAR OBRA
	$duplicados=""; $obra="" $obras=""; $losTemas="";	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM bib_obras ";
	if(isset($inventario)){$query.= "WHERE inventario LIKE '".$inventario."' "; }
	else{
		if(isset($mfn)){$query.= "WHERE mfn LIKE '".$mfn."' "; }
		else{echo ""; exit; }
	} //echo $query; exit;	
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	if($cant==1){
		$mfn = $result->fields['mfn']; //echo $mfn; exit;
		$inventario = $result->fields['inventario'];
		$autor = $result->fields['autor']; 
		$titulo = $result->fields['titulo'];
		$editorial = $result->fields['editorial'];
		$aaaa = $result->fields['aaaa'];
		$tomo = $result->fields['tomo'];
		$revista = $result->fields['revista']; 		
		$ubicacion = $result->fields['ubicacion'];
		$tema = $result->fields['tema'];
		$observaciones = $result->fields['observaciones'];
		$paginas = $result->fields['paginas'];
		$edicion = $result->fields['edicion'];
		$isbn = $result->fields['isbn'];
		$origen = $result->fields['origen'];
		$valor = $result-> fields['valor'];
		$relacion = $result-> fields['relacion'];		
		$estado = $result-> fields['estado'];

//**********************************************************
// BUSCAR DUPLICADOS		
//**********************************************************
/*		if($relacion > 0){
			$sql = "SELECT * FROM bib_obras ";
			$sql.= "WHERE bib_obras.inventario IN ";
			$sql.= "(SELECT bib_duplicados.inventario FROM bib_duplicados ";
			$sql.= "WHERE bib_duplicados.relacion LIKE '".$relacion."') ";
			$sql.= "ORDER BY bib_obras.inventario "; echo $sql; exit;
			$res = $db->Execute($sql) or die("Error:  $sql. " . $db->ErrorMsg());
			$can = $res->RecordCount(); 
			if($cant>0){
				//while(!$res->EOF){
					//$mfn = $res->fields['mfn'];
				
			}else{
			}
		
		}//($relacion > 0)
*/		
		$obra = armaUnidad($mfn,$inventario,$autor,$titulo,$editorial,$aaaa,$observaciones,$tomo,$revista,$ubicacion,$tema,$paginas,$edicion,$isbn,$origen,$valor,$bajas,$duplicados,$estado);
//**********************************************************
// SI CORRESPONDE, BUSCAR TEMAS	
//**********************************************************		
		if($temario=="true"){
			$query = "SELECT * FROM bib_temas ";
			$query.= "WHERE inventario LIKE '".$inventario."' ";
			$query.= "AND pagina > 0 ";
			$query.= "ORDER BY pagina ASC "; echo $query; //exit;		
			$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
			$can= $result->RecordCount(); // echo $can; exit;
			if($can > 0){
				while(!$result->EOF){	
				  $mfn = $result->fields['mfn']; //echo $mfn; exit;
				  $autor = $result->fields['autor'];
				  $titulo = $result->fields['titulo'];
				  $temaR = $result->fields['tema'];
				  $pagina = $result->fields['pagina']; 				  
				  $temarios. = armaTemario($mf,$autor,$titulo,$temaR,$pagina,"");
				  //$tema.= $temario;				  
				  $result->MoveNext();
				}//while
				$temarios = '<div class="centro"><b>Temario: '.$can.' Encontrados</b></div>' . $temarios;
			}//($can > 0)	
		}//else{$temarios=""; }//($temario=="true") */
// FIN
	}else{//($cant==1)
		$unidad=""; $temarios=""; $mfn = ""; $inventario = "";
	}//($cant==1)
	$db->Close();
	echo utf8_encode($obra.$temarios."@@".$mfn."@@".$inventario."@@".$ubicacion."@@".$estado);
		
		
		
	//}//($cant==1)
	
}



/*
	$tema = ""; $ubicacion=""; $bajas = ""; $estado="";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM bib_obras ";
	$query.= "WHERE inventario=(SELECT MAX(inventario) FROM bib_obras ";
	if(isset($mfn)){$query.= "WHERE mfn LIKE '".$mfn."')";	}
	if(isset($inventario)){$query.= "WHERE inventario LIKE '".$inventario."')";	}
	//echo $query; exit;		
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); 
	if($cant>0){//al ser el menor mfn nos tiene que dar un solo registro que es la unidad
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
//**********************************************************
// DETERMINAR ESTADO		
//**********************************************************
		switch($estado){
			case "d": $e = "DISPONIBLE"; break;
			case "p": 
				$e = "PRESTADO"; 
				//BUSCAR LOS DATOS DEL PRESTAMO EN LA TABLA PRESTAMOS
			break;
			case "b": 
				$e = "DADO DE BAJA"; 
				//BUSCAR LOS DATOS DE LA BAJA EN LA TABLA BAJAS2
				$qu = "SELECT * FROM uni_bajas WHERE mfn LIKE '".$mfn."' ";
				$re = $db->Execute($qu) or die("Error:  $qu. " . $db->ErrorMsg());
				$ca = $re->RecordCount(); 
				if($ca>0){//tendría que ser igual a uno, no mayor
					while(!$re->EOF){
					  $id_baja = $re->fields['id_baja'];
					  $motivo = $re->fields['motivo'];
					  $fechaB = $re->fields['baja'];
					  $baja = armaBaja($id_baja,$motivo,$fechaB);
					  $bajas.= $baja;
					  $re->MoveNext();
					}//while
				}
			break;
		}
// FIN 
		
		$repetido = $result->fields['repetido']; $repetido = strtolower($repetido); 	
		$relaciona_a = $result->fields['relaciona_a'];
//**********************************************************
// BUSCAR DUPLICADOS		
//**********************************************************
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
				//echo "que: ".$que."<br>";	echo "est: ".$est."<br>";
				$duplicado = linkDuplicado($in,$mf,$est);
				$duplicados.= $duplicado;
			}
		  }
		  $dupli = '<div class="dato">';
		  $dupli.= '<label class="eti">Duplicados</label><br>'.$duplicados.'</div>';						
		}//($repetido=="s" OR $relaciona_a > 0)
// FIN 
		
		$unidad = armaUnidad($mfn,$inventario,$autor,$titulo,$editorial,$aaaa,$observaciones,$tomo,$revista,$ubicacion,$tema_referencia,$pagina,$dupli,$paginas,$observacion,$edicion,$isbn,$origen,$valor,$bajas);
		
//**********************************************************
// SI CORRESPONDE, BUSCAR TEMAS	
//**********************************************************		
		if($temario=="true"){
			$query = "SELECT mfn, autor, titulo, observaciones, tema_referencia, pagina FROM unidades ";
			$query.= "WHERE inventario LIKE '".$inventario."' ";
			$query.= "AND mfn>(SELECT MIN(mfn) FROM unidades WHERE inventario LIKE '".$inventario."') ";
			$query.= "ORDER BY mfn ASC "; //echo $query; //exit;
		
			$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
			$can= $result->RecordCount(); // echo $can; exit;
			if($can > 0){
				while(!$result->EOF){	
				  $mf = $result->fields['mfn']; //echo $mfn; exit;
				  $autor = $result->fields['autor'];
				  $titulo = $result->fields['titulo'];
				  $observaciones = $result->fields['observaciones'];
				  $temR = $result->fields['tema_referencia'];
				  $pagina = $result->fields['pagina']; 	
				  
				  $temario = armaTemario($mf,$autor,$titulo,$temR,$pagina,$observaciones);
				  $tema.= $temario;
				  
				  $result->MoveNext();
				}//while
				$tema = '<div class="centro"><b>Temario: '.$can.' Encontrados</b></div>' . $tema;
			}//($can > 0)	
		}else{$tema=""; }//($temario=="true")
// FIN

	}else{//($cant>0)
		$unidad=""; $tema=""; $mfn = ""; $inventario = "";
	}//($cant>0)
	$db->Close();
	echo utf8_encode($unidad.$tema."@@".$mfn."@@".$inventario."@@".$ubicacion."@@".$estado);
}
*/
		
/*
function armaUnidad($mfn,$inv,$aut,$tit,$editorial,$aaa,$obss,$tom,$rev,$ubi,$temR,$pags,$edicion,$isb,$ori,$val,$baj,){
	
	$unidad = ""; $fila="";
	
	if($tit!=""){
		$unidad.= '<div class="dato"><span class="tituloU">'.strtoupper($tit).'</span></div>';
	}
	if($aut!=""){
		$unidad.= '<div class="dato"><label class="eti">Autor:</label>&nbsp;&nbsp;<span class="autorU">'.$aut.'</span></div>';
	}
	if($temR!=""){
		$unidad.= '<div class="dato"><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<span class="temaU">'.strtoupper($temR).'</span></div>';
	}
	if($editorial!=""){
		$unidad.= '<div class="dato"><label class="eti">Editorial:</label>&nbsp;&nbsp;<span class="datoU">'.$editorial.'</span></div>';
	}	
	if($rev!=""){
		$unidad.= '<div class="dato"><label class="eti">N&deg; Revista:</label>&nbsp;&nbsp;<span class="datoU">'.$rev.'</span></div>';
	}
	if($edicion!="" AND $edicion!="0"){
		$unidad.= '<div class="dato"><label class="eti">Edici&oacute;n:</label>&nbsp;&nbsp;<span class="datoU">'.$edicion.'</span></div>';
	}
	if($isb!=""){
		$unidad.= '<div class="dato"><label class="eti">Isbn:</label>&nbsp;&nbsp;<span class="datoU">'.$isb.'</span></div>';
	}
	
	if(trim($obs)!=""){
		$unidad.= '<div class="dato"><label class="eti">Observaciones:</label>&nbsp;&nbsp;<span class="datoU">'.$obs.'</span></div>';
	}
	
	if($dup!="" AND $dup!="0"){
		$unidad.= $dup;
	}
	
	if($ori!="" AND $ori!="0"){
		$unidad.= '<div class="dato"><label class="eti">Origen:</label>&nbsp;&nbsp;<span class="datoU">'.$ori;
		if($val!=""){
			if($val>0){
				$val= " $".$val;
			}else{$val=" ".$val; }
		}
		$unidad.= $val.'</span></div>';
	}
	
	if($baj!=""){
		$unidad.=$baj;
	}
	
	if($aaa!=""){
		$fila.= '<label class="eti">A&ntilde;o:</label>&nbsp;&nbsp;<span class="datoU">'.$aaa.'&nbsp;&nbsp;|&nbsp;&nbsp;</span>';
	}
	
	if($tom!=""){
		$fila.='<label class="eti">Tomo:</label>&nbsp;&nbsp;<span class="datoU">'.$tom.'&nbsp;&nbsp;|&nbsp;&nbsp;</span>';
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
	
	$fila.='<label class="eti">Ubicaci&oacute;n:</label>&nbsp;&nbsp;<span class="datoU">'.$ubi.'&nbsp;&nbsp;|&nbsp;&nbsp;</span>';
	
	$pags = trim($pags);
	if($pags!="0" AND $pags!=""){//$pags="-";}
		$fila.='<label class="eti">P&aacute;gs.:</label>&nbsp;&nbsp;<span class="datoU">'.$pags.'&nbsp;&nbsp;|&nbsp;&nbsp;</span>';
	}
		
	$fila.='<label class="eti">Inv.:</label>&nbsp;&nbsp;<span class="datoU">'.$inv.'</span>';
	
	$unidad.= '<div class=dato><div class="datos">'.$fila.'</div></div>';
	$unidad.= '<div class="dato">&nbsp;</div>';
	return $unidad;
}

function armaTemario($mfn,$aut,$tit,$temRef,$pag,$obs){
	$tema=""; $fila="";
	
	if($tit!=""){
		$tema.= '<div class="dato"><span class="tituloT">'.strtoupper($tit).'</span></div>';
	}
	if($temRef!=""){
		$fila.= '<li><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<span class="datoT">'.strtoupper($temRef).'</span></li>';
	}
	if($aut!=""){
		$fila.= '<li><label class="eti">Autor:</label>&nbsp;&nbsp;<span class="datoT">'.$aut.'</span></li>';
	}
	if($pag!=""){
		$fila.= '<li><label class="eti">P&aacute;gina:</label>&nbsp;&nbsp;<span class="datoT">'.$pag.'</span></li>';
	}
	if($obs!=""){
		$fila.= '<li><label class="eti">Observaciones:</label>&nbsp;&nbsp;<span class="datoT">'.$obs.'</span></li>';
	}
		
	if($fila!=""){
		$fila = '<div class="dato"><ul>'.$fila.'</ul></div>';
	}
	
	$tema.= $fila;
	
	$tema.='<div class="datodoble"></div>'; //echo $tema; exit;
	return $tema;
	
}
/*
function linkDuplicado($in,$mf,$est){	
	switch($est){
		case "d": $estado = "Disponible"; break;
		case "p": $estado = "Prestado"; break;
		case "b": $estado = "Baja"; break;
		default: $estado=""; break;
	}
	$link = '&nbsp;&nbsp;&nbsp;<a href="#" onclick="buscaU(\'m\',\''.$mf.'\',\'true\',\'\'); return false; ">Invent.: '.$in;
	$link.= ' estado: '.$estado.'</a><br> ';
	return $link;	
}

function armaBaja($id_baja,$motivo,$fechaB){
	$b="";
	$b.= '<div class="dato"><span class="rojo">';
	$b.= '<label class="baja">DADO DE BAJA </label>';
	if($fechaB!='0000-00-00 00:00:00'){
		$fe = date("d/m/Y H:i:s", strtotime($fechaB));
		$b.= '<label class="menor">EL: '.$fe.'</label>';
	}
	if($motivo!=""){
		$motivo = strtoupper($motivo);
		$b.= '<label class="menor"> MOTIVOS: '.$motivo.'</label>';
	}
	$b.= '</span></div>';
	return $b;
}
*/
?>