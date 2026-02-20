<?php
header('Content-Type: text/html; charset=UTF-8');
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');

$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){//${$clave} = $valor;
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
} //exit;
?>
<?php
if($funcion=="busT"){
	$sql = ""; $listado = ""; $can=0;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	switch($metodo){
		case "1": //que comience
			$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."%' ";	break;
		case "2": //que sea igual
			$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."' ";	break;		
		case "3": //que contenga
			//$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '%".$voz."%' "; break;
			$Voz = explode(' ',$voz);
			$lV = count($Voz); //echo $lV; exit;
			$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '%".$Voz[0]."%' ";
			for($i=1;$i<$lV;$i++){
				$sql.= "AND Termino LIKE '%".$Voz[$i]."%' ";  //echo $sql; exit;
			}
			break;
		default: exit;		
	}
	$sql.= "ORDER BY Termino"; //echo utf8_encode($sql); exit;	
	$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg()); 
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){
		while(!$res->EOF){ 
			$termino = $res->fields['Termino'];
			$listado.= '<a onclick="busTesauro(\''.$termino.'\')" >'.$termino.'</a><br>';			
			$res->MoveNext();	
		}//while
	}//($can>0)	
	$db->Close();
	echo utf8_encode($can."@@".$listado);
	
}

if($funcion=="buscaVoz"){
	$sql = ""; $listado = ""; $can=0;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	switch($metodo){
		case "1": //que comience
			$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."%' ";	break;
		case "2": //que sea igual
			$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."' ";	break;		
		case "3": //que contenga
			//$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '%".$voz."%' "; break;
			$Voz = explode(' ',$voz);
			$lV = count($Voz); //echo $lV; exit;
			$sql = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '%".$Voz[0]."%' ";
			for($i=1;$i<$lV;$i++){
				$sql.= "AND Termino LIKE '%".$Voz[$i]."%' ";  //echo $sql; exit;
			}
			break;
		default: exit;		
	}
	$sql.= "ORDER BY Termino"; //echo utf8_encode($sql); exit;	
	$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg()); 
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){
		while(!$res->EOF){ 
			$termino = $res->fields['Termino'];
			$listado.= '<a onclick="busTesauro(\''.$termino.'\')" >'.$termino.'</a><br>';			
			$res->MoveNext();	
		}//while
	}//($can>0)	
	$db->Close();
	echo utf8_encode($can."@@".$listado);
}


if($funcion=="busTesauro"){		
	$sql = ""; $can=0; $listado=""; $lin="";
	$dt=""; //término determinado
	$use=""; //use por
	$ma=""; //materia
	$tg=""; //término genérico;
	$da=""; //descriptores asociados
	$tr=""; //términos relacionados
	$trd=""; //términos relacionados documentalmente
	$up=""; //usado por
	$te=""; //términos específicos
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$sql = "SELECT CodRelacion, SecTermino FROM thesauro WHERE Termino LIKE '".$termino."' ";
	$sql.= "ORDER BY SecTermino "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg()); 	
	$can = $res->RecordCount(); //echo $can; exit; 
	if($can>0){		
		while(!$res->EOF){ 
			$cod = $res->fields['CodRelacion'];
			$sec = $res->fields['SecTermino']; //echo $cod." ".$sec; exit;
			$lin = '<a onclick="busTesauro(\''.$sec.'\')" >'.$sec.'</a>';			
			switch($cod){
				case "MA": $ma = '<label>Materia: </label> '.$lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a>'; break;				
				case "TG": $tg.= '<li><label>Gen&eacute;rico: </label>'.$lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a></li>'; break;
				case "UP": $up.= '<li><label>Usado Por: </label>'.$lin.'</li>'; break;
				case "TE": $te.= '<li class="conestilo">'.$lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a></li>'; break;
				case "TRD": $trd.= '<li class="conestilo">'.$lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a></li>'; break;		
				case "DA": $da.= '<li class="conestilo">'.$lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a></li>'; break;	
				case "TR": $tr.= '<li class="conestilo">'.$lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a></li>'; break;	
				case "USE": $use.= $lin.' <a class="agrega" onclick="agregaT(\''.$sec.'\')">Agregar</a>'; break;							
				case "DT": $dt = $sec; break;
			}//switch($cod)			
			$res->MoveNext();
		}//while(!$res->EOF)
				
			
		if($ma!=""){$listado.= '<div class="materia">'.$ma.'</div>';}
		if($tg!=""){$listado.= '<div class="generico">'.$tg.'</div>';}
		if($use==""){
			$listado.='<div class="determinado">';
			$listado.='<a onclick="busTesauro(\''.$dt.'\')" >'.$dt.'</a> <a class="agrega" onclick="agregaT(\''.$dt.'\')">Agregar</a></div>'; 
		}else{
			$listado.='<div class="determinado"><span class="nolink">'.$dt.'</span></div>';
			$listado.='<div class="determinado"><label>Use: </label> '.$use.'</div>';
		}		
		if($up!=""){$listado.= '<ul class="usadopor">'.$up.'</ul>'; }
			
		if($da!=""){$listado.= '<ul class="asociados"><li><label>Descriptores Asociados</label></li>'.$da.'</ul>'; }
		
		if($te!=""){$listado.= '<ul class="especifico"><li class="titu"><label>T&eacute;rmino/s Espec&iacute;fico/s</label></li>'.$te.'</ul>';} 
		if($tr!=""){$listado.='<ul class="relacionado"><li class="titu"><label>T&eacute;rmino/s Relacionado/s</label></li>'.$tr.'</ul>';}
		if($trd!=""){$listado.='<ul class="reldoc"><li class="titu"><label>T&eacute;rmino/s Relacionado/s Documentalmente</label></li>'.$trd.'</ul>';} 
		
	}//($can>0)
	
	$db->Close();
	
	echo utf8_encode($can."@@".$listado);		
}

/*
if($funcion=="busT"){
	//EJECUTAR CONSULTA
	$voz = trim($voz);
	$voz = strtoupper($voz);
	
	switch ($metodo){
		case "1" :
	}//switch
	
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT DISTINCT termino FROM terminos ";
	$query.= "WHERE termino LIKE '".$voz."%' ";
	//$query.= "OR termino LIKE '%\s".$voz."%' "; 
	$query.= "ORDER BY termino "; //echo $query; exit;		
	
	$query = "SELECT DISTINCT thesauro.Termino  FROM thesauro
WHERE thesauro.Termino NOT IN 
(SELECT Termino as  sacar  FROM thesauro AS elimina
WHERE CodRelacion LIKE 'USE') ";

	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$total = $result->RecordCount(); //echo $total." - ".$query; exit;
	//$registro = '<div align="right" style="font-size:90%; ">';
	$registro = '<div class="arribaT">';
	$registro.= 'Cerrar&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="cierraT()" />|X|</a></span>';
	$registro.= '</div>';
	//$registro.= '<div style="overflow:auto;height:298px;max-height:277px; z-index:3;font-size:85%;  ">';
	$registro.= '<div class="cuadroT">';
	
	if($total > 0){		
		while(!$result->EOF){
			$tesauro = $result->fields['Termino']; //echo $tesauro."<br>"; //exit;			
			//$t= '<span class="blanco"><a href="index.php" onclick="eliT(\''.$tesauro.'\'); return false" >'.$tesauro.'</a></span>';
			$t = '<a href="index.php" onclick="eliT(\''.$tesauro.'\'); return false" >'.$tesauro.'</a>';
			//$registro.= $t."<br>";
			$registro.= $t;
			$result->MoveNext();
		}//while		
	}else{//($total > 0)
		$encontrados = "";
		$registro.= "<br>Sin Coincidencias<br>";		
	}//($total > 0)
	$registro.= '</div>';
	$db->Close();
	echo utf8_encode($registro);	
}
*/
?>