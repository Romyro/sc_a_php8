<?php error_reporting(E_ALL);
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
//include('estructuras.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}//exit;
?>
<?php

if($funcion=="buscarUI"){
	$UI = "";
	//procesar(mfn,inv,aut,tit,edit,aaaa,tom,rev,ubi,temR,pag,obss, repetido,relaciona,pags,obs,edicion,isbn,origen,valor,accion)
	$sql = "SELECT * FROM unidades ";
	if($mfn>0){$sql.= "WHERE unidades.mfn LIKE '".$mfn."' "; }
	if($inv>0){$sql.= "WHERE unidades.inventario LIKE '".$inv."' "; }
	$sql.= "ORDER BY unidades.pagina ";
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){
		$UI = armarUI($db,$res,$accion); 
	}	
	echo $UI;
}


?>
<?php

function armarUI($db,$re,$accion){
//(mfn,inv,aut,tit,edit,aaaa,tom,rev,ubi,temR,pag,obss,
//repetido,relaciona,pags,obs,edicion,isbn,origen,valor,accion)
	while(!$re->EOF){	
		// Datos tabla unidades
		if(isset($re->fields['mfn'])){$mfn = $re->fields['mfn']; }		
		if(isset($re->fields['inventario'])){$inv = $re->fields['inventario']; }	
		if(isset($re->fields['autor'])){$aut = $re->fields['autor']; }	
		if(isset($re->fields['titulo'])){$tit = $re->fields['titulo']; }							
		
		$re->MoveNext();			
	}//while(!$re->EOF)		

}




/*
if($funcion=="buscarRango"){
	$sql = "SELECT * ";
	$sql.= "FROM v_unidades v_unidades, uni_prestamos uni_prestamos, uni_clientes uni_clientes ";
	$sql.= "WHERE uni_prestamos.id_usuario = uni_clientes.id_usuario ";
	$sql.= "AND uni_prestamos.inventario = v_unidades.inventario ";	
	$sql.= "AND uni_prestamos.fecha >= '".$ini."' ";
	$sql.= "AND uni_prestamos.fecha <= '".$fin."' ";
	$sql.= "ORDER BY uni_prestamos.fecha ";	
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){
		$d = armarUnPrUs($db,$res,$accion); echo $d;
	}	
}

if($funcion=="buscarHis"){
	//parametros = id_historico, id_usuario, inventario, accion
	$hi=""; //historico
	$ac=""; //actual
	$us=""; //usuario
	$un=""; //unidad
	
	if(isset($id_usuario) AND $id_usuario>0){
		//Buscar Usuario
		$sql = "SELECT * FROM uni_clientes WHERE id_usuario LIKE '".$id_usuario."' ";		
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;		
		if($can>0){$us = armarUsuarios($db,$res,"porUs"); }//estructuras.php
		//echo $us; exit;
	}
	
	if(isset($inventario) AND $inventario > 0){
		//Buscar Unidad
		$sql = "SELECT * FROM v_unidades WHERE inventario LIKE '".$inventario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;
		if($can>0){$un = armarUnidades($db,$res,"porUn"); }//estructuras.php
		//echo $un; exit;
	}
		
	if(isset($id_usuario) AND $id_usuario>0 AND isset($inventario) AND $inventario>0){
		//Buscar unidad y usuario en historico
		$sql = "SELECT * FROM uni_historicos WHERE id_usuario LIKE '".$id_usuario."' ";		
		$sql.= "AND inventario LIKE '".$inventario."' ";	
		$sql.= "ORDER BY fecha ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;		
		if($can>=0){$hi = armarHistoricos($db,$res,"hUsUn"); }
		//Buscar unidad y usuario en actual
		$sql = "SELECT * FROM uni_prestamos WHERE id_usuario LIKE '".$id_usuario."' ";		
		$sql.= "AND inventario LIKE '".$inventario."' ";	
		$sql.= "ORDER BY fecha ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;		
		if($can>=0){$ac = armarHistoricos($db,$res,"aUsUn"); }				
		echo $us.$un.$hi.$ac;
	}//(isset($id_usuario) AND $id_usuario>0 AND isset($inventario) AND $inventario>0)
		
	if(isset($id_usuario) AND $id_usuario>0 AND isset($inventario) AND ($inventario==0 OR $inventario=="")){
		//Buscar las unidades que ha solicitado y devuelto el usuario.
		$sql = "SELECT uni_historicos.id_historico, uni_historicos.id_prestamo, uni_historicos.id_usuario, ";
		$sql.= "uni_historicos.inventario, uni_historicos.fecha, uni_historicos.alta, ";
		$sql.= "v_unidades.mfn, v_unidades.autor, v_unidades.titulo, v_unidades.aaaa, ";
		$sql.= "v_unidades.repetido, v_unidades.relaciona_a, v_unidades.tomo ";
		$sql.= "FROM uni_historicos, v_unidades ";
		$sql.= "WHERE uni_historicos.inventario = v_unidades.inventario ";		
		$sql.= "AND uni_historicos.id_usuario LIKE '".$id_usuario."' ";
		$sql.= "ORDER BY uni_historicos.fecha "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;		
		$hi = armarHistoricos($db,$res,"hUn");
		
		//Buscar las unidades que ha solicitado y NO ha devuelto el usuario.
		$sql = "SELECT uni_prestamos.id_prestamo, uni_prestamos.id_usuario, ";
		$sql.= "uni_prestamos.inventario, uni_prestamos.fecha,  ";
		$sql.= "v_unidades.mfn, v_unidades.autor, v_unidades.titulo, ";
		$sql.= "v_unidades.repetido, v_unidades.relaciona_a ";
		$sql.= "FROM uni_prestamos, v_unidades ";
		$sql.= "WHERE uni_prestamos.inventario = v_unidades.inventario ";
		$sql.= "AND uni_prestamos.id_usuario LIKE '".$id_usuario."' ";
		$sql.= "ORDER BY uni_prestamos.fecha "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;		
		$ac = armarHistoricos($db,$res,"aUn");		
		echo $us.$hi.$ac;
	}//(isset($id_usuario) AND $id_usuario>0 AND isset($inventario) AND ($inventario==0 OR $inventario=="")){
	
	if(isset($inventario) AND $inventario > 0 AND isset($id_usuario) AND $id_usuario==""){
		//Buscar los usuario que han solicitado y devuelto la unidad
		$sql = "SELECT uni_historicos.id_historico, uni_historicos.id_prestamo, uni_historicos.id_usuario, ";
		$sql.= "uni_historicos.inventario, uni_historicos.fecha, uni_historicos.alta, ";
		$sql.= "uni_clientes.apellido, uni_clientes.nombre, uni_clientes.dom_lab, ";
		$sql.= "uni_clientes.tel_lab, uni_clientes.mail_lab ";
		$sql.= "FROM uni_historicos, uni_clientes ";
		$sql.= "WHERE uni_historicos.id_usuario = uni_clientes.id_usuario ";		
		$sql.= "AND uni_historicos.inventario LIKE '".$inventario."' ";
		$sql.= "ORDER BY uni_historicos.fecha "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;		
		$hi = armarHistoricos($db,$res,"hUs");
				
		//Buscar los usuario que han solicitado y NO han devuelto la unidad
		$sql = "SELECT uni_prestamos.id_prestamo, uni_prestamos.id_usuario, ";
		$sql.= "uni_prestamos.inventario, uni_prestamos.fecha, ";
		$sql.= "uni_clientes.apellido, uni_clientes.nombre, uni_clientes.dom_lab, ";
		$sql.= "uni_clientes.tel_lab, uni_clientes.mail_lab ";
		$sql.= "FROM uni_prestamos, uni_clientes ";
		$sql.= "WHERE uni_prestamos.id_usuario = uni_clientes.id_usuario ";		
		$sql.= "AND uni_prestamos.inventario LIKE '".$inventario."' ";
		$sql.= "ORDER BY uni_prestamos.fecha "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;		
		$ac = armarHistoricos($db,$res,"aUs");				
		echo $un.$hi.$ac;
	}//(isset($id_usuario) AND $id_usuario>0 AND isset($inventario) AND ($inventario==0 OR $inventario=="")){	
	$db->Close();
}


if($funcion=="buscarUn"){//inventario,ubicacion,autor,titulo,accion	
	$un = ""; //unidad
	$pr = ""; //prestado
	
	if($accion=="verEstado"){
		$sql = "SELECT v_unidades.*, unidades.revista AS subrevista, "; //OPTIMIZADA
		$sql.= "uni_prestamos.id_prestamo, uni_prestamos.fecha, ";
		$sql.= "uni_clientes.* ";
		$sql.= "FROM v_unidades v_unidades ";
		$sql.= "LEFT JOIN unidades unidades ON v_unidades.inventario = unidades.inventario ";
		$sql.= "LEFT JOIN uni_prestamos uni_prestamos ON unidades.revista=uni_prestamos.revista ";
		$sql.= "LEFT JOIN uni_clientes uni_clientes ON uni_prestamos.id_usuario = uni_clientes.id_usuario "; 
		if(isset($inventario) AND $inventario>0 AND $ubicacion==""){
			$sql.= "WHERE v_unidades.inventario LIKE '".$inventario."' "; }
		if(isset($ubicacion) AND $ubicacion!="" AND $inventario==""){
			$sql.= "WHERE v_unidades.ubicacion LIKE '".$ubicacion."' "; }
		if($inventario>0 AND $ubicacion!=""){
			$sql.= "WHERE v_unidades.inventario LIKE '".$inventario."' "; 
			$sql.= "AND v_unidades.ubicacion LIKE '".$ubicacion."' ";
		}
		$sql.= "AND unidades.revista > 0 ";
		$sql.= "GROUP BY unidades.revista ";
	}//($accion=="verEstado")
	
	if($accion=="habilitaDev"){
		if(!isset($inventario) OR $inventario<1){echo ""; exit;	}
		$sql = "SELECT v_unidades.*, uni_prestamos.id_prestamo, ";
		$sql.= "uni_prestamos.fecha, uni_prestamos.revista AS subrevista, uni_clientes.* ";
		$sql.= "FROM v_unidades v_unidades ";
		$sql.= "LEFT JOIN uni_prestamos uni_prestamos ON v_unidades.inventario = uni_prestamos.inventario ";
		$sql.= "LEFT JOIN uni_clientes uni_clientes ON uni_prestamos.id_usuario = uni_clientes.id_usuario "; 
		$sql.= "WHERE v_unidades.inventario LIKE '".$inventario."' ";	//echo $sql; exit;
	}//($accion=="habilitaDev")
	//echo $sql."<br>";	exit;	
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can;	exit;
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
				$sql2. "ORDER BY v_unidades.inventario "; //echo $sql2; exit;		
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
	
	echo $un;
	
}

if($funcion=="buscarUs"){
	//parametros = id_usuario, apellido, nombre, dni, accion
	$u = ""; //usuario
	$can = 0;	
	if($accion=="paraPrestar" OR $accion=="listarDevolver" OR $accion=="neoA"){
		$sql = "SELECT * FROM uni_clientes WHERE apellido LIKE '".$apellido."%' "; //OPTIMIZADA		
		if(isset($nombre) AND $nombre!=""){
			$sql.= "AND nombre LIKE '".$nombre."%' "; //OPTIMIZADA		
		}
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
	if($can==0){
		if($accion=="paraPrestar"){
			$u = '<div class="lista"><a onclick="cargarUs()">';
			$u.= '<img src="images/persona22.gif"> Cargar Nuevo Usuario';			
			$u.= '</a></div>';	
		}
	}//$can==0
	$db->Close();
	echo $u;
}

if($funcion=="buscarPr"){//echo $accion; exit;
	//parametros = id_prestamo, id_usuario, fecha, inventario, accion
	$can = 0; 
	$un = ""; //unidades
	$us = ""; //usuarios
	
	if($accion=="porFec"){
		$sql = "SELECT * "; //OPTIMIZADA
		$sql.= "FROM v_unidades v_unidades, uni_prestamos uni_prestamos, uni_clientes uni_clientes ";
		$sql.= "WHERE v_unidades.inventario = uni_prestamos.inventario ";
		$sql.= "AND uni_prestamos.id_usuario = uni_clientes.id_usuario ";
		$sql.= "AND uni_prestamos.fecha = '".$fecha."' ";
		$sql.= "ORDER BY uni_clientes.apellido ";
		//echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;
		if($can>0){$d = armarUnPrUs($db,$res,$accion); echo $d; }	
	}//$accion=="porFec"
	
	if($accion=="todos"){
		$sql = "SELECT * "; //OPTIMIZADA
		$sql.= "FROM v_unidades v_unidades, uni_prestamos uni_prestamos, uni_clientes uni_clientes ";
		$sql.= "WHERE uni_prestamos.id_usuario = uni_clientes.id_usuario ";
		$sql.= "AND uni_prestamos.inventario = v_unidades.inventario ";		
		$sql.= "ORDER BY uni_prestamos.fecha ";	
		//echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;
		if($can>0){
			 $d = armarUnPrUs($db,$res,$accion); echo $d;
		}	
	}
	 //ESTOY EN ESTA 
	if($accion=="porUs" OR $accion=="paraDevolver"){
		$sql = "SELECT v_unidades.*, uni_prestamos.revista AS subrevista ";
		$sql.= "FROM v_unidades v_unidades "; //OPTIMIZADA
		$sql.= "JOIN uni_prestamos uni_prestamos ON v_unidades.inventario = uni_prestamos.inventario ";
		$sql.= "WHERE uni_prestamos.id_usuario LIKE '".$id_usuario."' "; 
		$sql.= "ORDER BY uni_prestamos.inventario "; 
		echo $sql; exit;		
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can;
		if($can>0){
			if($accion=="porUs"){$un = armarUniPres($db,$res,$accion); }//estructuras
			if($accion=="paraDevolver"){$un = armarUnPrUs($db,$res,$accion); }
			$sql2 = "SELECT * FROM uni_clientes WHERE id_usuario LIKE '".$id_usuario."' ";
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
			if($res2->RecordCount()>0){
				$us = armarUsuarios($db,$res2,$accion);			
			}
			echo $us.$un;
		}else{echo '<div class="fondo">No tiene libros prestados.</div>'; }//($can>0)
	}//($accion=="porUs")	
}
*/
?>

