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


function rs2html(&$rs,$ztabhtml=false,$zheaderarray=false,$htmlspecialchars=true,$echo = true){
$s ='';//$rows=0;$docnt = false;
//GLOBAL $gSQLMaxRows,$gSQLBlockRows,$ADODB_ROUND;

$ficha=""; $fe=""; $ex=""; $ca=""; $ma=""; $sa=""; $ti=""; $li=""; $fo=""; $ju=""; $vo=""; $te=""; $tip=""; $fichas=""; $sumensc="";
	if(!$rs){printf(ADODB_BAD_RS,'rs2html'); return false; }
	while(!$rs->EOF){
		$ma = $rs->fields['materia'];	//echo $ma;
		$vo = $rs->fields['voces'];	
		$te = $rs->fields['texto'];	
		$ex = $rs->fields['expediente'];	
		$ca = $rs->fields['actor'];	
		$fe = $rs->fields['fecha'];	$fe = date('d/m/Y', strtotime($fe));
		$ti = $rs->fields['tipo'];	
		$sa = $rs->fields['sala'];	
		$ju = $rs->fields['magistrados'];	
		$li = $rs->fields['libro'];	
		$fo = $rs->fields['fojas'];	
		$sumensc = $rs->fields['sumensc'];	 //echo "n ".$sumensc;
		//if($ma!="" AND $vo!="" AND $te!="" AND $ex!="" AND $ca!="" AND $fe!="" AND $ti!="" AND $sa!="" AND $ju!=""){
			$ficha = '<span class="materia">'.strtoupper($ma).'</span>'; 
			$ficha.= '<span class="voces"><label>Voces:</label><br>'.$vo.'</span>';
			$pos = strpos($vo,".");
			if($pos===0){$ficha.= '<span class="saij">Voces seg&uacute;n Tesauro S.A.I.J.</span>'; }			
			$ficha.= '<span class="texto"><label>Texto:</label><br>'.$te.'</span>'; 
			$ficha.='<span class="linea"><label>Expte.:</label> '.$ex.' - '.$ca.'</span>';
			switch($ti){
				case "S": $tip="SENTENCIA"; break;
				case "A": $tip="AUTO"; break;
				case "TP": $tip= "TRIBUNAL EN PLENO"; break;
				case "P": $tip = "PLENARIO"; break;
			}
			$ficha.= '<span class="linea"><label>Fecha.: </label> '.$fe.' - '.$tip.'</span>';
			$ficha.='<span class="linea"><label>Tribunal: </label>SUPREMA CORTE - SALA '.$sa.'</span>';
			$ficha.='<span class="linea"><label>Magistrados: </label>'.$ju.'</span>'; 
			if($li!="" AND $fo!=""){$ficha.='<span class="linea"><label>Ubicaci&oacute;n: </label>L'.$li.'-'.$fo.'</span>'; }
			if($sumensc>0){$ficha.='<span class="subido">SUMARIO SUBIDO A BASE EXTERNA</span>'; }
			
			
			$fichas.= '<div class="ficha">'.$ficha.'</div>';			
		//}
		$rs->MoveNext();
	}//while	
	echo utf8_encode($fichas);
	
	//return ($echo) ? $rows : $html;
 }
 
// pass in 2 dimensional array
function arr2html(&$arr,$ztabhtml='',$zheaderarray='')
{
	if (!$ztabhtml) $ztabhtml = 'BORDER=1';
	
	$s = "<TABLE $ztabhtml>";//';print_r($arr);

	if ($zheaderarray) {
		$s .= '<TR>';
		for ($i=0; $i<sizeof($zheaderarray); $i++) {
			$s .= "	<TH>{$zheaderarray[$i]}</TH>\n";
		}
		$s .= "\n</TR>";
	}
	
	for ($i=0; $i<sizeof($arr); $i++) {
		$s .= '<TR>';
		$a = &$arr[$i];
		if (is_array($a)) 
			for ($j=0; $j<sizeof($a); $j++) {
				$val = $a[$j];
				if (empty($val)) $val = '&nbsp;';
				$s .= "	<TD>$val</TD>\n";
			}
		else if ($a) {
			$s .=  '	<TD>'.$a."</TD>\n";
		} else $s .= "	<TD>&nbsp;</TD>\n";
		$s .= "\n</TR>\n";
	}
	$s .= '</TABLE>';
	print $s;
}

?>