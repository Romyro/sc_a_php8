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
if ( $funcion == "juezCausa" ) {
	
	// $juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto
	
	$sale = "";
	$Corte = explode(",",$Corte); 
	$sale = count($Corte)."@@"; 
	
		
	$sql_0 = "SELECT COUNT(DISTINCT f.fallo) AS cF ";
	$sql_0.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,"","","","","","","","");	
	
	$sql_1 = "SELECT COUNT(s.sumario) AS cS ";
	$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,"","","","","","","","");	
	for ( $i = 0; $i < count($Corte); $i++ ) {
		//echo $Corte[$i]; exit;
		
		//$juez = "Gomez";
		//$disidente = "Day";
		
		//$sale.= '<li onclick="elArbol()">';
		//$sale.= jCausa($db, $tabla, $sql_0, $Corte[$i], $juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto);			
		$sale.= votoJuez($db, $tabla, $sql_1, $Corte[$i], $juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto);			
		//$sale.= '</li>';
	} // for $i
		
		
		
	
	echo utf8_encode($sale);
	
}


if ( $funcion == "laCorte") {	
	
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
}



if ( $funcion == "laCorte33333") {	
	
	$Tv = array("preopinante","adhiereV","disidente","adhiereD","minoria","adhiereM","ampliatorio","otrovoto");

	$sale_j = $sale = "";
	$laCorte = explode(",",$Corte); 
	$sale_j = count($laCorte)."@@"; //echo $sale; exit;
		
	if ( $tabla == "sc" ) { 	
		//echo "<br>juez: ".$juez;			
		$sql_0 = "SELECT Count(s.sumario) AS cS ";
		
		if ( $juez!="" || $minoria != "" || $adhiereP != "" || $disidente != "" || $adhiereD != "" || $ampliatorio != "" || $adhiereA != "" || $otroVoto != "" ){
			$sql_0.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,"","","","","","","","");		
			for ( $i = 0; $i < count($laCorte); $i++ ){
				$hayvoto = $cS = 0;
				$sale.= '<li onclick="elArbol()"><span class="caret ';
				$sale.= '" >'.$laCorte[$i].'</span><div class="nested ';		
				//if ( $cS > 0 ){$sale.= ' active'; }
				$sale.= '';
				$sale.= '">';
					
				
				for ( $j=0; $j < count($Tv); $j++ ){
					
					if ( $Tv[$j] == "preopinante" ){
						
						if ( $juez == $laCorte[$i] ) {
							$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroPreopinante");
							$Sa = explode("##",$sa); 
							if ( $Sa[1] > 0 ) { 
								$hayvoto = $hayvoto + $Sa[1]; 
								$sale.= $Sa[0]; //echo $sale; exit;
							} else { $sale.= ""; }
							
						} else {
							$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroDisidente");
							$Sa = explode("##",$sa); 
							if ( $Sa[1] > 0 ) { 
								$hayvoto = $hayvoto + $Sa[1]; 
								$sale.= $Sa[0]; //echo $sale; exit;
							} else { $sale.= ""; }
							
							$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroAmpliatorio");
							$Sa = explode("##",$sa); 
							if ( $Sa[1] > 0 ) { 
								$hayvoto = $hayvoto + $Sa[1]; 
								$sale.= $Sa[0]; //echo $sale; exit;
							} else { $sale.= ""; }
							
							$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroOtroVoto");
							$Sa = explode("##",$sa); 
							if ( $Sa[1] > 0 ) { 
								$hayvoto = $hayvoto + $Sa[1]; 
								$sale.= $Sa[0]; //echo $sale; exit;
							} else { $sale.= ""; }
							
							$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroAdhiereP");
							$Sa = explode("##",$sa); 
							if ( $Sa[1] > 0 ) { 
								$hayvoto = $hayvoto + $Sa[1]; 
								$sale.= $Sa[0]; //echo $sale; exit;
							} else { $sale.= ""; }
						
						}
					}
					
					if ( $Tv[$j] == "disidente" ){
						
						if ( $disidente == $laCorte[$i] ) {
							$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroDisidente");
							$Sa = explode("##",$sa); 
							if ( $Sa[1] > 0 ) { 
								$hayvoto = $hayvoto + $Sa[1]; 
								$sale.= $Sa[0]; //echo $sale; exit;
							} else { $sale.= ""; }
						} else {
						
						
						}
					}
					
					
					 
					//$sale.= ' '.$Tv[$j].' ';
				} // $j
				
				if ( $cS > 0 ){$sale.= ' caret-down'; }
				  
				
					
				//$sale.= $sale;
			    $sale.= '</div></li>';
				/*$$cS = 0; 
				$sql_0 = "SELECT Count(s.sumario) AS cS ";
				$sql_0.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,"","","","","","","","");
				//echo $sql_0; exit;
				if ( $juez == $laCorte[$i]) { 
					$sql_0.= "AND f.magistrados LIKE '".$laCorte[$i]."%' "; 					
					$sql_0.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) ";
					$sql_0.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";
					$sql_0.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
					$sql_0.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) ";
				} else {
					//$sql_0.= "AND f.magistrados LIKE '%- ".$laCorte[$i]."%' "; 
					//$sql_0.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) "; 
				}
				
				
				if ( $minoria == $laCorte[$i] ) {
					$sql_0.= "AND s.minoria LIKE '%".$laCorte[$i]."%' ";
				} else { //$sql_0.= "AND s.minoria NOT LIKE '%".$laCorte[$i]."%' "; 
				}
				
				if ( $disidente == $laCorte[$i] ) {
					$sql_0.= "AND s.disidente LIKE '%".$laCorte[$i]."%' ";
				} else { //$sql_0.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) "; 
				}
				
					
				
				$res_0 = $db->Execute($sql_0) or die("Error: $sql_0. " . $db->ErrorMsg());		
				$can_0 = $res_0->RecordCount(); //echo "<br>sql_0: ".$sql_0."<br>".$can_0; exit;	
				
				if ( $can_0 > 0 ) {				
					if( isset($res_0->fields['cS'])){$cS = $res_0->fields['cS']; }
						if ( $cS > 0 ) { 						
							$sale.= '<li onclick="elArbol()"><span class="caret ';
								if ( $cS > 0 ){$sale.= ' caret-down'; }
								$sale.= '" >'.$laCorte[$i].'</span><div class="nested ';
								if ( $cS > 0 ){$sale.= ' active'; }
									$sale.= '';
								$sale.= '">';	
								//$sale.= $sale;
							$sale.= '</div></li>';
							
							
							
							
							
							
							//echo $sale; exit;
							$sale = "";	$cS = 0;
						}
				}
				
				/*if ( $juez != "") { 
					
						$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroPreopinante");
						$Sa = explode("##",$sa); //print_r($Sa); exit;
						$hayvoto = $hayvoto + $Sa[1]; 
						$sale.= $Sa[0];			
					}else{
						
						$sql_0.= "AND f.magistrados LIKE '".$juez."%' ";
						$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroAmpliatorio");
						$Sa = explode("##",$sa); //print_r($Sa); exit;
						$hayvoto = $hayvoto + $Sa[1]; 
						$sale.= $Sa[0];								
						
						$sql_0.= "AND f.magistrados LIKE '".$juez."%' ";
						$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroAdhiereP");
						$Sa = explode("##",$sa); //print_r($Sa); exit;
						$hayvoto = $hayvoto + $Sa[1]; 
						$sale.= $Sa[0];			
					}
				}
				
				if ( $minoria != ""	&& $minoria == $laCorte[$i] ){
					$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroMinoria");
					$Sa = explode("##",$sa); //print_r($Sa); exit;
					$hayvoto = $hayvoto + $Sa[1]; 
					$sale.= $Sa[0]; 								
				}
				
				*/			
			
				/*
				$sale_j.= '<li onclick="elArbol()"><span class="caret ';
					if ( $hayvoto > 0 ){$sale_j.= ' caret-down'; }
					$sale_j.= '" >'.$laCorte[$i].'</span><div class="nested ';
					if ( $hayvoto > 0 ){$sale_j.= ' active'; }
					$sale_j.= '">';	
					$sale_j.= $sale;
				$sale_j.= '</div></li>';
				$sale = "";	$hayvoto = 0;
				*/
			} // for 
			
			
		} // if
		echo $sale; exit;
		
		
		//////////////////////////////////////////////////////
		//////////////////////////////////////////////////////
		
		if ( $juez=="" && $minoria== "" && $adhiereP=="" && $disidente=="" && $adhiereD=="" && $ampliatorio=="" && $adhiereA=="" && $otroVoto=="" ){
			//echo "<br>Enro juez: ".$juez;
//			echo "<br>minoria: ".$minoria;
//			echo "<br>adhiereP: ".$adhiereP;
//			echo "<br>disidente: ".$disidente;
//			echo "<br>adhiereD: ".$adhiereD;
//			echo "<br>ampliatorio: ".$ampliatorio;
//			echo "<br>adhiereA: ".$adhiereA;
//			echo "<br>otroVoto: ".$otroVoto;
			$hayvoto = 0;
			$sql_0.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez="",$minoria="",$adhiereP="",$disidente="",$adhiereD="",$ampliatorio="",$adhiereA="",$otroVoto="");
			//echo $sql_0; exit;
			for ( $i = 0; $i < count($laCorte); $i++ ){
				$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroPreopinante");
				$Sa = explode("##",$sa); 
				if ( $Sa[1] > 0 ) { 
					$hayvoto = $hayvoto + $Sa[1]; 
					$sale.= $Sa[0];
				} else { $sale.= ""; }
				
				$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroMinoria"); 	
				$Sa = explode("##",$sa);
				if ( $Sa[1] > 0 ) { 
					$hayvoto = $hayvoto + $Sa[1]; 
					$sale.= $Sa[0];
				} else { $sale.= ""; }
				
					
				$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroDisidente"); 	
				$Sa = explode("##",$sa);
				if ( $Sa[1] > 0 ) { 
					$hayvoto = $hayvoto + $Sa[1]; 
					$sale.= $Sa[0];
				} else { $sale.= ""; }
					
				$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroAdhiereD"); 	
				$Sa = explode("##",$sa);
				if ( $Sa[1] > 0 ) { 
					$hayvoto = $hayvoto + $Sa[1]; 
					$sale.= $Sa[0];
				} else { $sale.= ""; }
					
				$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroAmpliatorio"); 	
				$Sa = explode("##",$sa);
				if ( $Sa[1] > 0 ) { 
					$hayvoto = $hayvoto + $Sa[1]; 
					$sale.= $Sa[0];
				} else { $sale.= ""; }
				
				$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroOtroVoto"); 	
				$Sa = explode("##",$sa);
				if ( $Sa[1] > 0 ) { 
					$hayvoto = $hayvoto + $Sa[1]; 
					$sale.= $Sa[0];
				} else { $sale.= ""; }
				
				$sa = voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroAdhiereP"); 	
				$Sa = explode("##",$sa);
				if ( $Sa[1] > 0 ) { 
					$hayvoto = $hayvoto + $Sa[1]; 
					$sale.= $Sa[0];
				} else { $sale.= ""; }
				/*		*/
					//$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroPreopinante"); 					
					//$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroMinoria"); //echo $sale; exit;	
					//$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroDisidente"); //echo $sale; exit;	
					//$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroAdhiereD"); //echo $sale; exit;	
					//$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroAmpliatorio"); //echo $sale; exit;	
					//$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroOtroVoto"); //echo $sale; exit;	
					//$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroAdhiereP"); 	//echo $sale; exit;						
				$sale_j.= '<li onclick="elArbol()"><span class="caret ';
					if ( $hayvoto > 0 ){$sale_j.= ' caret-down'; }
					$sale_j.= '" >'.$laCorte[$i].'</span><div class="nested ';
					if ( $hayvoto > 0 ){$sale_j.= ' active'; }
					$sale_j.= '">';	
					$sale_j.= $sale;
				$sale_j.= '</div></li>';
				$sale = "";	$hayvoto = 0;		
			} // for 
		} // if	
			
	} // ( $tabla == "sc" )	
	
	echo utf8_encode($sale_j);
}



if ($funcion == "losSumarios"){
	
	$sale = "";

	if ( $tabla == "sc" ) { 		
		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, f.magistrados, 
				f.instancia, f.sala, f.tipo, f.libro, f.fojas, f.web, 
				s.sumario, s.materia, s.voces, s.texto, s.voto, s.adhiereV, s.disidente, s.adhiereD, 
				s.ampliatorio, s.adhiereA, s.otrovoto, s.minoria, s.adhiereM ";
				
		$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto);  
		$sql.= "ORDER BY f.fecha DESC"; //echo $sql; exit;
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();// echo "<br>".$sql."<br>".$can; exit;
	$sale.= 'Coincidencias: '.$can."@@";
	if ( $can > 0 ) { $sale.= registros($db,$res,$can,$tabla,"losSumarios"); } 
	echo utf8_encode($sale);		
}



if ($funcion == "lasMaterias"){
	//$voz, $tabla, $maeria, $juez, $disidente,  $asociadas, $aaaa
	$sale = "";
	
	if ( $tabla == "sc" ) { 		
		$sql = "SELECT s.materia, COUNT(s.sumario) AS cS ";
		/*$sql.= "FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE s.materia NOT LIKE '' 				
				AND (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."') ";*/
		$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto);  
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
		/*$sql.= "FROM sc_fallos AS f 
    		    LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 

				WHERE (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."'
				)";
		*/
		$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto);  					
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
		
		/*$sql.= "FROM sc_fallos AS f 
    		    LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 

				WHERE (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."'
				) ";*/
		$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto);  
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
	/*	$sql.= "FROM sc_fallos AS f 
    		    LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."'
				) ";
	*/	
		$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto);  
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
	
	//echo count($A); exit;
	
	//$tabla = "";	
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
				//$aa = '<input type="checkbox" id="'.substr($A[$i], 0, 4).'" name="'.substr($A[$i], 0, 4).'" value="'.substr($A[$i], 0, 4).'" checked>'." ".$A[$i]; 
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



/*
if ($funcion == "losPreopinantes"){
	//$voz, $tabla, $maeria, $juez, $disidente, $asociadas, $aaaa
	$sale = "";
	if ( $tabla == "sc" ) { 		
		
		$sql = "SELECT f.fallo, f.magistrados
				FROM sc_fallos AS f 
    		    LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 

				WHERE (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."'
				)";
		
		$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto);  
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); echo "<br>".utf8_encode($sql)."<br>".$can; exit;
	$sale = $can."@@";
	if ( $can > 0 ) { $sale.= registros($db,$res,$can,$tabla,"losPreopinantes"); }			
	echo utf8_encode($sale);	
}



if ($funcion == "losDisidentes"){
	//$voz, $tabla, $maeria, $juez, $disidente, $asociadas, $aaaa
	$sale = 0;
	
	$A = array(); // voces asociadas
	if ( trim($asociadas) != "" ){
		$pos = strpos($asociadas, "-");
			if ( $pos === false ) { array_push($A,trim($asociadas)); }
			else { $A = explode("-",$asociadas); } 
	}	
	
	if ( $tabla == "sc" ) { 		
		
		$sql = "SELECT GROUP_CONCAT(s.disidente SEPARATOR ' - ') AS all_disidente
				FROM sc_fallos AS f 
    		    LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 

				WHERE (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."'
				) 
				AND s.disidente NOT LIKE '' ";
						
		if ( $materia != "" ) { $sql.= "AND s.materia LIKE '".$materia."%' "; }
		if ( $juez != "" ) { $sql.= "AND f.magistrados LIKE '".$juez."%' "; }
		if ( $disidente != "" ){ $sql.= "AND s.disidente LIKE '%".$disidente."%' "; }		
		// voces asociadas
		if ( count($A) > 0 ){
			for ( $i = 0; $i < count($A); $i++ ) {
				$aso = trim($A[$i]);
				$sql.= "AND (
							s.voces LIKE '".$aso."' 
							OR s.voces LIKE '".$aso." -%' 
							OR s.voces LIKE '%- ".$aso." -%' 
							OR s.voces LIKE '%- ".$aso."') ";				
			} // for
		}
		// año	
		if ( $aaaa != "" ){ $sql.= "AND YEAR(f.fecha) = ".$aaaa." "; }			
		
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();  //echo "<br>".$sql."<br>".$can; exit;
	$all_disidente = "";
	
	if ( $can > 0 ) { 
		if(isset($res->fields['all_disidente'])){$all_disidente = $res->fields['all_disidente']; }
		
		if($all_disidente != "" ){$sale = registros($db,$res,$can,$tabla,"losDisidentes"); }
		else{ $sale = "0@@ "; }
	}
	
	echo utf8_encode($sale);	
}
*/

?>