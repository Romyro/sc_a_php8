<?php 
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
//	include('adodb.inc.php');
//	$db = ADONewConnection('mysql');
//	$db->Connect('mysql','userid','password','database');
//	$rs = $db->Execute('select col1,col2,col3 from table');
//	rs2html($rs, 'BORDER=2', array('Title1', 'Title2', 'Title3'));
//	$rs->Close();
//
// RETURNS: number of rows displayed


function rs2html(&$rs,$db,$ztabhtml=false,$zheaderarray=false,$htmlspecialchars=true,$echo = true){
	$s =''; $rows=0; $docnt = false;
	GLOBAL $gSQLMaxRows,$gSQLBlockRows,$ADODB_ROUND;

	if(!$rs){
		printf(ADODB_BAD_RS,'rs2html');
		return false;
	}
	
	while(!$rs->EOF){
		//cor_fallos
		$idF=""; $falloensc=""; $rslacionados=""; $fecha=""; $expediente=""; $actor="";
		$magistrados=""; $sala=""; $tipo=""; $libro=""; $fojas="";
		//cor_sumarios
		$idS=""; $materia=""; $voces=""; $texto=""; $fallo=""; $estado=""; $sumensc="";
		//		
		if(isset($rs->fields['id'])){$idF = $rs->fields['id']; } //return $idF; exit;
		if(isset($rs->fields['falloensc'])){$falloensc = $rs->fields['falloensc']; }
		if(isset($rs->fields['relacionados'])){$rslacionados = $rs->fields['relacionados']; }
		if(isset($rs->fields['fecha'])){$fecha = $rs->fields['fecha']; $fecha = date("d/m/Y",strtotime($fecha)); }
		if(isset($rs->fields['expediente'])){$expediente = $rs->fields['expediente']; }		
		if(isset($rs->fields['actor'])){$actor = $rs->fields['actor']; }
		if(isset($rs->fields['magistrados'])){$magistrados = $rs->fields['magistrados']; }
		if(isset($rs->fields['sala'])){$sala = $rs->fields['sala']; }
		if(isset($rs->fields['tipo'])){$tipo = $rs->fields['tipo']; }
		if(isset($rs->fields['libro'])){$libro = $rs->fields['libro']; }
		if(isset($rs->fields['fojas'])){$fojas = $rs->fields['fojas']; }		
		//
		if(isset($rs->fields['sumario'])){$idS = $rs->fields['sumario']; } 
		if(isset($rs->fields['materia'])){$materia = $rs->fields['materia']; }
		if(isset($rs->fields['voces'])){$voces = $rs->fields['voces']; }
		if(isset($rs->fields['texto'])){$texto = $rs->fields['texto']; }			
		if(isset($rs->fields['fallo'])){$fallo = $rs->fields['fallo']; }		
		if(isset($rs->fields['estado'])){$estado = $rs->fields['estado']; }
		if(isset($rs->fields['sumensc'])){$sumensc = $rs->fields['sumensc']; }

		$s.= '<div class="ficha">';
		$s.= '<div class="renglon derecha"><label>Materia: </label><span class="negrita">'.$materia.'</span></div>';
		$s.= '<div class="renglon negrita">'.$voces.'</div>';
		$s.= '<div class="renglon"><label>Texto: </label><br>'.$texto.'</div>';
		$s.= '<div class="renglon"><label>'.$expediente.' - '.$actor.'<br>';
		$s.= 'Fecha: '.$fecha.' - '.$tipo.' - Sala: '.$sala.'<br>';
		$s.= 'Magistrados: '.$magistrados.'<br>';
		$s.= 'Ubicaci&oacute;n: '.$libro.':'.$fojas.'<br>';
		$s.= 'Fallo: '.$idF.' - Sum.:'.$idS.'</label></div>';
		if($estado=="S"){
			$s.= '<div class="renglon"><span class="naranja negrita">Sumario Subido a Base de Datos Externa.</span><br>';
			$s.= '<label>BD Externa: '.$falloensc.'-'.$sumensc.'</label></div>';
		}
		
		$s.= '</div>';

		$rs->MoveNext();					
	}//while(!$rs->EOF)	
	$fs = $s;
	echo utf8_encode($fs);
}


?>