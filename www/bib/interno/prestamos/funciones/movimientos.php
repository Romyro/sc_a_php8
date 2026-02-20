<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('mov_reg.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>

<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
}  //exit;
?>

<?php



if($funcion=="busquedas"){
	// Variables que recibe la funcion
	// $idC,  $apellido, $inventario, 
	// $fini, $ffin, $campo, $orden
	// $accion
	
	$salida = "";
	$vto = "";
	
	if($campo == ""){$campo = 'p.fecha'; }
	if($orden == ""){$orden = 'DESC'; }
	
	if($accion == "porTodo"){	
		$sql = "SELECT p.id_prestamo, p.id_usuario, p.fecha AS fecp, p.inventario, p.prevista, p.ra, p.ip AS ipp, 
				p.vence, p.alta AS altap, p.areclamar, 
				c.apellido, c.nombre, 
				u.autor, u.titulo, u.tomo, u.revista, u.ubicacion, u.repetido, u.relaciona_a AS relaciona
				FROM uni_prestamos AS p 
				LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
				LEFT JOIN unidades AS u ON p.inventario = u.inventario
				WHERE u.pagina LIKE '0' ";
		$sql.= "ORDER BY ".$campo." ".$orden." "; //echo $sql."<br>";  exit;		
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); 
		if($can > 0){$salida = sonRegistros($db,$res,$can,$accion); }
		else{$salida = '<div class="cantidad rojo">SIN COINCIDENCIAS</div>'; }
	}
	
	
	if($accion == "porVto"){		
		if($fini != ""){
			$F = explode("/",$fini);
			$fini = $F[2].$F[1].$F[0];
		}
		
		$sql = "SELECT p.id_prestamo, p.id_usuario, p.fecha AS fecp, p.inventario, p.prevista, p.ra, p.ip AS ipp, 
				p.vence, p.alta AS altap, p.areclamar, 
				c.apellido, c.nombre, 
				u.autor, u.titulo, u.tomo, u.revista, u.ubicacion, u.repetido, u.relaciona_a AS relaciona
				FROM uni_prestamos AS p 
				LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
				LEFT JOIN unidades AS u ON p.inventario = u.inventario
				WHERE u.pagina LIKE '0' ";
		$sql.= "AND p.vence = '".$fini."' ";
		$sql.= "ORDER BY c.apellido ASC "; //echo "<br>".$sql."<br>";  //exit;
				
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); 
		if($can > 0){$salida = sonRegistros($db,$res,$can,$accion); }
		else{$salida = '<div class="cantidad rojo">SIN COINCIDENCIAS</div>'; }
	} // $accion == "porVto"
	
	
	
	if($accion == "prestadosAll"){
		$sql = "SELECT p.id_prestamo, p.id_usuario, p.fecha AS fecp, p.inventario, p.prevista, p.ra, p.ip AS ipp, 
				p.vence, p.alta AS altap, p.areclamar, 
				c.apellido, c.nombre, 
				u.autor, u.titulo, u.tomo, u.revista, u.ubicacion, u.repetido, u.relaciona_a AS relaciona
				FROM uni_prestamos AS p 
				LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
				LEFT JOIN unidades AS u ON p.inventario = u.inventario 
				LEFT JOIN uni_reclamos AS re ON p.id_prestamo = re.id_prestamo
				WHERE u.pagina LIKE '0' ";
		if($fini != ""){
			$F = explode("/",$fini);
			$fini = $F[2].$F[1].$F[0];
			$sql.= "AND p.fecha >= '".$fini."' ";
		}
		if($ffin!=""){
			$F = explode("/",$ffin);
			$ffin = $F[2].$F[1].$F[0];
			$sql.= "AND p.fecha <= '".$ffin."' ";
		}	
		if($vto != ""){$sql.= "AND p.vence = '".$vto."' "; }	
		
		$sql.= "ORDER BY ".$campo." ".$orden." "; //echo $sql."<br>";  //exit;
				
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); 
		if($can > 0){$salida = sonRegistros($db,$res,$can,$accion); } 
		else{$salida = '<div class="cantidad rojo">SIN COINCIDENCIAS</div>'; }
	} // 
	
	if($accion == "listaApeCan"){
		if($apellido != ""){
			$sql = "SELECT c.id_usuario, c.apellido, c.nombre, c.cargo, c.categoria, 
					COUNT(p.id_prestamo) as canP 					
					FROM uni_clientes AS c 
					LEFT JOIN uni_prestamos AS p ON c.id_usuario = p.id_usuario 
					WHERE c.apellido LIKE '".$apellido."%' 
					GROUP BY c.id_usuario 
					ORDER BY c.apellido ASC ";
		}
		
		if($apellido === ""){		
			$sql = "SELECT p.id_prestamo, p.id_usuario, c.apellido, c.nombre, c.cargo, c.categoria, 
					COUNT(p.id_prestamo) as canP 				
					FROM uni_prestamos AS p 
					LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
					GROUP BY c.id_usuario 
					ORDER BY c.apellido ASC ";		
		
		}
		
		//echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); 
		if($can > 0){$salida = sonRegistros($db,$res,$can,$accion); }
		else{$salida = '<div class="cantidad rojo">SIN COINCIDENCIAS</div>'; }	
		
	}
	
		
	if($accion == "eligeC"){
		$sql = "SELECT c.* 
				FROM uni_clientes AS c 
				WHERE id_usuario LIKE '".$idC."' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); 
		
		if($can == 0){$salida = '<div class="cantidad">USUARIO CON ID: '.$idC.' INEXISTENTE</div>'; }		
		if($can == 1){$salida = sonRegistros($db,$res,$can,$accion); } //$can == 1							
		if($can > 1){$salida = '<div class="cantidad">Error al buscar usuario: más de un registro para idC: '.$idC.'</div>'; }
		
			
		$sql_p = "SELECT p.id_prestamo, p.id_usuario, p.fecha AS fecp, p.ip AS ipp, p.ra, p.vence, p.areclamar,
				  u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, u.tomo, u.revista, 
				  u.mm, u.ubicacion, u.tema_referencia AS tema, u.repetido, u.relaciona_a AS relaciona, 
				  u.observaciones, u.observacion, u.edicion, u.paginas, u.idR, u.web, 
				  COUNT(re.id_prestamo) AS canR 
				  FROM uni_prestamos AS p 
				  LEFT JOIN unidades AS u ON p.inventario = u.inventario 
				  LEFT JOIN uni_reclamos AS re ON p.id_prestamo = re.id_prestamo
				  WHERE u.pagina LIKE '0' 
				  AND p.id_usuario LIKE '".$idC."' ";				  
		$sql_p.= "GROUP BY p.id_prestamo ";
		$sql_p.= "ORDER BY p.fecha ASC"; //echo $sql_p; //exit;
		
		$res_p = $db->Execute($sql_p) or die("ERROR en: $sql_p." . $db->ErrorMsg());
		$can_p = $res_p->RecordCount(); //echo $can_p; exit;		
		if($can_p == 0){$salida.= '<div class="cantidad rojo">NO TIENE UNIDADES PRESTADAS</div>'; } 		
		if($can_p > 0){$salida.= sonRegistros($db,$res_p,$can_p,"prestados"); }
	} // $accion == "eligeC"


	
	if($accion == "buscaInvH"){
		$sql = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.editorial, u.aaaa,
				u.tomo, u.revista, u.mm, u.ubicacion, u.tema_referencia AS tema, 
				u.repetido, u.relaciona_a AS relaciona, u.observaciones, 
				u.observacion, u.edicion, u.paginas, u.idR, u.web, 
				p.id_prestamo, 
				COUNT(h.id_historico) AS cantH 
				FROM unidades AS u 
				LEFT JOIN uni_prestamos AS p ON u.inventario = p.inventario 
				LEFT JOIN uni_historicos AS h ON u.inventario = h.inventario 
				WHERE u.pagina LIKE '0' 
				AND u.inventario LIKE '".$inventario."' 
				GROUP BY u.inventario ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); 
		// echo $sql; exit;
		// echo $can; exit;
		if($can == 0){$salida = '<div class="cantidad">Inventario: '.$inventario.' Inexistente</div>'; }
		if($can == 1){			
			$idPr = $caH = "";
			if(isset($res->fields['id_prestamo'])){$idPr = $res->fields['id_prestamo']; } // return "id_prestamo: " .$id_prestamo; exit; 
			if(isset($res->fields['cantH'])){$caH = $res->fields['cantH']; }
			//$salida = '<div class="linea">&nbsp;</div>';
			//$salida.= '<div class="linea">&nbsp;</div>';
			$salida.= sonRegistros($db,$res,$can,$accion); 
			//echo "<br>id_prestamo: ".$idPr."<br>cantH: ".$caH."<br>";//exit;
			
			
			if($idPr > 0 OR $caH > 0){
				$sqlH = "SELECT '' AS id_historico, 
						 p.id_prestamo, p.id_usuario, p.fecha AS fecp, c.apellido, c.nombre, p.vence, 
						 '' AS fecd 
						 FROM uni_prestamos AS p 
						 LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
						 WHERE p.inventario LIKE '".$inventario."' 
						 UNION 
						 SELECT h.id_historico, 
						 h.id_prestamo, h.id_usuario, h.fecha AS fecp, c.apellido, c.nombre, '' AS vence, 
						 h.alta AS fecd 
						 FROM uni_historicos AS h 
						 LEFT JOIN uni_clientes AS c ON h.id_usuario = c.id_usuario 
						 WHERE h.inventario LIKE '".$inventario."' ";
				$sqlH.= "ORDER BY ".$campo." ".$orden." "; 
				//echo $sqlH; exit;
				$resH = $db->Execute($sqlH) or die("Error: $sqlH. " . $db->ErrorMsg());
				$canH = $resH->RecordCount(); 
				if($canH > 0){
						$salida.= '<div class="linea">&nbsp;</div>';
						$salida.= '<div class="row linea"><div class="c80"></div><div class="c20 der">Movimientos: '.$canH.'</div></div>';
						$salida.= '<table class="encabeza"><tbody><tr>
										<td width="2%" class="cen">&nbsp;</td>
										<td width="74%" class="izq">
										    <a 
											onclick="busquedas(\'\',\'\',\''.$inventario.'\',\'\',\'\',\'apellido\',\'ASC\',\''.$accion.'\')">
											<i class="fas fa-caret-square-up"></i></a>
											Usuario<a 
											onclick="busquedas(\'\',\'\',\''.$inventario.'\',\'\',\'\',\'apellido\',\'DESC\',\''.$accion.'\')">
											<i class="fas fa-caret-square-down"></i></a>
										</td>
										<td width="12%" class="cen">
										    <a 
											onclick="busquedas(\'\',\'\',\''.$inventario.'\',\'\',\'\',\'fecp\',\'ASC\',\''.$accion.'\')">
											<i class="fas fa-caret-square-up"></i></a>
											Prestado<a 
											onclick="busquedas(\'\',\'\',\''.$inventario.'\',\'\',\'\',\'fecp\',\'DESC\',\''.$accion.'\')">
											<i class="fas fa-caret-square-down"></i></a>
										</td>
										<td width="12%" class="cen">
										    <a 
											onclick="busquedas(\'\',\'\',\''.$inventario.'\',\'\',\'\',\'fecd\',\'ASC\',\''.$accion.'\')">
											<i class="fas fa-caret-square-up"></i></a>
											Devuelto<a 
											onclick="busquedas(\'\',\'\',\''.$inventario.'\',\'\',\'\',\'fecd\',\'DESC\',\''.$accion.'\')">
											<i class="fas fa-caret-square-down"></i></a>
										</td>
								  </tr></tbody></table>
								  <table id="esTabla"><tbody>';
						$salida.= sonRegistros($db,$resH,$canH,'porUnHi');
						$salida.= '</tbody></table>';
					
				} // $canH > 0
			}else{
				$salida.= '<div class="linea">&nbsp;</div>';
				$salida.= '<div class="linea rojo">UNIDAD SIN MOVIMIENTOS</div>';
			}
		} // $can == 1
		
	} // $accion == "buscaInvH"
	
	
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
			//$salida.= '<div class="row"><div class="c100">&nbsp;</div></div>';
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
					ORDER BY ".$campo." ".$orden." ";
			//echo $sqlH; //exit;
			$resH = $db->Execute($sqlH) or die("Error: $sqlH. " . $db->ErrorMsg());
			$canH = $resH->RecordCount(); 
			if($canH > 0){
				$salida.= '<div class="cantidad">Movimientos: '.$canH.'</div>';
				$salida.= '<table class="encabeza"><tbody><tr>
								<td width="2%" class="cen"><a><i class="fas fa-caret-square-down"></i></a></td>
								<td width="10%" class="cen">
									<a onclick="busquedas(\''.$idC.'\',\'\',\'\',\'\',\'\',\'inventario\',\'ASC\',\''.$accion.'\')">
									<i class="fas fa-caret-square-up"></i></a>
									Inv.
									<a onclick="busquedas(\''.$idC.'\',\'\',\'\',\'\',\'\',\'inventario\',\'DESC\',\''.$accion.'\')">
									<i class="fas fa-caret-square-down"></i></a>								
								</td>
								<td width="23%" class="izq">
									<i class="fas fa-caret-square-up deshabil"></i> Autor <i class="fas fa-caret-square-down deshabil"></i>
								</td>
								<td width="30%" class="izq">
									<i class="fas fa-caret-square-up deshabil"></i> Título <i class="fas fa-caret-square-down deshabil"></i>
								</td>
								<td width="9%" class="cen">
									<i class="fas fa-caret-square-up deshabil"></i> Ubi. <i class="fas fa-caret-square-down deshabil"></i>
								</td>
								<td width="12%" class="cen">								
									<a onclick="busquedas(\''.$idC.'\',\'\',\'\',\'\',\'\',\'fecp\',\'ASC\',\''.$accion.'\')">
									<i class="fas fa-caret-square-up"></i></a>
									Prestado
									<a onclick="busquedas(\''.$idC.'\',\'\',\'\',\'\',\'\',\'fecp\',\'DESC\',\''.$accion.'\')">
									<i class="fas fa-caret-square-down"></i></a>	
								</td>
								<td width="12%" class="cen">								
									<a onclick="busquedas(\''.$idC.'\',\'\',\'\',\'\',\'\',\'fecd\',\'ASC\',\''.$accion.'\')">
									<i class="fas fa-caret-square-up"></i></a>
									Devuelto
									<a onclick="busquedas(\''.$idC.'\',\'\',\'\',\'\',\'\',\'fecd\',\'DESC\',\''.$accion.'\')">
									<i class="fas fa-caret-square-down"></i></a>	
								</td>
								<td width="2%" class="cen" title="Reclamos">Rec.</td> 
						  </tr></tbody></table>
						  <table id="esTabla"><tbody>';
				$salida.= sonRegistros($db,$resH,$canH,$accion);
				$salida.= '</tbody></table>';
			}
		}//$can == 1

	} // $accion == "clienteH"
	echo utf8_encode($salida);
	
}




?>
