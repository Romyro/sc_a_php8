<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>

<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;
?>

<?php


if($funcion=="parche"){
	$sql = "SELECT
b.id_mza,
b.fecha,
b.caratula,
c.fecha AS bol2,
c.numero AS fec2,
c.legajo AS exp2,
c.caratula AS car2
FROM
bb_mza AS b
INNER JOIN bol_Mza AS c ON b.caratula = c.caratula ";
	$re = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
	$can = $re->RecordCount(); echo $can."<BR>"; //exit;
	if($can==0){return; }
	$i=0;
	while(!$re->EOF){
		$idM = $car = $fe2 = ""; $f="";
		if(isset($re->fields['id_mza'])){$idM = $re->fields['id_mza']; }
		if(isset($re->fields['car'])){$car = $re->fields['caratula']; }
		if(isset($re->fields['fec2'])){
		
			$fe2 = $re->fields['fec2']; //echo $fe2."<br>"; //exit;
		
			$f = explode("/", $fe2); //print_r($f); //exit;
			$ff = $f[2].$f[1].$f[0]; //exit;
			//echo "<br>".$ff."<br>"; //exit;
				
			$sql2 = "UPDATE bb_mza SET fecha = '".$ff."' WHERE id_mza LIKE '".$idM."' ";
			//echo "<br>".$sql2; exit;
			$re2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());	
			$afe = $db->Affected_Rows();
			$i = $i + $afe;	
		}
		$re->MoveNext();
	} // while
	echo $i; exit;
}


//
// FUNCIONES RESPECTO A  JURISPRNDENCIA
//
if($funcion=="buscarJ"){//buscar si el expte existe en Jurisprudencia
	$ju = "";
	
	if($accion=="sumariosJ"){//acción, trib, fal
		$sql = "SELECT s.sumario, s.materia, s.voces, s.texto ";
		$sql.= "FROM ";
		if($trib=="SC"){$sql.= "sc_sumarios AS s "; }
		if($trib=="CC" OR $trib=="CT" OR $trib=="CF"){$sql.= "cc_sumarios AS s "; }		
		$sql.= "WHERE s.fallo LIKE '".$fal."' ";
		
	} // $accion=="sumariosJ"
	
	
	if($accion=="buscarJ"){
		// circ; trib; sede; expte; 
		$sql = "SELECT f.id, f.fallo, f.fecha, f.expediente, f.actor, f.circunscripcion, f.instancia, f.web, ";
		if($trib=="SC"){$sql.= "f.sala, "; }
		$sql.= "s.sumario, s.materia, s.voces, s.texto ";
		
		if($trib=="SC"){$sql.= "FROM sc_fallos AS f LEFT JOIN sc_sumarios AS s "; }
		if($trib=="CC" OR $trib=="CT" OR $trib=="CF"){$sql.= "FROM cc_fallos AS f LEFT JOIN cc_sumarios AS s "; }
		$sql.= "ON f.fallo = s.fallo ";	
		$sql.= "WHERE f.expediente LIKE '".$expte."' ";
		if($trib=="CC" OR $trib=="CT" OR $trib=="CF"){
			$sql.= "AND f.instancia LIKE '".$trib.$sede."' "; 
			if($circ!="1"){$sql.= "AND f.circunscripcion LIKE '".$circ."' "; }
		}
		
		if($trib=="JT"){
			$sql = "SELECT f.id_fallo AS fallo, f.fecha, f.numero AS expediente, ";
			$sql.= "f.caratula AS actor, f.juez, f.instancia, f.circunscripcion, ";
			$sql.= "f.materia, f.voces, f.web ";
			$sql.= "FROM jc_fallos AS f ";
			$sql.= "WHERE f.numero LIKE '".$expte."' ";
		}

		//$sql.= "ORDER BY f.fecha DESC ";  
	} // accion == buscarJ			
	//echo "<br>".$sql; exit;
	
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
	//echo "<br>".$accion; //exit;
	if($can>0){$ju = armarJ($db,$res,$accion); }

	echo utf8_encode($ju); 
	exit;
	
}


//
// FUNCIONES RESPECTO A BOLETÍN
//

if($funcion=="buscarB"){
	// accion id_Mza, tipo fecha caratula fecha2 origen circ trib sede torigen voces enlace titulo autor texto, 
	$salida = "";
	if($fecha!=""){
		$fe_aux = $fecha;
		$D = explode("/",$fecha);
		$fecha = $D[2].$D[1].$D[0];
	}
	$sql = "";
	$can=0; 
	
	if($accion=="paraEditar" OR $accion=="paraVer" OR $accion=="email" OR $accion=="paraBorrar"){
		$sql = "(SELECT * FROM bb_mza WHERE boletin = $fecha AND trib LIKE 'SC') ";
		$sql.= "UNION ";
		$sql.= "(SELECT * FROM bb_mza WHERE boletin = $fecha AND trib NOT LIKE 'SC') ";
		$sql.= "ORDER BY tipo ASC, instancia DESC, circ ASC, trib ASC, sede ASC "; 
	} // $accion=="editar"
	
	if($accion=="editar"){$sql = "SELECT * FROM bb_mza WHERE id_Mza = ".$id_Mza; } // $accion=="editar"

	//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
	$can = $res->RecordCount();	
	if($can>0){
		$salida = registros($db,$res,$accion,$can); 	//mendoza_formato.php		
		if($accion=="email"){
			include("mendoza_correo.php");
			$e_titulo = "BOLETIN ESPECIAL DE MENDOZA: ".$fe_aux;
			$salida = enviarEspecial($salida,$e_titulo);
		}
	}else{$salida.= '<div class="msg">SIN COINCIDENCIAS</div>';} // $can>0	
	
	echo utf8_encode($salida);
}

if($funcion=="grabarB"){
	// idM accion tipo fecha caratula fecha2 origen circ trib sede torigen voces enlace titulo autor texto expte otT observa, editorial, cita, edi_fe
	
	$D = explode("/",$fecha);
	$fecha = $D[2].$D[1].$D[0];
	
	$salida = ""; 
	$alta = date('Y-m-d  h:i:s');
	$fe = $fecha;
	
	if($editorial=="0"){$editorial=""; }
	if($editorial!=""){$tipo = $tipo."E"; } // E: editorial
	
	if($edi_fe!=""){
		$D = explode("/",$edi_fe);
		$edi_fe = $D[2].$D[1].$D[0];
	}
	
	
	$instancia = "0"; // JUZGADOS DE PRIMERA INSTANCIA EN GENERAL
	
	if($trib=="SC"){$instancia=103;}
	if($trib=="CC"){$instancia=102;}
	if($trib=="CF"){$instancia=102;}	
	if($trib=="CT"){$instancia=102;}
	
	if($trib=="GC"){$instancia=101;}
	if($trib=="GT"){$instancia=101;} // Gestión Tributaria
	if($trib=="JT"){$instancia=101;} // JUZGADO Tributario
	
	if($trib=="OT"){$torigen = $otT; }
	
	$sql = "INSERT INTO bb_mza (boletin, tipo, fecha, ";
	$sql.= "expediente, caratula, voces, ";
	$sql.= "circ, trib, sede, torigen, instancia, ";
	$sql.= "enlace, titulo, autor, editorial, ";
	$sql.= "edi_fe, edi_cita, observa, texto, ";
	$sql.= "alta, ip) ";
	$sql.= "VALUES('$fe', '$tipo', '$fecha2', '$expte', '$caratula', '$voces', '$circ', '$trib', '$sede', '$torigen', '$instancia', '$enlace', '$titulo', '$autor', '$editorial', '$edi_fe', '$cita', '$observa', '$texto', '$alta', '$ip') "; 	
	
	//echo utf8_encode($sql); exit;
	
	
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$afe = $db->Affected_Rows();
	if($afe==1){
		$sql = "SELECT * FROM bb_mza ";
		$sql.= "WHERE id_mza = (";
		$sql.= "SELECT MAX(id_mza) FROM bb_mza ";
		$sql.= ") ";	
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
		$can = $res->RecordCount();	
		if($can>0){		
			$salida.= registros($db,$res,$accion,$can); //mendoza_formato.php
		}else{$salida.= '<div class="item">ERROR AL CONSULTAR NUEVO REGISTRO</div>'; } // $can>0		
	}else{$salida.= '<div class="item">ERROR AL GRABAR</div>'; }// $afe==1
			
	echo utf8_encode($afe."@@".$can."@@".$salida); exit;
}	
	

if($funcion=="modificarB"){
	// accion idM tipo fecha caratula fecha2 origen circ trib sede torigen voces enlace titulo autor, observa, editorial, cita, edi_fe
	
	$D = explode("/",$fecha);
	$fecha = $D[2].$D[1].$D[0];
	
	
	$salida = ""; 
	$alta = date('Y-m-d  h:i:s');
	$fe = $fecha;
	if($editorial == "0"){$editorial=""; }
	if($editorial!=""){$tipo = $tipo."E"; } // E: editorial
	if($edi_fe!=""){
		$D = explode("/",$edi_fe);
		$edi_fe = $D[2].$D[1].$D[0];
	}
	
	$instancia = "0";
	if($trib=="SC"){$instancia=103;}
	if($trib=="CC"){$instancia=102;}
	if($trib=="CF"){$instancia=102;}	
	if($trib=="CT"){$instancia=102;}
	
	if($trib=="GC"){$instancia=101;}
	if($trib=="GT"){$instancia=101;} // Gestión Tributaria
	if($trib=="JT"){$instancia=101;} // JUZGADO Tributario
	if($trib=="OT"){$torigen = $otT; }
	$modifica =  date('Y-m-d  h:i:s');
	
	$sql = "UPDATE bb_mza SET 
			boletin = '$fecha',
			tipo = '$tipo',
			fecha = '$fecha2',
			expediente = '$expte',
			caratula = '$caratula',
			voces = '$voces',
			circ = '$circ',
			trib = '$trib',
			sede = '$sede',
			torigen = '$torigen',
			instancia = '$instancia',
			enlace = '$enlace',
			titulo = '$titulo',
			autor = '$autor',
			editorial = '$editorial',
			edi_fe = '$edi_fe',
			edi_cita = '$cita',
			observa = '$observa',
			texto = '$texto',
			modifica = '$modifica',
			ip = '$ip' ";
	$sql.= "WHERE id_mza = '$idM'";	//echo $sql; exit;

	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$afe = $db->Affected_Rows();
	if($afe==1){
		$sql = "SELECT * FROM bb_mza ";
		$sql.= "WHERE id_mza LIKE '".$idM."' ";
			
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
		$can = $res->RecordCount();	
		if($can>0){		
			$salida.= registros($db,$res,$accion,$can); //mendoza_formato.php
		}else{$salida.= '<div class="item">ERROR AL CONSULTAR NUEVO REGISTRO</div>'; } // $can>0		
	}else{$salida.= '<div class="item">ERROR AL MODIFICAR</div>'; }// $afe==1
			
	echo utf8_encode($afe."@@".$can."@@".$salida); exit;
}	

	
if($funcion=="eliminarB"){
	$salida = ""; $afe = $can = 0; 
	$sql = "DELETE FROM bb_mza WHERE id_mza = '".$idM."'"; //echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$afe = $db->Affected_Rows();
	if($afe==1){
		$salida = '<div class="msg">Eliminaci&oacute;n Exitosa</div>';
	}else{
		$sql = "SELECT * FROM bb_mza WHERE id_mza LIKE '".$idM."' ";			
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
		$can = $res->RecordCount();		
		if($can>0){
			$salida.= registros($db,$res,$accion,$can); 
		}else{$salida.= '<div class="item">ERROR AL ELIMINAR</div>';}
	}//$afe==1
	
	echo utf8_encode($afe."@@".$can."@@".$salida); exit;
}

if($funcion=="listarB"){
	$salida = ""; $can=0;
	$sql = "SELECT * FROM bb_mza WHERE tipo LIKE 'F' ";	
	if($campo=="trib"){
		$sql.= "ORDER BY ".$campo." ".$orden." ";	
		$sql.= ", sede ".$orden. " ";
	}else{
		$sql.= "ORDER BY ".$campo." ".$orden." ";	
	}
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
	$can = $res->RecordCount();		
	if($can>0){
		$salida = registros($db,$res,"listarF",$can); //listarF = Listar Fallos
	}
	echo utf8_encode($salida); 
	
}




if($funcion=="filtrarB"){
	//ddB mmB aaB ddR mmR aaR cir tri sed car
	
	$car = trim($car);
	
	
	$salida = ""; $can=0;
	
	$sql = "SELECT * FROM bb_mza AS b ";
	$sql.= "WHERE tipo LIKE 'F' ";
	
	if($ddB!="T"){$sql.= "AND DAY(b.fecha) LIKE '".$ddB."' "; }
	if($mmB!="T"){$sql.= "AND MONTH(b.fecha) LIKE '".$mmB."' "; }
	if($aaB!="T"){$sql.= "AND YEAR(b.fecha) LIKE '".$aaB."' "; }
	
	
	if($ddR!="T"){$sql.= "AND DAY(b.numero) LIKE '".$ddR."' "; }
	if($mmR!="T"){$sql.= "AND MONTH(b.numero) LIKE '".$mmR."' "; }
	if($aaR!="T"){$sql.= "AND YEAR(b.numero) LIKE '".$aaR."' "; }
	
	if($cir!="T"){$sql.= "AND b.circ LIKE '".$cir."' "; }
	if($tri!="T"){$sql.= "AND b.trib LIKE '".$tri."' "; }
	if($sed!="T"){$sql.= "AND b.sed LIKE '".$sed."' "; }
	if($car!=""){$sql.= "AND b.caratula LIKE '%".$car."%' "; }	
	//echo $sql;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
	$can = $res->RecordCount();		
	if($can>0){
		$salida = registros($db,$res,"filtrarF",$can); //listarF = Listar Fallos
	}
	echo utf8_encode($salida); 
}/**/
?>