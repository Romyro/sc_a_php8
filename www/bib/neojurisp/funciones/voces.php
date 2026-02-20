<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
include('voces.inc.php'); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>
 
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;

//$Tv = array("preopinante","minoria","disidente","adhiereD","adhiereM","ampliatorio","otrovoto","adhiereP");

if ($funcion == "losVotos"){ 
	
	$sale = "";  
	$cS2 = $cS3 = $cS4 = $cS5 = 0;
	
	$sql = "SELECT COUNT(s.sumario) AS cS ";
	$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$jueces,$tipoVoto);
	
	$sq5 = $sql;
	$sq5.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";
	$sq5.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
	$sq5.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) ";
	$re5 = $db->Execute($sq5) or die("Error: $sq5. " . $db->ErrorMsg());	 	
	$ca5 = $re5->RecordCount(); 	
	if( isset($re5->fields['cS'])){$cS5 = $re5->fields['cS']; } 		
	//$sale.= 'Votos: '.$cS5.'<br>';
	$sale.= '<a href="javascript:void(0)" ';
	if ( $cS5 > 0 ) { $sale.= 'class="panel_enlace" onclick="filtraVoto(\'sc\',\'Votos\')"'; }
	else { $sale.= 'class="panel_enlace inhabil"';  }
	$sale.= '>Voto/s: '.$cS5.'</a>';
	
	$sq2 = $sql;
	$sq2.= "AND (s.disidente NOT LIKE '')"; 
	$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());	 	
	$ca2 = $re2->RecordCount(); 	
	if( isset($re2->fields['cS'])){$cS2 = $re2->fields['cS']; } 
	$sale.= '<a href="javascript:void(0)" ';
	if ( $cS2 > 0 ) { $sale.= 'class="panel_enlace" onclick="filtraVoto(\'sc\',\'Disidencias\')"'; }
	else { $sale.= 'class="panel_enlace inhabil"';  }
	$sale.= '>Disidencia/s: '.$cS2.'</a>';
	
	$sq3 = $sql;
	$sq3.= "AND (s.ampliatorio NOT LIKE '')"; //echo $sq2; exit; 
	$re3 = $db->Execute($sq3) or die("Error: $sq3. " . $db->ErrorMsg());	 	
	$ca3 = $re3->RecordCount(); 	
	if( isset($re3->fields['cS'])){$cS3 = $re3->fields['cS']; } 	
	$sale.= '<a href="javascript:void(0)" ';
	if ( $cS3 > 0 ) { $sale.= 'class="panel_enlace" onclick="filtraVoto(\'sc\',\'Ampliatorios\')"'; }
	else { $sale.= 'class="panel_enlace inhabil"';  }
	$sale.= '>Ampliatorio/s: '.$cS3.'</a>';
	
	$sq4 = $sql;
	$sq4.= "AND (s.otrovoto NOT LIKE '')"; //echo $sq2; exit; 
	$re4 = $db->Execute($sq4) or die("Error: $sq4. " . $db->ErrorMsg());	 	
	$ca4 = $re4->RecordCount(); 	
	if( isset($re4->fields['cS'])){$cS4 = $re4->fields['cS']; } 		
	$sale.= '<a href="javascript:void(0)" ';
	if ( $cS4 > 0 ) { $sale.= 'class="panel_enlace" onclick="filtraVoto(\'sc\',\'Por su voto\')"'; }
	else { $sale.= 'class="panel_enlace inhabil"';  }
	$sale.= '>Por su voto/s: '.$cS4.'</a>';
	
	$cantidad = $cS2 + $cS3 + $cS4 + $cS5;
	
	echo utf8_encode($cantidad."@@".$sale);		  
}




if ($funcion == "losJueces"){ 
	
	$sale = "";  
	
	$Corte = explode(",",$Corte);  
	$sale = count($Corte)."@@";  
	
	  
	if ( $tabla == "sc" ) { 		
		for ( $i = 0; $i < count($Corte); $i++ ) {
			$enlace = "";
			$sql = "SELECT COUNT(DISTINCT f.fallo) AS cF ";
			$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$jueces,$tipoVoto);
			$sql.= "AND f.magistrados LIKE '%".$Corte[$i]."%' ";  //echo $sql; exit;
			$cF = 0;
			$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	 	
			$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; //exit; 
		
			if ( $can > 0 ) {
				if( isset($res->fields['cF'])){$cF = $res->fields['cF']; } 				
			} // if
			if ( $cF <= 0 ) { 
				$enlace = 'class="panel_enlace inhabil" '; 
			} else { 
				$enlace = 'class="panel_enlace" '; 
				$enlace.= ' onclick="filtraJuez(\''.$tabla.'\',\''.$Corte[$i].'\')" ';
			}
			//echo "<br>enlace: ".$enlace;  
			$sale.= '<a href="javascript:void(0)" '.$enlace.'>';
			$sale.= $Corte[$i].' ('.$cF.')'; 
			$sale.= '</a>';   
		
		} // for $i			
	} // ( $tabla == "sc" )
	
	//$sale = $can."@@";
	
	echo utf8_encode($sale);		
}
 

if ( $funcion == "juezCausa" ) {
	/*	
	$sale = "";
	$Corte = explode(",",$Corte); 
	$sale = count($Corte)."@@"; 
	
		
	$sql_0 = "SELECT COUNT(DISTINCT f.fallo) AS cF ";
	$sql_0.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,"","","","","","","","");	
	
	$sql_1 = "SELECT COUNT(s.sumario) AS cS ";
	$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,"","","","","","","","");	
	for ( $i = 0; $i < count($Corte); $i++ ) {		
		$sale.= votoJuez($db, $tabla, $sql_1, $Corte[$i], $juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto);			
	} // for $i
			
	echo utf8_encode($sale);
	*/
}


if ( $funcion == "laCorte") {	
	/*
	$Tv = array("preopinante","minoria","disidente","adhiereD","adhiereM","ampliatorio","otrovoto","adhiereP");
	
	$sale_j = $sale = "";
	$laCorte = explode(",",$Corte); 
	$sale_ij = count($laCorte)."@@"; 
	
	if ( $tabla == "sc" ) { 			
		
		$sql_0 = "SELECT Count(s.sumario) AS cS ";
		$sql_0.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,"","","","","","","","");	
			
		
		if ( $juez!="" || $minoria != "" || $adhiereP != "" || $disidente != "" || $adhiereD != "" || $ampliatorio != "" || $adhiereA != "" || $otroVoto != "" ){
			for ( $i = 0; $i < count($laCorte); $i++ ){
				
				$sale_j = '<li onclick="elArbol()"><span class="caret ';				
				$hayvoto = 0;
				$sale = "";	
				
				if ($juez == $laCorte[$i] ) {
					$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroPreopinante");
					$Sa = explode("##",$sa); 
					if ( $Sa[1] > 0 ) { 
						$hayvoto = $hayvoto + $Sa[1]; 
						$sale.= $Sa[0];
					} else { $sale.= ""; }
				} 
				
				if ($minoria == $laCorte[$i] ) {
					$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroMinoria");
					$Sa = explode("##",$sa); 
					if ( $Sa[1] > 0 ) { 
						$hayvoto = $hayvoto + $Sa[1]; 
						$sale.= $Sa[0];
					} else { $sale.= ""; }
				}  
				
				if ($disidente == $laCorte[$i] ) {
					$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroDisidente");
					$Sa = explode("##",$sa); 
					if ( $Sa[1] > 0 ) { 
						$hayvoto = $hayvoto + $Sa[1]; 
						$sale.= $Sa[0];
					} else { $sale.= ""; }
				} 
				
				for ( $j = 0; $j < count($Tv); $j++ ){
					$tf = "";
					switch ($Tv[$j]) {						
						case "preopinante": $tf = "filtroPreopinante"; break;
						case "minoria": $tf = "filtroMinoria"; break;
						case "disidente": $tf = "filtroDisidente"; break;					
						case "adhiereD": $tf = "filtroAdhiereD"; break;					
						case "ampliatorio": $tf = "filtroAmpliatorio"; break;					
						case "otrovoto": $tf = "filtroOtroVoto"; break;				
						case "adhiereP": $tf = "filtroAdhiereP"; break;
					} // switch
				
					if ( $tf != "" ) {
											
						if ( $juez != "" && $juez != $laCorte[$i]) {
							$sql_1 = $sql_0. "AND f.magistrados LIKE '".$juez."%' "; 							
							$sa = voto_sq($db,$tabla,$sql_1,$laCorte[$i],$tf);
							$Sa = explode("##",$sa); 
							if ( $Sa[1] > 0 ) { 
								$hayvoto = $hayvoto + $Sa[1]; 
								$sale.= $Sa[0];
							} else { $sale.= ""; }						
						}
						
						if ( $minoria != "" && $minoria != $laCorte[$i]) {
							$sql_1 = $sql_0. "AND f.magistrados LIKE '".$minoria."%' "; 
							
							if ( $Tv[$j] == "disidente" && $Tv[$j] == "adhiereD") {
								$sa = voto_sq($db,$tabla,$sql_1,$laCorte[$i],$tf);
								$Sa = explode("##",$sa); 
								if ( $Sa[1] > 0 ) { 
									$hayvoto = $hayvoto + $Sa[1]; 
									$sale.= $Sa[0];
								} else { $sale.= ""; }	
							}
						}
						
						if ( $disidente != "" && $disidente != $laCorte[$i]) {
							$sql_1 = $sql_0. "AND s.disidente LIKE '%".$disidente."%' "; 
							
							if ( $Tv[$j] == "preopinante") {
								$sa = voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroDisidenteMas");
								$Sa = explode("##",$sa); 
								if ( $Sa[1] > 0 ) { 
									$hayvoto = $hayvoto + $Sa[1]; 
									$sale.= $Sa[0];
								} else { $sale.= ""; }	
							}
						}
								
								
								
								
							
					} // $tf != ""
					
					
				} // for $j
				if ( $hayvoto > 0 ){$sale_j.= ' caret-down'; }
				$sale_j.= '" >'.$laCorte[$i].'</span><div class="nested ';
				if ( $hayvoto > 0 ){$sale_j.= ' active'; }				
				$sale_j.= '">';	
				$sale_j.= $sale;
				$sale_j.= '</div></li>'; //echo $sale_j; exit;
				$sale_ij.= $sale_j;				
				
			} // for $i
			
		  
		} // if
		
		
		
		if ( $juez=="" && $minoria== "" && $adhiereP=="" && $disidente=="" && $adhiereD=="" && $ampliatorio=="" && $adhiereA=="" && $otroVoto=="" ){
			for ( $i = 0; $i < count($laCorte); $i++ ){
				
				$sale_j = '<li onclick="elArbol()"><span class="caret ';				
				$hayvoto = 0;
				$sale = "";	
				
				for ( $j = 0; $j < count($Tv); $j++ ){
					$tf = "";
					switch ($Tv[$j]) {						
						case "preopinante": $tf = "filtroPreopinante"; break;
						case "minoria": $tf = "filtroMinoria"; break;
						case "disidente": $tf = "filtroDisidente"; break;					
						case "adhiereD": $tf = "filtroAdhiereD"; break;					
						case "ampliatorio": $tf = "filtroAmpliatorio"; break;					
						case "otrovoto": $tf = "filtroOtroVoto"; break;				
						case "adhiereP": $tf = "filtroAdhiereP"; break;
					} // switch
					
					if ( $tf != "" ) {
						$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],$tf);
						$Sa = explode("##",$sa); 
						if ( $Sa[1] > 0 ) { 
							$hayvoto = $hayvoto + $Sa[1]; 
							$sale.= $Sa[0];
						} else { $sale.= ""; }
					}
				} // for $j

				if ( $hayvoto > 0 ){$sale_j.= ' caret-down'; }
				$sale_j.= '" >'.$laCorte[$i].'</span><div class="nested ';
				if ( $hayvoto > 0 ){$sale_j.= ' active'; }				
				$sale_j.= '">';	
				$sale_j.= $sale;
				$sale_j.= '</div></li>'; //echo $sale_j; exit;
				$sale_ij.= $sale_j;
			} // for $i
			
		} // if
		
		
	} // $tabla == "sc"
	
	echo utf8_encode($sale_ij);
	*/
}



if ($funcion == "losSumarios"){
	
	$sale = "";

	if ( $tabla == "sc" ) { 		
		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, f.magistrados, 
				f.instancia, f.sala, f.tipo, f.libro, f.fojas, f.web, 
				s.sumario, s.materia, s.voces, s.texto, s.voto, s.adhiereV, s.disidente, s.adhiereD, 
				s.ampliatorio, s.adhiereA, s.otrovoto, s.minoria, s.adhiereM ";
				
		$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$jueces,$tipoVoto);  
		$sql.= "ORDER BY f.fecha DESC"; //echo $sql; exit;
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; //exit;
	$sale.= 'Coincidencias: '.$can."@@";
	if ( $can > 0 ) { $sale.= registros($db,$res,$can,$tabla,"losSumarios"); } 
	echo utf8_encode($sale);		
}



if ($funcion == "lasMaterias"){
	//$voz, $tabla, $maeria, $juez, $disidente,  $asociadas, $aaaa
	$sale = "";
	
	if ( $tabla == "sc" ) { 		
		$sql = "SELECT s.materia, COUNT(s.sumario) AS cS ";
		$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$jueces,$tipoVoto);  
		$sql.= "GROUP BY s.materia
				ORDER BY s.materia ASC"; //echo "<br>".$sql;
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	$sale = $can."@@";
	if ( $can > 0 ) { $sale.= registros($db,$res,$can,$tabla,"lasMaterias"); } 
	echo utf8_encode($sale);		
}




if ($funcion == "lasAsociadas"){
	//$voz, $tabla, $maeria, $juez, $disidente, $asociadas, $aaaa
	$sale = $all_voz = "";
	$V = $Vo = array();
	$A = array(); // voces asociadas
	if ( trim($asociadas) != "" ){
		$pos = strpos($asociadas, "-");
		if ( $pos === false ) { array_push($A,trim($asociadas)); }
		else { $A = explode("-",$asociadas); } 
	}	
	if ( $tabla == "sc" ) { 			
		$sql = "SELECT GROUP_CONCAT(s.voces SEPARATOR ' - ') AS all_voz  " ;
		
		$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$jueces,$tipoVoto);  					
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;	
	
	if ( $can == 1 ) { 
		$all_voz = $res->fields['all_voz'];
		$Aux = explode(" - ", $all_voz);
		$long = count($Aux);
		for ( $i = 0; $i < $long; $i++ ) {
			$v = trim($Aux[$i]);
			
			if ( $v != $voz ) { 
				if ( !in_array($v, $A) ) { array_push($V,$v); }
			}
						
		} // for
		sort($V);	
		$Vo = array_count_values($V);// echo count($Vo); exit;
		$sale = count($Vo)."@@";
		foreach ($Vo as $vo => $val) {		
			$sale.= '<a class="panel_enlace" href="javascript:void(0)" onclick="filtraAsociada(\''.$tabla.'\',\''.$vo.'\')" >'.$vo.' ( '.$val.' )</a>';		
		}
		
	} // ( $can > 0 )
	echo utf8_encode($sale);	
}


if ($funcion == "losAaaa"){	
	//$voz, $tabla, $maeria, $juez, $disidente, $asociadas, $aaaa
	$sale = "";	
	if ( $tabla == "sc" ) { 		
		
		$sql = "SELECT YEAR(f.fecha) AS aaaa, COUNT(f.fallo) AS cF ";
		$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$jueces,$tipoVoto);  
		$sql.= "GROUP BY YEAR(f.fecha) 
				ORDER BY YEAR(f.fecha) DESC";
		
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); // echo "<br>".$sql."<br>".$can; exit;
	$sale = $can."@@";
	
	if ( $can > 0 ) { $sale.= armarTabla ($db, $res, $can, $tabla ); } 
	
	echo utf8_encode($sale);	
}


if ($funcion == "lasCausas"){	
	//$voz, $tabla, $maeria, $juez, $disidente, $asociadas, $aaaa
	$sale = "";

	if ( $tabla == "sc" ) { 		
		
		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, f.magistrados, 
				f.tipo, f.libro, f.fojas, f.f_completo, f.web, Count(s.sumario) " ;
		$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$jueces,$tipoVoto);  
		$sql.= "GROUP BY f.fallo  
				ORDER BY f.fecha DESC";
		
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	// echo "<br>".$sql."<br>".$can; exit;
	$sale = $can."@@";
	if ( $can > 0 ) { 		
			$sale.= registros($db,$res,$can,$tabla,"lasCausas");					
	} // ( $can > 0 )	
	
	echo utf8_encode($sale);	
}



function armarTabla ($db, $rs, $ca, $tabla ) {	

	$A = array();
	while (!$rs->EOF) {	
		$aaaa = $cF = 0; 
		if(isset($rs->fields['aaaa'])){$aaaa = $rs->fields['aaaa']; }
		if(isset($rs->fields['cF'])){$cF = $rs->fields['cF']; }	
		$valor = $aaaa." (".$cF.")";	
		array_push($A, $valor);
		$rs->MoveNext();	
	} // while
	
	$columnas = 3;
	$filas = ceil($ca / $columnas); 
	$fil = "";
	$i = 0;
			
	
	$fil = '<tr>';
		for ($i = 0; $i < $columnas; $i++ ){
			$aa = "";
			if(  $i < count($A) ){ 
				
				$aa = '<a class="panel_enlace" href="javascript:void(0)" onclick="filtraAaaa(\''.$tabla.'\',\''.substr($A[$i], 0, 4).'\')" >'.$A[$i].'</a>';
			}
			$fil.= '<td>'.$aa.'</td>';
		}
	$fil.= '</tr>';
	

	for ($fi = 1; $fi < $filas; $fi++ ) {		
			
		$fil.= '<tr>';
		
		for ( $j = 0; $j < $columnas; $j++ ){
			$aa = "";					
			if( $i < count($A) ){ 
				$aa = '<a class="panel_enlace" href="javascript:void(0)" onclick="filtraAaaa(\''.$tabla.'\',\''.substr($A[$i], 0, 4).'\')">'.$A[$i].'</a>';
			}
			$fil.= '<td>'.$aa.'</td>';
			$i++;
		}
						
		$fil.= '</tr>';
	} // for		
	
	return '<table>'.$fil.'</table>'; 	
}


if ( $funcion == "buscaCausa" ) {
	//$voz, $tabla, $fallo;
	$sale = "";	
	
	if ( $tabla == "sc" ) { 		
		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, f.magistrados, f.instancia, f.sala, f.tipo, 
				f.libro, f.fojas, f.web
				FROM sc_fallos AS f 				
				WHERE f.fallo LIKE '".$fallo."' ";
	} // ( $tabla == "sc" )	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());			
	$can = $res->RecordCount(); //e cho "<br>".$sql."<br>".$can; exit;
	
	if ( $can == 1 ) { 
		$sale.= registros($db,$res,$can,$tabla,"buscaCausaF"); 
		$sql2 = "SELECT s.sumario, s.materia, s.voces, s.texto
				FROM sc_sumarios AS s 
				WHERE s.fallo LIKE '".$fallo."' ";
		$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());			
		$can2 = $res2->RecordCount(); //echo "<br>".$sql2."<br>".$can2; exit;			
		$sale.= '<div>Sumarios: '.$can2.'</div>@@';
		if ( $can2 > 0 ) {
			$sale.= registros($db,$res2,$can2,$tabla,"buscaCausaS"); 	
		} // $can2 > 0
		
		
	} // $can == 1
	echo utf8_encode($sale);	
	
}

?>