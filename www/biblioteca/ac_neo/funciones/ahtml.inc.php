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


function rs2html($voces,&$rs,$ztabhtml=false,$zheaderarray=false,$htmlspecialchars=true,$echo = true)
{
$s ='';$rows=0;$docnt = false;
GLOBAL $gSQLMaxRows,$gSQLBlockRows,$ADODB_ROUND;

	if(!$rs){printf(ADODB_BAD_RS,'rs2html'); return false; }
	if(!$ztabhtml){$ztabhtml = "BORDER='1' WIDTH='98%'"; }
	//else $docnt = true;
	
//TRATAMIENTO DE NOMBRES DE CAMPOS
	$typearr = array();
	$ncols = $rs->FieldCount(); //echo $ncols; exit; //Cantidad de campos del recordset
	$hdr = '<div class="registro">';
	for ($i=0; $i < $ncols; $i++) {	
		$field = $rs->FetchField($i); //Recorrer el vector para saber el nombre de cada campo
		if ($field) {
			if ($zheaderarray) $fname = $zheaderarray[$i];
			else $fname = htmlspecialchars($field->name);	
			$typearr[$i] = $rs->MetaType($field->type,$field->max_length);
		} else {
			$fname = 'Field '.($i+1);
			$typearr[$i] = 'C';
		}
		if (strlen($fname)==0) $fname = '&nbsp;';
		$hdr .= "$fname ";		
	}//for
	$hdr .= " <br>";
	if($echo){//print $hdr."<br><br>";
	}else{$html = $hdr;}
//FIN TRATAMIENTO DE NOMBRES DE CAMPOS	

//TRATAMIENTO DE DATOS
	$linea = ""; $registro=""; $id = ""; $tip=""; $t=""; $fec=""; $sit=""; $s=""; $vis="";
	$r = ""; $aux_v = "";
	// smart algorithm - handles ADODB_FETCH_MODE's correctly by probing...
	$numoffset = isset($rs->fields[0]) ||isset($rs->fields[1]) || isset($rs->fields[2]);
	
	while (!$rs->EOF) {		//Recorrer recordset
		$id = $rs->fields['id'];		
		$tip = $rs->fields['tipo_fallo'];
		switch($tip){
			case "lac": $t = "Acordada"; break;			
			case "lra": $t = "Resoluci&oacute;n Administrativa General"; break;
			case "lrp": $t = "Resoluci&oacute;n Presidencia"; break;	
			case "lrc": $t = "Resolución Cont. Finanzas"; break;
			default: $t = $tip; break;
		}
		$tip = $t;		
		$num = $rs->fields['numero'];
		$fec = $rs->fields['fecha'];		
		if(!empty($fec)){$fec=$rs->UserTimeStamp($fec,"d/m/Y"); }		
		$lib = $rs->fields['libro']; if($lib==""){$lib="***"; }
		$foj = $rs->fields['fojas']; if($foj==""){$foj="***"; }
		$sit = $rs->fields['situacion'];
		switch($sit){
			case "GV": $s = '<span class="gv">General Vigente</span>'; break;
			case "PV": $s = '<span class="pv">Particular Vigente</span>'; break;
			case "NV": $s = '<span class="nv">No Vigente</span>'; break;
			case "GVCM": $s = '<span class="gvm">General Vigente con Modificaciones</span>'; break;
			default: $s=""; break;
		}
		$sit = $s;				
		$the = $rs->fields['thesauro'];
		$voc = $rs->fields['voces'];
		$sum = $rs->fields['sumario'];
		//Resaltado		
	  	$vocess = explode(" ",$voces);		
		foreach($vocess as $voz){				
		  if($voz!="la"){
			$voz = stripslashes($voz);//sacar posibles slashes de los datos			
			$voz = preg_quote($voz); //echo $voz; exit;
			if($the!=""){$the= preg_replace("/($voz)/i", '<span class="resaltado">\1</span>', $the); }				
			if($voc!=""){$voc= preg_replace("/($voz)/i", '<span class="resaltado">\1</span>', $voc); }		
			if($sum!=""){$sum= preg_replace("/($voz)/i", '<span class="resaltado">\1</span>', $sum); }												
		  }			
		}//Fin Resaltado	  
		
		
		//$voc = $rs->fields['voces'];
		$mag = $rs->fields['magistrados'];
		//$sum = $rs->fields['sumario'];
		$ref = $rs->fields['referencias']; //echo "referencias: ".$ref; 
		$tex = $rs->fields['ftexto'];
		$exp = $rs->fields['expediente']; if($exp!=""){$exp="".$exp; }		
		$car = $rs->fields['caratula']; if($car!=""){$car="&nbsp;".$car; }	
		$sob = $rs->fields['sobre']; if($sob!=""){$sob="&nbsp;".$sob; }	
		$vis = $rs->fields['visible']; 
		$alt = $rs->fields['alta']; if(!empty($alt)){$alt = $rs->UserTimeStamp($alt,"d/m/Y, h:i:s"); }
		
		$registro = '<div class="registro">';
		$registro.= '<h1 class="tit">'.$tip.': '.$num.'</h1>';
		//$registro.= '<label>Fecha: '.$fec.'</label>';
		$registro.= '<p class="estado"><b class="azul">'.$fec.'</b>&nbsp;-&nbsp;'.$sit.'</p>'; 
		//$registro.= '<p><label>Voces:</label><br><b>'.strtoupper($the).'&nbsp;-&nbsp;'.strtoupper($voc).'</b></p>';
		$registro.= '<p class="voces">'.strtoupper(acentos($the)).'&nbsp;-&nbsp;'.strtoupper(acentos($voc)).'</b></p>';
		//$registro.= '<p><label>Sumario:</label><br>'.$sum.'</p>';
		$registro.= '<p>'.$sum.'</p>';
		
		if($exp!="" || $car!="" || $sob!=""){
			$registro.= '<p class="datos"><label>Expte.: </label>'.$exp.'&nbsp;'.$car.'&nbsp;'.$sob.'</p>';
		}
		$registro.= '<p class="datos"><label>Ubicaci&oacute;n (libro/fojas):</label> '.$lib.'&nbsp;-&nbsp;'.$foj.'</p>';
		$registro.= '<p class="datos"><label>Magistrados Firmantes: </label>'.$mag.'</p>';
		
		if($ref!=""){
			$ref_v = $ref = explode("-",$ref);
			$l_ref_v = count($ref_v); 
			for ($i=0;$i < $l_ref_v;$i++) {
				$aux_v = explode(" ",$ref[$i]);
				$nn = $aux_v[0];	
				if (isset($aux_v[1])){$bb = $aux_v[1]; }
				else{$bb=""; }
				$nn = substr($nn,3,strlen($nn));
				$tt = substr($ref[$i],0,3);
				//$r.= "<a href=\"javascript:validaConsulta('$nn','$bb','$tt')\">" .$ref[$i] ."</a>.&nbsp;&nbsp;";
				$r.= "<a href=\"acordadas2.php?numero=".$nn."&orden=".$bb."&fun=buscar\">" .$ref[$i] ."</a>.&nbsp;&nbsp;";
				
			} //fin del for		
			$registro.= '<p class="datos"><label>Referencias Internas:</label>&nbsp;'.$r.'</p>';
		}
		
		if($tex==1){
			$registro.= '<p class="textocompleto"><a title="Texto Completo" target="_blank" ';
			$registro.= 'href="../texto?id='.$id.'">';
			//$registro.='onclick="textocompleto(\''.$id.'\')">';
			$registro.= 'Texto Completo</a></p>';
		}
		
		$registro.= '</div>';//echo $registro;
		
		$rows += 1;
		if ($rows >= $gSQLMaxRows) {
			$rows = "<p>Truncated at $gSQLMaxRows</p>";
			break;
		} // switch		

		$rs->MoveNext();
	
	// additional EOF check to prevent a widow header
		if (!$rs->EOF && $rows % $gSQLBlockRows == 0) {	
		//if (connection_aborted()) break;// not needed as PHP aborts script, unlike ASP
			if ($echo) print $registro . "</div><br><br>";
			else $html .= $registro ."</div><br><br>";				
			$s = $hdr;
		}
	} // while

	if ($echo) print $registro."</div><br><br>";
	else $html .= $registro."</div><br><br>";
	
//	$html.= $registro."</div><br><br>";
	if ($docnt) if ($echo) print "<H2>".$rows." Rows</H2>";
	
	return ($echo) ? $rows : $html;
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