<?php error_reporting(E_ALL);
session_start(); 
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('ip.php');
include('funciones.php');
include('formato.php');
include('campos.php');
header("Content-Type: text/html;charset=utf-8"); //PARA BUENA VISUALIZACIÓN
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

if($funcion=="verDupli"){
	$sale = sonDuplica($db,$inv,$rel,'',$inv);
	echo utf8_encode($sale);
}


if($funcion=="buscar"){
	// Variables que recibe la funcion
	// $busqueda: todo, autor, titulo, inventario, ubicacion
	// $formato: todo, libros, revistas
	// $forma: no, igual  
	// $aaaa: 0, 1936 a 2020
	// $dato
	// $titu
	// $apel
	
	$can=0; 
	$sale = $duplicados = $msg = $invOrigen = $sql = "";
	$D = array(); // cuando $dato !=""
	// Según $forma vectorizar $dato
	
	if($busqueda!="todo"){
		if($forma!="igual"){
			$pos = strpos($dato, " "); 
			if($pos !== false){$D = explode(" ", $dato); }			
			else{array_push($D,$dato); }			
		}else{array_push($D,$dato); } 
		//print_r($D);	
		$cD = count($D); //echo $cD; exit;
	}

// INVENTARIO
	if($busqueda == "inventario"){			
		$sql = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, 
				u.tomo, u.revista, u.mm, u.ubicacion, u.tema_referencia AS tema, u.repetido, 
				u.relaciona_a AS relaciona, u.observaciones, u.observacion, u.edicion, u.paginas, u.idR, u.web, 
				p.id_prestamo AS idP, p.fecha AS fecp, p.ip AS ipp, 
				p.id_usuario AS idC 
				FROM unidades AS u 
				LEFT JOIN uni_prestamos AS p ON u.inventario = p.inventario
				WHERE u.inventario LIKE '".$D[0]."' 
				AND u.pagina LIKE '0' ";
	} // inventario



// UBICACION
	if($busqueda == "ubicacion"){				
		$sql = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, 
				u.tomo, u.revista, u.ubicacion, u.tema_referencia AS tema, u.repetido, 
				u.relaciona_a AS relaciona, u.observaciones, u.observacion, u.edicion, u.paginas, u.idR, u.web, 
				p.id_prestamo AS idP, p.fecha AS fecp, p.ip AS ipp, 
				p.id_usuario AS idC
				FROM unidades AS u 
				LEFT JOIN uni_prestamos AS p ON u.inventario = p.inventario 
				WHERE u.ubicacion LIKE '".$D[0]."' 
				AND u.pagina LIKE '0' ";
		$sql.= "ORDER BY u.inventario ASC ";					
	} // ubicacion
	


// TODO: título, autor, año, tipo: libro o revista	
	if($busqueda === "todo"){
		// formato = todo o libros o revistas
		// forma = no o igual
		//echo "<br>titu: ".$titu." - autor: ".$apel." - formato: ".$formato."<br>";
		
		$dT = $dA = array(); // dato Título, dato Autor,
		$cT = $cA = 0;
		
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
		
		//echo "<br>cT: ".$cT." - cA: ".$cA."<br>";
		$sql = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, u.mm, u.tomo, u.revista, u.ubicacion, 
				u.tema_referencia AS tema, u.pagina, u.observaciones, u.repetido, u.relaciona_a AS relaciona, u.paginas, 
				u.observacion, u.edicion, u.isbn, u.idR, u.web, 
				p.id_prestamo AS idP, p.id_usuario AS idC, p.fecha AS fecp
				
				FROM unidades AS u 
				LEFT JOIN uni_prestamos AS p ON u.inventario = p.inventario ";
			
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
					
		if($formato	!= "todo"){
			if($formato == "libros"){$sql.= "AND (u.ubicacion > 0 OR u.ubicacion LIKE 'L%')"; }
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
		
		if($formato	!= "todo"){
			if($formato == "libros"){$sql.= "AND (ve.ubicacion > 0 OR ve.ubicacion LIKE 'L%') "; }
			if($formato == "revistas"){$sql.= "AND ve.ubicacion LIKE 'R' "; }		
		}
		
		if($aaaa > 1900){$sql.= "AND ve.aaaa >= ".$aaaa." "; }	
		$sql.= ") "; // OR 
		$sql.= "ORDER BY u.inventario DESC, u.pagina ASC ";
			
	} //  Fin Todo


	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can."<br>";  //exit;//
	
	echo utf8_encode($sql)."<br>"; //exit;
	echo $can."<br><hr>"; //exit;
	
	if($can == 0){
		$sale = '<div class="row datot"><div class="c100">&nbsp;</div></div>'; 		
		$msg = 'Sin coincidencias al buscar ';
		
		if($forma=="igual"){$msg.= '<b> exactas</b>'; }
								
		if($busqueda == "inventario" OR $busqueda=="ubicacion"){
			if($busqueda=="inventario"){$msg = 'Inventario: <b>'.$D[0].'</b> inexistente'; }
			if($busqueda=="ubicacion"){$msg = 'Ubicación: <b>'.$D[0].'</b> inexistente'; }
		
		}else{
			if($busqueda=="todo"){
				if($titu != "" AND $apel == ""){$msg.= 'título / tema: &nbsp;<b>'.$titu.'</b>'; }
				if($titu == "" AND $apel != ""){$msg.= 'autor: &nbsp;<b>'.$apel.'</b>'; }
				if($titu != "" AND $apel != ""){$msg.= 'título/ tema: <b>'.$titu.'</b> y autor: <b>'.$apel.'</b>'; }
			}
		//	if($busqueda=="autor"){$msg.= 'Autor: <b>'.$dato.'</b>'; }
		//	if($busqueda=="titulo"){$msg.= 'Título/tema: <b>'.$dato.'</b>'; }
			
			if($formato=="libros"){$msg.= ' - restricción: <b>libros</b> '; }
			if($formato=="revistas"){$msg.= ' - restricción: <b>revistas</b> '; }
			
			if($aaaa > 0){$msg.= ' - desde: <b>'.$aaaa."</b> "; }			
		} // $busqueda == "inventario" OR $busqueda=="ubicacion"
		
		//$msg.= '';
		
		$sale.= '<div class="row datot"><div class="c100">'.$msg.'</div></div>';
	} //($can == 0)


	if($can > 0 ){

// INVENTARIO 
		if($busqueda==="inventario"){ 
			$sale = porInventario($db,$res,$can,$busqueda,$forma,$D[0]); // formato.php
			
		} 
		
// UBICACION
		if($busqueda === "ubicacion"){ 
			$sale = porUbica($db,$res,$can,$busqueda,$forma,$D[0]); // formato.php
		} 

// TODO // AUTOR // TITULO

		if($busqueda === "todo"){
			
			$sqlaux = "SELECT COUNT(DISTINCT inventario) AS ci FROM (".$sql.") AS aux ";
			$resaux = $db->Execute($sqlaux) or die("Error: $sqlaux. " . $db->ErrorMsg());
			// echo "<br>".$sqlaux."<br>";
			$canaux = $resaux->RecordCount(); // echo $can."<br>"; // exit;//
			// echo $resaux->fields['ci']; //exit;
			if($resaux->fields['ci'] > 0){$can = $resaux->fields['ci']; }
			//print_r($dT);
			
			$sale = porTodo($db,$res,$can,$busqueda,$forma,$dT); //echo $sale; exit;
			
		} // $busqueda === "todo"

	} // $can > 0
	
	//$sale.= '<div class="row datot"><div class="c100">&nbsp;</div></div>'; 
	$sale.= '<div class="row final"><div class="c100">&nbsp;</div></div>'; 
	$sale.= "@@".$can;
	echo utf8_encode($sale); //exit;
	
}


?>
