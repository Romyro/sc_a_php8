<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>

<?php 
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;

$tabla = "";
if ( $funcion == "armarEst" ){
	// $aaaa
	$sale = "";
	$ini = $aaaa."0101";
	$fin = $aaaa."1231";	
	$mensual = '<table border="0" cellspacing="0" cellpadding="0">
					<thead>
						<tr><td></td><td>Ene.</td><td>Feb.</td><td>Mar.</td><td>Abr.</td><td>May.</td><td>Jun.</td>
						    <td>Jul.</td><td>Ago.</td><td>Sep.</td><td>Oct.</td><td>Nov.</td><td>Dic.</td>
					    </tr>    
				    </thead>
					<tbody>';
        
	
	
	$trimestral = '<table border="0" cellspacing="0" cellpadding="0">
					<thead>
						<tr><td></td><td>1º Trim.</td><td>2º Trim.</td><td>3º Trim.</td><td>4º Trim.</td></tr>    
				    </thead>
					<tbody>';
	
	
// JURISPRUDENCIA CORTE SALA UNO
	$sql = "SELECT MONTH(s.alta) AS mes, 
			COUNT( DISTINCT s.sumario ) AS total 
			FROM sc_fallos AS f, sc_sumarios AS s 
			WHERE f.fallo = s.fallo 
			AND f.sala LIKE '1'
			AND s.alta >= '".$ini."'
			AND s.alta <= '".$fin."'
			GROUP BY MONTH(s.alta) ";
	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S = armaTR($db,$res,$can,"j_sc");  
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}
	
	// JURISPRUDENCIA CAMARAS
	$sql = "SELECT MONTH(s.alta) AS mes, 
			COUNT( DISTINCT s.sumario ) AS total 
			FROM cc_fallos AS f, cc_sumarios AS s 
			WHERE f.fallo = s.fallo 
			AND (f.instancia LIKE '%CC%' OR f.instancia LIKE '%CF%') 			
			AND s.alta >= '".$ini."'
			AND s.alta <= '".$fin."'
			GROUP BY MONTH(s.alta) ";
			//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S = armaTR($db,$res,$can,"j_cc"); 
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}
		
	// SUMA DE JURISPRUDENCIA DE CORTE MAS CAMARAS
	$sql = "SELECT mes, COUNT(suma) AS total
			FROM (
				SELECT MONTH(s.alta) AS mes, s.sumario AS suma 
				FROM sc_fallos AS f, sc_sumarios AS s 
				WHERE f.fallo = s.fallo 
				AND f.sala LIKE '1' 
				AND s.alta >= '".$ini."' 
				AND s.alta <= '".$fin."' 
				UNION
				SELECT MONTH(s.alta) AS mes, s.sumario AS suma 
				FROM cc_fallos AS f, cc_sumarios AS s 
				WHERE f.fallo = s.fallo 
				AND (f.instancia LIKE '%CC%' OR f.instancia LIKE '%CF%') 
				AND s.alta >= '".$ini."' 
				AND s.alta <= '".$fin."' 
			) AS subc
			GROUP BY mes ";
			//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S = armaTR($db,$res,$can,"j_sum"); 
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}	
		
	// DOCTRINA
	$sql = "SELECT MONTH(u.alta) AS mes, 
			COUNT(u.mfn) AS total 
			FROM unidades AS u 
			WHERE u.alta >= '".$ini."'
			AND u.alta <= '".$fin."'
			GROUP BY MONTH(u.alta) ";
			//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S = armaTR($db,$res,$can,"b_uni"); 
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}
	
	// EJEMPLARES PRESTADOS SIN DEVOLVER	
	$sql = "SELECT MONTH(p.fecha) AS mes, COUNT(p.id_prestamo) AS total 
			FROM uni_prestamos AS p 
			WHERE  p.fecha >= '".$ini."' 
			AND p.fecha <= '".$fin."' 
			GROUP BY mes";// echo $sql; exit;		
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S= armaTR($db,$res,$can,"b_prest"); 
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}
	
	
	// EJEMLARES PRESTADOS Y DEVUELTOS
	$sql = "SELECT MONTH(h.fecha) AS mes, COUNT(h.id_prestamo) AS total 
			FROM uni_historicos AS h 
			WHERE h.renovo NOT LIKE 'S'
			AND h.fecha >= '".$ini."'
			AND h.fecha <= '".$fin."' 
			GROUP BY mes";// echo $sql; exit;	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S = armaTR($db,$res,$can,"b_dvto"); 
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}
	
	
	// SUMA DE PRESTADOS DEVUELTOS Y NO DEVUELTTOS
	$sql = "SELECT mes, COUNT(id_prestamo) AS total 
			FROM(
				SELECT MONTH(p.fecha) AS mes, p.id_prestamo 
				FROM uni_prestamos AS p
				WHERE  p.fecha >= '".$ini."' 
				AND p.fecha <= '".$fin."'
				UNION
				SELECT MONTH(h.fecha) AS mes, h.id_prestamo 
				FROM uni_historicos AS h
				WHERE h.renovo NOT LIKE 'S'
				AND h.fecha >= '".$ini."'
				AND h.fecha <= '".$fin."'
			) AS subc 
			GROUP BY mes";	// echo $sql; exit;		
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S = armaTR($db,$res,$can,"b_sumaP"); 
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}
		
	// BOLETIN DIARIO: Fallos	
	$sql = "SELECT MONTH(b.fecha) AS mes, COUNT(b.id_fallo) AS total 
			FROM bol_fallo AS b 
			WHERE b.fecha >= '".$ini."' 
			AND b.fecha <= '".$fin."' 
			GROUP BY mes ";	// echo $sql; exit;		
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S = armaTR($db,$res,$can,"bo_fal"); 
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}
	
	// BOLETIN DIARIO: Doctrina	
	$sql = "SELECT MONTH(b.fecha) AS mes, COUNT(b.id_doctrina) AS total 
			FROM bol_doctrina AS b 
			WHERE b.fecha >= '".$ini."' 
			AND b.fecha <= '".$fin."' 
			GROUP BY mes ";	// echo $sql; exit;		
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S = armaTR($db,$res,$can,"bo_doc"); 
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}
	
	// BOLETIN DIARIO: Fallos + Doctrina	
	$sql = "SELECT mes, COUNT(2) AS total 
			FROM (
				SELECT MONTH(b.fecha) AS mes, b.id_fallo AS id_b
				FROM bol_fallo AS b 
			    WHERE b.fecha >= '".$ini."' 
				AND b.fecha <= '".$fin."' 
				UNION 
				SELECT MONTH(fecha) AS mes, id_doctrina AS id_b 
				FROM bol_doctrina 
				WHERE fecha >= '".$ini."' 
				AND fecha <= '".$fin."' 				 
			) AS subc 
			GROUP BY mes ";		
			//echo $sql; exit; 
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S = armaTR($db,$res,$can,"bo_sum"); 
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}
	
	// NO INICIALIZDOS PENALES
	$sql = "SELECT MONTH (f.alta) AS mes, COUNT(f.id_fallo) AS total 
			FROM sc2_fallos AS f 
			WHERE f.restringe  NOT LIKE '%s%'
			AND f.alta >= '".$ini."' 
			AND f.alta <= '".$fin."' 
			GROUP BY mes ";
			//echo $sql; exit; 
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S = armaTR($db,$res,$can,"ini_nsc"); 
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}
	
	// INICIALIZDOS PENALES
	$sql = "SELECT MONTH (f.alta) AS mes, COUNT(f.id_fallo) AS total 
			FROM sc2_fallos AS f 
			WHERE f.restringe LIKE '%s%'
			AND f.alta >= '".$ini."' 
			AND f.alta <= '".$fin."' 
			GROUP BY mes ";
			//echo $sql; exit; 
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S = armaTR($db,$res,$can,"ini_sc"); 
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}
	
	// INICIALIZDOS FAMILIA
	$sql = "SELECT MONTH(f.alta) AS mes, COUNT(f.id) AS total 
			FROM cc_fallos AS f 
			WHERE f.instancia LIKE '%CF%'
			AND f.web LIKE '%.pdf'			
			AND f.alta >= '".$ini."'
			AND f.alta <= '".$fin."'
			GROUP BY mes ";
			//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S = armaTR($db,$res,$can,"ini_cc"); 
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}
	
	// INICIALIZDOS PENALES + FAMILIA	
	$sql = "SELECT mes, COUNT(ini) AS total 
			FROM(
				SELECT MONTH(f.alta) AS mes, f.id_fallo AS ini
				FROM sc2_fallos AS f
				WHERE f.restringe LIKE '%s%'
				AND f.alta >= '".$ini."' 
				AND f.alta <= '".$fin."' 
				UNION
				SELECT MONTH(alta) AS mes, id AS ini 
				FROM cc_fallos AS f 
				WHERE f.instancia LIKE '%CF%'
				AND f.web LIKE '%.pdf'			
				AND f.alta >= '".$ini."'
				AND f.alta <= '".$fin."'
			) AS subc
			GROUP BY mes";
			//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;	
	if($can>0){
		$S = armaTr($db,$res,$can,"ini_sum"); 
		$mensual.= $S[0];
		$trimestral.= $S[1];
	}
	
	
	$mensual.= '</tbody></table>';
	$trimestral.= '</tbody></table>';
	echo $mensual."<br>".$trimestral; exit;		
	//echo $sale; exit;		
			
}


function armaTR($db,$re,$ca,$origen){
	$rta = "";	
	$item = "";
	switch($origen){
		case "j_sc": $item = "Jurisp. SC"; break;
		case "j_cc": $item = "Jurisp. CC"; break;
		case "j_sum": $item = "Jurisp. Suma"; break;
		case "b_uni": $item = "Doctrina"; break;
		case "b_prest": $item = "Prestados"; break;
		case "b_dvto": $item = "Devueltos"; break;
		case "b_sumaP": $item = "Suma Prestamos"; break;
		case "bo_fal": $item = "Boletín: Fallos"; break;
		case "bo_doc": $item = "Boletín: Doctrina"; break;
		case "bo_sum": $item = "Boletín: Suma Total"; break;
		case "ini_nsc": $item = "NO Inicial.: Sala 2"; break;
		case "ini_sc": $item = "Inicial.: Sala 2"; break;
		case "ini_cc": $item = "Inicial. Familia"; break;
		case "ini_sum": $item = "Inicial. Suma"; break;  
	}
	
	
	
	
	$ene = $feb = $mar = $abr = $may = $jun = $jul = $ago = $sep = $oct = $nov = $dic = 0;
	
	while(!$re->EOF){	
		$mm = $re->fields['mes']; 
		$to = $re->fields['total']; //echo $to."<br>";
			
		switch( $mm ) {
			case "1":  $ene = $to; break;
			case "2":  $feb = $to; break;
			case "3":  $mar = $to; break;
			case "4":  $abr = $to; break;
			case "5":  $may = $to; break;
			case "6":  $jun = $to; break;
			case "7":  $jul = $to; break;
			case "8":  $ago = $to; break;
			case "9":  $sep = $to; break;
			case "10": $oct = $to; break;
			case "11": $nov = $to; break;
			case "12": $dic = $to; break;
		} //switch
	
		$re->MoveNext();
	}//while
	
	// Mensual
	$rta = '<tr>';
		$rta.= '<td>'.$item.'</td>';
		$rta.= '<td>'.$ene.'</td>';
		$rta.= '<td>'.$feb.'</td>';
		$rta.= '<td>'.$mar.'</td>';
		$rta.= '<td>'.$abr.'</td>';
		$rta.= '<td>'.$may.'</td>';
		$rta.= '<td>'.$jun.'</td>';
		$rta.= '<td>'.$jul.'</td>';
		$rta.= '<td>'.$ago.'</td>';
		$rta.= '<td>'.$sep.'</td>';
		$rta.= '<td>'.$oct.'</td>';
		$rta.= '<td>'.$nov.'</td>';
		$rta.= '<td>'.$dic.'</td>';
	$rta.= '</tr>';
	
	// Timestral
	$tri = '<tr>';
		$tri.= '<td>'.$item.'</td>';
		$tri.= '<td>'.($ene + $feb + $mar).'</td>';		
		$tri.= '<td>'.($abr + $may + $jun).'</td>';
		$tri.= '<td>'.($jul + $ago + $sep).'</td>';
		$tri.= '<td>'.($oct + $nov + $dic).'</td>';		
		
	$tri.= '</tr>';
	return array($rta,$tri);
	
}





?>