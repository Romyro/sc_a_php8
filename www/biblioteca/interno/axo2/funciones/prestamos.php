<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('estructuras.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;
?>
<?php
// ******************************************************************************	
//** UNIDADES
// ******************************************************************************	
if($funcion=="buscarUn"){
	//Parametros javascript buscarUn(accion,tipo,campo,dato,fila,contador)
	//Posibles valores de $tipo: "all", "libro", "revista"
	//Posibles Valores de $accion: "verEstado"
	$u=""; //unidad
	
	//** $accion = "verEstado" 
	//******************************
	if($accion=="verEstado"){
		// BUSCAR unidad		
		$sql = "SELECT * FROM axo_ejemplares ";
		$sql.= "WHERE axo_ejemplares.id_ejemplar = ";
		$sql.= "(SELECT axo_ejemplares.id_ejemplar AS idE FROM axo_ejemplares ";
		if($campo=="inventario"){ $sql.= "WHERE axo_ejemplares.inventario LIKE '".$dato."' "; }
		if($campo=="ubicacion"){ $sql.= "WHERE axo_ejemplares.ubica LIKE '".$dato."' "; }
		$sql.= " UNION ";
		$sql.= "SELECT axo_unidades.id_ejemplar AS idE FROM axo_unidades ";
		if($campo=="inventario"){$sql.= "WHERE axo_unidades.inventario LIKE '".$dato."' "; }
		if($campo=="ubicacion"){$sql.= "WHERE axo_unidades.ubicacion LIKE '".$dato."' "; }
		$sql.= ")"; 
		//echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;		
		if($can==1){
			$inventario = $res->fields['inventario'];
			$ue = armarUn($db,$res,$accion); //$unidad@@$enlace;
			$U = explode("@@", $ue);
			$u = $U[0];
			$enlace = $U[1];
			
			//Ver si está prestado
			$sql = "SELECT * FROM axo_prestamos, axo_clientes ";
			$sql.= "WHERE axo_prestamos.id_usuario = axo_clientes.id_usuario ";
			$sql.= "AND axo_prestamos.inventario LIKE '".$inventario."' "; //echo $sql; exit;
			$res2 = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can; exit;	
			if($can2==1){$u.= armarPr($db,$res2,$accion); }
			if($can2==0){$u.= $enlace; }
			
		}else{
		}//($can==1)
	
	}//($accion=="verEstado")
	echo $u; exit; 
}	
/*
function duplicados($db,$idE,$uns,$accion){//$uns=$unidades
	$duplicados =""; $dup = "";
	$duplicados.= '<div class="renglon">';
	$duplicados.= '<label>Existen '.$uns.' ejemplares</label></div>'; 
	
	$sD = "SELECT axo_ejemplares.tipo, axo_ejemplares.tomo,
			   axo_ejemplares.revista, axo_ejemplares.aaaa, 
			   axo_ejemplares.paginas, axo_unidades.id_unidad,
			   axo_unidades.inventario, axo_unidades.ubicacion, axo_unidades.estado, 	
			   axo_unidades.observa, axo_unidades.edicion
			   FROM axo_ejemplares
			   LEFT JOIN axo_unidades  ON axo_ejemplares.id_ejemplar = axo_unidades.id_ejemplar
			   WHERE axo_ejemplares.id_ejemplar LIKE '".$idE."' ";
	$sD.= "ORDER BY axo_unidades.inventario "; //echo $sD; exit;
	$rD = $db->Execute($sD) or die("ERROR en: $sD." . $db->ErrorMsg());
	$cD = $rD->RecordCount();
	if($cD==$uns){		
		while(!$rD->EOF){
			$duplicados="";							
			$tipoD=""; $tomoD=""; $revistaD=""; $editorialD=""; $aaaaD=""; $paginasD="";
			$idUD=""; $inventarioD=""; $ubicacionD="";  
			$estadoD=""; $observaD=""; $edicionD="";
				
			if(isset($rD->fields['tipo'])){$tipoD = $rD->fields['tipo']; }	
			if(isset($rD->fields['tomo'])){$tomoD = $rD->fields['tomo']; }					
			if(isset($rD->fields['revista'])){$revistaD = $rD->fields['revista']; }										
			if(isset($rD->fields['editorial'])){$editorialD = $rD->fields['editorial']; }	
			if(isset($rD->fields['aaaa'])){$aaaaD = $rD->fields['aaaa']; }	
			if(isset($rD->fields['paginas'])){$paginasD = $rD->fields['paginas']; }	
			if(isset($rD->fields['id_unidad'])){$idUD = $rD->fields['id_unidad']; }	
			if(isset($rD->fields['inventario'])){$inventarioD = $rD->fields['inventario']; }
			if(isset($rD->fields['ubicacion'])){$ubicacionD = $rD->fields['ubicacion']; }
			if(isset($rD->fields['estado'])){$estadoD = $rD->fields['estado']; }
			if(isset($rD->fields['observa'])){$observaD = $rD->fields['observa']; }
			if(isset($rD->fields['edicion'])){$edicionD = $rD->fields['edicion']; }	
			
			$duplicados ='<div class="unidad" id="U'.$inventarioD.'"><label>Inv.: </label>'.$inventarioD.' | ';
			if($paginasD!=""){$duplicados.='<label>P&aacute;gs. </label>'.$paginasD.' | '; }
			if(strtoupper($tipoD)=="REVISTA"){
				if($revistaD!=""){$duplicados.= '<label>Revista N&ordm; </label>'.$revistaD.' | '; }
				else{if($tomoD!=""){$duplicados.= '<label>Tomo: </label>'.$tomoD.' | '; }}					
			}
			if($aaaaD!=""){$duplicados.='<label>A&ntilde;o: </label>'.$aaaaD.' | ';}
			if($edicionD!=""){$duplicados.='<label>Edici&oacute;n: </label>'.$edicionD.' | ';}
			$duplicados.='<label>Ubicaci&oacute;n: </label>'.$ubicacionD; 
			if($accion=="gestion"){
				$duplicados.= ' | <a onclick="modificaU(\''.$idE.'\',\''.$idUD.'\')">Modifica Unidad</a>';
				$duplicados.= ' - <a onclick="eliminaU(\''.$idE.'\',\''.$idUD.'\')">Elimina Unidad</a>';
			}
			$duplicados.='</div>';		
			//echo $duplicados; exit;
			$dup.= $duplicados;							
			$rD->MoveNext();			
		}//while(!$rD->EOF)	
	}//($cD==$uns)			
	if($dup!=""){
		$dup = '<div class="renglon"><label>Existen '.$uns.' ejemplares</label></div>'.$dup; 
	}		
	//echo $dup; exit;
	return $dup;
}
*/
// ******************************************************************************	
//** USUARIOS
// ******************************************************************************	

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


?>