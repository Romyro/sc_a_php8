<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('dev_reg.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
} // exit;
//if(!isset($_COOKIE['Bib']['uname']) OR $_COOKIE['Bib']['uname']=="" OR $_COOKIE['Bib']['uname']=="0"){
//	header('Location:http://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php'); exit; }
?>

<?php


if($funcion=="devolverUni"){
	// Variables que recibe la funcion
	// $idP, $idC, $inventario, 
	// $accion
	
	
	$bP = 0; // baja de tabla uni_prestamos
	$aH = 0; // alta tabla uni_historicos;
	$aP = 0; // alta renovacion en tabla uni_prestamos
	
	
	
	$sql = "SELECT p.fecha AS fechap, p.ip AS ipp, p.tramito AS presto
			FROM uni_prestamos AS p 
			WHERE id_prestamo = ".$idP." 
			AND id_usuario = ".$idC." 
			AND inventario = ".$inventario." ";
			
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount();  
	
	
	$fechap = $ipp = $presto = "";
	$devolvio = $_COOKIE['Bib']['uname'];
	
	if(isset($res->fields['fechap'])){$fechap = $res->fields['fechap']; }
	if(isset($res->fields['ipp'])){$ipp = $res->fields['ipp']; }
	if(isset($res->fields['presto'])){$presto = $res->fields['presto']; }
	
	if($accion == "devolverU"){
		$bP = bajaPr($db,$idP,$idC,$inventario); //echo $bP."<br>"; 
		if($bP == 1){
			$aH = altaHi($db,$idP,$idC,$inventario,$fechap,$ipp,$presto,$devolvio,'');
		}
	}
	
	if($accion == "renovarU"){
		$bP = bajaPr($db,$idP,$idC,$inventario); //echo $bP."<br>"; 
		if($bP == 1){
			$aH = altaHi($db,$idP,$idC,$inventario,$fechap,$ipp,$presto,$devolvio,'S'); //echo $aH."<br>";
			if($aH == 1){
				$aP = altaPr($db,$idC,$inventario); // echo $aP."<br>"; 
			}
		}
	}
	
	echo $bP."@@".$aH."@@".$aP;
	
}


function altaPr($db,$idC,$inventario){
	// $areclamar es la fecha del último reclamo según tabla uni_reclamos
	if(!isset($_COOKIE['Bib']['uname']) OR $_COOKIE['Bib']['uname']=="" OR $_COOKIE['Bib']['uname']=="0"){
		
	}
	$ahora = date('YmdHis');
	$f = date('Ymd');
	$fe = date('d')."/".date('m')."/".date('Y');
	$ip = $_COOKIE['Bib']['ip'];
	$vence = AddWorkDays($fe,5);
	$V = explode("/",$vence);
	$vence = $V[2].$V[1].$V[0];
	
	$tramito = $_COOKIE['Bib']['uname'];
	
	$sql_aP = "INSERT INTO uni_prestamos (id_usuario, fecha, inventario, ra, ip, alta, vence, areclamar, tramito) 
			   VALUES('$idC', '$f', '$inventario', '5', '$ip', '$ahora', '$vence', '19000101', '$tramito') "; 
	$res_aP = $db->Execute($sql_aP) or die("ERROR en: $sql_aP." . $db->ErrorMsg());
	$afe_aP = $db->Affected_Rows(); 	
	return $afe_aP;
}


function bajaPr($db,$idP,$idC,$inventario){	
	$sql_bP = "DELETE FROM uni_prestamos 
			   WHERE id_prestamo = ".$idP." 
			   AND id_usuario = ".$idC." 
			   AND inventario = ".$inventario." ";
			  // return $sql_bP; 	
	$res_bP = $db->Execute($sql_bP) or die("ERROR en: $sql_bP." . $db->ErrorMsg());
	$afe_bP = $db->Affected_Rows(); 	
	return $afe_bP;

}


function altaHi($db,$idP,$idC,$inventario,$fechap,$ipp,$presto,$devolvio,$renovo){
//	if($_COOKIE['Bib']['uname']===""){header("Location: http://$host$uri/$extra");}
	//$renovo = "" o "S" de si roenovar
	$ahora = date('YmdHis');
	$ip = $_COOKIE['Bib']['ip'];
	
	
	$sql_aH = "INSERT INTO uni_historicos (id_prestamo, id_usuario, inventario, fecha, alta, ip_prestamo, ip_devolucion, presto, devolvio, renovo) 
			   VALUES('$idP', '$idC', '$inventario', '$fechap', '$ahora', '$ipp', '$ip', '$presto', '$devolvio', '$renovo') "; //return $sql_aH;
	
	$res_aH = $db->Execute($sql_aH) or die("ERROR en: $sql_aH." . $db->ErrorMsg());
	$afe_aH = $db->Affected_Rows(); 	
	return $afe_aH;
			   
	
}




if($funcion=="buscarDev"){
	// Variables que recibe la funcion
	// $idC,  $apellido, $inventario, 
	// $accion
	
	$salida = "";
	 
	
	if($accion == "listaApe"){
		$salida = Clientes($db,$idC,$apellido,$accion); 
				
	}
	
	if($accion == "eligeC"){		
		$salida = Clientes($db,$idC,$apellido,$accion);
		
		$sql = "SELECT p.id_prestamo AS idP, p.id_usuario AS idC, p.fecha AS fecp, p.vence, p.ip AS ipp, p.ra, 
				u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, u.tomo, u.revista, 
				u.mm, u.ubicacion, u.tema_referencia AS tema, u.repetido, u.relaciona_a AS relaciona, 
				u.observaciones, u.observacion, u.edicion, u.paginas, u.idR, u.web 
				FROM uni_prestamos AS p 
				LEFT JOIN unidades AS u ON p.inventario = u.inventario
				WHERE u.pagina LIKE '0' 
				AND p.id_usuario LIKE '".$idC."' 
				ORDER BY p.fecha ASC";
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount();  
		
		if($can == 0){$salida.= '<div class="cantidad">NO TIENE UNIDADES PRESTADAS</div>'; }
		if($can > 0){
			$salida.= '<div class="cantidad">Unidades Prestadas: '.$can.'</div>';
			$salida.= sonRegistros($db,$res,$can,"","",$accion);
		} // $can > 1		
	} // $accion == "eligeC"
	
	
	if($accion == "esInv"){		
		$sql = "SELECT p.id_prestamo AS idP, p.id_usuario AS idC, p.fecha AS fechap, p.vence, p.ra, p.ip AS ipp		
				FROM uni_prestamos AS p 
				WHERE p.inventario LIKE '".$inventario."' "; //echo $sql; exit;
		
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;
		
		if($can == 0){
			$salida = Unidades($db,$inventario,$accion);
			$salida.= '<div class="linea rojo">La Unidad NO está prestada</div>';
			$salida.= '<div class="linea">&nbsp;</div>';			
		}
		
		if($can == 1){
			$idP = $idC = $ra = 0;
			$fechap = $vence = $ipp = "";
			
			if(isset($res->fields['idP'])){$idP = $res->fields['idP']; }	
			if(isset($res->fields['idC'])){$idC = $res->fields['idC']; }	//echo $idC; exit;
			if(isset($res->fields['fechap'])){$fechap = $res->fields['fechap']; } //echo $fechap; exit;
			if(isset($res->fields['ra'])){$ra = $res->fields['ra']; }
			if(isset($res->fields['ipp'])){$ipp = $res->fields['ipp']; }
			if(isset($res->fields['vence'])){$vence = $res->fields['vence']; }
			
			if($idC > 0){
				$sqlC = "SELECT c.id_usuario AS idC, c.apellido, c.nombre, 
			  			c.tipodoc, c.dni, c.cargo, c.categoria, c.dom_lab, 
			  			c.tel_lab, c.mail_lab, c.dom_part, c.telf_part, 
			  			c.telm_part, c.mail_part, c.observaciones AS obsc 
			  			FROM uni_clientes AS c 
						WHERE c.id_usuario LIKE '".$idC."' ";
						
				$resC = $db->Execute($sqlC) or die("Error: $sqlC. " . $db->ErrorMsg());
				$canC = $resC->RecordCount();
				if($canC == 1){$salida = sonRegistros($db,$resC,$canC,'','',"veC"); }
				
				$sql_a = "SELECT '".$idP."' AS idP, '".$idC."' AS idC, '".$fechap."' AS fecp, '".$vence."' AS vence, '".$ipp."' AS ipp, '".$ra ."' AS ra, 
					  u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, u.tomo, u.revista, 
					  u.mm, u.ubicacion, u.tema_referencia AS tema, u.repetido, u.relaciona_a AS relaciona, 
					  u.observaciones, u.observacion, u.edicion, u.paginas, u.idR, u.web 
					  FROM unidades AS u 
					  WHERE u.pagina LIKE '0' 
					  AND u.inventario LIKE '".$inventario."' " ;
				
				$res_a = $db->Execute($sql_a) or die("Error: $sql_a. " . $db->ErrorMsg());
				$can_a = $res_a->RecordCount();  
				//echo $sql_a."<br>.".$can_a."<br>inventario ".$inventario."<br>accion: ".$accion; //exit;
				$salida.= sonRegistros($db,$res_a,$can_a,'',$inventario,"esInv");	//echo $salida; exit;
				
				$sql_a = "SELECT p.id_prestamo AS idP, p.id_usuario AS idC, p.fecha AS fecp, p.vence, p.ra, p.ip AS ipp, 
					  u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, u.tomo, u.revista, 
					  u.mm, u.ubicacion, u.tema_referencia AS tema, u.repetido, u.relaciona_a AS relaciona, 
					  u.observaciones, u.observacion, u.edicion, u.paginas, u.idR, u.web 
					  FROM uni_prestamos AS p 
					  LEFT JOIN unidades AS u ON p.inventario = u.inventario
					  WHERE u.pagina LIKE '0' 
					  AND u.inventario NOT LIKE '".$inventario."' 
					  AND p.id_usuario LIKE '".$idC."' 
					  ORDER BY p.fecha ASC";
			 
				  
				$res_a = $db->Execute($sql_a) or die("Error: $sql_a. " . $db->ErrorMsg());
				$can_a = $res_a->RecordCount();
				if($can_a > 0){
					$salida.= '<div class="linea">&nbsp;</div>';
					$salida.= '<div class="linea mas">El usuario debe '.$can_a.' ejemplar/es más</div>';
					$salida.= sonRegistros($db,$res_a,$can_a,'',$inventario,$accion);
				}
				
									
			}// $idC > 0			
			//echo $salida; exit;
			
			//$botoneraAux = '<div class="botones">';
//				$botoneraAux.= '<button class="btn" onClick="devolver(\''.$idP.'\',\''.$idC.'\',\''.$inventario.'\')">';
//				$botoneraAux.= '<i class="fas fa-reply"></i> Devolver</button>';	
//				
//				$botoneraAux.= '<button class="btn" onClick="renovar(\''.$idP.'\',\''.$idC.'\',\''.$inventario.'\')">';
//				$botoneraAux.= '<i class="fas fa-redo-alt"></i> Renovar</button>';
//			$botoneraAux.= '</div>';
//			
//			$salida.= Unidades($db,$inventario,$accion);
//			$salida.= '<div class="linea"><span class="rojo">Prestado: </span>'.$fechap.'<span class="eti"> - Vence: </span>';
//			$salida.= AddWorkDays($fechap, $ra).'</div>';
//			$salida.= $botoneraAux;
			
			
					//  AND p.id_usuario LIKE '".$idC."' 
					 // ORDER BY p.fecha ASC";
			//echo $sql_a; exit;
			//echo $accion; exit;	  
			
			
			
			
			//echo "salida: <br>".$salida."<br>"; exit;
			
			  			
			
			
					
		} // $can == 1
		
	} // $accion == "esInv"
	
	
	echo utf8_encode($salida);
	
}



function Clientes($db,$idC,$apellido,$accion){
	
	$cliente = "";
	
	$sql_c = "SELECT c.id_usuario AS idC, c.apellido, c.nombre, 
			  c.tipodoc, c.dni, c.cargo, c.categoria, c.dom_lab, 
			  c.tel_lab, c.mail_lab, c.dom_part, c.telf_part, 
			  c.telm_part, c.mail_part, c.observaciones AS obsc 
			  FROM uni_clientes AS c ";
	
	
	if($accion=="listaApe"){
		$sql_c.= "WHERE c.apellido LIKE '".$apellido."%' 
				  ORDER BY c.apellido ASC, c.nombre ASC ";		
	} // $accion=="listaApe"
	
	if($accion=="eligeC" OR $accion=="esInv"){
		$sql_c.= "WHERE c.id_usuario LIKE '".$idC."' "; 
	}
	//return $sql_c;
	
	$res_c = $db->Execute($sql_c) or die("Error: $sql_c. " . $db->ErrorMsg());
	$can_c = $res_c->RecordCount(); 	
	
	if($can_c == 0){$cliente = '<div class="cantidad">Usuario inexistente</div>'; }
	
	if($can_c > 0){
		//return "<br>can_c: ".$can_c."<br>accion: ".$accion; exit;
		$cliente = sonRegistros($db,$res_c,$can_c,$apellido,"",$accion);
	}
	//echo $cliente; exit;
	return $cliente;

}



function Unidades($db,$inventario,$accion){
	
	$libro = "";
	
	$sql_u = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, u.tomo, u.revista, 
			  u.mm, u.ubicacion, u.tema_referencia AS tema, u.repetido, u.relaciona_a AS relaciona, 
			  u.observaciones, u.observacion, u.edicion, u.paginas, u.idR, u.web 
			  FROM unidades AS u 
			  WHERE u.pagina LIKE '0' 
			  AND u.inventario LIKE '".$inventario."' ";
	
	$res_u = $db->Execute($sql_u) or die("Error: $sql_u. " . $db->ErrorMsg());
	$can_u = $res_u->RecordCount(); 
	
	if($can_u > 0){
		$libro = sonRegistros($db,$res_u,$can_u,'',$inventario,$accion);
	}
	
	return $libro;
}



function armarCliente($idC,$apec,$nomc,$cargo,$dom,$tel,$mail_l,$domp,$tel_p,$celu,$mail_p,$obsc,$accion){
	$cli = ""; // cliente
	
	$cli = '<div id="c'.$idC.'" class="usuario">';
		$cli.= '<h4>';
		$cli.= '<i class="fas fa-id-card"></i>&nbsp;<b>'.mb_strtoupper($apec).', '.mb_strtoupper($nomc).'</b>';
		if($cargo != ""){$cli.= ' - '.ucwords(mb_strtolower($cargo)); }					
		$cli.= '</h4>';
		
		if($dom != "" OR $tel != "" OR $mail_l != ""){
			$cli.= '<ul class="data">';
				$cli.= '<li><span class="eti"><i class="fas fa-university"></i>&nbsp;&nbsp;Datos Laborales</span></li>';
				$cli.= '<ul>';
					if($dom != ""){$cli.= '<li><span class="eti"><i class="fas fa-align-justify"></i>&nbsp;</span>'.ucwords(mb_strtolower($dom)).' </li>'; }
					if($tel != ""){$cli.= '<li><span class="eti"><i class="fas fa-phone-square-alt"></i>&nbsp;</span>'.$tel.' </li>'; }
					if($mail_l != ""){
						$mail_l = mb_strtolower($mail_l);
						$cli.= '<li><span class="eti"><i class="far fa-envelope"></i>&nbsp;</span><a href="mailto:'.$mail_l.'">'.$mail_l.'</a></li>'; 
					}
				$cli.= '</ul>';
			$cli.= '</ul>';
		} // $dom != "" OR $tel != "" OR $mail_l != ""
		
		
		if($domp != "" OR $tel_p != "" OR $celu != "" OR $mail_p != ""){
			$cli.= '<ul class="data">';				
				$cli.= '<li><span class="eti"><i class="fas fa-home"></i>&nbsp;&nbsp;Datos Particulares</span></li>';
				$cli.= '<ul>';
					if($domp != ""){$cli.= '<li><span class="eti"><i class="fas fa-align-justify"></i>&nbsp;</span>'.ucwords(mb_strtolower($domp)).'</li>'; }
					if($tel_p != ""){$cli.= '<li><span class="eti"><i class="fas fa-phone-square-alt"></i>&nbsp;</span>'.$tel_p.'</li>'; }
					if($celu != ""){$cli.= '<li><span class="eti"><i class="fas fa-mobile"></i>&nbsp;</span>'.$celu.' </li>'; }
					if($mail_p != ""){
						$mail_p = mb_strtolower($mail_p);
						$cli.= '<li><span class="eti"><i class="far fa-envelope"></i>&nbsp;</span><a href="mailto:'.$mail_p.'">'.$mail_p.'</a></li>'; 
					}
				$cli.= '</ul>';
			$cli.= '</ul>';
		} // $domp != "" OR $tel_p != "" OR $celu != "" OR $mail_p != ""
							
		if($obsc != ""){
			$cli.= '<ul class="data">';
			$cli.= '<li><span class="eti">Obs.:&nbsp;&nbsp;</span>';
			if($obsc == "FF"){$cli.= '<span class="rojo">Falta Ficha</span>'; }
			else{
				if($obsc == "AF"){$cli.= '<span class="rojo">Actualizar Ficha</span>'; }
				else{$cli.= $obsc; }
			}
			$cli.= '</li></ul>';			
		}	
	
	$cli.= '</div>'; // class="usuario"
	
	return $cli;
	
}

function esUnidad($db,$inv,$tit,$aut,$edi,$aaa,$tom,$rev,$ubi,$rep,$rel,$idP,$fecp,$vence,$ra,$apec,$nomc,$ipp,$accion){
	
	$uni = "";
	
	$invO = $ubiO = "";
	
	if(strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)){
		$invO = buscarOriginal($db,$inv);
		if($inv == $invO){
			$uni.= armarUnidad($inv,$tit,$aut,$edi,$aaa,$tom,$rev,$ubi,$rel,$idP,$fecp,$vence,$ra,$apec,$nomc,$ipp,$invO,$ubiO);
		}else{
			$sql2 = "SELECT u.autor, u.titulo, u.editorial, u.tomo, u.revista, u.mm, u.tema_referencia AS tema, 
					 u.observaciones, u.observacion, u.ubicacion, u.web 
					 FROM unidades AS u 
					 WHERE u.pagina LIKE '0' 
					 AND u.inventario LIKE '".$invO."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount();
			
			if($can2 == 1){
				$aut2 = $tit2 = $edi2 = $tom2 = $rev2 = $mm2 = $tem2 = $ubiO = "";
				if(isset($res2->fields['autor'])){$aut2 = $res2->fields['autor']; } 						
				if(isset($res2->fields['titulo'])){$tit2 = $res2->fields['titulo']; } 						
				if(isset($res2->fields['editorial'])){$edi2 = $res2->fields['editorial']; } 					
				if(isset($res2->fields['tomo'])){$tom2 = $res2->fields['tomo']; } 					
				if(isset($res2->fields['revista'])){$rev2 = $res2->fields['revista']; } 					
				if(isset($res2->fields['mm'])){$mm2 = $res2->fields['mm']; } 					
				if(isset($res2->fields['tema'])){$tem2 = $res2->fields['tema']; } 					
				if(isset($res2->fields['ubicacion'])){$ubiO = $res2->fields['ubicacion']; } 
				
				$uni.= armarUnidad($inv,$tit2,$aut2,$edi2,$aaa,$tom2,$rev2,$ubi,$rel,$idP,$fecp,$vence,$ra,$apec,$nomc,$ipp,$invO,$ubiO);							
											
			} // $can2 == 1
		
		} // $inv == $invO
		
	}else{ // strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)
		$uni = armarUnidad($inv,$tit,$aut,$edi,$aaa,$tom,$rev,$ubi,$rel,$idP,$fecp,$vence,$ra,$apec,$nomc,$ipp,$invO,$ubiO);
	} // strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)

	return $uni;
}




?>
