<?php error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php"); 
include('../../../../../Connections/bibli.php');
include('ip.php');
include('prueba2.php');
include("../../../adodb/tohtml.inc.php"); 
//include_once('adodb-paginador.inc.php');
header("Content-Type: text/html;charset=utf-8"); //PARA BUENA VISUALIZACIÓN
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//mysql_query("SET NAMES 'utf8'");
?>
<?php 
/*foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
} //exit;*/
?>
<?php

$Du = array(); //duplicados

$funcion = "buscar";

if($funcion=="buscar"){
	// Variables que recibe la funcion
	// $busqueda: todo, sala, bibli, autor, titulo, inventario, ubicacion
	// $forma: no, igual  
	// $aaaa: 0, 1936 a 2020
	// $dato
	
$busqueda = "inventario";
$in = '20783';	
$in = '20857';
$in = '19316';
	
// buscar por inventario	
	$sql = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, 
			u.tomo, u.revista, u.ubicacion, u.tema_referencia AS tema, u.pagina, 
			u.observaciones, u.repetido, u.relaciona_a AS relaciona, u.paginas, 
			u.observacion, u.edicion, u.isbn, 
			p.id_prestamo, p.fecha AS fep, p.ip AS ipp, 
			c.id_usuario, c.apellido, c.nombre, c.cargo, c.dom_lab 
			FROM unidades AS u 
			LEFT JOIN uni_prestamos AS p ON u.inventario = p.inventario 
			LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario ";
	if($busqueda=="inventario"){$sql.= "WHERE u.inventario LIKE '".$in."' ORDER BY u.pagina ASC "; }
	if($busqueda=="ubicacion"){$sql.= "WHERE u.ubicacion LIKE '".$ub."' ORDER BY u.pagina ASC "; }	
			//echo $sql; exit;


	
//
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can;  exit;//
	
	
	
	rs2html($res,'border=2 cellpadding=3');
	
	exit;
	
	
	
	echo "Buscar inventario / ubicacion: ". $in."<br>".$sql."<br><br>"; //exit;
	
	if($can > 0 ){

////////////////////////////////////////////////////////////////////////////////////////
// $busqueda = inventario / ubicacion
////////////////////////////////////////////////////////////////////////////////////////
				
			$titulo = $repetido = $relaciona = "";
			$titulo = trim($res->fields['titulo']);
			$repetido = trim($res->fields['repetido']);
			$relaciona = trim($res->fields['relaciona']);
			$invOrigen = 0;
			$dupAux = "";
			$p = ""; // si no está prestado el ejemplar buscado es vacío, sino tiene los datos del que lo tiene
			$b = ""; // buscado
			// Es un duplicado o el original pero al menos hay dos ejemplares iguales. Buscar original 
			if($repetido!=="" OR $relaciona > 0 ){
				if($relaciona==0 OR $relaciona==""){$invOrigen = buscarOriginal($db,$in); }
				if($relaciona>0){$invOrigen = buscarOriginal($db,$relaciona,$in); }
				//echo $invOrigen; exit;
				if($invOrigen > 0){
					$dupAux = buscarDu($db,$invOrigen,$in,'',''); //echo $dupAux; exit;
					
					$pos = strpos($dupAux, "@@"); 							
					if($pos !== false){
						$B = explode("@@", $dupAux); // B = buscado						
						$p = $B[0]; 
						$b = $B[1];	// buscado
						$duplicados=$B[2];				
					} 
					//print_r($B); exit;
					$sql2 = "SELECT * FROM v_ejemplares AS ve ";
					$sql2.= "WHERE ve.inventario LIKE '".$invOrigen."' "; 
					$sql2.= "ORDER BY ve.pagina ASC ";  //echo "<HR>".$sql2; exit;
					$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
					$can2 = $res2->RecordCount(); //echo $can;  //exit;
					if($can2 > 0){
						$sale = registros($db,$res2,$can2,$b,"inventario",$duplicados,$p); 
						echo $sale;
					}//($can2 > 0)					
				}//($invOrigen > 0)
	
			}else{//($repetido!=="" OR $relaciona > 0)
				$sale = registros($db,$res,$can,$b,"inventario","",$p); 
				echo $sale;
			} // ($repetido!=="" OR $relaciona > 0 ) No tendría duplicados 
			
	}//($can > 0 )

}

function buscarOriginal($db,$num){	
	$sq = "SELECT u.inventario AS dinv ";  
	$sq.= "FROM unidades AS u WHERE u.relaciona_a LIKE '".$num."' ";  //echo $sq."<br>";		
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());
	$ca = $re->RecordCount(); //echo $ca."<br>"; //exit;		
	$dinv = "";	
	if($ca > 0){
		if(isset($re->fields['dinv'])){$dinv = trim($re->fields['dinv']); }		
		return buscarOriginal($db,$dinv);				
	}
	if($ca==0){return $num; }	
}


function buscarDu($db,$invO,$invB,$Dup,$buscado){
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
		
	
	//echo "<hr><br>invO: ".$invO;
//	echo "<br>invB: ".$invB;
	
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
		
		 //echo "idP: ".$idP."<br>";
	
		if($idP>0){
			$lotiene = '&nbsp;&nbsp;<span class="lotiene">PRESTADO: '; 
			if($fep!=""){$lotiene.= ' '.$fep; } //echo $usuario." ".$fep; exit;
			if($apec!=""){$lotiene.= ' a '.$apec.','; }
			if($nomc!=""){$lotiene.= ' '.$nomc; }
			if($cargoc!=""){$lotiene.= '. '.$cargoc; } 
			if($dom_lab!=""){$lotiene.= '. '.$dom_lab; }//echo $lotiene; exit;
			$lotiene.= ' </span> |+| '; 				
			
		}
		
	
		$s = $dinv." - ".$daaa.' - '.$dedic.' - '.$dubi;
		$s.= ' - '.$lotiene;
		
		if($dinv == $invB){
			$buscado = $lotiene."@@";
			$buscado.= '<div>';
			$buscado.= '<span class="eti">Inv.: </span>';//.$inv; 
			$buscado.= '<a href="#" onclick="';
			$buscado.= 'auxilia(\'inventario\',\'igual\',\''.$dinv.'\',\'0\')';
			$buscado.= '">'.$dinv.'</a>';	
			$buscado.= ' | <span class="eti">A&ntilde;o: </span>'.$daaa;
			$buscado.= ' | <span class="eti">Edici&oacute;n: </span>'.$dedic;
			if("R"==strtoupper($dubi)){$buscado.= ' | <span class="eti">Ubica.: </span>Sala de Lectura'; }
			else{
				$buscado.= ' | <span class="eti">Ubica.: </span>'; 
				$buscado.= '<a href="#" onclick="';
				$buscado.= 'auxilia(\'ubicacion\',\'igual\',\''.$dubi.'\',\'0\')';
				$buscado.= '">'.$dubi.'</a>';
			}			
			//$buscado.= $lotiene;
			$buscado.= '</div>';
		}else{array_push($Dup,$s); }//($dinv == $invB)		
		
		//echo "<hr><br>invO: ".$drel;
//		echo "<br>invB: ".$invB;
//		echo "<br>s: ". $s; //exit;
	
		if($drel>0){return buscarDu($db,$drel,$invB,$Dup,$buscado); }			
		else{
			$dupli = $buscado."@@";			
			sort($Dup,SORT_NUMERIC);
			if(count($Dup)>0){$dupli.='<div >Duplicado/s</div>'; } 
			//print_r($Dup); exit;
			for($i=0; $i<count($Dup); $i++){
				$Aux = explode(" - ",$Dup[$i]);
				$dupli.= '<div>';
				$dupli.= '<span class="eti">Inv.: </span>';//.$inv; 
				$dupli.= '<a href="#" onclick="';
				$dupli.= 'auxilia(\'inventario\',\'igual\',\''.$Aux[0].'\',\'0\')';
				$dupli.= '">'.$Aux[0].'</a>';	
				$dupli.= ' | <span class="eti">A&ntilde;o: </span>'.$Aux[1];
				$dupli.= ' | <span class="eti">Edici&oacute;n: </span>'.$Aux[2];
				if("R"==strtoupper($Aux[3])){$dupli.= ' | <span class="eti">Ubica.: </span>Sala de Lectura'; }
				else{
					$dupli.= ' | <span class="eti">Ubica.: </span>'; 
					$dupli.= '<a href="#" onclick="';
					$dupli.= 'auxilia(\'ubicacion\',\'igual\',\''.$Aux[3].'\',\'0\')';
					$dupli.= '">'.$Aux[3].'</a>';
				}
				$dupli.= $Aux[4];			
				$dupli.= '</div>';
			}
			//if($buscado!=""){	$dupli.="@@".$buscado; 	}// echo $buscado; return;
		//	echo $dupli; exit;
			return $dupli;//.$o;
		}
		
	}else{return ""; } // $ca2>0 

	
}



//////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////
function buscaDuplicado($db,$invB,$invO,$buscado,$Dup,$esorigen){ 
	// $invB = inventario del duplicado buscado
	// $invO = inventario del "original" cargado en vista v_ejemplares
	// $buscado = string con los datos del duplicado buscado
	// $Dup = los duplicados
	// $esorigen: "si" indica consulta del original existente en vista v_ejemplares. Valores posible: si / no / vacio
echo "buscado ". $buscado."<br>"; //exit;
	
	if($Dup === ""){$Dup = array(); }	
		
	$sq2 = "SELECT u.inventario AS dinv, u.titulo AS dtit, u.repetido AS drep, u.relaciona_a AS drel, 
			u.aaaa AS daaa, u.ubicacion AS dubi, u.edicion AS dedic, 
			p.id_prestamo AS idP, p.fecha AS fep, 
			c.apellido AS apec, c.nombre AS nomc, c.cargo AS cargoc, c.id_usuario AS idC, c.dom_lab 
			FROM unidades AS u 
			LEFT JOIN uni_prestamos AS p ON u.inventario = p.inventario 
			LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
			WHERE u.inventario LIKE '".$invO."' ";
	
	//echo "<br>".$sq2."<br>"; //return $sq2;
			
			
	$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());
	$ca2 = $re2->RecordCount(); //echo $ca2."<br>"; //exit; 
	
	if($ca2>0){
		$dinv = $dtit = $drep = $drel = $daaa = $dubi = $dedic = "";	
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
		
		 //echo "idP: ".$idP."<br>";
	
		if($idP>0){
			$lotiene = '&nbsp;&nbsp;<span class="lotiene">PRESTADO: '; 
			if($fep!=""){$lotiene.= ' '.$fep; } //echo $usuario." ".$fep; exit;
			if($apec!=""){$lotiene.= ' a '.$apec.','; }
			if($nomc!=""){$lotiene.= ' '.$nomc; }
			if($cargoc!=""){$lotiene.= '. '.$cargoc; } 
			if($dom_lab!=""){$lotiene.= '. '.$dom_lab; }//echo $lotiene; exit;
			$lotiene.= ' </span> |+| '; 				
			
		}
		
	
		$s = $dinv." - ".$daaa.' - '.$dedic.' - '.$dubi;
		$s.= ' - '.$lotiene;
		
		
		if($dinv == $invB){
			if($esorigen!="si"){$buscado = $s;  }	
		}
		else{
			array_push($Dup,$s);
		}
		
		//echo "<hr>". $drel; exit;
	
		if($drel>0){return buscaDuplicado($db,$invB,$drel,$buscado,$Dup,$esorigen); }			
		else{
			//echo "<br>".$s."<br>"; exit;
			$dupli = "";
			
			sort($Dup,SORT_NUMERIC); //return "hola";
			if(count($Dup)>0){$dupli='<div >Duplicado/s</div>'; } 
			
			//print_r($Dup); exit;
			
			for($i=0; $i<count($Dup); $i++){
				$Aux = explode(" - ",$Dup[$i]);
				$dupli.= '<div>';
				$dupli.= '<span class="eti">Inv.: </span>';//.$inv; 
				$dupli.= '<a href="#" onclick="';
				$dupli.= 'auxilia(\'inventario\',\'igual\',\''.$Aux[0].'\',\'0\')';
				$dupli.= '">'.$Aux[0].'</a>';	
				$dupli.= ' | <span class="eti">A&ntilde;o: </span>'.$Aux[1];
				$dupli.= ' | <span class="eti">Edici&oacute;n: </span>'.$Aux[2];
				if("R"==strtoupper($Aux[3])){$dupli.= ' | <span class="eti">Ubica.: </span>Sala de Lectura'; }
				else{
					$dupli.= ' | <span class="eti">.Ubica.: </span>'; 
					$dupli.= '<a href="#" onclick="';
					$dupli.= 'auxilia(\'ubicacion\',\'igual\',\''.$Aux[3].'\',\'0\')';
					$dupli.= '">'.$Aux[3].'</a>';
				}
			
				$dupli.= $Aux[4];
			
				$dupli.= '</div>';
			}
			if($buscado!=""){
				$dupli.="@@".$buscado; 
			}// echo $buscado; return;
			return $dupli;//.$o;
		}
		
	}else{return ""; } // $ca2>0 
}




?>
