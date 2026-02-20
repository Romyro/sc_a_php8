<?php  error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include("formato.php"); 
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//mysql_query("SET NAMES 'utf8'");
?>
<?php
foreach($_POST AS $clave => $valor) {	
	${$clave} =utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}//exit;

?>
<?php


if($funcion=="baja"){
	$sql = "DELETE FROM bol_fallo WHERE id_fallo = '".$id."'"; //echo $sql; exit;
	$result = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); 
	echo $registros;
}


if($funcion=="modifica"){//fecha,titulo,autor,editorial,enlace,texto,modifica
 	$fila = "";
	$fe = explode("/",$fecha);
	$modifica = date('YmdHis');
	$fecha = $fe[2].$fe[1].$fe[0];	
	$sql = "UPDATE bol_fallo SET numero = '$numero',
									caratula = '$caratula',
									origen = '$origen',
									voces = '$voces',
	                                texto = '$texto',
									editorial = '$editorial',
									enlace = '$enlace',
									modifica = '$modifica' ";
	$sql.="WHERE id_fallo = '$id'";	//echo $sql; exit;
	$result = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$registros = $db->Affected_Rows();
	if($registros>0){			
		$fila = armaFallo($id,$fecha,$numero,$caratula,$origen,$voces,$texto,$editorial,$enlace,"mb");		
	}//($registros>0)
	//echo $registros."@@".utf8_encode($fila);
	echo $registros."@@".$fila;
}


if($funcion=="alta"){//numero, caratula, origen, voces, texto, editorial, enlace, alta
	$fe = explode("/",$fecha);
	$alta = date('YmdHis');
	$fecha = $fe[2].$fe[1].$fe[0];	
	$query = "INSERT INTO bol_fallo (fecha, numero, caratula, origen, voces, texto, editorial, enlace, alta) ";
	$query.= "VALUES ('$fecha', '$numero', '$caratula', '$origen', '$voces', '$texto', '$editorial', '$enlace', '$alta')";	
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$registros = $db->Affected_Rows();
	echo $registros;
}


//if($funcion=="buscarTo"){
if($funcion=="buscarTodos"){
	$antes = false;
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];	
	if(!isset($accion)){$accion=""; }		
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$sql = "SELECT id_fallo, numero, caratula, origen, voces, editorial, enlace, fecha ";	
	$sql2 = $sql;
	if($fecha=="" AND $accion=="mb"){
		$antes = true;
		$sql.= "FROM bol_fallo WHERE fecha > '20000101' ";	
		$sql2.= "FROM bol_fallo_textos WHERE fecha > '20000101' ";	
	}else{
		$antes = false;
		$sql.= "FROM bol_fallo WHERE fecha = '".$fecha."' ";		
		$sql2.= "FROM bol_fallo_textos WHERE fecha = '".$fecha."' ";		
	}
	if(isset($caratula) AND $caratula!=""){
		$caratula = trim($caratula);
		$C = explode(" ",$caratula);
		$lC = count($C);
		for($i=0;$i<$lC;$i++){			
			$sql.= "AND caratula LIKE '%".$C[$i]."%' "; 
			$sql2.= "AND caratula LIKE '%".$C[$i]."%' "; 
		}		
	}
	if(isset($voces) AND $voces!=""){
		$voces = trim($voces);
		$V = explode(" ",$voces);
		$lV = count($V);
		for($i=0;$i<$lV;$i++){		
			$sql.= "AND voces LIKE '%".$V[$i]."%' "; 
			$sql2.= "AND voces LIKE '%".$V[$i]."%' "; 
		}
	}
	//$sql.= "ORDER BY editorial ";
	$query = $sql." UNION ".$sql2; //echo $query; exit;
	
	$res = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());	
	$can = $res->RecordCount();
	$linea = ""; $juris = "";
	$f=""; $c=0;
	$fM=""; $fMO=""; $fMJ=""; $fME=""; $fN=""; $fE="";
	$cM=0; $cMO=0; $cMJ=0; $cME=0; $cN=0; $cE=0;
	if($can>0){
		while(!$res->EOF){
			$id = $res->fields['id_fallo'];  settype($id, "integer");
			$boletindel = $res->fields['fecha'];
			$boletindel = date("d/m/Y",strtotime($boletindel)); 
			
			$voces = $res->fields['voces'];
			$numero = $res->fields['numero'];  		
			$caratula = $res->fields['caratula']; 
			$origen = $res->fields['origen'];		
			$editorial = $res->fields['editorial']; 
			$enlace = $res->fields['enlace']; 			
			
			
			//Link Modificar
			if($antes==false){$linkM = '<li class="link01"><a href="#" onclick="editar(\''.$id.'\')">Modificar</a><li>'; 
			//Link Eliminar (baja)
			$linkB = '<li class="link01"><a href="#" onclick="borrar(\''.$id.'\')">Eliminar</a></li>'; 
			}
			//Link Ver Texto
			$linkV = '<li class="link01"><a href="fallo.php?id='.$id.'" target="_blank">Ver</a></li>';
			
			// Fallos de Mendoza Origen: no especificado -> editorial = "M"
			// Fallos de Mendoza Origen: Tribunal -> editorial = "MO"
			// Fallos de Mendoza Origen: Oficina de Jurisprudencia -> editorial = "MJ"
			// Fallos de Mendoza Origen: Editorial -> "ME"			
			$linea = '<ul>';
			if($voces==""){$voces= " - "; }
			$linea.= '<li class="titvoces">'.bien($voces).'</li>'; 
			$expte = "";
			if($numero!=""){$expte = $numero." "; }			
			if($caratula!=""){$expte.= $caratula; }
			if($expte==""){$expte = " - "; }
			$linea.= '<li><label>Boletín del: </label>'.$boletindel.'</li>'; 
			$linea.= '<li><label>Expte.: </label>'.bien($expte).'</li>'; 
			//if($origen==""){$origen=" - "; }
			$auxenlace="";
			if($enlace!=""){
				$rest = substr($enlace, 0, 50); 
				$auxenlace.= '<li><label>Enlace: </label><a href="'.$enlace.'" target="_blank">'.$rest.'...</a></li>'; 	}
			else{
				if($accion!="tc"){
					$auxenlace.= "<li class='link01'>";
					$auxenlace.= "<a target='_blank' ";
					$auxenlace.= "href='/biblioteca/interno/boletines2/fallo.php?id=$id'>";
					$auxenlace.= "Texto Completo</a></li>";
				}				
			}
			if($accion=="m"){$auxenlace.= $linkM; }
			if($accion=="b"){$auxenlace.= $linkB; }
			if($accion=="v"){
				if($enlace==""){$auxenlace.= $linkV; }
			}
			if($accion=="mb" AND $antes==false){
				$auxenlace.='<li class="link01"><a href="#" onclick="editar(\''.$id.'\')">Modificar</a>';
				$auxenlace.='&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;';
				$auxenlace.='<a href="#" onclick="borrar(\''.$id.'\')">Eliminar</a></li>';		
			}				
			
			//$editorial = strtoupper($editorial);
			
			switch(strtoupper($editorial)){ 
				case "MO": 
					$linea.= '<li><label>Origen: </label>'.bien($origen).' - <span class="ori">Fallo Proporcionado por el Tribunal de Origen.</span></li>'.$auxenlace.'</ul>'; 			
					$fMO.= $linea;			
					$cMO++; 
					break;
						
				case "MJ": 
					$linea.= '<li><label>Origen: </label>'.bien($origen).' - <span class="ori">Sumarizado por la Oficina de Jurisprudencia.</span></li>'.$auxenlace.'</ul>';  	
					$fMJ.= $linea;									
					$cMJ++; 
					break;			
						
				case "ME": 
					$linea.= '<li><label>Origen: </label>'.bien($origen).' - <span class="ori">Publicado por la Editorial Citada.</span></li>'.$auxenlace.'</ul>'; 	
					$fME.= $linea;				
					$cME++; 
					break;
						
				case "M" :
					$linea.= '<li><label>Origen: </label>'.bien($origen).'</li>'.$auxenlace.'</ul>'; 	
					$fM.= $linea;			
					$cM++;
					break;
					
				case "N": 
					$linea.= '<li><label>Origen: </label>'.bien($origen).'</li>'.$auxenlace.'</ul>'; 
					$fN.= $linea;
					$cN++;
					break;
				
				default:
					$linea.= '<li><label>Origen: </label>'.bien($origen).'</li>'.$auxenlace.'</ul>'; 
					$fE.= $linea;
					$cE++;
					break;					
			}//switch($editorial)			
			
			$res->MoveNext();
			
		}//while(!$res->EOF)
		
		$c = $cM + $cMO + $cMJ + $cME + $cN + $cE;
		
		$juris = '<h4>JURISPRUDENCIA - Registros Encontrados: '.$c.'</h4>';
		if($cMO>0 OR $cMJ>0 OR $cME>0 OR $cM>0){
			$cc = $cMO+$cMJ+$cME+$cM;
			$juris.= '<h6>FALLOS DESTACADOS DE LA PROVINCIA DE MENDOZA: '.$cc.'</h6>';
			if($cM>0){			
				$juris.='<h5>Fallos de Mendoza: '.$cM.'</h5>';
				$juris.= $fM; 
			}
			if($cMO>0){
				$juris.='<h5>Fallos de Mendoza Proporcionados por los Tribunales de Origen: '.$cMO.'</h5>';
				$juris.= $fMO; 
			}
			if($cMJ>0){
				$juris.='<h5>Fallos de Mendoza Suministrados por la Oficina de Jurisprudencia: '.$cMJ.'</h5>';
				$juris.= $fMJ; 
			}
			if($cME>0){
				$juris.='<h5>Fallos de Mendoza Publicados por Editoriales: '.$cME.'</h5>';
				$juris.= $fME; 
			}
		}//if($cMO>0 OR $cMJ>0 OR $cME>0 OR $cM>0)
		
		if($cN>0){
			$juris.= '<h6>FALLOS DESTACADOS DE LA NACI&Oacute;N: '.$cN.'</h6>';
			$juris.= $fN;
		}//if($cN>0)
		
		if($cE>0){
			$juris.= '<h6>FALLOS PUBLICADOS POR EDITORIALES: '.$cE.'</h6>';
			$juris.= $fE;
		}//if($cN>0)
	
	}//($can>0)	
	
	echo $c."@@".utf8_encode($juris);	
	
}





if($funcion=="buscarTodos2"){
	/*
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$cant=0; $filas = ""; $expte = ""; $fila=""; $filasF = "";	
	$cantM = 0; $filasFM = ""; //cantidad y filas de Mendoza	
	
	$canMO = 0; $filasFMO=""; //cantidad y filas de Mendoza, Origen: Tribunal de Origen
	$canMJ = 0; $filasFMJ=""; //cantidad y filas de Mendoza, Origen: Jurisprudencia
	$canME = 0; $filasFME=""; //cantidad y filas de Mendoza, Origen: Editoriales
	
	$cantN = 0; $filasFN=""; //cantidad y filas de la Nacion
	$cantE = 0; $filasFE=""; //cantidad y filas de Editoriales
	
	$sqlM=""; $sqlMO=""; $sqlMJ=""; $sqlME="";
	
	if(!isset($accion)){$accion=""; }	
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	
//CONSULTAR FALLOS de MENDOZA
	$sql = "SELECT id_fallo, numero, caratula, origen, voces, editorial, enlace ";	
	if($fecha=="" AND $accion=="mb"){
		$sql.= "FROM bol_fallo WHERE fecha > '20000101' ";	
	}else{
		$sql.= "FROM bol_fallo WHERE fecha = '".$fecha."' ";		
	}
	if(isset($caratula) AND $caratula!=""){$sql.= "AND caratula LIKE '%".$caratula."%' "; }
	if(isset($voces) AND $voces!=""){$sql.= "AND voces LIKE '%".$voces."%' "; }
	//echo $sql; exit;
	// Fallos de Mendoza Origen: Tribunal
	$sqlMO = $sql."AND (editorial LIKE 'MO' OR editorial LIKE 'mo') "; //  echo $sql; //exit;
	$result = $db->Execute($sqlMO) or die("ERROR en consulta: $sqlMO." . $db->ErrorMsg());	
	$cantMO = $result->RecordCount();		//echo $cantMO; exit;
	if($cantMO > 0){		
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];  settype($id, "integer");
			//$fecha = date("d/m/Y",strtotime($fecha)); 
			$voces = $result->fields['voces'];
			$numero = $result->fields['numero'];  		
			$caratula = $result->fields['caratula']; 
			$origen = $result->fields['origen'];		
			//$editorial = $result->fields['editorial']; 
			$enlace = $result->fields['enlace']; 
			$fila = armaFallo($id,"",$numero,$caratula,$origen,$voces,"",$editorial,$enlace,$accion);
			$filasFMO.= $fila.$subir;
			$result->MoveNext();
		}//end while (!$result->EOF)				
	}//($cantMO > 0)	
	
	
	// Fallos de Mendoza Origen: Oficina de Jurisprudencia
	$sqlMJ = $sql."AND (editorial LIKE 'MJ' OR editorial LIKE 'mj') "; //  echo $sql; //exit;
	$result = $db->Execute($sqlMJ) or die("ERROR en consulta: $sqlMJ." . $db->ErrorMsg());	
	$cantMJ = $result->RecordCount();		//echo $cantM; exit;
	if($cantMJ > 0){		
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];  settype($id, "integer");
			//$fecha = date("d/m/Y",strtotime($fecha)); 
			$voces = $result->fields['voces'];
			$numero = $result->fields['numero'];  		
			$caratula = $result->fields['caratula']; 
			$origen = $result->fields['origen'];		
			//$editorial = $result->fields['editorial']; 
			$enlace = $result->fields['enlace']; 
			$fila = armaFallo($id,"",$numero,$caratula,$origen,$voces,"",$editorial,$enlace,$accion);
			$filasFMJ.= $fila.$subir;
			$result->MoveNext();
		}//end while (!$result->EOF)				
	}//($cantMJ > 0)	
	
	
	
	
	// Fallos de Mendoza Origen: Editorial
	$sqlME = $sql."AND (editorial LIKE 'ME' OR editorial LIKE 'me') "; //  echo $sql; //exit;
	$result = $db->Execute($sqlME) or die("ERROR en consulta: $sqlME." . $db->ErrorMsg());	
	$cantME = $result->RecordCount();		//echo $cantME; exit;
	if($cantME > 0){		
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];  settype($id, "integer");
			//$fecha = date("d/m/Y",strtotime($fecha)); 
			$voces = $result->fields['voces'];
			$numero = $result->fields['numero'];  		
			$caratula = $result->fields['caratula']; 
			$origen = $result->fields['origen'];		
			//$editorial = $result->fields['editorial']; 
			$enlace = $result->fields['enlace']; 
			$fila = armaFallo($id,"",$numero,$caratula,$origen,$voces,"",$editorial,$enlace,$accion);
			$filasFME.= $fila.$subir;
			$result->MoveNext();
		}//end while (!$result->EOF)				
	}//($cantME > 0)	

	
	$sqlM = $sql."AND (editorial LIKE 'M' OR editorial LIKE 'm') "; //  echo $sql; //exit;
	$result = $db->Execute($sqlM) or die("ERROR en consulta: $sqlM." . $db->ErrorMsg());	
	$cantM = $result->RecordCount();		//echo $cantM; exit;
	if($cantM > 0){		
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];  settype($id, "integer");
			//$fecha = date("d/m/Y",strtotime($fecha)); 
			$voces = $result->fields['voces'];
			$numero = $result->fields['numero'];  		
			$caratula = $result->fields['caratula']; 
			$origen = $result->fields['origen'];		
			$editorial = $result->fields['editorial']; 
			$enlace = $result->fields['enlace']; 
			$fila = armaFallo($id,"",$numero,$caratula,$origen,$voces,"",$editorial,$enlace,$accion);
			$filasFM.= $fila.$subir;
			$result->MoveNext();
		}//end while (!$result->EOF)				
	}//($cantM > 0)	
	
	
//CONSULTAR FALLOS de la NACION
	$sql = "SELECT id_fallo, numero, caratula, origen, voces, editorial, enlace ";
	$sql.= "FROM bol_fallo WHERE fecha = '".$fecha."' ";		
	$sql.= "AND (editorial LIKE 'N' OR editorial LIKE 'n') "; //echo $sql; exit;	
	$result = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cantN = $result->RecordCount();	
	if($cantN > 0){	
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];  settype($id, "integer");
			//$fecha = date("d/m/Y",strtotime($fecha)); 
			$voces = $result->fields['voces'];
			$numero = $result->fields['numero'];  		
			$caratula = $result->fields['caratula']; 
			$origen = $result->fields['origen'];		
			$editorial = $result->fields['editorial']; 
			$enlace = $result->fields['enlace'];
			$fila = armaFallo($id,"",$numero,$caratula,$origen,$voces,"",$editorial,$enlace,$accion);
			$filasFN.= $fila.$subir;
			$result->MoveNext();
		}//end while (!$result->EOF)	
	}//($cantN > 0)			

//CONSULTAR FALLOS de Editoriales
	$sql = "SELECT id_fallo, numero, caratula, origen, voces, editorial, enlace ";
	$sql.= "FROM bol_fallo WHERE fecha = '".$fecha."' ";		
	$sql.= "AND editorial NOT LIKE 'M' ";
	$sql.= "AND editorial NOT LIKE 'MO' "; //Mendoza, Tribunal de Origen
	$sql.= "AND editorial NOT LIKE 'MJ' "; //Mendoza, Oficina de Jurisprudencia
	$sql.= "AND editorial NOT LIKE 'ME' "; //Mendoza, Editoriales
	$sql.= "AND editorial NOT LIKE 'm' ";	
	$sql.= "AND editorial NOT LIKE 'N' ";
	$sql.= "AND editorial NOT LIKE 'n' ";//echo $sql; exit;	
	$result = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cantE = $result->RecordCount();	
	if($cantE > 0){			
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];  settype($id, "integer");
			//$fecha = date("d/m/Y",strtotime($fecha)); 
			$voces = $result->fields['voces'];
			$numero = $result->fields['numero'];  		
			$caratula = $result->fields['caratula']; 
			$origen = $result->fields['origen'];		
			$editorial = $result->fields['editorial']; 
			$enlace = $result->fields['enlace'];
			$fila = armaFallo($id,"",$numero,$caratula,$origen,$voces,"",$editorial,$enlace,$accion);
			$filasFE.= $fila.$subir;
			$result->MoveNext();
		}//end while (!$result->EOF)	
	}//($cantE > 0)		
	
	$cantM = $cantM + $cantMO + $cantMJ + $cantME;
	$cant = $cantM + $cantN + $cantE;
	$filasF = '<h4>JURISPRUDENCIA - Registros Encontrados: '.$cant.'</h4>';//.$filasF;		
	if($cantM > 0){
		$filasF.= '<h6>FALLOS DESTACADOS DE LA PROVINCIA DE MENDOZA: '.$cantM.'</h6>';
		if($filasFM!=""){$filasF.= $filasFM;	}
		
		if($cantMO>0){
			$filasF.= '<h5>Fallos de Mendoza Proporcionados por los Tribunales de Origen: '.$cantMO.'</h5>';
			$filasF.= $filasFMO; 
		}
		if($cantMJ>0){		
			$filasF.= '<h5>Fallos de Mendoza Suministrados por la Oficina de Jurisprudencia: '.$cantMJ.'</h5>';
			$filasF.= $filasFMJ; 
		}
		if($cantME>0){ 
			$filasF.= '<h5>Fallos de Mendoza Publicados por Editoriales: '.$cantME.'</h5>';
			$filasF.= $filasFME; 
		}				
	}
	
	if($cantN > 0){ 
		$filasF.= '<h6>FALLOS DESTACADOS DE LA NACI&Oacute;N: '.$cantN.'</h6>';
		$filasF.= $filasFN;
	}
	if($cantE > 0){
		$filasF.= '<h6>FALLOS PUBLICADOS POR EDITORIALES: '.$cantE.'</h6>';
		$filasF.= $filasFE;
	}
	echo $cant."@@".utf8_encode($filasF);	
	*/
}


if($funcion=="editar"){
	$cant = 0; $campos = "";
	$sql = "SELECT * FROM bol_fallo WHERE id_fallo = ".$id;	//echo $sql; exit;
	$result = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cant = $result->RecordCount(); //echo $cant;	 //exit;
	if($cant==1){		
		$id = $result->fields['id_fallo']; settype($id, "integer");
		$campos = $id."@@";
		$fecha = $result->fields['fecha'];
		if(!empty($fecha)){$fecha = date("d/m/Y",strtotime($fecha)); }
		$campos.= $fecha."@@";
		$numero = $result->fields['numero']; 		
		$campos.= $numero."@@";
		$caratula = $result->fields['caratula'];  
		$campos.= $caratula."@@";
		$origen = $result->fields['origen'];  
		$campos.= $origen."@@";			
		$voces = $result->fields['voces'];  
		$campos.= $voces."@@";			
		$texto = $result->fields['texto'];  
		$campos.= $texto."@@";
		$editorial = $result->fields['editorial'];  
		$campos.= $editorial."@@";
		$enlace = $result->fields['enlace'];  
		$campos.= $enlace;					
	}
	echo $cant."@@".utf8_encode($campos);			
	//echo $cant."@@".$campos;		
}

		
?>


