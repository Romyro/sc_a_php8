<?php error_reporting(E_ALL);
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('ip.php');
include('funciones.php');
include('formato.php');
//include_once('../../../../biblioteca/interno/doctrina/consulta/funciones/adodb-paginador.inc.php');
header("Content-Type: text/html;charset=utf-8"); //PARA BUENA VISUALIZACIÓN
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//mysql_query("SET NAMES 'utf8'");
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

if($funcion=="verTemas"){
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
	$can = $res->RecordCount(); //echo $can_2."<br>"; exit;
				 
	if($can > 0){$sale = verTemas($db,$res,$can);}
	
	echo $sale; exit; 
				


}


if($funcion=="buscarCliente"){
	$sale = "";
	$sql = "SELECT c.id_usuario, c.apellido, c.nombre, c.tipodoc, c.dni, c.cargo, c.categoria, c.dom_lab, c.tel_lab, c.mail_lab, 
			c.dom_part, c.telf_part, c.telm_part, c.mail_part, c.observaciones FROM uni_clientes AS c ";
	$sql.= "WHERE c.id_usuario LIKE '".$idC."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  
	// registros($db,$re,$ca,$busqueda,$forma,$D){
	if($can > 0){$sale = registros($db,$res,$can,"usuario","",""); } // $can > 0
	echo $sale;
}


if($funcion=="buscar"){
	// Variables que recibe la funcion
	// $busqueda: todo, autor, titulo, inventario, ubicacion
	// $formato: todo, inventario, revista
	// $forma: no, igual  
	// $aaaa: 0, 1936 a 2020
	// $dato
	// $titu
	// $apel
	
	$can=0; 
	$sale = $duplicados = $msg = $invOrigen = "";
	$D = array(); // cuando $dato !=""
	// Según $forma vectorizar $dato
	if($forma!="igual"){
		$pos = strpos($dato, " "); 
		if($pos !== false){$D = explode(" ", $dato); }			
		else{array_push($D,$dato); }			
	}else{array_push($D,$dato); } 
	//print_r($D);	
	$cD = count($D); //echo $cD; exit;
	

// INVENTARIO
	if($busqueda == "inventario"){				
		$sql = "SELECT vu.mfn, vu.inventario, vu.autor, vu.titulo, vu.editorial, vu.aaaa, 
				vu.tomo, vu.revista, vu.ubicacion, vu.tema_referencia AS tema, vu.repetido, 
				vu.relaciona_a AS relaciona, vu.observacion, vu.edicion, vu.paginas,
				p.id_prestamo, p.fecha AS fep, p.ip AS ipp, 
				c.id_usuario, c.apellido, c.nombre, c.cargo, c.dom_lab 
				FROM v_unidades AS vu
				LEFT JOIN uni_prestamos AS p ON vu.inventario = p.inventario 
				LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
				WHERE ";
		$sql.= "vu.inventario LIKE '".$D[0]."' ";		
	} // inventario



// UBICACION
	if($busqueda == "ubicacion"){				
		$sql = "SELECT vu.mfn, vu.inventario, vu.autor, vu.titulo, vu.editorial, vu.aaaa, 
				vu.tomo, vu.revista, vu.ubicacion, vu.tema_referencia AS tema, vu.repetido, 
				vu.relaciona_a AS relaciona, vu.observacion, vu.edicion, vu.paginas,
				p.id_prestamo, p.fecha AS fep, p.ip AS ipp, 
				c.id_usuario, c.apellido, c.nombre, c.cargo, c.dom_lab 
				FROM v_unidades AS vu
				LEFT JOIN uni_prestamos AS p ON vu.inventario = p.inventario 
				LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
				WHERE ";
		$sql.= "vu.ubicacion LIKE '".$D[0]."' ";
		$sql.= "ORDER BY vu.aaaa DESC ";					
	} // ubicacion
	

// TODO 
// AUTOR
// TITULO
	if($busqueda == "todo" OR $busqueda == "autor" OR $busqueda == "titulo"){	
		if($busqueda == "todo"){
			$dT = $dA = $TA = array(); // dato Título, dato Autor, Titulo Autor				
			
			if($forma == "no"){
				$pos = strpos($titu, " "); 
				if($pos !== false){
					$dT = explode(" ", $titu);
					for($i=0; $i<count($dT); $i++){array_push($TA,$dT[$i]); }
				}else{array_push($TA,$titu);}
				$pos2 = strpos($apel, " "); 
				if($pos2 !== false){
					$dA = explode(" ", $apel); 
					for($i=0;$i<count($dA); $i++){array_push($TA,$dA[$i]); }
					
				}else{array_push($TA,$apel);}		
			}else{ // $forma == "no"
				array_push($TA,trim($titu));
				array_push($TA,trim($apel));
			} // $forma == "no"
			
					
			$pos2 = strpos($apel, " "); 
			if($pos2 !== false){$dA = explode(" ", $apel); }		
		
		} // $busqueda == "todo
		

				
		$sql = "SELECT p.id_prestamo, p.id_usuario, p.fecha AS fep, C.* 
				FROM uni_prestamos AS p 
				RIGHT JOIN (
					SELECT ve.mfn, ve.inventario, ve.autor, ve.titulo, 
					ve.tema_referencia AS tema, ve.pagina, ve.observacion, ve.observaciones, 
					ve.aaaa, ve.ubicacion, ve.editorial, ve.tomo, ve.revista, ve.repetido, ve.relaciona_a AS relaciona, 
					ve.paginas, ve.edicion, ve.isbn 
					FROM v_ejemplares AS ve 
					WHERE ";
				
				if($busqueda=="todo"){
					$sql.= "(ve.titulo LIKE '%".$TA[0]."%' 
							OR ve.tema_referencia LIKE '%".$TA[0]."%' 
							OR ve.autor LIKE '%".$TA[0]."%') ";
					
					for($i=1; $i<count($TA); $i++){
						$sql.= "AND (ve.titulo LIKE '%".$TA[$i]."%' 
									OR ve.tema_referencia LIKE '%".$TA[$i]."%' 
									OR ve.autor LIKE '%".$TA[$i]."%') ";
					} // for 
				} // $busqueda=="todo"
				
				if($busqueda=="autor"){$sql.= "(ve.autor LIKE '%".$D[0]."%' "; }
			
				if($busqueda=="titulo"){$sql.= "((ve.titulo LIKE '%".$D[0]."%' OR ve.tema_referencia LIKE '%".$D[0]."%') "; }				
					
				if($busqueda=="autor" OR $busqueda=="titulo"){
					for($i=1; $i<$cD; $i++){
						if($busqueda=="autor"){$sql.= "AND ve.autor LIKE '%".$D[$i]."%' "; }
						if($busqueda=="titulo"){$sql.= "AND (ve.titulo LIKE '%".$D[$i]."%' OR ve.tema_referencia LIKE '%".$D[$i]."%') "; }
					}//for
					$sql.= ") ";	
				}
			
									
				if($aaaa > 0 ){$sql.= "AND ve.aaaa >= '".$aaaa."' "; }
				if($formato === "libros"){$sql.= "AND ve.ubicacion > 0 "; }
				if($formato === "revistas"){$sql.= "AND ve.ubicacion LIKE 'R' "; }
				
				$sql.= "OR ve.inventario IN(
							SELECT DISTINCT(v_temas.uinventario) FROM v_temas ";
				if($aaaa > 0  OR $formato!= "todo"){
					$sql.= "LEFT JOIN v_ejemplares ON v_temas.uinventario = v_ejemplares.inventario ";
				}
				$sql.= "WHERE ";
						if($busqueda=="todo"){	
							$sql.= "(v_temas.utitulo LIKE '%".$TA[0]."%' 
									OR v_temas.utema LIKE '%".$TA[0]."%' 
									OR v_temas.uautor LIKE '%".$TA[0]."%') ";
					
							for($i=1; $i<count($TA); $i++){
								$sql.= "AND (v_temas.utitulo LIKE '%".$TA[$i]."%' 
										OR v_temas.utema LIKE '%".$TA[$i]."%' 
										OR v_temas.uautor LIKE '%".$TA[$i]."%') ";
							}					
						} // $busqueda=="todo"
						
						if($busqueda=="autor"){$sql.= "(v_temas.uautor LIKE '%".$D[0]."%' "; }
						if($busqueda=="titulo"){
							$sql.= "((v_temas.utitulo LIKE '%".$D[0]."%' OR v_temas.utema LIKE '%".$D[0]."%') "; 
						}
						
						if($busqueda=="autor" OR $busqueda=="titulo"){
							for($i=1;$i<$cD; $i++){
								if($busqueda=="autor"){$sql.= "AND v_temas.uautor LIKE '%".$D[$i]."%' "; }
								if($busqueda=="titulo"){
									$sql.= "AND (v_temas.utitulo LIKE '%".$D[$i]."%' OR v_temas.utema LIKE '%".$D[$i]."%') "; }
							} //for
							$sql.= ") ";
						}
						
						if($aaaa > 0 ){$sql.= "AND v_ejemplares.aaaa >= '".$aaaa."' "; }
						if($formato === "libros"){$sql.= "AND v_ejemplares.ubicacion > 0 "; }
						if($formato === "revistas"){$sql.= "AND v_ejemplares.ubicacion LIKE 'R' "; }						
				$sql.= ") ";				
				$sql.= "UNION ";
				$sql.= "SELECT 
						vt.umfn AS mfn, vt.uinventario AS inventario, vt.uautor AS autor, vt.utitulo AS titulo, 
						vt.utema AS tema, vt.upagina AS pagina, vt.uobservacion AS observacion, vt.uobservaciones AS observaciones, ";
				
				//if($aaaa > 0){$sql.= "v_ejemplares.aaaa, "; }
				//else{$sql.="'', "; }
				
				//if($formato != "todo"){$sql.= "v_ejemplares.ubicacion, "; }
				//else{$sql.="'', "; }
				
				$sql.= "'', '', ";
				
				$sql.= "'', '', '', '', '', '', '', '' 
						FROM v_temas AS vt ";
				if($aaaa > 0 OR $formato != "todo"){
					$sql.= "LEFT JOIN v_ejemplares ON vt.uinventario = v_ejemplares.inventario ";
				}
				$sql.= "WHERE ";
						if($busqueda=="todo"){
							$sql.= "(vt.utitulo LIKE '%".$TA[0]."%' 
									OR vt.utema LIKE '%".$TA[0]."%' 
									OR vt.uautor LIKE '%".$TA[0]."%') ";
					
							for($i=1; $i<count($TA); $i++){
								$sql.= "AND (vt.utitulo LIKE '%".$TA[$i]."%' 
											OR vt.utema LIKE '%".$TA[$i]."%' 
											OR vt.uautor LIKE '%".$TA[$i]."%') "; 
							}									
						} // $busqueda=="todo"
						
						if($busqueda=="autor"){$sql.= "(vt.uautor LIKE '%".$D[0]."%' "; }
						
						if($busqueda=="titulo"){
							$sql.= "((vt.utitulo LIKE '%".$D[0]."%' OR vt.utema LIKE '%".$D[0]."%') "; 
						}
						
						if($busqueda=="autor" OR $busqueda=="titulo"){
							for($i=1;$i<$cD; $i++){
								if($busqueda=="autor"){$sql.= "AND vt.uautor LIKE '%".$D[$i]."%' "; }
								if($busqueda=="titulo"){
									$sql.= "AND (vt.utitulo LIKE '%".$D[$i]."%' OR vt.utema LIKE '%".$D[$i]."%') "; 
								}
							} // for
							$sql.= ") ";
						}
						//
						if($aaaa > 0 ){$sql.= "AND v_ejemplares.aaaa >= '".$aaaa."' "; }
						if($formato === "libros"){$sql.= "AND v_ejemplares.ubicacion > 0 "; }
						if($formato === "revistas"){$sql.= "AND v_ejemplares.ubicacion LIKE 'R' "; }
		$sql.= ") AS C 
				ON C.inventario = p.inventario 
				ORDER BY inventario DESC, pagina ASC ";

	} // $busqueda == "todo"
	
// Fin Todo


	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can."<br>";  //exit;//
//	
	echo utf8_encode($sql)."<br><hr>"; //exit;
//	echo $can."<br>"; //exit;
//	
	if($can == 0){
		$msg = '<div class="msg">Sin coincidencias';
		
		if($forma=="igual"){$msg.= '<b> exactas</b>'; }
		
		$msg.= '. '; 
				
		if($busqueda == "inventario" OR $busqueda=="ubicacion"){
			if($busqueda=="inventario"){$msg = 'Inventario: <b>'.$D[0].'</b> inexistente.'; }
			if($busqueda=="ubicacion"){$msg = 'Ubicación: '.$D[0].' inexistente.'; }
		
		}else{
			if($busqueda=="todo"){$msg.= 'Título/tema: <b>'.$titu.'</b> - autor: <b>'.$apel.'</b>'; }
			if($busqueda=="autor"){$msg.= 'Autor: <b>'.$dato.'</b>'; }
			if($busqueda=="titulo"){$msg.= 'Título/tema: <b>'.$dato.'</b>'; }
			
			if($formato=="libros"){$msg.= ' - restricción: <b>libros</b> '; }
			if($formato=="revistas"){$msg.= ' - restricción: <b>revistas</b> '; }
			
			if($aaaa > 0){$msg.= ' - desde: <b>'.$aaaa."</b> "; }
			
		} // $busqueda == "inventario" OR $busqueda=="ubicacion"
		
		$msg.= '</div>';
		
		
	
		$sale.= $msg;
	} //($can == 0)



	if($can > 0 ){

// INVENTARIO // UBICACION
		if($busqueda==="inventario" OR $busqueda == "ubicacion"){
			$sale = registros($db,$res,$can,$busqueda,$forma,$D); 
		} 

// TODO // AUTOR // TITULO

		if($busqueda == "todo" OR $busqueda == "autor" OR $busqueda == "titulo"){
			
			$sqlaux = "SELECT COUNT(DISTINCT inventario) AS ci FROM (".$sql.") AS aux ";
			$resaux = $db->Execute($sqlaux) or die("Error: $sqlaux. " . $db->ErrorMsg());
//			echo "<br>".$sqlaux."<br>";
			$canaux = $resaux->RecordCount(); //echo $can."<br>";  //exit;//
//			echo $resaux->fields['ci']; //exit;
			if($resaux->fields['ci'] > 0){$can = $resaux->fields['ci']; }
			
			if($busqueda == "todo"){$sale = registros($db,$res,$can,$busqueda,$forma,$TA);	
			}else{$sale = registros($db,$res,$can,$busqueda,$forma,$D);	}
				
		}

	} // $can > 0
	$sale.= "@@".$can;
	echo utf8_encode($sale); //exit;
	
}









?>
