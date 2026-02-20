<?php error_reporting(E_ALL);
//session_start();
header("Content-Type: text/html;charset=utf-8");//PARA BUENA VISUALIZACIÓN
//include('../../funciones/sesion.php');
include("../../../../biblioteca/interno/adodb/adodb.inc.php");
include('../../../../Connections/bibli.php');
include('reg_consulta.php');
include('funciones.php');
//include('formato.php');
//include('formatoW.php');
//include('campos.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>
<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
} //exit;
?>
<?php

$Du = array(); //duplicados

/*
if($funcion=="verTemario"){
	$sale = "";
	$sql = "SELECT u.mfn, u.inventario, u.autor, u.titulo, 
		   u.tema_referencia AS tema, u.pagina, u.observaciones, 
		   u.observacion
		   FROM unidades AS u 
		   WHERE ";
	$sql.= "u.inventario LIKE '".$inventario."' ";
	$sql.= "AND u.pagina NOT LIKE '0' ";
	$sql.= "ORDER BY u.pagina ASC "; //echo $sql_2;	
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can."<br>"; exit;
				 
	if($can > 0){$sale = sonCampos($db,$res,$can,'','','',$accion); } // campos.php
	echo utf8_encode($sale); exit; 
}

if($funcion=="verCliente"){
	$sale = "";
	$sql = "SELECT * FROM uni_clientes AS c ";
	$sql.= "WHERE c.id_usuario LIKE '".$idC."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  
	if($can > 0){$sale = sonCampos($db,$res,$can,"","","",$accion); } 
	echo utf8_encode($sale);
}

if($funcion=="verDupli"){ // Soporte papel solamente
	$sale = sonDuplica($db,$inv,$rel,'',$inv);
	echo utf8_encode($sale);
}*/


if($funcion=="buscar"){
	// Variables que recibe la funcion
	// $busqueda: todo, autor, titulo, inventario, ubicacion
	// $formato: todo, libro, revista
	// $forma: no, igual  
	// $aaaa: 0, 1936 a 2020
	// $dato
	// $titu
	// $apel
	// $edit
	
	$sale = ""; //$accion = $busqueda;
	//	$s = $sale = $salew = $duplicados = $msg = $invOrigen = $sql = $sqlw = ""; // $salew son las busquedas en formato web no en papel
	$can = $canw = 0; 
	$D = array(); // cuando $dato !=""
	// Según $forma vectorizar $dato
	
	if($busqueda != "todo"){
		if($forma!="igual"){
			$pos = strpos($dato, " "); 
			if($pos !== false){$D = explode(" ", $dato); }			
			else{array_push($D,$dato); }			
		}else{array_push($D,$dato); } 
		//print_r($D);	
		$cD = count($D); //echo $cD; exit;
	}

// INVENTARIO
	if($busqueda === "inventario"){	//print_r($D);	
		if($D[0] > 1000000){ // Soporte online solamente el campo wu.id_online funcionaría igual a numero de inventario
			$dT = $D[0];
			$sql = "SELECT wu.id_online, wu.autor, wu.titulo, wu.editorial,
					wu.aaaa, wu.mm, wu.tomo, wu.revista, wu.tema,
					wu.observaciones, wu.isbn, wu.idR, wu.web, wu.tipo, wu.inv_papel AS papel, 
					wt.id_tema, wt.autor AS autorT, wt.titulo AS tituloT,
					wt.tema AS temaT, wt.pagina AS paginaT, 
					wt.observaciones AS observacionesT, wt.web AS webT 
					FROM uni_webU AS wu
					LEFT JOIN uni_webT AS wt ON wu.id_online = wt.id_online 
					WHERE wu.id_online LIKE '".$D[0]."' 
					ORDER BY wt.pagina ASC ";
					
		}else{ // Soporte papel	solamente		
			$sql = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, u.mm, u.tomo, u.revista, u.ubicacion, 
			        u.tema_referencia AS tema, u.pagina, u.observaciones, u.repetido, u.relaciona_a AS relaciona, u.paginas, 
					u.observacion, u.edicion, u.isbn, u.idR, u.web, u.idO 
					FROM unidades AS u					
					WHERE u.inventario LIKE '".$D[0]."' 
					ORDER BY u.pagina ASC ";						
		}
		
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
		$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can."<br>";	//exit;		
		if($can == 0){$sale = ucfirst(strtolower($busqueda)).": ".$D[0]." Inexistente."; }// $can == 0
		if($can == 1){$sale = verificaOrigen($db,$res,$can,'','',$busqueda); }
		if($can > 1){$sale = registros($db,$res,$can,'','',$busqueda);	}			   
	} // Fin inventario
		
		
// UBICACION
	if($busqueda === "ubicacion"){
		$sql = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, u.mm, u.tomo, u.revista, u.ubicacion, 
				u.tema_referencia AS tema, u.pagina, u.observaciones, u.repetido, u.relaciona_a AS relaciona, u.paginas, 
				u.observacion, u.edicion, u.isbn, u.idR, u.web, u.idO 
				FROM unidades AS u 
				WHERE u.ubicacion LIKE '".$D[0]."' 
				ORDER BY u.pagina ASC ";	
				
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can."<br>";	//exit;	
		if($can == 0){$sale = ucfirst(strtolower($busqueda)).": ".$D[0]." Inexistente."; }// $can == 0
		if($can > 0){$sale = verificaOrigen($db,$res,$can,'','',$busqueda); } // $can > 1									
	} // Fin ubicacion
	
		


// TODO: título, autor, año, tipo: libro o revista	- soporte papel y online
	if($busqueda === "todo"){
		// formato = todo o libros o revistas
		// forma = no o igual
		//echo "<br>titu: ".$titu." - autor: ".$apel." - editorial: ".$edit." - formato: ".$formato."<br>";
		
		$dT = $dA = $dE = array(); // dato Título, dato Autor, dato Editorial
		$cT = $cA = $cE = 0;
		
		
			
		
		if($titu != ""){
			if($forma == "no"){
				$pos = strpos($titu, " ");
				if($pos !== false){$dT = explode(" ", $titu); }
				else{array_push($dT,trim($titu)); }
			}else{
				array_push($dT,trim($titu));
			} // $forma == "no"	 
			$cT = count($dT);
		} // $titu != ""
			
		if($apel != ""){
			if($forma == "no"){
				$pos = strpos($apel, " ");
				if($pos !== false){$dA = explode(" ", $apel); }
				else{array_push($dA,trim($apel)); }
			}else{
				array_push($dA,trim($apel)); 		 
			} // $forma == "no"
			$cA = count($dA);
		} // $apel != ""
		
		if($edit != ""){
			if($forma == "no"){
				$pos = strpos($edit, " ");
				if($pos !== false){$dE = explode(" ", $edit); }
				else{array_push($dE,trim($edit)); }
			}else{
				array_push($dE,trim($edit)); 		 
			} // $forma == "no"
			$cE = count($dE);	
		} // $edit != ""
		
		
	// Soporte online		
	/*	
		$sqlw = "SELECT wu.id_online, wu.autor, wu.titulo, wu.editorial,
				wu.aaaa, wu.mm, wu.tomo, wu.revista, wu.tema,
				wu.observaciones, wu.isbn, wu.idR, wu.web, wu.tipo, 
				wt.id_tema, wt.autor AS autorT, wt.titulo AS tituloT,
				wt.tema AS temaT, wt.pagina AS paginaT, 
				wt.observaciones AS observacionesT, wt.web AS webT
				FROM uni_webU AS wu
				LEFT JOIN uni_webT AS wt ON wu.id_online = wt.id_online

				WHERE wu.tipo LIKE ";
				
				switch($formato){
					case "libros": $sqlw.= " 'WL' "; break;
					case "revistas": $sqlw.= " 'WR' "; break;
					default: $sqlw.= " '%%' "; break;
				}
								
				if($aaaa > 1900){$sqlw.= "AND wu.aaaa >= ".$aaaa." "; }
				
				if($cT > 0){
					$sqlw.= "AND wt.titulo LIKE '%".$dT[0]."%' "; 
					for($i=1; $i < $cT; $i++){$sqlw.= "AND wt.titulo LIKE '%".$dT[$i]."%' "; } 					
				}
				
				if($cA > 0){
					$sqlw.= "AND wt.autor LIKE '%".$dA[0]."%' "; 
					for($i=1; $i < $cA; $i++){$sqlw.= "AND wt.autor LIKE '%".$dA[$i]."%' "; } 				
				}
				
		$sqlw.= "UNION

				SELECT wu.id_online, wu.autor, wu.titulo, wu.editorial, 
				wu.aaaa, wu.mm, wu.tomo, wu.revista, wu.tema, 
				wu.observaciones, wu.isbn, wu.idR, wu.web, wu.tipo, 
				'' AS id_tema, '' AS autorT, '' AS tituloT, 
				'' AS temaT, 0 AS paginaT,
				'' AS observacionesT, '' AS webT
				FROM uni_webU AS wu
				WHERE wu.id_online NOT IN(				
					SELECT DISTINCT wt.id_online 
					FROM uni_webU AS wu
					LEFT JOIN uni_webT AS wt ON wu.id_online = wt.id_online
					WHERE wu.tipo LIKE ";
				
					switch($formato){
						case "libros": $sqlw.= " 'L' "; break;
						case "revistas": $sqlw.= " 'R' "; break;
						default: $sqlw.= " '%%' "; break;
					}
									
					if($aaaa > 1900){$sqlw.= "AND wu.aaaa >= ".$aaaa." "; }
					
					if($cT > 0){
						$sqlw.= "AND wt.titulo LIKE '%".$dT[0]."%' "; 
						for($i=1; $i < $cT; $i++){$sqlw.= "AND wt.titulo LIKE '%".$dT[$i]."%' "; } 					
					}
					
					if($cA > 0){
						$sqlw.= "AND wt.autor LIKE '%".$dA[0]."%' "; 
						for($i=1; $i < $cA; $i++){$sqlw.= "AND wt.autor LIKE '%".$dA[$i]."%' "; } 				
					}
		$sqlw.= ") ";		
				switch($formato){
					case "libros": $sqlw.= " AND wu.tipo LIKE 'L' "; break;
					case "revistas": $sqlw.= "AND wu.tipo LIKE 'R' "; break;
				}
				if($aaaa > 1900){$sqlw.= "AND wu.aaaa >= ".$aaaa." "; }
				if($cT > 0){
					$sqlw.= "AND wu.titulo LIKE '%".$dT[0]."%' "; 
					for($i=1; $i < $cT; $i++){$sqlw.= "AND wu.titulo LIKE '%".$dT[$i]."%' "; } 					
				}
				if($cA > 0){
					$sqlw.= "AND wu.autor LIKE '%".$dA[0]."%' "; 
					for($i=1; $i < $cA; $i++){$sqlw.= "AND wu.autor LIKE '%".$dA[$i]."%' "; } 				
				}
		$sqlw.= "ORDER BY 1 ASC, 18 ASC ";
		
		
		*/
		// Soporte Papel
		
		//echo "<br>cT: ".$cT." - cA: ".$cA." - cE: ".$cE."<br>"; exit;
		$sql = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, u.mm, u.tomo, u.revista, u.ubicacion, 
				u.tema_referencia AS tema, u.pagina, u.observaciones, u.repetido, u.relaciona_a AS relaciona, u.paginas, 
				u.observacion, u.edicion, u.isbn, u.idR, u.web, u.idO 
				FROM unidades AS u ";
			
		if($formato != "todo" OR $aaaa > 1900){
			$sql.= 	"LEFT JOIN v_ejemplares AS ve ON u.inventario = ve.inventario ";
		}				
					
		$sql.= "WHERE (u.pagina = 0 ";
			
		if($cA > 0){
			$sql.= "AND u.autor LIKE '%".$dA[0]."%' ";
			for($i=1; $i < $cA; $i++ ){$sql.= "AND u.autor LIKE '%".$dA[$i]."%' "; }				
		} // $cA > 0
		
		if($cT > 0){
			$sql.= "AND (u.titulo LIKE '%".$dT[0]."%' OR u.tema_referencia LIKE '%".$dT[0]."%') ";
			for($i=1; $i < $cT; $i++ ){$sql.= "AND (u.titulo LIKE '%".$dT[$i]."%' OR u.tema_referencia LIKE '%".$dT[$i]."%') "; }
		} // $cT > 0
		
		if($cE > 0){
			$sql.= "AND u.editorial LIKE '%".$dE[0]."%' ";
			for($i=1; $i < $cE; $i++ ){$sql.= "AND u.editorial LIKE '%".$dE[$i]."%' "; }
		} // $cT > 0
					
		if($formato	!= "todo"){
			if($formato == "libros"){
				$sql.= "AND (u.ubicacion > 0 OR u.ubicacion LIKE 'L%') "; 
			}
			if($formato == "revistas"){$sql.= "AND u.ubicacion LIKE 'R' "; }		
		}
		
		if($aaaa > 1900){$sql.= "AND u.aaaa >= ".$aaaa." "; }	
					
		$sql.= ")";
			
		$sql.= " OR ";
		$sql.= "(u.pagina = 0 ";
		$sql.= "AND u.inventario IN(
				SELECT DISTINCT (unidades.inventario) 
				FROM unidades ";
		
		if($formato	!= "todo" OR $aaaa > 1900){$sql.= "LEFT JOIN v_ejemplares ON unidades.inventario = v_ejemplares.inventario "; }
		
		$sql.= "WHERE unidades.pagina > 0 ";
		
		if($cA > 0){
			$sql.= "AND unidades.autor LIKE '%".$dA[0]."%' ";
			for($i=1; $i < $cA; $i++ ){$sql.= "AND unidades.autor LIKE '%".$dA[$i]."%' "; }				
		} // $cA > 0
		
		if($cT > 0){
			$sql.= "AND (unidades.titulo LIKE '%".$dT[0]."%' OR unidades.tema_referencia LIKE '%".$dT[0]."%') ";
			for($i=1; $i < $cT; $i++ ){$sql.= "AND (unidades.titulo LIKE '%".$dT[$i]."%' OR unidades.tema_referencia LIKE '%".$dT[$i]."%') "; }
		} // $cT > 0		
		
		if($cE > 0){
			$sql.= "AND unidades.editorial LIKE '%".$dE[0]."%' ";
			for($i=1; $i < $cE; $i++ ){$sql.= "AND unidades.editorial LIKE '%".$dE[$i]."%' "; }				
		} // $cE > 0		
		
		if($formato	!= "todo" ){
			if($formato == "libros"){$sql.= "AND (v_ejemplares.ubicacion > 0 OR v_ejemplares.ubicacion LIKE 'L%') "; }
			if($formato == "revistas"){$sql.= "AND v_ejemplares.ubicacion LIKE 'R' "; }		
		}
		
		if($aaaa > 1900){$sql.= "AND v_ejemplares.aaaa >= ".$aaaa." "; }	
		$sql.= ") "; // in 
		$sql.= ") ";	// or	
		
		$sql.= " OR ";	
		$sql.= "(u.pagina > 0 ";		
		if($cA > 0){
			$sql.= "AND u.autor LIKE '%".$dA[0]."%' ";
			for($i=1; $i < $cA; $i++ ){$sql.= "AND u.autor LIKE '%".$dA[$i]."%' "; }				
		} // $cA > 0		
		if($cT > 0){
			$sql.= "AND (u.titulo LIKE '%".$dT[0]."%' OR u.tema_referencia LIKE '%".$dT[0]."%') ";
			for($i=1; $i < $cT; $i++ ){$sql.= "AND (u.titulo LIKE '%".$dT[$i]."%' OR u.tema_referencia LIKE '%".$dT[$i]."%') "; }
		} // $cT > 0	
		if($cE > 0){
			$sql.= "AND u.editorial LIKE '%".$dE[0]."%' ";
			for($i=1; $i < $cE; $i++ ){$sql.= "AND u.editorial LIKE '%".$dE[$i]."%' "; }				
		} // $cE > 0		
		
		if($formato	!= "todo"){
			if($formato == "libros"){$sql.= "AND (ve.ubicacion > 0  OR ve.ubicacion LIKE 'L%') "; }
			if($formato == "revistas"){$sql.= "AND ve.ubicacion LIKE 'R' "; }		
		}
		
		if($aaaa > 1900){$sql.= "AND ve.aaaa >= ".$aaaa." "; }	
		$sql.= ") "; // OR 
		$sql.= "ORDER BY u.inventario DESC, u.pagina ASC ";
		
		
		
		//echo $sql; exit;
		// ONLINE
		
		/*if($sqlw != ""){
			$resw = $db->Execute($sqlw) or die("Error: $sqlw. " . $db->ErrorMsg());
			$canw = $resw->RecordCount(); 
			//	echo utf8_encode($sqlw)."<br>"; //exit;
			//	echo $canw."<br><hr>";  // exit;//
		}	*/
		
		// PAPEL		
		if($sql != ""){
			$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
			$can = $res->RecordCount(); 
	//		echo utf8_encode($sql)."<br>"; //exit;
	//		echo $can."<br><hr>";  
		}
			/*if($can > 0){
			$sqlaux = "SELECT COUNT(DISTINCT inventario) AS ci FROM (".$sql.") AS aux ";
				$resaux = $db->Execute($sqlaux) or die("Error: $sqlaux. " . $db->ErrorMsg());
				$canaux = $resaux->RecordCount();
				if($resaux->fields['ci'] > 0){$can = $resaux->fields['ci']; }
				$sale = registros($db,$res,$can,$forma,$dT,$busqueda); 
			}
		*/
		//exit;
			
		if($can == 0 AND $canw == 0){
			
			$sale = '<div class="row datot"><div class="c100">&nbsp;</div></div>'; 		
			$msg = 'Sin coincidencias al buscar ';
			
			if($forma=="igual"){$msg.= '<b> exactas</b>'; }
									
			if($busqueda == "inventario" OR $busqueda=="ubicacion"){
				if($busqueda=="inventario"){
					if($sql != ""){$msg = 'Inventario: <b>'.$D[0].'</b> inexistente'; }
					if($sqlw != ""){$msg = 'Identificador Online: <b>'.$D[0].'</b> inexistente'; }
				}		
				
				if($busqueda=="ubicacion"){$msg = 'Ubicación: <b>'.$D[0].'</b> inexistente'; }
			
			}else{
				if($busqueda=="todo"){
					$msgTodo = $msgTitu = $msgApel = $msgEdit = "";
					
					if($titu != ""){$msgTitu = 'título / tema: &nbsp;<b>'.$titu.'</b> '; }
					if($apel != ""){$msgApel = 'autor: &nbsp;<b>'.$apel.'</b> '; }
					if($edit != ""){$msgEdit = 'editorial: &nbsp;<b>'.$edit.'</b> '; }
					
					if($msgTitu != ""){
						if($msgTodo != ""){$msgTodo.= '- '; }
						$msgTodo.= $msgTitu;
					}					
					
					if($msgApel != ""){
						if($msgTodo != ""){$msgTodo.= '- '; }
						$msgTodo.= $msgApel;
					}
					
					if($msgEdit != ""){
						if($msgTodo != ""){$msgTodo.= '- '; }
						$msgTodo.= $msgEdit;
					}
					
					$msg.= $msgTodo;
					/*
					if($titu != "" AND $apel == ""){$msg.= 'título / tema: &nbsp;<b>'.$titu.'</b>'; }
					if($titu == "" AND $apel != ""){$msg.= 'autor: &nbsp;<b>'.$apel.'</b>'; }
					if($titu != "" AND $apel != ""){$msg.= 'título/ tema: <b>'.$titu.'</b> y autor: <b>'.$apel.'</b>'; }*/
				}
			//	if($busqueda=="autor"){$msg.= 'Autor: <b>'.$dato.'</b>'; }
			//	if($busqueda=="titulo"){$msg.= 'Título/tema: <b>'.$dato.'</b>'; }
				
				if($formato=="libros"){$msg.= ' - restricción: <b>libros</b> '; }
				if($formato=="revistas"){$msg.= ' - restricción: <b>revistas</b> '; }
				
				if($aaaa > 0){$msg.= ' - desde: <b>'.$aaaa."</b> "; }			
			} // $busqueda == "inventario" OR $busqueda=="ubicacion"
			
			//$msg.= '';
			
			$sale.= '<div class="row datot"><div class="c100">'.$msg.'</div></div>';
			$s = $sale."@@0";
		} //($can == 0)
	
		
		if($can > 0 OR $canw > 0){
			$canauxw = 0;
			if($canw > 0){
				$sqlauxw = "SELECT COUNT(DISTINCT id_online) AS ci FROM (".$sqlw.") AS aux "; //echo "<br>".$sqlauxw; //exit;
				$resauxw = $db->Execute($sqlauxw) or die("Error: $sqlauxw. " . $db->ErrorMsg());
				$canauxw = $resauxw->RecordCount(); //echo "<br>canauxw: ".$canauxw."<br>"; //exit;
				if($resauxw->fields['ci'] > 0){$canw = $resauxw->fields['ci']; } //echo "<br>canw: ". $canw; exit;
				//$salew = porTodoW($db,$resw,$canw,$busqueda,$forma,$dT); // formatoW.php
				//echo $salew; exit;
				
			}
			
			$canaux = 0;
			$sqlaux = "SELECT COUNT(DISTINCT inventario) AS ci FROM (".$sql.") AS aux ";
			$resaux = $db->Execute($sqlaux) or die("Error: $sqlaux. " . $db->ErrorMsg());			
			$canaux = $resaux->RecordCount(); 
			if($resaux->fields['ci'] > 0){$can = $resaux->fields['ci']; }			
			//$sale = porTodo($db,$res,$can,$busqueda,$forma,$dT); //echo $sale; exit;					
			$sale = registros($db,$res,$can,$forma,$dT,$busqueda);
			/*$suma = $can + $canw;
			$s = '<div class="row datot contador">';
			$s.= '<div class="c100 der"><span class="eti">Coincidencias: '.$suma.' - Soporte Web: '.$canw.' - Soporte Papel: '.$can.'</span></div>';
			$s.= '</div>';
			$s.= $salew." ".$sale."@@".$suma;
			*/
			
			
			
			
		} // $can > 0 OR $canw > 0
			
			
		
	} //  Fin Todo
	
	
	
	
	echo utf8_encode($sale)."@@".$can; exit;

}

/*
function verificaOrigen($db,$re,$ca,$forma,$dato,$ac){
	$x = ""; 
	$inv = $rep = $rel = $ubi = $aaa = $obss = $obs = $edic = $idP = ""; 
	
	while(!$re->EOF){
	  if(isset($re->fields['inventario'])){$inv = trim($re->fields['inventario']); } // return "inventario: " .$inventario; exit; 
	  if(isset($re->fields['repetido'])){$rep = trim($re->fields['repetido']); } // return "repetido: " .$repetido; exit; 
	  if(isset($re->fields['relaciona'])){$rel = trim($re->fields['relaciona']); } // return "relaciona: " .$relaciona; exit; 
	  if(isset($re->fields['ubicacion'])){$ubi = trim($re->fields['ubicacion']); }
	  if(isset($re->fields['aaaa'])){$aaa = trim($re->fields['aaaa']); }
	  if(isset($re->fields['observaciones'])){$obss = trim($re->fields['observaciones']); }
	  if(isset($re->fields['observacion'])){$obs = trim($re->fields['observacion']); }
	  if(isset($re->fields['edicion'])){$edic = trim($re->fields['edicion']); }
	  if(isset($re->fields['id_prestamo'])){$idP = trim($re->fields['id_prestamo']); }
		  
		if(strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)){
			// HAY DUPLICADOS
			$invO = buscarOriginal($db,$inv); 		
			if($invO != $inv){				
				// NO ES ORIGINAL, ES DUPLICADO
				$sql2 = "SELECT u.mfn, '".$inv."' AS inventario, u.autor, u.titulo, u.editorial, 
						 '".$aaa."' AS aaaa, u.mm, u.tomo, u.revista, '".$ubi."' AS ubicacion, 
						 'S' AS repetido, '".$invO."' AS relaciona, 
						 u.tema_referencia AS tema, u.pagina, '".$obss."' AS observaciones, 
						 u.paginas, '".$obs."' AS observacion, '".$edic."' AS edicion, 
						 u.isbn, u.idR, u.web, u.idO, '".$idP."' AS id_prestamo 
						 FROM unidades AS u 
						 LEFT JOIN uni_prestamos AS p ON u.inventario = p.inventario 
						 WHERE u.pagina LIKE '0' 
						 AND u.inventario LIKE '".$invO."' "; 					 
						 //echo $sql2; exit; 					
				$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
				$can2 = $res2->RecordCount();
				$x = registros($db,$res2,$can2,'','',$ac);	
				
				if($ac === "inventario"){
					$sql3 = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.pagina, u.observaciones, u.observacion 
							 FROM unidades AS u 
							 WHERE u.inventario LIKE '".$invO."' 
							 AND u.pagina NOT LIKE '0' 
							 ORDER BY u.pagina ASC ";	//echo "<br>".$sql3; exit;				
					$res3 = $db->Execute($sql3) or die("Error: $sql3. " . $db->ErrorMsg());
					$can3 = $res3->RecordCount();
					if($can3 > 0){$x.= registros($db,$res3,$can3,'','',$ac); }
				} // $ac === "inventario"
				
			}else{$x.= registros($db,$re,$ca,'','',$ac); } // ES EL ORIGINAL
								
		}else{// ES ORIGINAL NO HAY  DUPLICADOS
			$x.= registros($db,$re,$ca,'','',$ac);		
		} // strtoupper($repetido) == "S" OR ($repetido == "" AND $relaciona > 0)				
				
		$re->MoveNext();	
	} // while
	
	return $x;
}
*/
?>
