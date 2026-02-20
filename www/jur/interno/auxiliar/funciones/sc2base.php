<?php
//session_start();
header('Content-Type: text/html; charset=UTF-8');
include('../../../../adodb/adodb.inc.php');
include('../../../../Connections/bibli.php');
include('sc2base.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;

if ( $funcion == "grabarCOR" ) {
	// $fallo_sc
	$sale = "";
	
	$sql = "SELECT f.fallo AS fallo_sc, f.relacionados AS relacionados_sc, f.fecha AS fecha_sc, 
			f.expediente AS expediente_sc, f.actor AS actor_sc, 
			f.magistrados AS magistrados_sc, f.web AS web_sc 
			FROM sc_fallos AS f 
			WHERE f.fallo LIKE '".$fallo_sc."' ";
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;				
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); 
	
	$fallo_cor = registros($db, $res, $can, "", "", "grabarF_en_cor");
	//echo $fallo_cor; exit;
	if ( $fallo_cor > 0 ) {
		$fallo_cor_aux = $fallo_cor;
		$sql2 = "SELECT s.sumario AS sumario_sc, s.materia AS materia_sc, 
				s.voces AS voces_sc, s.texto AS texto_sc, 
				s.voto AS voto_sc, s.adhiereV AS adhiereV_sc, 
				s.disidente AS disidente_sc, s.adhiereD AS adhiereD_sc, 
				s.minoria AS minoria_sc, s.adhiereM AS adhiereM_sc, 
				s.ampliatorio AS ampliatorio_sc, s.adhiereA AS adhiereA_sc,
				s.otrovoto AS otrovoto_sc, s.adhiereO AS adhiereO_sc 
				FROM sc_sumarios AS s 
				WHERE s.fallo LIKE '".$fallo_sc."' ";
					
		$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
		$can2 = $res2->RecordCount(); // echo "<br>".$sql2."<br>".$can2; exit;	
		
		if ( $can2 > 0 ){ 
			$sale.= registros($db, $res2, $can2, "", $fallo_cor_aux, "grabarS_en_cor") ;
		} // $can2 > 0
	
	} // $fallo_cor > 0
	
	
	
	echo $sale;
	
}



if($funcion == "buscarSC"){
	// $expediente
	$sale = "";		
	$si_subidos = 0;
	$no_subidos = 0;
	$no_msg = "";
	
	$expte_sin_barra = "";
	
	$pos = strpos($expediente,"/"); //echo $pos; exit;
	if ( $pos !== false ) {
		$E = explode("/",$expediente);
		$expte_sin_barra = $E[0];
	} else {
		if ( strlen($expediente) == 13 ) { $expte_sin_barra = $expediente."%"; }
		else { $expte_sin_barra = ""; }
	}
	$sql = "SELECT s.sumario, s.fallo, 
			GROUP_CONCAT( 
				CONCAT_WS('-', s.sumario) 
				ORDER BY CAST(s.sumario AS INTEGER) 
				ASC SEPARATOR '-'
			) AS relacionados 
			FROM cor_base_sumarios2 AS s 
			GROUP BY s.fallo ";

	/*
	$sql = "SELECT f2.f AS ff, f2.fallo AS fallo_base, 
			s.sumario AS ss, s.materia, s.voces, s.texto, s.voto, s.adhiereV, 
			s.disidente, s.adhiereD, s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA, 
			s.otrovoto, s.adhiereO 
			FROM cor_base_fallos2 AS f2 
			LEFT JOIN sc_sumarios AS s ON f2.f = s.fallo 
			ORDER BY f2.fecha ASC ";
	*/
	/*
	$sql = "SELECT f.fallo AS fallo_sc, f.relacionados AS relacionados_sc, f.fecha AS fecha_sc, 
			f.expediente AS expediente_sc, f.actor AS actor_sc, 
			f.magistrados AS magistrados_sc, f.web AS web_sc 
			FROM sc_fallos AS f ";
				
	if ( $expte_sin_barra == "" ) {
		$sql.= "WHERE f.expediente LIKE '".$expediente."' ";
	} else 	{
		$sql.= "WHERE f.expediente LIKE '".$expediente."' OR f.expediente LIKE '".$expte_sin_barra."' ";				
	}
	*/
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;				
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	
	if ( $can == 0 ) { $sale.= "Sin Coincidencias"; }
	
	if ( $can > 0 ) {	
		while (!$res->EOF) {
			$fallo = $relacionados = "";
			if ( isset($res->fields['fallo']) ) { $fallo = $res->fields['fallo']; }
			if ( isset($res->fields['relacionados']) ) { $relacionados = $res->fields['relacionados']; }
			
			$res->MoveNext();
			
			
		} // while 
		/*
		while (!$res->EOF) {
			$ff = $fallo_base = "";
			if ( isset($res->fields['ff']) ) { $ff = $res->fields['ff']; }
			if ( isset($res->fields['fallo_base']) ) { $fallo_base = $res->fields['fallo_base']; }
			
			$ss = $materia = $voces = $texto = $voto = $adhiereV = "";
			$disidente = $adhiereD = $minoria = $adhiereM = $ampliatorio = $adhiereA = "";
			$otrovoto = $adhiereO = "";
			
			if ( isset($res->fields['ss']) ) { $ss = $res->fields['ss']; }
			if ( isset($res->fields['materia']) ) { $materia = $res->fields['materia']; }
			if ( isset($res->fields['voces']) ) { $voces = $res->fields['voces']; }
			if ( isset($res->fields['texto']) ) { $texto = $res->fields['texto']; }
			if ( isset($res->fields['voto']) ) { $voto = $res->fields['voto']; }
			if ( isset($res->fields['adhiereV']) ) { $adhiereV = $res->fields['adhiereV']; }
			if ( isset($res->fields['disidente']) ) { $disidente = $res->fields['disidente']; }
			if ( isset($res->fields['adhiereD']) ) { $adhiereD = $res->fields['adhiereD']; }
			if ( isset($res->fields['minoria']) ) { $minoria = $res->fields['minoria']; }
			if ( isset($res->fields['adhiereM']) ) { $adhiereM = $res->fields['adhiereM']; }
			if ( isset($res->fields['ampliatorio']) ) { $ampliatorio = $res->fields['ampliatorio']; }
			if ( isset($res->fields['adhiereA']) ) { $adhiereA = $res->fields['adhiereA']; }
			if ( isset($res->fields['otrovoto']) ) { $otrovoto = $res->fields['otrovoto']; }
			if ( isset($res->fields['adhiereO']) ) { $adhiereO = $res->fields['adhiereO']; }
			
			
			$sql2 = "INSERT INTO cor_base_sumarios2 (
					 materia, voces, texto, 
					 voto, adhiereV, disidente, adhiereD, 
					 minoria, adhiereM, ampliatorio, adhiereA, 
					 otrovoto, adhiereO, fallo,
					 f, s ) ";
			$sql2.= "VALUES (
					 '$materia', '$voces', '$texto', 
					 '$voto', '$adhiereV', '$disidente', '$adhiereD', 
					 '$minoria', '$adhiereM', '$ampliatorio', '$adhiereA', 
					 '$otrovoto', '$adhiereO', '$fallo_base',
					 '$ff', '$ss' )"; 
			
			
						   
			$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
			$afe2 = $db->Affected_Rows();
			
			if ( $afe2 == 1 ) { 
				$si_subidos++; 
			} else {
				$no_subidos++;
				$no_msg.= "<br>".$ss;
			}
			
			$res->MoveNext();
		} // while
		//echo $sql2."<br>".$afe2; exit;
		*/
/*		
		if ( $af_aux == 1 ){
		
		//$sale = '<table>'.registros($db, $res, $can, $expte_sin_barra, "", "verF").'</table>';
		
		$sql2 = "SELECT s.sumario AS sumario_sc, s.materia AS materia_sc, 
				s.voces AS voces_sc, s.texto AS texto_sc, 
				s.voto AS voto_sc, s.adhiereV AS adhiereV_sc, 
				s.disidente AS disidente_sc, s.adhiereD AS adhiereD_sc, 
				s.minoria AS minoria_sc, s.adhiereM AS adhiereM_sc, 
				s.ampliatorio AS ampliatorio_sc, s.adhiereA AS adhiereA_sc,
				s.otrovoto AS otrovoto_sc, s.adhiereO AS adhiereO_sc 
				FROM sc_sumarios AS s 
				WHERE s.fallo LIKE '".$fallo_sc."' ";
					
		$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
		$can2 = $res2->RecordCount(); // echo "<br>".$sql2."<br>".$can2; exit;	
		
		if ( $can2 > 0 ){
			$sale.= registros($db, $res2, $can2, $expte_sin_barra, "", "verS") ;
		} // $can2 > 0
					
*/	
	
	
	} // $can > 0
	//$sale = "Cantidad de Sumarios: ".$can." Sumarios Subidos".$si_subidos." Sumarios No Subidos: ".$no_subidos."<br>".$no_msg;
	echo utf8_encode($sale);
}




?>