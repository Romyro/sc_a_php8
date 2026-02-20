<?php
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');

//header("Cache-Control: no-store, no-cache, must-revalidate"); 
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

if($funcion=="buscaU"){
	$tema = ""; $ubicacion=""; $bajas = ""; $estado="";
		
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
	
	if(isset($mfn)){$query.= "WHERE mfn LIKE '".$mfn."')";	}
	if(isset($inventario)){$query.= "WHERE inventario LIKE '".$inventario."')";	}
	//echo $query; exit;		
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); 
	if($cant>0){//al ser el menor mfn nos tiene que dar un solo registro que es la unidad
			
		$ubicacion = $result->fields['ubicacion'];
		if($nivel == "R" AND $ubicacion>0){
			$datos.= "0@@Acceso Denegado a Libros."; 
			echo utf8_encode($datos); exit;
		}
	
		if($nivel == "L" AND $ubicacion=="R"){
			$datos.= "0@@Acceso Denegado a Revistas."; 
			echo utf8_encode($datos); exit;
		}
	
	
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
		$tema_referencia = $result->fields['tema_referencia']; //echo $tema_referencia; exit;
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
		
		//echo $unidad; exit;
//**********************************************************
// SI CORRESPONDE, BUSCAR TEMAS	
//**********************************************************		
		if($temario=="true"){
			$query = "SELECT mfn, autor, titulo, observaciones, tema_referencia, pagina, revista AS revistaT FROM unidades ";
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
				  $revistaT = $result->fields['revistaT']; 
				  
				  $temario = armaTemario($mf,$autor,$titulo,$temR,$pagina,$revistaT,$observaciones);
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
	//echo $unidad.$tema."@@".$mfn."@@".$inventario."@@".$ubicacion."@@".$estado;
}

		

function armaUnidad($mfn,$inv,$aut,$tit,$editorial,$aaa,$obss,$tom,$rev,$ubi,$temR,$pag,$dup,$pags,$obs,$edicion,$isb,$ori,$val,$baj){
	//echo $temR; exit;
	$unidad = ""; $fila="";
	
	if($tit!=""){
		$unidad.= '<div class="dato"><span class="tituloU">'.strtoupper($tit).'</span></div>';
	}
	if($aut!=""){
		$unidad.= '<div class="dato"><label class="eti">Autor:</label>&nbsp;&nbsp;<span class="autorU">'.$aut.'</span></div>';
	}
	if($temR!=""){
		$unidad.= '<div class="dato"><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<span class="temaU">'.$temR.'</span></div>';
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

function armaTemario($mfn,$aut,$tit,$temRef,$pag,$revT,$obs){
	$tema=""; $fila="";
	
	if($tit!=""){
		$tema.= '<div class="dato"><span class="tituloT">'.$tit.'</span></div>';
	}
	if($temRef!=""){
		$fila.= '<li><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<span class="datoT">'.$temRef.'</span></li>';
	}
	if($aut!=""){
		$fila.= '<li><label class="eti">Autor:</label>&nbsp;&nbsp;<span class="datoT">'.$aut.'</span></li>';
	}
	if($pag!=""){
		$fila.= '<li><label class="eti">P&aacute;gina:</label>&nbsp;&nbsp;<span class="datoT">'.$pag.'</span></li>';
	}
	if($revT!=""){
		$fila.= '<li><label class="eti">Revista:</label>&nbsp;&nbsp;<span class="datoT">'.$revT.'</span></li>';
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
		$motivo = $motivo;
		$b.= '<label class="menor"> MOTIVOS: '.$motivo.'</label>';
	}
	$b.= '</span></div>';
	return $b;
}

?>