<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../adodb/adodb.inc.php"); 
//include("../../../adodb/tohtml.inc.php"); 
include('../../../../Connections/bibli.php');
//include('estructuras.php');
include('formatos.php');
include('ip.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;
?>
<?php
// ****************************************************************************************************************
// UNIDADES
// ****************************************************************************************************************

if($funcion=="buscarUn"){//inventario,ubicacion,autor,titulo,accion	
	$un = ""; //unidad
	$pr = ""; //prestado
	
	if($accion=="verEstado"){
		$sql = "SELECT V.inventario, V.id_ejemplar,
				E.tipo, E.tomo, E.revista, E.mes, E.titulo, 
				E.tema, E.autor, E.ubica, E.editorial, 
				E.aaaa, E.paginas, E.unidades, E.edicion, E.isbn, 
				E.invenMZ, E.ej_observaciones, E.ej_fealta, E.idR, 
				P.id_prestamo, P.fecha, P.prevista, P.ip, P.alta,
				uni_clientes.id_usuario, uni_clientes.apellido,
				uni_clientes.nombre, uni_clientes.tipodoc, uni_clientes.dni, 
				uni_clientes.cargo, uni_clientes.categoria, uni_clientes.dom_lab,
				uni_clientes.tel_lab, uni_clientes.mail_lab, uni_clientes.dom_part,
				uni_clientes.telf_part, uni_clientes.telm_part, uni_clientes.mail_part,
				uni_clientes.observaciones, uni_clientes.fealta
				FROM axo_ejemplares AS E 
				LEFT JOIN v_axo_inventarios AS V ON E.id_ejemplar = V.id_ejemplar 
				LEFT JOIN axo_prestamos AS P ON V.inventario = P.inventario 
				LEFT JOIN uni_clientes ON uni_clientes.id_usuario = P.id_usuario
				WHERE V.id_ejemplar IN (SELECT V.id_ejemplar FROM v_axo_inventarios AS V WHERE V.inventario LIKE '".$inventario."')
				ORDER BY V.inventario ASC ";
	}//$accion=="verEstado"
	/*
	if($accion=="verEstado"){
		$sql = "SELECT v_unidades.*, "; //OPTIMIZADA
		$sql.= "uni_prestamos.id_prestamo, uni_prestamos.fecha, uni_prestamos.ip, uni_prestamos.prevista, ";
		$sql.= "uni_clientes.* ";
		$sql.= "FROM v_unidades v_unidades ";
		$sql.= "LEFT JOIN uni_prestamos uni_prestamos ON v_unidades.inventario=uni_prestamos.inventario ";
		$sql.= "LEFT JOIN uni_clientes uni_clientes ON uni_prestamos.id_usuario = uni_clientes.id_usuario "; 
		if(isset($inventario) AND $inventario>0 AND $ubicacion==""){
			$sql.= "WHERE v_unidades.inventario LIKE '".$inventario."' "; }
		if(isset($ubicacion) AND $ubicacion!="" AND $inventario==""){
			$sql.= "WHERE v_unidades.ubicacion LIKE '".$ubicacion."' "; }
		if($inventario>0 AND $ubicacion!=""){
			$sql.= "WHERE v_unidades.inventario LIKE '".$inventario."' "; 
			$sql.= "AND v_unidades.ubicacion LIKE '".$ubicacion."' ";
		}//echo $sql; exit;
	}//($accion=="verEstado")
	*/
	if($accion=="habilitaDev"){
		if(!isset($inventario) OR $inventario<1){echo ""; exit;	}
		$sql = "SELECT v_unidades.*, uni_prestamos.id_prestamo, uni_prestamos.fecha, uni_clientes.* ";
		$sql.= "FROM v_unidades v_unidades ";
		$sql.= "LEFT JOIN uni_prestamos uni_prestamos ON v_unidades.inventario = uni_prestamos.inventario ";
		$sql.= "LEFT JOIN uni_clientes uni_clientes ON uni_prestamos.id_usuario = uni_clientes.id_usuario "; 
		$sql.= "WHERE v_unidades.inventario LIKE '".$inventario."' ";	//echo $sql; exit;
	}//($accion=="habilitaDev")
	//echo $sql."<br>";	exit;	
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount();//echo $can;	exit; //
	if($can>0){//inventario o ubicacion existente
		if($accion=="verEstado"){$un = armarUnPrUs($db,$res,$accion); }
		if($accion=="habilitaDev"){
			$idPr = $res->fields['id_prestamo'];
			$idUs = $res->fields['id_usuario'];
			$un = armarUnPrUs($db,$res,$accion); 
			if($idPr>0){	
				$sql2 = "SELECT * ";
				$sql2.= "FROM v_unidades v_unidades ";
				$sql2.= "JOIN uni_prestamos uni_prestamos ON v_unidades.inventario=uni_prestamos.inventario ";				
				$sql2.= "WHERE uni_prestamos.id_prestamo NOT LIKE '".$idPr."' ";
				$sql2.= "AND uni_prestamos.id_usuario LIKE '".$idUs."' "; 
				$sql2. "ORDER BY v_unidades.inventario ";//echo $sql2; exit;		
				$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
				$can2 = $res2->RecordCount(); 
				if($can2>0){
					$un.= '<div class="fondo">El Usuario Debe '.$can2.' Unidades M&aacute;s</div>';					
					$un.= armarUnPrUs($db,$res2,$accion);
				}else{
					$un.= '<div class="fondo">El Usuario No Debe Otras Unidades.</div>';		
				}				
			}
		}//($accion=="habilitaDev")
	
	
	
	
	}//$can>0
	
	echo $can."@@".$un;
	
}

// ****************************************************************************************************************
// USUARIOS
// ****************************************************************************************************************

if($funcion=="buscarUs"){
	//parametros = id_usuario, apellido, nombre, dni, accion
	$u = ""; //usuario
	$can = 0;	
	if($accion=="paraPrestar" OR $accion=="listarDevolver" OR $accion=="neoA"){
		$sql = "SELECT * FROM uni_clientes WHERE apellido LIKE '".$apellido."%' "; //OPTIMIZADA		
		if(isset($nombre) AND $nombre!=""){
			$sql.= "AND nombre LIKE '".$nombre."%' "; //OPTIMIZADA		
		}
		
		if($accion=="paraPrestar"){$sql.="AND categoria NOT LIKE 'I' ";} //I=invisible como la Angélica  Correa
	}
	
	if($accion=="neoD"){
		$sql = "SELECT * FROM uni_clientes WHERE dni LIKE '".$dni."%' "; //OPTIMIZADA		
	}
	if($accion=="deudores"){
		$sql = "SELECT *, COUNT(*) AS total "; //OPTIMIZADA
		$sql.= "FROM uni_prestamos uni_prestamos ";
		$sql.= "JOIN uni_clientes uni_clientes ON uni_prestamos.id_usuario = uni_clientes.id_usuario ";		
		if(isset($apellido) AND $apellido !=""){
			$sql.= "AND apellido LIKE '".$apellido."%' "; }
		$sql.= "GROUP BY uni_prestamos.id_usuario ";
		$sql.= "ORDER BY apellido";
		//echo $sql; exit;
	}//($accion=="deudores")
	
	if($accion=="historial"){
		$sql = "SELECT * FROM uni_clientes WHERE id_usuario IN ("; //OPTIMIZADA
		$sql.= "SELECT DISTINCT uni_clientes.id_usuario FROM uni_clientes) ";
		if(isset($apellido)){$sql.= "AND uni_clientes.apellido LIKE '".$apellido."%' "; }
		$sql.= "ORDER BY uni_clientes.apellido "; //echo $sql; exit;
	}//($accion=="historial")

	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){$u = armarUsuarios($db,$res,$accion); }
	/*if($can==0){
		if($accion=="paraPrestar"){
			$u = '<div class="lista"><a onclick="cargarUs()">';
			$u.= '<img src="images/persona22.gif"> Cargar Nuevo Usuario';			
			$u.= '</a></div>';	
		}
	}//$can==0*/
	$db->Close();
	echo $can."@@".$u;
}



// ****************************************************************************************************************
// PRESTAMOS
// ****************************************************************************************************************

if($funcion=="prestar"){
	$si=""; $no=""; $idsP="";
	$ip = getRealIpAddr();
	if($ip==""){header("Location: www2.jus.mendoza.gov.ar"); exit; }
	
	
// $Inventario: string con los número de inventario separados por comas
	$Invs = explode(",",$Inventario);
	for($i=0;$i<count($Invs);$i++){
		$inventario = $Invs[$i];
		$alta = date('YmdHis');	
		$sql = "INSERT INTO axo_prestamos (id_usuario,fecha,inventario,alta,ip) ";
		$sql.= "VALUES('$id_usuario','$fecha','$inventario','$alta','$ip') "; //echo $sql."<br>";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		if($afe==1){
			if($si==""){$si=$inventario; }
			else{$si.= ",".$inventario; }
			//Consultar id_prestamos por si hay que armar la boleta
			$sql = "SELECT id_prestamo FROM axo_prestamos ";
			$sql.= "WHERE id_prestamo = (SELECT MAX(id_prestamo) FROM axo_prestamos) ";
			$sql.= "AND inventario LIKE '".$inventario."' ";
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());  
			//if($res->RecordCount()>0){
				$id_prestamo = $res->fields['id_prestamo']; //echo $id_prestamo;
				if($idsP==""){$idsP=$id_prestamo; }
				else{$idsP.= ",".$id_prestamo; }
			//}
		}else{
			if($no==""){$no=$inventario; }
			else{$no.= ",".$inventario; }
		}
	}//for	
	$db->Close();
	echo $si."@@".$no."@@".$idsP;	
}



?>