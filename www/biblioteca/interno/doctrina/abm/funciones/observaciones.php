<?php
include("../../../adodb/adodb.inc.php"); 
include('../../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
/*

$query = "SELECT * FROM inventario ";
$query.= "WHERE inventaro > '15102' ";
$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
$cant = $result->RecordCount(); //echo $cant; exit;

$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
$i = 0;
while(!$result->EOF){
  $inv = $result->fields['inventaro'];
  
  $que = "SELECT * FROM unidades ";
  $que.= "WHERE inventario LIKE '".$inv ."' ";
  $res = $db->Execute($que) or die("ERROR en: $que." . $db->ErrorMsg()); 
  $mfn= $res->fields['mfn'];
  $qu = "UPDATE inventario SET mfn = '$mfn' ";
  $qu.= "WHERE inventaro = '$inv' ";
  $re = $db->Execute($qu) or die("Error en consulta: $qu. " . $db->ErrorMsg());	
  $af = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
  echo $af."<br>";
  echo "inv ".$inv."<br>";
  echo "mfn ".$mfn."<br>";
  echo "qu    ".$qu."<br><br>";
  //exit;
  
  $result->MoveNext();
}//while(!$result->EOF)

?>
<?php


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
	$query.= "paginas = '$paginas' ";		  	  
	$query.="WHERE inventario = '$inventario'";
	//echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
	echo $afectados;
}

if($funcion=="alta"){
//ALTA tabla unidades
	$afectados=0;
	//Buscar mayor mfn cargado
	$query = "SELECT mfn FROM temarios ";
	$query.= "WHERE mfn = (SELECT MAX(mfn) FROM temarios)";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$mfn = $result->fields['mfn'];
	//$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($mfn>0){
		//Buscar mayor inventario cargado
		$mfn = $mfn + 1;
		$query = "SELECT inventario FROM unidades ";
		$query.= "WHERE inventario = (SELECT MAX(inventario) FROM unidades)";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$inventario = $result->fields['inventario'];
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		if($inventario>0){
			//Insertar en unidades
			$inventario = $inventario + 1;
			if(!isset($revista)){$revista="";}
			if(!isset($autor)){$autor="";}
			if(!isset($edicion)){$edicion=""; }
			if(!isset($aaaa)){$aaaa="";}
			if(!isset($paginas)){$paginas="";}
			if(!isset($numrevista)){$numrevista="";}
			
			$query = "INSERT INTO unidades (mfn, inventario, titulo, autor, editorial, edicion, aaaa, tomo, revista, ubicacion, paginas) ";
			$query.= "VALUES('$mfn', '$inventario', '$titulo', '$autor', '$editorial', '$aaaa', '$tomo', '$numrevista', '$ubicacion', '$paginas')"; //echo $query; exit;
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$afectados = $db->Affected_Rows();
			if($afectados>0){
				//INSERTAR en temarios
				$query = "INSERT INTO temarios (mfn, inventario, autor, titulo) ";
				$query.= "VALUES('$mfn', '$inventario', '$autor', '$titulo')"; //echo $query;
				$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
				$afecta = $db->Affected_Rows();
				if($afecta>0){
					echo $afecta;
				}else{//($afecta>0)
					echo "ERROR ALTA en tabla temarios: función:alta";
				}//($afecta>0)
				
			}else{//($afectados>0)
				echo "ERROR ALTA en tabla unidades: función:alta";
			}//($afectados>0)
			
		}else{//($inventaro>0)
			echo "ERROR@@Error en consulta de inventario, función: alta";
		}//($inventaro>0)
	}else{//(mfn>0)
		echo "ERROR@@Error en consulta de mfn, función: alta";
	}//(mfn>0)	
}

if($funcion=="buscaUni"){
	$unidad="";
	$temario="";
	$tema="";	
	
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
	//echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); // echo $cant; exit;
	if($cant>0){
		while(!$result->EOF){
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
//			$repetido= $result->fields['repetido'];
$repetido = "";
			$paginas = $result->fields['paginas']; //echo $paginas; exit;
			$unidad = armaUnidad($mfn,$inventario,$titulo,$autor,$editorial,$edicion,$aaaa,$tomo,$revista,$ubicacion,$repetido,$paginas);						
			$result->MoveNext();
		}//while(!$result->EOF)
			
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
				$temario = armaTemario($mfn,$autor,$titulo,$temaRef,$pagina,$observaciones);
				$tema.= $temario;
				$res->MoveNext();
			}
			$tema = '<div class="centro"><b>Temario: '.$can.' Encontrados</b></div>' . $tema;			
		}		
	}
	if($unidad!="" AND $tema!=""){
		echo utf8_encode($unidad."<br>".$tema);
	}else{ echo utf8_encode($unidad.$tema); }
}

function armaUnidad($mfn,$inv,$tit,$aut,$edi,$edicion,$aaa,$tom,$rev,$ubi,$rep,$pags){
	$unidad = ""; $fila="";
	if($tit!=""){
		$unidad.= '<div class="dato"><label class="mayor">'.strtoupper($tit).'</label></div>';
	}
	if($mfn!=""){
		//$unidad.= '<div class="dato"><label class="eti">Mfn:</label>&nbsp;&nbsp;<label>'.$mfn.'</label></div>';
	}
	if($aut!=""){
		$unidad.= '<div class="dato"><label class="eti">Autor:</label>&nbsp;&nbsp;<label>'.$aut.'</label></div>';
	}
	if($rev!=""){
		$unidad.= '<div class="dato"><label class="eti">Revista:</label>&nbsp;&nbsp;<label>'.$rev.'</label></div>';
	}
	if($edicion!=""){
		$unidad.= '<div class="dato"><label class="eti">Edici&oacute;n:</label>&nbsp;&nbsp;<label>'.$edicion.'</label></div>';
	}
	if($edi!=""){
		$unidad.= '<div class="dato"><label class="eti">Editorial:</label>&nbsp;&nbsp;<label>'.$edi.'</label></div>';
	}
	$fila.= '<label class="eti">A&ntilde;o:</label>&nbsp;&nbsp;<label>'.$aaa.'&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</label>';
	$fila.='<label class="eti">Tomo:</label>&nbsp;&nbsp;<label>'.$tom.'&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</label>';
		
	if($ubi!=""){
		$ini = '<div class="centro">';
		$fin = '</div>';
		if($ubi=="R." || $ubi=="R"){
			$unidad=$ini."DATOS DE LA REVISTA".$fin.$unidad;
		}else{
			$unidad=$ini."DATOS DEL LIBRO".$fin.$unidad;
		}
	}
	
	$fila.='<label class="eti">Ubicaci&oacute;n:</label>&nbsp;&nbsp;<label>'.$ubi.'&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</label>';
		
	
	if($rep!=""){
		$unidad.= '<div class="dato"><label class="eti">Repetido:</label>&nbsp;&nbsp;<label>'.$rep.'</label></div>';
	}
	
	if($pags=="0"){$pags="-";}
	$fila.='<label class="eti">P&aacute;ginas:</label>&nbsp;&nbsp;<label>'.$pags.'&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</label>';
		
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



?>