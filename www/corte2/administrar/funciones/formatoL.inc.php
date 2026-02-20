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
//http://web.tursos.com/traducir-la-funcion-date-de-php-al-espanol/
$dias = array("Domingo","Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado");
$meses =array("","Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");



	$fs =''; $rows=0;  //$docnt=false;
	$s=""; $subir=""; $rechazar="";
//	GLOBAL $gSQLMaxRows, $gSQLBlockRows, $ADODB_ROUND;

	if(!$rs){
		printf(ADODB_BAD_RS,'rs2html');
		return false;
	}
	
	while(!$rs->EOF){		
		$idF = $rs->fields['id'];	
		$idS = $rs->fields['sumario'];	//echo $idS; exit;
		$ma = $rs->fields['materia'];	
		$vo = $rs->fields['voces'];	
		$te = $rs->fields['texto'];	$te = trim($te);
		$ex = $rs->fields['expediente'];	
		$ca = $rs->fields['actor'];	$ca = ucwords(strtolower($ca));
		$car = explode(" ",$ca);
		$fe = $rs->fields['fecha'];	$fe = date('d/m/Y', strtotime($fe));
		$ti = $rs->fields['tipo'];	
		$sa = $rs->fields['sala'];	
		$ju = $rs->fields['magistrados'];	
		$li = $rs->fields['libro'];	
		$fo = $rs->fields['fojas'];	
		$sumensc = $rs->fields['sumensc'];	 
		$estado = $rs->fields['estado'];			
		switch($ti){
			case "S": $tip="SENTENCIA"; break;
			case "A": $tip="AUTO"; break;
			case "TP": $tip= "TRIBUNAL EN PLENO"; break;
			case "P": $tip = "PLENARIO"; break;
		}
		//$fs.= '<tr><td>Fecha</td><td>Expte.</td><td>Sala</td><td>Estado</td></tr>';
		$fs.= '<tr>';
		$fs.= '<td>'.$fe.'</td>';
		$fs.= '<td class="expte">'.$ex.' '.$car[0].'...</td>';
		$fs.= '<td title="Sala">'.$sa.'</td>';
		$fs.= '<td title="Estado">'.$estado.'</td>';		
		$fs.= '<td>';
		$fs.= '<span class="materia">'.strtoupper($ma).'</span>'; 
		$fs.= '<span class="voces">'.$vo.'</span>';
		$fs.= '<span class="texto">'.$te;
		if($rs->fields['sum_alta']!="" AND $rs->fields['sum_alta'] > '20000101'){
			$fs.= '<br> <br>Origen: '.$dias[date('w', strtotime($rs->fields['sum_alta']))].' '.date('d/m/Y', strtotime($rs->fields['sum_alta']));
			$fs.= "<br>Subir desde el: ". date("d-m-Y",strtotime(($rs->fields['sum_alta'])."+ 9 days")); 
			//$fs.= "<br>".$dteDiff;
			//$fs.= "<br>".date('d/m/Y');
			//$fs.= '<br> <br>'.$dias[date('w', strtotime($rs->fields['sum_alta']))].' '.date('d/m/Y', strtotime($rs->fields['sum_alta']));
		}
		$fs.='</span>';
		
		
		switch($estado){
			case "S": $subir = '<span class="estado verde">Sumario Subido a Base de Datos Externa</span> - '; break;
			case "N": $subir = '<span class="estado naranja">Sumario Revisado - NO CUMPLE PAUTAS DE SUMARIZACI&Oacute;N</span> - '; break;			
			default: $subir = ""; 
					 $rechazar = ""; break;						
		}		
		
		$subir.= '<a href="#" onClick="subirFS(\''.$idF.'\',\''.$idS.'\')">Subir</a> - ';
		$rechazar = '<a href="#" onClick="verRechazados(\''.$idF.'\',\''.$idS.'\',\'0\')">Rechazar</a> - ';
		
		$fs.= '<span class="enlace">'.$subir.$rechazar.'<a href="#" onClick="mostrarFS(\''.$idF.'\',\''.$idS.'\')">Mostrar</a></span>';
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
function armarSumarios($db,&$result,$accion){	
	$s="";//sumario
	$sumensc = ""; $estado="";
	while(!$result->EOF){
		$sumario = $result->fields['sumario'];	
		$fallo = $result->fields['fallo'];	
		$voces = $result->fields['voces'];	//return $voces;
		$texto = $result->fields['texto']; $texto = trim($texto);	
		$materia = $result->fields['materia'];	
		$sumensc = $result->fields['sumensc'];	
		$estado = $result->fields['estado'];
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
			$s.= '<a href="#" title="Modificar" onclick="editarS(\''.$fallo.'\',\''.$sumario.'\')">Modificar Sumario</a>';
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<a href="#" title="Borrar" onclick="borrarS(\''.$sumario.'\',\''.$sumensc.'\')">Eliminar Sumario</a>';	
			$s.= '</div>';		
			$s.= '</div>';
		}//($accion=="alta")
		
		$result->MoveNext();
	}//end while (!$result->EOF)
		
	return $s;
}



function armarFallo($db,&$result,$accion){
	$f="";//fallo 	
	$falloensc = "";
	$ub = ""; $tip="";
	//echo $result; exit;
	while(!$result->EOF){	
		$fa = $result->fields['id'];	//if($accion=="alta2"){echo "entro. id: ".$id; exit; }
		$fe = $result->fields['fecha']; $fe = date("d/m/Y",strtotime($fe)); 
		$nu = $result->fields['expediente']; //echo $nu; return;
		$ca = $result->fields['actor']; 	
		$ju = $result->fields['magistrados'];
		$sa = $result->fields['sala'];
		$ti = $result->fields['tipo'];
		$li = $result->fields['libro'];
		$fo = $result->fields['fojas'];
		//$tr = $result->fields['tribunal'];
		//$ub = $result->fields['ubicacion'];
		$ww = $result->fields['f_completo'];
		$al = $result->fields['alta'];
		$ip = $result->fields['ip'];		
		//$falloensc = "";
		$falloensc = $result->fields['falloensc'];	 //nos indica el campo fallo de la tabla sc_fallos
				
		if($accion=="alta" OR $accion=="asociado"){			
			//tipo
			switch($ti){
				case "S": $tip="SENTENCIA"; break; 
				case "P": $tip="PLENARIO"; break;
				case "CP": $tip="CORTE EN PLENO"; break;
				case "A": $tip="AUTO"; break;
				default: $tip=""; break;
			}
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
			if($li!=""){$ub = "L".$li; } 
			if($fo!=""){$ub.= "-".$fo; } 
			if($ub!=""){$f.='<div class="linea"><label>Ubicacion: </label>'.$ub.'</div>'; }
			//juez
			if($ju!=""){$f.='<div class="linea"><label>Magistrados: </label>'.$ju.'</div>'; }		
		}//($accion=="alta")
		
		if($accion=="alta" OR $accion=="asociado"){		
			//tribunal	
			$t= '<div class="linea"><label>Tribunal: </label>';
			switch($sa){
				case "1": $t.= "Suprema Corte de Justicia - Sala Uno"; break;
				case "2": $t.= "Suprema Corte de Justicia - Sala Dos"; break;
				default: $t.= "Suprema Corte de Justicia"; break;
			}
			$t.='</div>';
			$f.=$t;
		}//($accion=="alta" OR $accion=="asociado")	
		
		if($accion=="alta"){
			//id
			if($fa!=""){$f.='<div class="linea"><label>Fallo </label><label id="idF">'.$fa.'</label><label>:</label><label id="falloensc">'.$falloensc.'</label></div>'; }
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
			$f = $fa."@@".$ti."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$li."@@".$fo."@@".$ww."@@".$sa."@@".$ip."@@".$falloensc;
		}//($accion=="editar")
		$result->MoveNext();
	}//while(!$result->EOF)
	return $f;
}
?>