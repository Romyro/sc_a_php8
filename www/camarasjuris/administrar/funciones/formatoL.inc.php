<?php 
/*
  V4.93 10 Oct 2006  (c) 2000-2007 John Lim (jlim#natsoft.com.my). All rights reserved.
  Released under both BSD license and Lesser GPL library license. 
  Whenever there is any discrepancy between the two licenses, 
  the BSD license will take precedence.
  
  Some pretty-printing by Chris Oxenreider <oxenreid@state.net>
*/ 
  
// specific code for tohtml
GLOBAL $gSQLMaxRows,$gSQLBlockRows,$ADODB_ROUND;

$ADODB_ROUND=4; // rounding
$gSQLMaxRows = 1000; // max no of rows to download
$gSQLBlockRows=20; // max no of rows per table block


// RecordSet to HTML Table
//------------------------------------------------------------
// Convert a recordset to a html table. Multiple tables are generated
// if the number of rows is > $gSQLBlockRows. This is because
// web browsers normally require the whole table to be downloaded
// before it can be rendered, so we break the output into several
// smaller faster rendering tables.
//
// $rs: the recordset
// $ztabhtml: the table tag attributes (optional)
// $zheaderarray: contains the replacement strings for the headers (optional)
//
//  USAGE:
//	include('../../../adodb/adodb.inc.php');
//	$db = ADONewConnection('mysql');
//	$db->Connect('mysql','userid','password','database');
//	$rs = $db->Execute('select col1,col2,col3 from table');
//	rs2html($rs, 'BORDER=2', array('Title1', 'Title2', 'Title3'));
//	$rs->Close();
//
// RETURNS: number of rows displayed


function rs2html(&$rs,$echo=true){
	$fs =''; $rows=0;  //$docnt=false;
	$s=""; $subir=""; $rechazar="";
//	GLOBAL $gSQLMaxRows, $gSQLBlockRows, $ADODB_ROUND;

	if(!$rs){
		printf(ADODB_BAD_RS,'rs2html');
		return false;
	}
	
	while(!$rs->EOF){		
		$idF = $rs->fields['id_fallo'];	
		$idS = $rs->fields['id_sumario'];	
		$ma = $rs->fields['materia'];	
		$vo = $rs->fields['voces'];	
		$te = $rs->fields['sumario'];	$te = trim($te);
		$ex = $rs->fields['numero'];	
		$ca = $rs->fields['caratula'];	$ca = ucwords(strtolower($ca));
		$car = explode(" ",$ca);
		$fe = $rs->fields['fecha'];	$fe = date('d/m/Y', strtotime($fe));
		//$ti = $rs->fields['tipo'];	
		$tr = $rs->fields['tribunal'];	
		$ju = $rs->fields['juez'];	
		$ub = $rs->fields['ubicacion'];	
		$sumencc = $rs->fields['sumencc'];	 
		$estado = $rs->fields['estado'];			
		/*switch($ti){
			case "S": $tip="SENTENCIA"; break;
			case "A": $tip="AUTO"; break;
			case "TP": $tip= "TRIBUNAL EN PLENO"; break;
			case "P": $tip = "PLENARIO"; break;
		}*/
		//$fs.= '<tr><td>Fecha</td><td>Expte.</td><td>Sala</td><td>Estado</td></tr>';
		$fs.= '<tr>';
		$fs.= '<td>'.$fe.'</td>';
		$fs.= '<td class="expte">'.$ex.' '.$car[0].'...</td>';
		$fs.= '<td title="Tribunal">'.$tr.'</td>';
		$fs.= '<td title="Estado">'.$estado.'</td>';		
		$fs.= '<td>';
		$fs.= '<span class="materia">'.strtoupper($ma).'</span>'; 
		$fs.= '<span class="voces">'.$vo.'</span>';
		$fs.= '<span class="texto">'.$te.'</span>';
		
		
		switch($estado){
			case "S": $subir = '<span class="estado verde">Sumario Subido a Base de Datos Externa</span> - '; break;
			case "N": $subir = '<span class="estado naranja">Sumario Revisado - NO CUMPLE PAUTAS DE SUMARIZACI&Oacute;N</span> - '; break;			
			default: //$subir = ""; 
					 //$rechazar = ""; break;						
					$subir = '<a href="#" onClick="subirFS(\''.$idF.'\',\''.$idS.'\')">Subir</a> - ';
					$rechazar = '<a href="#" onClick="verRechazados(\''.$idF.'\',\''.$idS.'\',\'0\')">Rechazar</a> - '; 
					$rechazar.= '<a href="#" onClick="mostrarFS(\''.$idF.'\',\''.$idS.'\')">Mostrar</a>';
					break;		
		}	
		
		$fs.= '<span class="enlace">'.$subir.$rechazar.'</span>';
		$fs.= '</td>';
		$fs.= '</tr>';
		
		$rs->MoveNext();
		
	} // while
		
	$s = '<table id="tppal"><tr class="titulos"><td>Fecha</td><td>Expte.</td><td title="Sala">S</td><td title="Estado">E</td><td>Sumario</td></tr>';
	//$s.= utf8_encode($fs);
	$s.= $fs;
	$s.= '</table>';
	print $s;	
 }

?>
<?php
function armarFS($db,$re,$accion){
	$f=""; 
	$s="";
	$mF=""; //menuF;
	$fs=""; //fallo y sumario
	while(!$re->EOF){	
		$id_fallo=""; $fecha=""; $numero=""; $caratula=""; $juez=""; $tribunal="";
		$ubicacion=""; $www=""; $alta=""; $ip=""; $falloencc="";
		
		if(isset($re->fields['id_fallo'])){$id_fallo = $re->fields['id_fallo']; }
		if(isset($re->fields['fecha'])){$fecha = $re->fields['fecha']; $fecha = date("d/m/Y",strtotime($fecha)); }
		if(isset($re->fields['numero'])){$numero = $re->fields['numero']; }
		if(isset($re->fields['caratula'])){$caratula = $re->fields['caratula']; }
		if(isset($re->fields['juez'])){$juez = $re->fields['juez']; }
		if(isset($re->fields['tribunal'])){$tribunal = $re->fields['tribunal']; }
		if(isset($re->fields['ubicacion'])){$ubicacion = $re->fields['ubicacion']; }
		if(isset($re->fields['www'])){$www = $re->fields['www']; }
		if(isset($re->fields['alta'])){$alta = $re->fields['alta']; }
		if(isset($re->fields['ip'])){$ip = $re->fields['ip']; }
		if(isset($re->fields['falloencc'])){$falloencc = $re->fields['falloencc']; }
		
		$id_sumario=""; $voces=""; $texto=""; $materia=""; $sumencc=""; $estado="";
		if(isset($re->fields['id_sumario'])){$id_sumario = $re->fields['id_sumario']; }			
		if(isset($re->fields['voces'])){$voces = $re->fields['voces']; }
		if(isset($re->fields['sumario'])){$texto = $re->fields['sumario']; $texto = trim($texto);	}
		if(isset($re->fields['materia'])){$materia = $re->fields['materia']; }
		if(isset($re->fields['sumencc'])){$sumencc = $re->fields['sumencc']; }
		if(isset($re->fields['estado'])){$estado = $re->fields['estado']; }
		
		if($accion=="editarF"){			
			$f = $id_fallo."@@".$fecha."@@".$numero."@@".$caratula."@@";
			$f.= $juez."@@".$ubicacion."@@".$www."@@".$tribunal."@@".$ip."@@".$falloencc;			
			return $f; exit;
		}//($accion=="editarF")
		
//Fallo		
		if($accion=="veFS" OR "veF"){
			//menuF
			$f.= '<div id="menuF" class="lineaTop">';
			$f.= '<ul><li><a onclick="cancelarFS()" href="#">Cancelar</a></li>';
			if($falloencc==0 OR $falloencc==""){
				$f.= '<li><a onclick="eliminarF(\''.$id_fallo.'\')" href="#">Eliminar Fallo</a></li>';
			}
			$f.= '<li><a onclick="editarF(\''.$id_fallo.'\')" href="#">Modificar Fallo</a></li></ul></div>';		
			$f.= '<div id="elFallo">';
			//numero y caratula
			$e = '<div class="expte">';
			if($numero!=""){$e.=$numero."&nbsp;-&nbsp;"; }
			if($caratula!=""){$e.= $caratula; }
			$e.= '</div>';
			$f.=$e;
			//fecha
			if($fecha!=""){$f.='<div class="linea"><label>Fecha: </label>'.$fecha.'</div>'; }
			//ubicacion
			if($ubicacion!=""){$f.='<div class="linea"><label>Ubicacion: </label>'.$ubicacion.'</div>'; }
			//juez
			if($juez!=""){$f.='<div class="linea"><label>Magistrados: </label>'.$juez.'</div>'; }	
			//tribunal	
			$t= '<div class="linea"><label>Tribunal: </label>';
			switch($tribunal){
				case "1CC1": $t.= "1&ordm; Cámara en lo Civil - 1&ordm; Circunscripción Judicial"; break;
				case "1CC2": $t.= "2&ordm; Cámara en lo Civil - 1&ordm; Circunscripción Judicial"; break;
				case "1CC3": $t.= "3&ordm; Cámara en lo Civil - 1&ordm; Circunscripción Judicial"; break;
				case "1CC4": $t.= "4&ordm; Cámara en lo Civil - 1&ordm; Circunscripción Judicial"; break;
				case "1CC5": $t.= "5&ordm; Cámara en lo Civil - 1&ordm; Circunscripción Judicial"; break;
				case "1CM1": $t.= "Cámara de Apelaciones de Familia - 1&ordm; Circunscripción Judicial"; break;
				case "2CC1": $t.= "1&ordm; Cámara en lo Civil - 2&ordm; Circunscripción Judicial"; break;
				case "2CC2": $t.= "2&ordm; Cámara en lo Civil - 2&ordm; Circunscripción Judicial"; break;				
			}
			$t.='</div>';
			$f.=$t;
			//id_fallo
			if($id_fallo!=""){$f.='<div class="linea"><label>Fallo </label><label id="idF">'.$id_fallo.'</label><label>:</label><label id="falloencc">'.$falloencc.'</label></div>'; }
			//f_completo
			if($www!=""){$f.='<div class="lineaF"><a href="'.$www.'" target="_blank">Fallo Completo</a></div>'; }	
			$f.='</div>';
			
			if($accion=="veF"){return $f; exit; }
			if($accion=="veFS"){$f ='<div id="esFallo">'.$f.'</div>'; }
		}//($accion=="veFS" OR "veF")
		
//Sumario		
		if($accion=="editarS"){		
			//normalizar voces del tesauro
			$todas="";
			$V = explode('-', $voces);
			$longi = count($V); 
			for($i=0;$i<$longi;$i++){
				$voz = trim($V[$i]);
				$todas.= '<div id="'.$voz.'">'.$voz.'&nbsp;&nbsp;&nbsp;';
				$todas.= '<a onclick="subeT(\''.$voz.'\')" class="sube" title="Subir">|Subir|</a>';	
				$todas.= '&nbsp;&nbsp;';
				$todas.= '<a onclick="sacaT(\''.$voz.'\')" class="saca" title="Eliminar">|Borrar|</a></div>';
			}			
			$s = $id_sumario."@@".$materia."@@".$todas."@@".$texto."@@";
			$s.= $sumencc."@@".$estado."@@".$id_fallo;			
			return $s; exit;
		}//($accion=="editarF")

		if($accion=="veFS" OR "veS"){
			//materia
			$s.='<div class="tipo">'.$materia.'</div>'; //echo $s; exit;
			//voces
			$s.='<div class="expte">'.$voces.'</div>'; 
			//sumario
			if($texto!=""){$s.= '<div class="linea">'.$texto.'</div>'; }
			//Botones de Edicion
			$s.= '<div class="datoSF">';
			$s.= '<label>Sumario: '.$id_sumario.'</label>';
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<label>Fallo: '.$id_fallo.'</label>';		
			$s.= '</div>';
			$s.= '<div class="lineaS">';
			switch($estado){
				case "S": $s.= '<span class="estado verde">Sumario Subido a Base de Datos Externa.</span>'; break;
				case "N": $s.= '<span class="estado naranja">Sumario Revisado - NO CUMPLE PAUTAS DE SUMARIZACI&Oacute;N.</span>'; break;
				case "": $s.= '<a href="#" title="Subir" onclick="subirFS(\''.$id_fallo.'\',\''.$id_sumario.'\')">Subir Sumario</a> '; break;								
			}//switch
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<a href="#" title="Modificar" onclick="editarS(\''.$id_fallo.'\',\''.$id_sumario.'\')">Modificar Sumario</a>';
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<a href="#" title="Borrar" onclick="borrarS(\''.$id_sumario.'\',\''.$sumencc.'\')">Eliminar Sumario</a>';	
			$s.= '</div>';		
			$s.= '</div>'; //return $s; exit;	
			if($accion=="veS"){return $s; }	
			$s = '<div id="sonSumarios"><div id="losSumarios">'.$s.'</div></div>';
		}//($accion=="veFS" OR "veS")			
			
		
		$re->MoveNext();
	}//end while (!$re->EOF)
	
	if($accion=="veFS"){return $f.$s; }
		
}

?>
<?php
/*
function armarSumarios($db,&$result,$accion){	
	$s="";//sumario
	$sumensc = ""; $estado="";
	while(!$result->EOF){
		$sumario = $result->fields['id_sumario'];	
		$fallo = $result->fields['id_fallo'];	
		$voces = $result->fields['voces'];	//return $voces;
		$texto = $result->fields['sumario']; $texto = trim($texto);	
		$materia = $result->fields['materia'];	
		$sumensc = $result->fields['sumencc'];	
		$estado = $result->fields['estado']; //echo $estado; exit;
		if($accion=="editar"){
			//normalizar voces del tesauro
			$todas="";
			$V = explode('-', $voces);
			$longi = count($V); 
			for($i=0;$i<$longi;$i++){
				$voz = trim($V[$i]);
				$todas.= '<div id="'.$voz.'">'.$voz.'&nbsp;&nbsp;&nbsp;';
				$todas.= '<a onclick="subeT(\''.$voz.'\')" class="sube" title="Subir">|Subir|</a>';	
				$todas.= '&nbsp;&nbsp;';
				$todas.= '<a onclick="sacaT(\''.$voz.'\')" class="saca" title="Eliminar">|Borrar|</a></div>';
			}
			$s = $sumario."@@".$fallo."@@".$todas."@@".$texto."@@".$materia."@@".$sumensc;		
		}//($accion=="editar")
		
		if($accion=="alta" OR $accion=="asociado"){
	//materia
			$s.='<div class="tipo">'.$materia.'</div>';	
	//voces
			$s.='<div class="expte">'.$voces.'</div>'; 
	//sumario
			if($texto!=""){$s.= '<div class="linea">'.$texto.'</div>'; }
		}//($accion=="alta" OR $accion=="asociado") 
			
		if($accion=="alta"){
		//Botones de Edicion
			$s.= '<div class="datoSF">';
			$s.= '<label>Sumario: '.$sumario.'</label>';
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<label>Fallo: '.$fallo.'</label>';		
			$s.= '</div>';
			$s.= '<div class="lineaS">';
			switch($estado){
				case "S": $s.= '<span class="estado verde">Sumario Subido a Base de Datos Externa.</span>'; break;
				case "N": $s.= '<span class="estado naranja">Sumario Revisado - NO CUMPLE PAUTAS DE SUMARIZACI&Oacute;N.</span>'; break;
				case "": $s.= '<a href="#" title="Subir" onclick="subirFS(\''.$fallo.'\',\''.$sumario.'\')">Subir Sumario</a> ';								
			}		
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<a href="#" title="Modificar" onclick="editarS(\''.$id_fallo.'\',\''.$sumario.'\')">Modificar Sumario</a>';
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<a href="#" title="Borrar" onclick="borrarS(\''.$sumario.'\',\''.$sumensc.'\')">Eliminar Sumario</a>';	
			$s.= '</div>';		
			$s.= '</div>';
		}//($accion=="alta")
		
		$result->MoveNext();
	}//end while (!$result->EOF)
		
	return $s;
}

*/
/*

function armarFallo($db,&$result,$accion){
	$f="";//fallo 	
	$falloensc = "";
	$ub = ""; $tip="";
	//echo $result; exit;
	while(!$result->EOF){	
		$fa = $result->fields['id_fallo'];	//if($accion=="alta2"){echo "entro. id: ".$id; exit; }
		$fe = $result->fields['fecha']; $fe = date("d/m/Y",strtotime($fe)); 
		$nu = $result->fields['numero']; //echo $nu; return;
		$ca = $result->fields['caratula']; 	
		$ju = $result->fields['juez'];
		$tr = $result->fields['tribunal'];
		//$ti = $result->fields['tipo'];
		$ub = $result->fields['ubicacion'];
		$ww = $result->fields['www'];
		$al = $result->fields['alta'];
		$ip = $result->fields['ip'];		
		//$falloensc = "";
		$falloencc = $result->fields['falloencc'];	 //nos indica el campo fallo de la tabla cc_fallos
				//echo $accion; exit;
		if($accion=="alta" OR $accion=="asociado"){			
			//tipo
			
			$f.='<div class="tipo">'.$tip.'</div>';
			
			//numero y caratula
			$e = '<div class="expte">';
			if($nu!=""){$e.=$nu."&nbsp;-&nbsp;"; }
			if($ca!=""){$e.=$ca; }
			$e.= '</div>';
			$f.=$e;
			//fecha
			if($fe!=""){$f.='<div class="linea"><label>Fecha: </label>'.$fe.'</div>'; }
		}//$accion=="alta" OR $accion=="asociado")
		
		if($accion=="alta"){
			//ubicacion			
			if($ub!=""){$f.='<div class="linea"><label>Ubicacion: </label>'.$ub.'</div>'; }
			//juez
			if($ju!=""){$f.='<div class="linea"><label>Magistrados: </label>'.$ju.'</div>'; }		
		}//($accion=="alta")
		
		if($accion=="alta" OR $accion=="asociado"){		
			//tribunal	
			$t= '<div class="linea"><label>Tribunal: </label>';
			switch($tr){
				case "1CC1": $t.= "1&ordm; Cámara en lo Civil - 1&ordm; Circunscripción Judicial"; break;
				case "1CC2": $t.= "2&ordm; Cámara en lo Civil - 1&ordm; Circunscripción Judicial"; break;
				case "1CC3": $t.= "3&ordm; Cámara en lo Civil - 1&ordm; Circunscripción Judicial"; break;
				case "1CC4": $t.= "4&ordm; Cámara en lo Civil - 1&ordm; Circunscripción Judicial"; break;
				case "1CC5": $t.= "5&ordm; Cámara en lo Civil - 1&ordm; Circunscripción Judicial"; break;
				case "1CM1": $t.= "Cámara de Apelaciones de Familia - 1&ordm; Circunscripción Judicial"; break;
				case "2CC1": $t.= "1&ordm; Cámara en lo Civil - 2&ordm; Circunscripción Judicial"; break;
				case "2CC2": $t.= "2&ordm; Cámara en lo Civil - 2&ordm; Circunscripción Judicial"; break;				
				
			}
			$t.='</div>';
			$f.=$t;
		}//($accion=="alta" OR $accion=="asociado")	
		
		if($accion=="alta"){
			//id
			if($fa!=""){$f.='<div class="linea"><label>Fallo </label><label id="idF">'.$fa.'</label><label>:</label><label id="falloencc">'.$falloencc.'</label></div>'; }
		}//($accion=="alta"
		
		if($accion=="alta" OR $accion=="asociado"){		
			//f_completo
			if($ww!=""){
				$f.='<div class="lineaF">';
				$f.= '<a href="'.$ww.'" target="_blank">Fallo Completo</a></div>'; 
			}					
			//$f.= "@@".$id;
		}//($accion=="alta" OR $accion=="asociado")
		
		if($accion=="editar"){
			$f = $fa."@@".$ti."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$ub."@@".$ww."@@".$tr."@@".$ip."@@".$falloencc;
		}//($accion=="editar")
		$result->MoveNext();
	}//while(!$result->EOF)
	//echo $f; exit;
	return $f;
}
*/
?>