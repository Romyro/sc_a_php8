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

if($funcion=="editarT"){
	$valores = "";
	$query = "SELECT * FROM temarios ";
	$query.= "WHERE inventario LIKE '".$inventario."' ";
	$query.= "AND mfn LIKE '".$mfn."' "; 
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
  	$cant = $result->RecordCount();
	$valores.= $cant;
	if($cant==1){
	  $mfn= $result->fields['mfn']; $valores.="@@".$mfn;	  
	  $inv= $result->fields['inventario']; $valores.="@@".$inv;	 
	  $aut= $result->fields['autor']; $valores.="@@".$aut;	 
	  $tit= $result->fields['titulo']; $valores.="@@".$tit;	 
	  $temaRef= $result->fields['tema_referencia']; $valores.="@@".$temaRef;	 
	  $pag= $result->fields['pagina']; $valores.="@@".$pag;	 
	  $obs= $result->fields['observaciones']; $valores.="@@".$obs;	 		
	}//($cant==1)
	echo utf8_encode($valores);
}

if($funcion=="editablesT"){
  //$conLink = m:modificar $conLink= e:eliminar
  $tema="";
  $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
  $que = "SELECT * FROM temarios ";
  $que.= "WHERE inventario LIKE '".$inventario."' ";
  $que.= "AND pagina > 0 ";
  $que.= "ORDER BY pagina ";
  $res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());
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
		  $temario = armaTemario($mfn,$autor,$titulo,$temaRef,$pagina,$observaciones,$conLink);
		  $tema.= $temario;
		  $res->MoveNext();
	  }
  }
  echo utf8_encode($tema);
}



if($funcion=="actualizaTem"){
	$afectados=0;
	switch($accion){
		  case "alta":		  
		  	//Buscar mayor mfn cargado
			$query = "SELECT mfn FROM temarios ";
			$query.= "WHERE mfn = (SELECT MAX(mfn) FROM temarios)";
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$mfn = $result->fields['mfn'];
			if($mfn>0){$mfn = $mfn + 1;} else{echo "0"; exit; }
			$query = "INSERT INTO temarios (";
			$query.= "mfn, inventario, autor, titulo, tema_referencia, pagina, observaciones) ";
			$query.= "VALUES ('$mfn', '$inventario', '$autor', '$titulo', '$temaRef', ";
			$query.= "'$pagina', '$observaciones')";
		  break;
		  case "modifica":
		  	  $query = "UPDATE temarios SET autor = '$autor', ";
			  $query.= "titulo = '$titulo', ";
			  $query.= "tema_referencia = '$temaRef', ";
			  $query.= "pagina = '$pagina', ";
			  $query.= "observaciones = '$observaciones' ";
			  $query.= "WHERE mfn LIKE '$mfn' ";
			  $query.= "AND inventario LIKE '$inventario' ";
		  break;
		  case "elimina":
			  $query = "DELETE FROM temarios WHERE mfn = '".$mfn."'";
		  break;
	 }
	  
	  //echo $query; exit;
	  $result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	  $afectados = $db->Affected_Rows();
	  
	  if($afectados==1){
		  switch($accion){
			  case "alta": echo $afectados."@@".$mfn; break;
			  case "modifica": echo $afectados."@@"."m"; break;
			  case "elimina": echo $afectados."@@"."e"; break;
		  }		  
	  }else{echo "0"; }
}

if($funcion=="buscaUni"){
	$unidad="";
	$temario="";
	$tema="";	
	
	if(!isset($conLink)){
		$conLink = ""; //para que no agregue ningún link (modificar o eliminar)
	}
		
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE mfn > 0 ";
	if(isset($mfn)){
		$query.= "AND mfn LIKE '".$mfn."'";
	}
	if(isset($inventario)){
		$query.= "AND inventario LIKE '".$inventario."'";
	}
	if(isset($editorial)){
		$query.= "AND editorial LIKE '".$editorial."'";
	}
	if(isset($ubicacion)){
		$query.= "AND mfn LIKE '".$ubicacion."'";
	}
	//echo $query;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount();
	if($cant>0){
		while(!$result->EOF){
			$mfn = $result->fields['mfn'];
			$inventario = $result->fields['inventario'];
			$titulo = $result->fields['titulo'];
			$autor = $result->fields['autor'];
			$editorial = $result->fields['editorial'];
			$edicion = $result->fields['edicion'];
			$aaaa = $result->fields['aaaa'];
			$tomo = $result->fields['tomo'];
			$revista = $result->fields['revista'];
			$ubicacion = $result->fields['ubicacion'];
//			$repetido= $result->fields['repetido'];
$repetido = "";
			$paginas = $result->fields['paginas']; //echo $paginas; exit;
			$isbn = $result->fields['isbn'];
			$obs = $result->fields['observacion']; //echo $obs; exit;
			
			//Consultar Temario
			$que = "SELECT * FROM temarios ";
			$que.= "WHERE inventario LIKE '".$inventario."' ";
			$que.= "AND pagina > 0 ";
			$que.= "ORDER BY pagina ";
			$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());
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
					$temario = armaTemario($mfn,$autor,$titulo,$temaRef,$pagina,$observaciones,$conLink);
					$tema.= $temario;				
					$res->MoveNext();
				}
			}
		
			$unidad = armaUnidad($mfn,$inventario,$titulo,$autor,$editorial,$aaaa,$tomo,$revista,$ubicacion,$repetido,$paginas,$isbn,$obs);
			
			$result->MoveNext();
		}//while(!$result->EOF)
		echo utf8_encode($unidad."@@".$tema);
	}
}

function armaUnidad($mfn,$inv,$tit,$aut,$edi,$aaa,$tom,$rev,$ubi,$rep,$pags,$isb,$obs){
	$unidad = "";
	if($mfn!=""){
		$unidad.= '<div class="dato"><label class="eti">Mfn:</label>&nbsp;&nbsp;<label>'.$mfn.'</label></div>';
	}
	if($inv!=""){
		$unidad.= '<div class="dato"><label class="eti">Inventario:</label>&nbsp;&nbsp;<label>'.$inv.'</label></div>';
	}
	if($tit!=""){
		$unidad.= '<div class="dato"><label class="eti">T&iacute;tulo:</label>&nbsp;&nbsp;<label>'.$tit.'</label></div>';
	}
	if($aut!=""){
		$unidad.= '<div class="dato"><label class="eti">Autor:</label>&nbsp;&nbsp;<label>'.$aut.'</label></div>';
	}
	if($edicion!=""){
		$unidad.= '<div class="dato"><label class="eti">Edici&oacute;n:</label>&nbsp;&nbsp;<label>'.$edicion.'</label></div>';
	}
	if($edi!=""){
		$unidad.= '<div class="dato"><label class="eti">Editorial:</label>&nbsp;&nbsp;<label>'.$edi.'</label></div>';
	}
	if($aaa!=""){
		$unidad.= '<div class="dato"><label class="eti">A&ntilde;o:</label>&nbsp;&nbsp;<label>'.$aaa.'</label></div>'; }
	
	if($isb!=""){
		$unidad.= '<div class="dato"><label class="eti">Isbn:</label>&nbsp;&nbsp;<label>'.$isb.'</label></div>';
	}
	if($tom!=""){
		$unidad.= '<div class="dato"><label class="eti">Tomo:</label>&nbsp;&nbsp;<label>'.$tom.'</label></div>';
	}
	if($rev!=""){
		$unidad.= '<div class="dato"><label class="eti">Revista:</label>&nbsp;&nbsp;<label>'.$rev.'</label></div>';
	}
	if($ubi!=""){
		if($ubi=="R." || $ubi=="R"){
			$unidad="REVISTA".$unidad;
		}else{
			$unidad="LIBRO".$unidad;
		}
		$unidad.= '<div class="dato">Ubicaci&oacute;n<label class="eti"></label>&nbsp;&nbsp;<label>'.$ubi.'</label></div>';
	}
	
	if($rep!=""){
		$unidad.= '<div class="dato">Repetido:<label class="eti"></label>&nbsp;&nbsp;<label>'.$rep.'</label></div>';
	}
	if($pags!="" && $pags!="0"){
		$unidad.= '<div class="dato">P&aacute;ginas:<label class="eti"></label>&nbsp;&nbsp;<label>'.$pags.'</label></div>';
	}
	if($obs!=""){
		$unidad.= '<div class="dato"><label class="eti">Observaci&oacute;n:</label>&nbsp;&nbsp;<label>'.$obs.'</label></div>';
	}
	return $unidad;
}


function armaTemario($mfn,$aut,$tit,$temRef,$pag,$obs,$conLink){
	$tema="";
	$fila="";
	$link="";
		
	if($tit!=""){
		$tema.= '<div class="dato"><label class="mayor">'.$tit.'</label></div>';
	}
	if($temRef!=""){
		$fila.= '<li><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label>'.$temRef.'</label></li>';
	}
	if($aut!=""){
		$fila.= '<li><label class="eti">Autor:</label>&nbsp;&nbsp;<label class="">'.$aut.'</label></li>';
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
	
	$tema.= '<div class="dato"><ul>'.$fila.'</ul></div>';
	switch($conLink){
		case "m":
			$link.= '<a href="#" onclick="editaT(\''.$mfn.'\'); return false; ">Modificar</a>';
		break;
		case "e":
			$link.= '<a href="#" onclick="eliminaT(\''.$mfn.'\'); return false; ">Eliminar</a>';
		break;
	}
	$link = '<div class="elLink">'.$link.'</div>';
	$tema.= $link;
	$tema.= '<div class="dato"><hr></div>';
	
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



?>