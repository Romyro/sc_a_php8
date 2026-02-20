<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('hist_reg.php');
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
if($funcion=="verCliente"){
	$sale = "";
	$sql = "SELECT * FROM uni_clientes AS c ";
	$sql.= "WHERE c.id_usuario LIKE '".$idC."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  
	if($can > 0){$sale = sonCampos($db,$res,$can,"","","",$accion); } 
	echo utf8_encode($sale);
}


if($funcion=="busquedas"){
	// Variables que recibe la funcion
	//  idC, apellido,inventario, fini, ffin, campo, orden, accion;
	$salida = "";
	
	if($accion == "listaApellidosH"){
	} // $accion == "listaApellidosH"
	
	
	
	if($accion == "listaApellidosH"){
		$sql = "SELECT c.id_usuario, c.apellido, c.nombre, c.dom_lab, c.dom_part, c.estado 
				FROM uni_clientes AS c 
				WHERE c.apellido LIKE '".$apellido."%' 
				ORDER BY c.apellido ASC, c.nombre ASC ";	
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can."<br>";  //exit;//	
		if($can > 0 ){$salida.= sonRegistros($db,$res,$can,$accion); } 
	}
	
	
	if($accion == "clienteH"){
		$sql = "SELECT c.id_usuario, c.apellido, c.nombre, c.dom_lab, c.dom_part, c.estado 
				FROM uni_clientes AS c
				WHERE c.id_usuario LIKE '".$idC."' "; //echo $sql;
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); 
		
		if($can == 1){
			$salida = sonRegistros($db,$res,$can,'eligeC');
			$salida.= '<div class="row"><div class="c100">&nbsp;</div></div>';
			$sqlH = "SELECT h.id_historico, h.id_prestamo, h.fecha AS fecp, h.presto, 
					h.devolvio, h.renovo, Count(re.id_reclamo) AS canR, h.alta AS fecd, 
					u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, 
					u.tomo, u.revista, u.mm, u.ubicacion, u.tema_referencia AS tema, 
					u.repetido, u.relaciona_a AS relaciona, u.observaciones, 
					u.observacion, u.edicion, u.paginas, u.idR, u.web  
					FROM uni_historicos AS h 
					LEFT JOIN uni_reclamos AS re ON h.id_prestamo = re.id_prestamo 
					LEFT JOIN unidades AS u ON h.inventario = u.inventario 
					WHERE u.pagina LIKE '0' 
					AND h.id_usuario LIKE '".$idC."'  
					GROUP BY h.id_prestamo 
					UNION
					SELECT '' AS id_historico, p.id_prestamo, p.fecha AS fecp, p.tramito AS presto, 
					'' AS devolvio, '' AS renovo, Count(re.id_reclamo) AS canR, '' AS fecd, 
					u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, 
					u.tomo, u.revista, u.mm, u.ubicacion, u.tema_referencia AS tema, 
					u.repetido, u.relaciona_a AS relaciona, u.observaciones, 
					u.observacion, u.edicion, u.paginas, u.idR, u.web 
					FROM uni_prestamos AS p 
					LEFT JOIN uni_reclamos AS re ON p.id_prestamo = re.id_prestamo 
					LEFT JOIN unidades AS u ON p.inventario = u.inventario 
					WHERE u.pagina LIKE '0' 
					AND p.id_usuario LIKE '".$idC."'  
					GROUP BY p.id_prestamo
					ORDER BY 1 ASC";
			//echo $sqlH; //exit;
			$resH = $db->Execute($sqlH) or die("Error: $sqlH. " . $db->ErrorMsg());
			$canH = $resH->RecordCount(); 
			if($canH > 0){
				$salida.= '<table class="encabeza"><tbody><tr>
								<td width="9%">Inv.</td>
								<td width="25%">Autor</td>
								<td width="40%">Título</td>
								<td width="9%">Ubi.</td>
								<td width="9%">Prestado</td>
								<td width="9%">Devuelto</td>
								<td width="9%">Reclamado</td> 
						  </tr></tbody></table>
						  <table id="esTabla"><tbody>';
				$salida.= sonRegistros($db,$resH,$canH,$accion);
				$salida.= '</tbody></table>';
			}
		}//$can == 1
		
		

	} // $accion == "clienteH"
	
	/*
	if($accion=="listaInv"){			
		$sql = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, 
				u.tomo, u.revista, u.mm, u.ubicacion, u.tema_referencia AS tema, u.repetido, 
				u.relaciona_a AS relaciona, u.observaciones, u.observacion, u.edicion, u.paginas, u.idR, u.web, 
				p.id_prestamo AS idP, p.fecha AS fecp, p.ip AS ipp, p.ra, p.vence, 
				p.id_usuario AS idC, 
				c.apellido, c.nombre
				FROM unidades AS u 
				LEFT JOIN uni_prestamos AS p ON u.inventario = p.inventario 
				LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
				WHERE u.pagina LIKE '0' ";
		if($inventario > 0){$sql.= "AND u.inventario LIKE '".$inventario."' "; }
		if($ubicacion > 0){$sql.= "AND u.ubicacion LIKE '".$ubicacion."' "; }					
	}//$accion=="listaInv"
	
	
	
	
	if($accion=="listaUbi"){			
		$sql = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, 
				u.tomo, u.revista, u.mm, u.ubicacion, u.tema_referencia AS tema, u.repetido, 
				u.relaciona_a AS relaciona, u.observaciones, u.observacion, u.edicion, u.paginas, u.idR, u.web, 
				p.id_prestamo AS idP, p.fecha AS fecp, p.ip AS ipp, p.ra, 
				p.id_usuario AS idC, 
				c.apellido, c.nombre
				FROM unidades AS u 
				LEFT JOIN uni_prestamos AS p ON u.inventario = p.inventario 
				LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
				WHERE u.pagina LIKE '0' ";
		if($inventario > 0){$sql.= "AND u.inventario LIKE '".$inventario."' "; }
		if($ubicacion > 0){$sql.= "AND u.ubicacion LIKE '".$ubicacion."' "; }	
		$accion = "listaInv";
		//echo $sql; exit;				
	}//$accion=="listaUbi"
	
	
	
	
	if($accion == "eligeC"){
		$sql = "SELECT c.id_usuario AS idC, c.apellido, c.nombre, c.dom_lab, c.dom_part, c.estado,
				c.cargo, c.tel_lab, c.mail_lab, c.telf_part, c.telm_part, c.mail_part, c.observaciones
				FROM uni_clientes AS c 
				WHERE c.id_usuario LIKE '".$idC."' ";
	} // eligeC
	
*/
	
	
	
	if($can > 0 ){
		//$salida.= sonRegistros($db,$res,$can,$apellido,$inventario,$ubicacion,$accion);
		$salida.= sonRegistros($db,$res,$can,$accion);
	} // $can > 0
	
	
	$salida.= "@@".$can;
	echo utf8_encode($salida); //exit;
	
}


if($funcion == "abmPr"){
	// fecha, idC, Invs = Cadena de inventario/s , accion 
	/*if(!isset($_COOKIE['Bib']['uname']) OR $_COOKIE['Bib']['uname']=="" OR $_COOKIE['Bib']['uname'] == 0){
		echo }*/
	
	$tramito = $_COOKIE['Bib']['uname'];
		
	if($_COOKIE['Bib']['ip']===""){echo "Ip invállida"; exit; }
	else{$ip = $_COOKIE['Bib']['ip']; }
	
	$salida = $fe = $vence = "";
	$alta = date('YmdHis');
		
	if($fecha != ""){
		$F = explode("/",$fecha);	
		$fe = $F[2].$F[1].$F[0];
	}  //echo $fecha; exit;
	
	if($accion=="altaP"){
		 $Inv = explode("#",$Invs); // print_r($Inv);
		 for($i=0; $i<count($Inv); $i++){
			 $inventario = $dias = "";
			 $ID = explode("_",$Inv[$i]); // ID: inventario, dias // print_r($ID); //exit;
			 $inventario = trim($ID[0]);
			 $dias = $ID[1]; 			 
			 $vence = AddWorkDays($fecha,$dias);
			 $V = explode("/",$vence);
			 $vence = $V[2].$V[1].$V[0];
			// if($dias < 5){$dias = 5; }
			 $sql = "INSERT INTO uni_prestamos(id_usuario, inventario, fecha, ra, alta, ip, vence, areclamar, tramito) ";
			 $sql.= "VALUES('$idC', '$inventario', '$fe', '$dias', '$alta', '$ip', '$vence', '19990101', '$tramito') "; //echo '<hr>'.$sql.'<br>'; exit;
			 $res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			 $afe = $db->Affected_Rows(); //echo $afe;
			 
			 if($salida == ""){$salida = $ID[0]; }
			 else{$salida.= "#".trim($ID[0]); }
			
			 if($afe == 1){
			 	$sql2 = "SELECT id_prestamo FROM uni_prestamos WHERE id_usuario LIKE '".$idC."' ";
				$sql2.= "AND inventario LIKE '".$inventario."' ";
				$sql2.= "AND fecha = '".$fe."' ";
				$sql2.= "AND alta = '".$alta."' ";
				$sql2.= "AND ip LIKE '".$ip."' "; //echo $sql2; exit;
				$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
				$can2 = $res2->RecordCount();
				$salida.= "_".$res2->fields['id_prestamo'];
			 }else{
			 	$salida.= "_0";
			 }
			
			
		 } // for
	} // $accion=="altaP"
	
	echo utf8_encode($salida); //exit;
}	


if($funcion == "armarBoleta"){
	
	// $idsP, $idC
	
	$salida = "";
	$prestados = ""; 
	$cliente = ""; 
	$fecha = "";
	/*$Idp = array();
	$pos = strpos($idsP, ',');
	if($pos === false){array_push($Idp, $idsP);
	}else{$Idp = explode(",", $idsP); }
   
    print_r($Idp);
	echo $idsP; exit;
	*/
   
	$sql = "SELECT p.id_prestamo AS idP, p.id_usuario AS idC, p.fecha, p.inventario, p.vence, 
			u.autor, u.titulo, u.editorial, u.aaaa, u.mm, u.tomo, u.ubicacion, u.tema_referencia AS tema  
			FROM uni_prestamos AS p 
			LEFT JOIN unidades AS u ON p.inventario = u.inventario 
			WHERE p.id_prestamo IN(".$idsP.") 
			AND u.pagina LIKE '0' ";  //echo $sql; //exit;
			
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){$prestados = sonRegistros($db,$res,$can,"","","","listaPrestados"); } //	 echo $prestados; exit;	
	
	
	$sql = "SELECT c.id_usuario AS idC, c.apellido, c.nombre, c.dni, c.tipodoc, c.cargo, c.categoria, c.dom_lab, 
			c.tel_lab, c.mail_lab, c.dom_part, c.telf_part, c.telm_part, c.mail_part 
			FROM uni_clientes AS c 
			WHERE id_usuario LIKE '".$idC."' ";			
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){$cliente = sonRegistros($db,$res,$can,"","","","loLleva"); } 	 //echo $prestados; exit;	
	
	
	$sql = "SELECT DISTINCT p.fecha FROM uni_prestamos AS p 
			WHERE p.id_prestamo IN(".$idsP.") 
			AND p.id_usuario LIKE '".$idC."' ";  			
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){$fecha = date("d/m/Y",strtotime($res->fields['fecha']));  } 
  
  $sale = $prestados."@@".$cliente."@@".$fecha;
   
   echo $sale; exit;
}
?>
