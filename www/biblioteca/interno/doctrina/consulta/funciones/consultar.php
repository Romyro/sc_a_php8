<?php error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php"); 
include('../../../../../Connections/bibli.php');
include('ip.php');
include('formato.php');
//include_once('adodb-paginador.inc.php');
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

if($funcion=="buscarCliente"){
	$sale = "";
	$sql = "SELECT c.id_usuario, c.apellido, c.nombre, c.tipodoc, c.dni, c.cargo, c.categoria, c.dom_lab, c.tel_lab, c.mail_lab, 
			c.dom_part, c.telf_part, c.telm_part, c.mail_part, c.observaciones FROM uni_clientes AS c ";
	$sql.= "WHERE c.id_usuario LIKE '".$idC."' ";
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  
	if($can > 0){$sale = registros($db,$res,$can,"","cliente","","","",""); } // $can > 0
	echo $sale;
}


if($funcion=="buscar"){
	// Variables que recibe la funcion
	// $busqueda: todo, sala, bibli, autor, titulo, inventario, ubicacion
	// $forma: no, igual  
	// $aaaa: 0, 1936 a 2020
	// $dato
	// $titu
	// $apel
	
	$can=0; 
	$sale = $duplicados = $msg = "";
	$D = array(); // cuando $dato !=""
	// Según $forma vectorizar $dato
	if($forma!="igual"){
		$pos = strpos($dato, " "); 
		if($pos !== false){$D = explode(" ", $dato); }			
		else{array_push($D,$dato); }			
	}else{array_push($D,$dato); } //print_r($D);	
	$cD = count($D); //echo $cD; exit;
		

// $busqueda = inventario
	
	if($busqueda == "inventario"  OR $busqueda == "ubicacion"){
		$sql = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, 
				u.tomo, u.revista, u.ubicacion, u.tema_referencia AS tema, u.pagina, 
				u.observaciones, u.repetido, u.relaciona_a AS relaciona, u.paginas, 
				u.observacion, u.edicion, u.isbn, 
				p.id_prestamo, p.fecha AS fep, p.ip AS ipp, 
				c.id_usuario, c.apellido, c.nombre, c.cargo, c.dom_lab 
				FROM unidades AS u 
				LEFT JOIN uni_prestamos AS p ON u.inventario = p.inventario 
				LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
				WHERE ";
				if($busqueda=="inventario"){$sql.= "u.inventario LIKE '".$D[0]."' "; }
				if($busqueda=="ubicacion"){
					$sql.= "u.inventario IN(SELECT inventario FROM unidades  WHERE ubicacion LIKE '".$D[0]."') ";
				}
		$sql.= "ORDER BY u.pagina ASC ";
	}
	
	
//////////////////////////////////////////////////////////////////// 

	$sql1 = "SELECT ve.mfn, ve.inventario, ve.autor, 
			ve.titulo, ve.tema_referencia AS tema, ve.pagina, 
			ve.observacion, ve.observaciones, 
			ve.editorial, ve.aaaa, ve.tomo, ve.revista, ve.ubicacion,
			ve.repetido, ve.relaciona_a AS relaciona, ve.paginas, ve.edicion, ve.isbn
			FROM v_ejemplares AS ve  ";
			
	$sql2 = "SELECT vt.umfn AS mfn, vt.uinventario AS inventario, vt.uautor AS autor, 
			vt.utitulo AS titulo, vt.utema AS tema, vt.upagina AS pagina, 
			vt.uobservacion AS observacion, vt.uobservaciones AS observaciones,
			'', '', '', '', '', '', 
			'', '', '', '' 
			FROM v_temas AS vt ";

//////////////////////////////////////////////////////////////////// 			

// $busqueda = todo	
	
	if($busqueda == "todo" OR $busqueda == "sala" OR $busqueda == "bibli"){	
		array_push($D,$titu);
		$sql = "SELECT  p.id_prestamo, p.id_usuario, C.*  FROM uni_prestamos AS p 
				RIGHT JOIN (";
		$sql.= $sql1;
		$sql.= "WHERE(
				(ve.titulo LIKE '%".$titu."%' OR ve.tema_referencia LIKE '%".$titu."%') ";
		$sql.= "AND ve.autor LIKE '%".$apel."%' ";
		
		if($busqueda=="sala"){$sql.= "AND (ve.ubicacion LIKE 'r' OR ve.ubicacion LIKE 'R')"; }
		if($busqueda=="bibli"){$sql.= "AND ve.ubicacion > 0"; }
		
		$sql.= " )";
		$sql.= "OR ve.inventario IN(
				SELECT DISTINCT v_temas.uinventario FROM v_temas 
				WHERE(			
				(v_temas.utitulo LIKE '%".$titu."%' OR v_temas.utema LIKE '%".$titu."%') 
				AND v_temas.uautor LIKE '%".$apel."%'";
		$sql.= " )";
		$sql.= " ) ";
		$sql.= "UNION ";
		$sql.= $sql2;
		$sql.= "WHERE ";
		$sql.= "(vt.utitulo LIKE '%".$titu."%' OR vt.utema LIKE '%".$titu."%') ";
		$sql.= "AND vt.uautor LIKE '%".$apel."%' ";
		$sql.= ") AS C ON C.inventario = p.inventario 
				ORDER BY inventario DESC, pagina ASC ";

	} // $busqueda == "todo" OR $busqueda == "sala" OR $busqueda == "bibli"


// $busqueda = titulo / tema  OR autor
	
	if($busqueda == "titulo" OR $busqueda == "autor" ){
		$sql = "SELECT  p.id_prestamo, p.id_usuario, C.*  FROM uni_prestamos AS p 
				RIGHT JOIN (";
		$sql.= $sql1;
		
		if($cD == 1){		
			// titulo
			if($busqueda=="titulo"){$sql.= "WHERE (ve.titulo LIKE '%".$D[0]."%' OR ve.tema_referencia LIKE '%".$D[0]."%' "; }			
			// autor
			if($busqueda=="autor"){$sql.= "WHERE (ve.autor LIKE '%".$D[0]."%' "; }			
		}//$cD == 1
			
		if($cD > 1){ 
			// titulo
			if($busqueda=="titulo"){
				$sql.= "WHERE ((ve.titulo LIKE '%".$D[0]."%' ";
				for($i=1; $i<$cD; $i++){$sql.= "AND ve.titulo LIKE '%".$D[$i]."%' "; } 
				$sql.= ") OR (ve.tema_referencia LIKE '%".$D[0]."%' ";
				for($i=1; $i<$cD; $i++){$sql.= "AND ve.tema_referencia LIKE '%".$D[$i]."%' "; } 
				$sql.= ")";
			}//($busqueda=="titulo")			
			//autor
			if($busqueda=="autor"){
				$sql.= "WHERE (ve.autor LIKE '%".$D[0]."%' ";
				for($i=1; $i<$cD; $i++){$sql.= "AND ve.autor LIKE '%".$D[$i]."%' "; } 				
			}//($busqueda=="titulo")			
		}// ($cD > 1)
		
		$sql.= " OR ve.inventario IN( SELECT DISTINCT v_temas.uinventario FROM v_temas WHERE ";
				
		if($cD == 1){
			// titulo
			if($busqueda=="titulo"){$sql.="v_temas.utitulo LIKE '%".$D[0]."%' OR v_temas.utema LIKE '%".$D[0]."%' "; }
			// autor
			if($busqueda=="autor"){$sql.="v_temas.uautor LIKE '%".$D[0]."%' "; }
		} // ($cD == 1)
		
		if($cD > 1){		
			//titulo
			if($busqueda=="titulo"){
				$sql.="(v_temas.utitulo LIKE '%".$D[0]."%' ";
				for($i=1;$i<$cD;$i++){$sql.="AND v_temas.utitulo LIKE '%".$D[$i]."%' "; }
				$sql.=") OR ";
				$sql.="(v_temas.utema LIKE '%".$D[0]."%' ";
				for($i=1;$i<$cD;$i++){$sql.="AND v_temas.utema LIKE '%".$D[$i]."%' "; }
				$sql.=") ";
			}//($busqueda=="titulo")			
			// autor
			if($busqueda=="autor"){
				$sql.="v_temas.uautor LIKE '%".$D[0]."%' ";
				for($i=1;$i<$cD;$i++){$sql.="AND v_temas.uautor LIKE '%".$D[$i]."%' "; }
			}//($busqueda=="autor")			
		} // ($cD > 1
		
		$sql.= ")) ";
				
		if($aaaa!="0" ){$sql.= "AND ve.aaaa >= '".$aaaa."' "; }
		
		$sql.= "UNION ";
		$sql.= $sql2;
		
		if($cD == 1){
			if($busqueda=="titulo"){$sql.= "WHERE vt.utitulo LIKE '%".$D[0]."%' OR vt.utema LIKE '%".$D[0]."%' "; }
			if($busqueda=="autor"){$sql.= "WHERE vt.uautor LIKE '%".$D[0]."%' "; }
		}
			
		if($cD > 1){
			//titulo
			if($busqueda=="titulo"){
				$sql.= "WHERE (vt.utitulo LIKE '%".$D[0]."%' ";			
				for($i=1; $i<$cD; $i++){$sql.= "AND vt.utitulo LIKE '%".$D[$i]."%' "; } 
				$sql.= ") OR (vt.utema LIKE '%".$D[0]."%' "; 
				for($i=1; $i<$cD; $i++){$sql.= "AND vt.utema LIKE '%".$D[$i]."%' "; } 
				$sql.= ") ";
			}//($busqueda=="titulo")			
			// autor
			if($busqueda=="autor"){
				$sql.= "WHERE vt.uautor LIKE '%".$D[0]."%' ";			
				for($i=1; $i<$cD; $i++){$sql.= "AND vt.uautor LIKE '%".$D[$i]."%' "; } 
			}//($busqueda=="autor")			
		} // $cD > 1
	//	AND vt.uinventario IN(SELECT DISTINCT v_ejemplares.inventario FROM v_ejemplares WHERE v_ejemplares.aaaa >= '2006')
		if($aaaa!="0" ){$sql.= "AND vt.uinventario IN(SELECT DISTINCT v_ejemplares.inventario FROM v_ejemplares WHERE v_ejemplares.aaaa >='".$aaaa."') "; }
		$sql.= ") AS C 
				ON C.inventario = p.inventario 
				ORDER BY inventario DESC, pagina ASC";
	}
	//echo $sql; exit;
		


	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can;  //exit;//
	
	echo utf8_encode($sql)."<br><hr>"; //exit;
//	echo $can; //exit;
	if($can == 0){
		if($busqueda=="inventario"){$msg = "Inventario: ".$D[0]." inexistente."; }
		if($busqueda=="ubicacion"){$msg = "Ubicación: ".$D[0]." inexistente."; }
		
		if($busqueda=="titulo" OR $busqueda=="autor"){ 
			if($busqueda=="titulo"){$msg = "Búsqueda Negativa por Título / Ubicación que contenga "; }
			if($busqueda=="autor"){$msg = "Búsqueda Negativa por Autor que contenga "; }
			
			if($forma == "igual"){$msg.= "exactamente ".$D[0]; }
			if($forma == "no"){
				$msg.= $D[0];
				for($i=1; $i<$cD; $i++){
					$msg.= " ". $i." o ".$D[$i]; 
				}
			}
		}
		$sale.=$msg;
	} //($can == 0)

	if($can > 0 ){
		
		$liD = ""; // Línea de datos Inv., ubi. edición, número de páginas, etc.

// $busqueda = inventario / ubicacion
		if($busqueda==="inventario" OR $busqueda==="ubicacion"){			
			$titulo = $repetido = $relaciona = $inve = "";
			$titulo = trim($res->fields['titulo']);
			$repetido = trim($res->fields['repetido']);
			$relaciona = trim($res->fields['relaciona']); // echo $relaciona; exit;
			$inve = $res->fields['inventario'];// echo $inve." ";
			$invOrigen = 0;
			$dupAux = "";
			$p = ""; // si no está prestado el ejemplar buscado es vacío, sino tiene los datos del que lo tiene
			$b = ""; // buscado
			
			// Es un duplicado o el original pero al menos hay dos ejemplares iguales. Buscar original 
			if($repetido!=="" OR $relaciona > 0 ){
				if($relaciona==0 OR $relaciona==""){ 
					if($busqueda=="ubicacion"){$invOrigen = buscarOriginal($db,$inve);}
					if($busqueda=="inventario"){$invOrigen = buscarOriginal($db,$D[0]); }
				//	 echo "io ".$invOrigen; exit;
				}
				if($relaciona>0){$invOrigen = buscarOriginal($db,$relaciona); }
				if($invOrigen > 0){
					if($busqueda=="ubicacion"){$dupAux = buscarDu($db,$invOrigen,$inve,'','');}
					if($busqueda=="inventario"){$dupAux = buscarDu($db,$invOrigen,$D[0],'',''); } //echo $dupAux; exit;		
					$pos = strpos($dupAux, "@@"); 							
					if($pos !== false){
						$B = explode("@@", $dupAux); // B = buscado						
						$p = $B[0]; 
						$liD = $B[1];	// buscado
						$duplicados=$B[2];				
					}//print_r($B); exit;				
					$sql2 = "SELECT * FROM v_ejemplares AS ve ";
					$sql2.= "WHERE ve.inventario LIKE '".$invOrigen."' "; 
					$sql2.= "ORDER BY ve.pagina ASC ";  //echo "<HR>".$sql2; exit;
					$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
					$can2 = $res2->RecordCount(); //echo $can;  exit;
					if($can2 > 0){$sale = registros($db,$res2,$can2,"","inventario",$duplicados,$p,$liD,''); }//($can2 > 0)					
				}//($invOrigen > 0)
			
			}else{//($repetido!=="" OR $relaciona > 0)//
				$sale = registros($db,$res,$can,$b,"inventario","",$p,$liD,''); 
			} // ($repetido!=="" OR $relaciona > 0 ) No tendría duplicados 
		} // $busqueda == "inventario" / ubicacion


// $busqueda = autor / titulo	
		if($busqueda == "autor" OR $busqueda == "titulo" ){		
			$sql2 = "SELECT DISTINCT inventario FROM (".$sql.") AS I";
			$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can;  exit;
			$sale = registros($db,$res,$can2,$D,$busqueda,$duplicados,'','',$forma);
		} // $busqueda == "autor"		
		
		if($busqueda == "todo" OR $busqueda == "sala" OR $busqueda == "bibli"){	
			$sql2 = "SELECT DISTINCT inventario FROM (".$sql.") AS I";
			$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can;  exit;
			echo "can2: ".$can2."<br>";
			print_r($D);
			echo "busqueda ".$busqueda."<br>"; 
			echo "duplicados: ".$duplicados."<br>";
			echo "forma: ".$forma."<br>";
			//exit;
			$sale = registros($db,$res,$can2,$D,$busqueda,$duplicados,'','',$forma);
		}//$busqueda == "todo" OR $busqueda == "sala" OR $busqueda == "bibli"
		
		
		
	} // $can > 0

	echo utf8_encode($sale); exit;
	//echo $sale; 
}


function buscarOriginal($db,$num){	
	$sq = "SELECT u.inventario AS dinv ";  
	$sq.= "FROM unidades AS u WHERE u.relaciona_a LIKE '".$num."' "; //echo $sq."<br>";		
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());
	$ca = $re->RecordCount(); //echo $ca."<br>"; //exit;		
	$dinv = "";	
	if($ca > 0){
		if(isset($re->fields['dinv'])){$dinv = trim($re->fields['dinv']); }		
		return buscarOriginal($db,$dinv);				
	}
	if($ca==0){return $num; }	
}




function buscarDu($db,$invO,$invB,$Dup,$buscado){//echo $invO." - ".$invB."<br>"; 
	// $invO = inventario del "original" cargado en vista v_ejemplares
	// $invB = inventario  buscado por el usuario
	// $Dup = los duplicados
	// $buscado = los datos del original / duplicado buscado por el usuario
	if($Dup === ""){$Dup = array(); }	
	$sq2 = "SELECT u.inventario AS dinv, u.titulo AS dtit, u.repetido AS drep, u.relaciona_a AS drel, 
			u.aaaa AS daaa, u.ubicacion AS dubi, u.edicion AS dedic, 
			p.id_prestamo AS idP, p.fecha AS fep, 
			c.apellido AS apec, c.nombre AS nomc, c.cargo AS cargoc, c.id_usuario AS idC, c.dom_lab 
			FROM unidades AS u 
			LEFT JOIN uni_prestamos AS p ON u.inventario = p.inventario 
			LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
			WHERE u.inventario LIKE '".$invO."' "; //echo "<br>".$sq2."<br>"; //return $sq2;
	$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());
	$ca2 = $re2->RecordCount(); //echo $ca2."<br>"; //exit; 
	if($ca2>0){
		$dinv = $dtit = $drep = $drel = $daaa = $dubi = $dedic = "";
		$daaa = "&nbsp;&nbsp;&nbsp;&nbsp;";
		$dedic = "&nbsp;&nbsp;&nbsp;";
		$idP = 0; $fep = "";	   	// Préstamos
		$apec = $nomc = $idC = $cargoc = $dom_lab = ""; 	// Clientes		
		$lotiene = "";
	
		if(isset($re2->fields['dinv'])){$dinv = trim($re2->fields['dinv']); }	
		if(isset($re2->fields['dtit'])){$dtit = trim($re2->fields['dtit']); }	
		if(isset($re2->fields['drep'])){$drep = trim($re2->fields['drep']); }	
		if(isset($re2->fields['drel'])){$drel = trim($re2->fields['drel']); }	
		if(isset($re2->fields['daaa'])){$daaa = trim($re2->fields['daaa']); }	
		if(isset($re2->fields['dubi'])){$dubi = trim($re2->fields['dubi']); }	
		if(isset($re2->fields['dedic'])){$dedic = trim($re2->fields['dedic']); }	
		
		if(isset($re2->fields['idP'])){$idP = $re2->fields['idP']; }	//echo "idP: ".$idP; exit;
		if(isset($re2->fields['fep'])){$fep = date("d/m/Y",strtotime($re2->fields['fep'])); }				 
		if(isset($re2->fields['apec'])){$apec = trim($re2->fields['apec']); }					 
		if(isset($re2->fields['nomc'])){$nomc = trim($re2->fields['nomc']); }	
		if(isset($re2->fields['cargoc'])){$cargoc = trim($re2->fields['cargoc']); }		
		if(isset($re2->fields['dom_lab'])){$dom_lab = trim($re2->fields['dom_lab']); }	// echo $dom_lab; exit;	 
		if(isset($re2->fields['idC'])){$idC = trim($re2->fields['idC']); }	

		if($idP>0){
			$lotiene = '&nbsp;&nbsp;<span class="lotiene">PRESTADO: '; 
			if($fep!=""){$lotiene.= ' '.$fep; } //echo $usuario." ".$fep; exit;
			if($apec!=""){$lotiene.= ' a '.$apec.','; }
			if($nomc!=""){$lotiene.= ' '.$nomc; }
			if($cargoc!=""){$lotiene.= '. '.$cargoc; } 
			if($dom_lab!=""){$lotiene.= '. '.$dom_lab; }//echo $lotiene; exit;
			$lotiene.= '</span> <a class="masC" href="#" onclick="loTiene(\''.$idC.'\')"> + </a>'; 				
			
		}
		
	
		$s = $dinv." - ".$daaa.' - '.$dedic.' - '.$dubi;
		$s.= ' - '.$lotiene;
		
		if($dinv == $invB){
			$buscado = $lotiene."@@";
			$buscado.= '<div class="dato">';
			$buscado.= '<span class="eti">Inv.: </span>';//.$inv; 
			$buscado.= '<a href="#" onclick="';
			$buscado.= 'auxilia(\'inventario\',\'igual\',\''.$dinv.'\',\'0\')';
			$buscado.= '">'.$dinv.'</a>';	
			$buscado.= ' | <span class="eti">A&ntilde;o: </span>'.$daaa;
			$buscado.= ' | <span class="eti">Edici&oacute;n: </span>'.$dedic;
			if("R"==strtoupper($dubi)){$buscado.= ' | <span class="eti">Ubica.: </span>Sala de Lectura'; }
			if("F"==strtoupper($dubi)){$buscado.= ' | <span class="eti">Ubica.: </span>Desconocida'; }
			else{
				$buscado.= ' | <span class="eti">Ubica.: </span>'; 
				$buscado.= '<a href="#" onclick="';
				$buscado.= 'auxilia(\'ubicacion\',\'igual\',\''.$dubi.'\',\'0\')';
				$buscado.= '">'.$dubi.'</a>';
			}	
			$buscado.= '</div>';
		}else{array_push($Dup,$s); }//($dinv == $invB)		

		if($drel>0){return buscarDu($db,$drel,$invB,$Dup,$buscado); }			
		else{
			$dupli = $buscado."@@";			
			sort($Dup,SORT_NUMERIC);
			if(count($Dup)>0){$dupli.='<div class="dato">Duplicado/s</div>'; } 
			for($i=0; $i<count($Dup); $i++){
				$Aux = explode(" - ",$Dup[$i]);
				$dupli.= '<div class="dato">';
				$dupli.= '<span class="eti">Inv.: </span>';//.$inv; 
				$dupli.= '<a href="#" onclick="';
				$dupli.= 'auxilia(\'inventario\',\'igual\',\''.$Aux[0].'\',\'0\')';
				$dupli.= '">'.$Aux[0].'</a>';	
				$dupli.= ' | <span class="eti">A&ntilde;o: </span>'.$Aux[1];
				$dupli.= ' | <span class="eti">Edici&oacute;n: </span>'.$Aux[2];
				if("R"==strtoupper($Aux[3])){$dupli.= ' | <span class="eti">Ubica.: </span>Sala de Lectura'; }
				if("F"==strtoupper($Aux[3])){$dupli.= ' | <span class="eti">Ubica.: </span>Desconocida'; }
				else{
					$dupli.= ' | <span class="eti">Ubica.: </span>'; 
					$dupli.= '<a href="#" onclick="';
					$dupli.= 'auxilia(\'ubicacion\',\'igual\',\''.$Aux[3].'\',\'0\')';
					$dupli.= '">'.$Aux[3].'</a>';
				}
				$dupli.= $Aux[4];			
				$dupli.= '</div>';
			}
			return $dupli;
		}
	}else{return ""; } // $ca2>0 
}






?>
