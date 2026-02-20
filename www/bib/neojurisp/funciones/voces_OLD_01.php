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

//$laCorte = array("Adaro","Day","Garay Cueli","Gomez","Llorente","Palermo","Valerio");

function voto_sq($db, $tabla, $sql_a, $apeJ, $tipo_filtro){
	$salida = "";
	//**************************************************************************************************
	// PREOPINANTE cuando NO es en minoría. Pueden o no existir votos en disidencia
	//**************************************************************************************************
	$sq = $sql_a; // echo $sq; exit;
	
	switch($tipo_filtro){
		case "filtroPreopinante": 
			$sq.= "AND f.magistrados LIKE '".$apeJ."%' ";  
			$sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) ";
			$sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";
			$sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
			$sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) ";
			break;
		case "filtroPreopinanteMas": 
			$sq.= "AND f.magistrados LIKE '".$apeJ."%' ";  
			$sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) ";
			break;
		case "filtroMinoria": $sq.= "AND s.minoria LIKE '%".$apeJ."%' "; break;
		case "filtroDisidente": $sq.= "AND s.disidente LIKE '%".$apeJ."%' "; break;//  echo $sq; exit;	
		case "filtroAdhiereD": $sq.= "AND s.adhiereD LIKE '%".$apeJ."%' "; break;
		case "filtroAmpliatorio": $sq.= "AND s.ampliatorio LIKE '%".$apeJ."%' "; break;
		case "filtroOtroVoto": $sq.= "AND s.otrovoto LIKE '%".$apeJ."%' "; break;
		case "filtroAdhiereP":
			$sq.= "AND f.magistrados LIKE '%- ".$apeJ."%' ";
			$sq.= "AND (s.adhiereV LIKE '%".$apeJ."%' OR s.adhiereV LIKE '' OR s.adhiereV IS NULL) ";
			$sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL)  ";
			$sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";
			$sq.= "AND (s.adhiereD LIKE '' OR s.adhiereD IS NULL)  ";
			$sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
			$sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; //echo $sq; exit;//		
			break;
	} 
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
	$ca = $re->RecordCount(); //echo "<br>".$sq."<br>".$ca; exit;	
	$cS = 0;
	if ( $ca > 0 ) {				
		if( isset($re->fields['cS'])){$cS = $re->fields['cS']; }
		if ( $cS > 0 ) { 
			$salida.= '<a class="panel_enlace" href="javascript:void(0)" ';
			$salida.='onclick="filtraVoto(\''.$tabla.'\',\''.$apeJ.'\',\''.$tipo_filtro.'\')" >';
			switch($tipo_filtro){
				case "filtroPreopinante": $salida.= 'Preopinante '; break;
				case "filtroPreopinanteMas": $salida.= 'Preopinante '; break;
				case "filtroMinoria": $salida.='Preopinante en Minor&iacute;a '; break;
				case "filtroDisidente": $salida.= 'Disidencia '; break;
				case "filtroAdhiereD": $salida.= 'Adhiere a Disidencia '; break;
				case "filtroAmpliatorio": $salida.= 'Voto Ampliatorio '; break;
				case "filtroOtroVoto": $salida.= 'Por su voto '; break;
				case "filtroAdhiereP": $salida.= 'Adhiere al Preopinante '; break;
			}
			$salida.= '('.$cS.')</a>';
		}
	} 
	
	return $salida;
}


if ( $funcion == "laCorte") {
	
	$sale = "";
	$laCorte = explode(",",$Corte); 
	$sale = count($laCorte)."@@"; //echo $sale; exit;
	

	
	if ( $tabla == "sc" ) { 				
//		echo "<br>voz: ".$voz;
//		echo "<br>tabla: ".$tabla;
//		echo "<br>materia: ".$materia;
//		echo "<br>asociadas: ".$asociadas;
//		echo "<br>aaaa: ".$aaaa;
//		echo "<br>juez: ".$juez; exit;
//		echo "<br>adhiereP: ".$adhiereP;
//		echo "<br>disidente: ".$disidente; 
//		echo "<br>adhiereD: ".$adhiereD;
//		echo "<br>ampliatorio: ".$ampliatorio;
//		echo "<br>adhiereA: ".$adhiereA;
//		echo "<br>otroVoto: ".$otroVoto;
//		exit;
	
		$sql_0 = "SELECT Count(s.sumario) AS cS ";
		
		//***********************************************************************************************************
		// PREOPINANTE 
		//***********************************************************************************************************
		if ( $juez != "" ) {
			$sql_1 = $sql_0; 
			//$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto);
			$sql_1.= "FROM sc_fallos AS f 
					  LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo ";
					  
			$sale.= '<li onclick="elArbol()"><span class="caret">'.$juez.'</span><div class="nested">';
				$sale.= voto_sq($db,$tabla,$sql_1,$juez,"filtroPreopinante"); //echo $sale; exit;
			$sale.= '</div></li>';	
			
			$sql_1 = $sql_0; 
			$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,"",$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto);
			//echo $sql_1; exit;
//sql_1.= "AND f.magistrados LIKE '".$juez."%' ";
			
			for ( $i = 0; $i < count($laCorte); $i++ ){
				if ( $laCorte[$i] != $juez ) {
					$sale.= '<li onclick="elArbol()"><span class="caret">'.$laCorte[$i].'</span><div class="nested">';
					$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroDisidente");// echo "<br>".$sale; exit;	
					$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroAdhiereD"); //echo $sale; exit;	
					$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroAmpliatorio"); //echo $sale; exit;	
					$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroOtroVoto"); //echo $sale; exit;	
					$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroAdhiereP"); 	//echo $sale; exit;	
					$sale.= '</div></li>';	
				} // if					
			} // for			
		} //  $juez != ""
		
		//***********************************************************************************************************
		// MINORIA 
		//***********************************************************************************************************
		if ( $minoria != "" ) {
			$sql_1 = $sql_0; 
			$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto); 
			//echo $sql_1; exit;
			$sale.= '<li onclick="elArbol()"><span class="caret">'.$minoria.'</span><div class="nested">';
				$sale.= voto_sq($db,$tabla,$sql_1,$minoria,"filtroMinoria"); 
			$sale.= '</div></li>';		//echo $sale; exit;
			$sql_1 = $sql_0; 			
			$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,"",$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto); 
			$sql_1.= "AND f.magistrados LIKE '".$minoria."%' ";
			for ( $i = 0; $i < count($laCorte); $i++ ){
				if ( $laCorte[$i] != $minoria ) {
					$sale.= '<li onclick="elArbol()"><span class="caret">'.$laCorte[$i].'</span><div class="nested">';
					$sale.= '</div></li>';	
				} // if					
			} // for			
		} //  $minoria != ""
		
		
		//***********************************************************************************************************
		// DISIDENCIA 
		//***********************************************************************************************************
		if ( $disidente != "" ) {
			$sql_1 = $sql_0; 
			$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto); 
			
			$sale.= '<li onclick="elArbol()"><span class="caret">'.$disidente.'</span><div class="nested">';
				$sale.= voto_sq($db,$tabla,$sql_1,$minoria,"filtroDisidente"); 
			$sale.= '</div></li>';	
			$sql_1 = $sql_0; 
			$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,"",$adhiereD,$ampliatorio,$adhiereA,$otroVoto); 
			
			$sql_1.= "AND s.disidente LIKE '%".$disidente."%' "; //echo $sql_1; exit;	
			for ( $i = 0; $i < count($laCorte); $i++ ){
				if ( $laCorte[$i] != $disidente ) {
					$sale.= '<li onclick="elArbol()"><span class="caret">'.$laCorte[$i].'</span><div class="nested">';
						$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroPreopinanteMas"); 
						//$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroMinoria"); 
					$sale.= '</div></li>';	
				} // if					
			} // for			
		} // $disidente != ""
		
		
		//***********************************************************************************************************
		// AHIDERE A DISIDENTE 
		//***********************************************************************************************************		
		if ( $adhiereD != "" ) {
			$sql_1 = $sql_0; 
			$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto); 
			
			$sale.= '<li onclick="elArbol()"><span class="caret">'.$adhiereD.'</span><div class="nested">';
				$sale.= voto_sq($db,$tabla,$sql_1,$adhiereD,"filtroAdhiereD"); 
			$sale.= '</div></li>';	
			$sql_1 = $sql_0; 
			$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,"",$ampliatorio,$adhiereA,$otroVoto); 
			
			$sql_1.= "AND s.adhiereD LIKE '%".$adhiereD."%' "; //echo $sql_1; exit;	
			for ( $i = 0; $i < count($laCorte); $i++ ){
				if ( $laCorte[$i] != $adhiereD ) {
					$sale.= '<li onclick="elArbol()"><span class="caret">'.$laCorte[$i].'</span><div class="nested">';
						$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroPreopinanteMas"); 
						$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroDisidente"); 
					$sale.= '</div></li>';	
				} // if					
			} // for			
		} // $adhiereD != ""
		
		
		//***********************************************************************************************************
		// AMPLIATORIO
		//***********************************************************************************************************		
		if ( $ampliatorio != "" ) {
			$sql_1 = $sql_0; 
			$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto); 
			
			$sale.= '<li onclick="elArbol()"><span class="caret">'.$ampliatorio.'</span><div class="nested">';
				$sale.= voto_sq($db,$tabla,$sql_1,$ampliatorio,"filtroAmpliatorio"); 
			$sale.= '</div></li>';	
			$sql_1 = $sql_0; 
			$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,"",$adhiereA,$otroVoto); 
			
			$sql_1.= "AND s.ampliatorio LIKE '%".$ampliatorio."%' "; //echo $sql_1; exit;	
			for ( $i = 0; $i < count($laCorte); $i++ ){
				if ( $laCorte[$i] != $ampliatorio ) {
					$sale.= '<li onclick="elArbol()"><span class="caret">'.$laCorte[$i].'</span><div class="nested">';
						$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroPreopinanteMas"); 
						//$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroDisidente"); 
					$sale.= '</div></li>';	
				} // if					
			} // for			
		} // $adhiereD != ""
		
		
		//***********************************************************************************************************
		// ADHIERE AMPLIATORIO
		//***********************************************************************************************************		
		if ( $adhiereA != "" ) { } // $adhiereA != ""
		
		
		//***********************************************************************************************************
		// POR SU VOTO
		//***********************************************************************************************************		
		if ( $otroVoto != "" ) {
			$sql_1 = $sql_0; 
			$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto); 
			
			$sale.= '<li onclick="elArbol()"><span class="caret">'.$otroVoto.'</span><div class="nested">';
				$sale.= voto_sq($db,$tabla,$sql_1,$otroVoto,"filtroOtroVoto"); 
			$sale.= '</div></li>';	
			$sql_1 = $sql_0; 
			$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,""); 
			
			$sql_1.= "AND s.otroVoto LIKE '%".$otroVoto."%' "; //echo $sql_1; exit;	
			for ( $i = 0; $i < count($laCorte); $i++ ){
				if ( $laCorte[$i] != $otroVoto ) {
					$sale.= '<li onclick="elArbol()"><span class="caret">'.$laCorte[$i].'</span><div class="nested">';
						$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroPreopinanteMas"); 
						//$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroDisidente"); 
					$sale.= '</div></li>';	
				} // if					
			} // for			
		} // $otroVoto != ""
		
		
		//***********************************************************************************************************
		// ADHIERE A PREOPINANTE
		//***********************************************************************************************************		
		if ( $adhiereP != "" ) {
			$sql_1 = $sql_0; 
			$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto); 
			
			$sale.= '<li onclick="elArbol()"><span class="caret">'.$adhiereP.'</span><div class="nested">';
				$sale.= voto_sq($db,$tabla,$sql_1,$adhiereP,"filtroAdhiereP"); 
			$sale.= '</div></li>';	
			$sql_1 = $sql_0;
			$sql_1.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,"",$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto); 
			
			$sql_1.= "AND f.magistrados LIKE '%- ".$adhiereP."%' "; //echo $sql_1; exit;	
			for ( $i = 0; $i < count($laCorte); $i++ ){
				if ( $laCorte[$i] != $adhiereP ) {
					$sale.= '<li onclick="elArbol()"><span class="caret">'.$laCorte[$i].'</span><div class="nested">';
						$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroPreopinante");  //echo $sale; exit;
						//$sale.= voto_sq($db,$tabla,$sql_1,$laCorte[$i],"filtroDisidente"); 
					$sale.= '</div></li>';	
				} // if					
			} // for	/**/		
		} // $adhiereP != ""
		
		
		
		if ( $juez=="" && $minoria== "" && $adhiereP=="" && $disidente=="" && $adhiereD=="" && $ampliatorio=="" && $adhiereA=="" && $otroVoto=="" ){
			/*$sql_0.= "FROM sc_fallos AS f 
					  LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo ";
            */			
			$sql_0.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez="",$minoria="",$adhiereP="",$disidente="",$adhiereD,$ampliatorio,$adhiereA,$otroVoto);
			//echo $sql_0; 
			for ( $i = 0; $i < count($laCorte); $i++ ){
				$sale.= '<li onclick="elArbol()"><span class="caret">'.$laCorte[$i].'</span><div class="nested">';	
					$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroPreopinante"); // echo $sale; exit;
					$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroMinoria"); //echo $sale; exit;	
					$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroDisidente"); //echo $sale; exit;	
					$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroAdhiereD"); //echo $sale; exit;	
					$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroAmpliatorio"); //echo $sale; exit;	
					$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroOtroVoto"); //echo $sale; exit;	
					$sale.= voto_sq($db,$tabla,$sql_0,$laCorte[$i],"filtroAdhiereP"); 	//echo $sale; exit;	
					
					//**************************************************************************************************
					// Adhiere al AMPLIATORIO
					//**************************************************************************************************
					/*$sql = $sql_0;
					$sql.= "AND s.adhiereA LIKE '%".$laCorte[$i]."%' "; 
					$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
					$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can;exit;	
					$cS = 0;
					if ( $can == 1 ) {				
						if(isset($res->fields['cS'])){$cS = $res->fields['cS']; }
						if ( $cS > 0 ) { 
							$sale.= '<a class="panel_enlace" href="javascript:void(0)" ';	
							$sale.= 'onclick="filtraVoto(\''.$tabla.'\',\''.$laCorte[$i].'\',\'filtroAdhiereA\')" ';	
							$sale.= '>Adhiere al voto ampliatorio ('.$cS.')</a>'; 
						}
					}*/	
					
				$sale.= '</div></li>';			
			} // for 
		} // if
			
	
		
	} // ( $tabla == "sc" )
	
	
	echo utf8_encode($sale);	

}



if ($funcion == "losSumarios"){
	
	$sale = "";

	if ( $tabla == "sc" ) { 		
		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.demandado, f.objeto, f.magistrados, 
				f.instancia, f.sala, f.tipo, f.libro, f.fojas, f.web, 
				s.sumario, s.materia, s.voces, s.texto, s.voto, s.adhiereV, s.disidente, s.adhiereD, 
				s.ampliatorio, s.adhiereA, s.otrovoto, s.minoria, s.adhiereM ";
				/*FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE ( s.voces LIKE '".$voz."' 
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."') ";*/
		
		$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto);  
		$sql.= "ORDER BY f.fecha DESC"; //echo $sql; exit;
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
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




if ($funcion == "losVotos"){
	//$voz, $tabla, $maeria, $juez, $disidente, $ampliatorio, $asociadas, $aaaa
	$sale = "";
	if ( $tabla == "sc" ) { 	
		$sql = "SELECT f.fallo, f.magistrados, 
				s.voto, s.adhiereV, s.disidente, s.adhiereD, 
				s.ampliatorio, s.adhiereA, s.otrovoto, s.minoria, s.adhiereM, s.adhiere
				FROM sc_fallos AS f 
    		    LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE (
					s.voces LIKE '".$voz."' 		
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."'
				)";		
		$sql.= buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto);  	
		//$sql.= "GROUP BY f.fallo ";
	} // ( $tabla == "sc" )
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".utf8_encode($sql)."<br>".$can; exit;
	$sale = $can;
	if ( $can > 0 ) { $sale.= registros($db,$res,$can,$tabla,"losVotos"); }			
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