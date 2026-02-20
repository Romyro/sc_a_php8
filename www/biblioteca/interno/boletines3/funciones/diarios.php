<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include("formato.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {	
	${$clave} =utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}//exit;
?>
<?php

if($funcion=="verDiario"){
	if(!isset($accion)){$accion=""; }
	$fe = explode("/",$fecha);
	$fechaO = $fe[2].$fe[1].$fe[0];	//fecha original
	$cantT = 0; $todo = "";
	$cantM = 0; $filasFM = ""; //cantidad y filas de Mendoza
	$cantN = 0; $filasFN=""; //cantidad y filas de la Nacion
	$cantE = 0; $filasFE=""; //cantidad y filas de Editoriales
	
	$canMO = 0; $filasFMO=""; //cantidad y filas de Mendoza, Origen: Tribunal de Origen
	$canMJ = 0; $filasFMJ=""; //cantidad y filas de Mendoza, Origen: Jurisprudencia
	$canME = 0; $filasFME=""; //cantidad y filas de Mendoza, Origen: Editoriales
	
	$sqlM=""; $sqlMO=""; $sqlMJ=""; $sqlME="";
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
//CONSULTAR DOCTRINA
	$sql = "SELECT id_doctrina, titulo, autor, editorial, enlace ";
	$sql.= "FROM bol_doctrina WHERE fecha = '".$fechaO."' ";		
	$result = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cantD = $result->RecordCount();	
	if($cantD > 0){
		while (!$result->EOF){
			$id = $result->fields['id_doctrina']; settype($id, "integer");			
			$fecha = date("d/m/Y",strtotime($fecha)); 
			$titulo = $result->fields['titulo']; 
			$autor = $result->fields['autor']; 
			$editorial = $result->fields['editorial']; //echo "editorial: ".$editorial;
			$enlace = $result->fields['enlace'];			
			$fila = armaDoctrina($id,$fecha,$titulo,$autor,"",$editorial,$enlace,"");
			$filasD.= $fila.$subir;
			
			$result->MoveNext();
		}//end while (!$result->EOF)
		$filasD = '<h4>DOCTRINA - Registros: '.$cantD.'</h4>'.$filasD;			
	}else{$filasD = "";		
	}//($cantD > 0)	
	
//CONSULTAR FALLOS de MENDOZA
	$sql = "SELECT id_fallo, numero, caratula, origen, voces, editorial, enlace ";
	$sql.= "FROM bol_fallo WHERE fecha = '".$fechaO."' ";		//echo $sql; exit;
	//$sql.= "AND (editorial LIKE 'M' OR editorial LIKE 'm') ";
	//$result = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	//$cantM= $result->RecordCount(); //echo $accion; exit;
	//if($cantM>0){$filasFM = armarFallos($db,$result,"M",$accion); }
	
	// campo editorial = "M"; 	
	$sqlM =	"AND editorial LIKE 'M' ";
	$result = $db->Execute($sqlM) or die("ERROR en consulta: $sqlM." . $db->ErrorMsg());	
	$cantM = $result->RecordCount();	
	if($cantM > 0){		
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];  settype($id, "integer");
			//$fecha = date("d/m/Y",strtotime($fecha)); 
			$voces = $result->fields['voces'];
			$numero = $result->fields['numero'];  		
			$caratula = $result->fields['caratula']; 
			$origen = $result->fields['origen'];		
			//$editorial = $result->fields['editorial']; 
			$editorial = "";
			$enlace = $result->fields['enlace']; 
			$fila = armaFallo($id,"",$numero,$caratula,$origen,$voces,"",$editorial,$enlace,$accion);
			$filasFM.= $fila.$subir;
			$result->MoveNext();
		}//end while (!$result->EOF)				
	}//($cantMO > 0)		
	
	
// Fallos de Mendoza Tribunal de origen -> campo editorial=MO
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
			$editorial = "";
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
			$editorial = "";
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
			$editorial = "";
			$enlace = $result->fields['enlace']; 
			$fila = armaFallo($id,"",$numero,$caratula,$origen,$voces,"",$editorial,$enlace,$accion);
			$filasFME.= $fila.$subir;
			$result->MoveNext();
		}//end while (!$result->EOF)				
	}//($cantME > 0)	

//Fallos de Mendoza sin distinción de origen
/*	$sqlM = $sql."AND (editorial LIKE 'M' OR editorial LIKE 'm') "; //  echo $sql; //exit;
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
			//$editorial = $result->fields['editorial']; 
			$editorial = "";
			$enlace = $result->fields['enlace']; 
			$fila = armaFallo($id,"",$numero,$caratula,$origen,$voces,"",$editorial,$enlace,$accion);
			$filasFM.= $fila.$subir;
			$result->MoveNext();
		}//end while (!$result->EOF)				
	}//($cantM > 0)	
	*/
		
/*	
	$sql.= "AND (editorial LIKE 'M' OR editorial LIKE 'm') "; //echo $sql; exit;
	$result = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cantF = $result->RecordCount();	
	$cantM = $cantF;
	if($cantF > 0){		
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];  settype($id, "integer");
			$fecha = date("d/m/Y",strtotime($fecha)); 
			$voces = $result->fields['voces'];
			$numero = $result->fields['numero'];  		
			$caratula = $result->fields['caratula']; 
			$origen = $result->fields['origen'];		
			$editorial = $result->fields['editorial']; 
			$enlace = $result->fields['enlace']; 
			$fila = armaFallo($id,$fecha,$numero,$caratula,$origen,$voces,"",$editorial,$enlace,"");
			$filasFM.= $fila.$subir;
			$result->MoveNext();
		}//end while (!$result->EOF)				
	}//($cantF > 0)	
*/

//CONSULTAR FALLOS de la NACION
	$sql = "SELECT id_fallo, numero, caratula, origen, voces, editorial, enlace ";
	$sql.= "FROM bol_fallo WHERE fecha = '".$fechaO."' ";		
	$sql.= "AND (editorial LIKE 'N' OR editorial LIKE 'n') ";
	//echo $sql; exit;
	$result = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cantF = $result->RecordCount();	
	if($cantF > 0){	
		$cantN = $cantF;
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];  settype($id, "integer");
			$fecha = date("d/m/Y",strtotime($fecha)); 
			$voces = $result->fields['voces'];
			$numero = $result->fields['numero'];  		
			$caratula = $result->fields['caratula']; 
			$origen = $result->fields['origen'];		
			$editorial = $result->fields['editorial']; 
			$enlace = $result->fields['enlace'];
			$fila = armaFallo($id,$fecha,$numero,$caratula,$origen,$voces,"",$editorial,$enlace,"");
			$filasFN.= $fila.$subir;
			$result->MoveNext();
		}//end while (!$result->EOF)	
	}//($cantF > 0)		
	

//CONSULTAR FALLOS de Editoriales
	$sql = "SELECT id_fallo, numero, caratula, origen, voces, editorial, enlace ";
	$sql.= "FROM bol_fallo WHERE fecha = '".$fechaO."' ";		
	$sql.= "AND editorial NOT LIKE 'M' ";
	$sql.= "AND editorial NOT LIKE 'm' ";	
	$sql.= "AND editorial NOT LIKE 'N' ";
	$sql.= "AND editorial NOT LIKE 'n' ";
	$sql.= "AND editorial NOT LIKE 'MO' ";
	$sql.= "AND editorial NOT LIKE 'MJ' ";
	$sql.= "AND editorial NOT LIKE 'ME' ";
	//echo $sql; exit;
	$result = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cantF = $result->RecordCount();	
	$cantE = $cantF;
	if($cantF > 0){			
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];  settype($id, "integer");
			$fecha = date("d/m/Y",strtotime($fecha)); 
			$voces = $result->fields['voces'];
			$numero = $result->fields['numero'];  		
			$caratula = $result->fields['caratula']; 
			$origen = $result->fields['origen'];		
			$editorial = $result->fields['editorial']; 
			$enlace = $result->fields['enlace'];
			$fila = armaFallo($id,$fecha,$numero,$caratula,$origen,$voces,"",$editorial,$enlace,"");
			$filasFE.= $fila.$subir;
			$result->MoveNext();
		}//end while (!$result->EOF)	
	}//($cantF > 0)		

	$cantM = $cantM + $cantMO + $cantMJ + $cantME;
	$cantF = $cantM + $cantN + $cantE;	
	
	if($cantF > 0){$filasF = '<h4>JURISPRUDENCIA - Registros: '.$cantF.'</h4>'; }
	else{$cantF = 0; }	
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
	
	/*if($cantM > 0){
		$filasF.= '<h6>FALLOS DESTACADOS DE LA PROVINCIA DE MENDOZA</h6>';
		$filasF.= '<h6 style="text-decoration:none; font-weight:normal; margin-top:-20px;  ">Suministrados por los Tribunales de Origen</h6>';
		$filasF.= $filasFM;
	}*/
	
	
	if($cantN > 0){
		$filasF.= '<h6>FALLOS DESTACADOS DE LA NACI&Oacute;N</h6>';
		$filasF.= $filasFN;
	}
	if($cantE > 0){
		$filasF.= '<h6>FALLOS PUBLICADOS POR EDITORIALES</h6>';
		$filasF.= $filasFE;
	}
	
	$cantT = $cantD + $cantF;
	$todo = '<div class="docfal">Doctrina: '.$cantD.' - Fallos: '.$cantF.'</div>';
	//echo $cantT."@@".utf8_encode($filasD).utf8_encode($filasF);	
	echo $cantT."@@".$todo.utf8_encode($filasD).utf8_encode($filasF);	
}
/*
function armarFallos($db,$re,$tipo,$accion){//$tipo= MO, MJ, ME, M, E, N es el campo editorial
	while(!$re->EOF){
		$id = $re->fields['id_fallo'];  settype($id, "integer");
		//$fecha = date("d/m/Y",strtotime($fecha)); 
		$voces = $re->fields['voces'];
		$numero = $re->fields['numero'];  		
		$caratula = $re->fields['caratula']; 
		$origen = $re->fields['origen'];		
		//$editorial = $result->fields['editorial']; 
		$editorial = "";
		$enlace = $re->fields['enlace']; 
		//$fila = armaFallo($id,"",$numero,$caratula,$origen,$voces,"",$editorial,$enlace,$accion);
		//$filasFMO.= $fila.$subir;
		
		
		$linea = ""; 
		//Link Modificar
		$linkM = '<li class="link01"><a href="#" onclick="editar(\''.$id.'\')">Modificar</a><li>';
		//Link Eliminar (baja)
		$linkB = '<li class="link01"><a href="#" onclick="borrar(\''.$id.'\')">Eliminar</a></li>'; 
		//Link Ver Texto
		$linkV = '<li class="link01"><a href="fallo.php?id='.$id.'" target="_blank">Ver</a></li>';
	
		$linea = '<ul><li class="titvoces"><label></label>'.bien($voces).'</li>';
		$expte = "";
		if($numero!=""){$expte = $numero." "; }			
		if($caratula!=""){$expte.= $caratula; }
		if($expte!=""){$linea.= '<li><label>Expte.: </label>'.bien($expte).'</li>'; } 
		if($origen!=""){$linea.= '<li><label>Origen: </label>'.bien($origen).'</li>'; }	
		if($editorial!="" AND $editorial!="M" AND $editorial!="N" AND $editorial!="MO" AND $editorial!="MJ" AND $editorial!="MO" AND $editorial!="m" AND $editorial!="n"){
			$linea.= '<li><label>Editorial: </label>'.bien($editorial).'</li>'; }
		if($enlace!=""){
			$rest = substr($enlace, 0, 50); 
			$linea.= '<li><label>Enlace: </label><a href="'.$enlace.'" target="_blank">'.$rest.'...</a></li>'; 
		}else{
			if($accion!="tc"){//$linea.='<li class="link01"><a target="_blank" href="fallo.php?id='.$id.'">Texto Completo</a></li>'; 
				$linea.= "<li class='link01'>";
				$linea.= "<a target='_blank' ";
				$linea.= "href='/biblioteca/interno/boletines2/fallo.php?id=$id'>";
				$linea.= "Texto Completo</a></li>";
			}
		}
	
		if($accion=="m"){$linea.= $linkM; }
		if($accion=="b"){$linea.= $linkB; }
		if($accion=="v"){
			if($enlace==""){$linea.= $linkV; }
		}
		if($accion=="mb"){
			$linea.= '<li class="link01"><a href="#" onclick="editar(\''.$id.'\')">Modificar</a>';
			$linea.= '&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;';
			$linea.= '<a href="#" onclick="borrar(\''.$id.'\')">Eliminar</a></li>';		
		}				
		$linea.="</ul>";
		if($texto!=""){$linea.= '<div class="vetexto">'.$texto.'</div>'; }	
		return $linea;
			
		
		
		
		$result->MoveNext();
	}//end while (!$result->EOF)				

}
*/

?>