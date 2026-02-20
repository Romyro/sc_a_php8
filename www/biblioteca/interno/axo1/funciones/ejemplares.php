<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('formatos.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;
?>
<?php
$mostrar=70;
if($funcion=="buscar"){
	//Parametros javascript buscar(accion,tipo,campo,dato,fila,contador,editorial)
	//Posibles valores de $tipo: "all", "libro", "revista"
	//Posibles Valores de $accion: "info", "doctrina", "verEstado", "modal"
		
// ******************************************************************************	
//** $accion = "info" 
// ******************************************************************************	
	if($accion=="info"){
		$inv_info = "";
		$u_info = "";
		//Máximo inventario 
		$sql = "SELECT Max(axo_ejemplares.inventario) AS inve FROM axo_ejemplares ";
		$sql.= "UNION ";
		$sql.= "SELECT Max(axo_unidades.uni_inventario) AS inve FROM axo_unidades "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		if($res->RecordCount() > 0){ $Inv = array();
			while(!$res->EOF){		
				$inve = $res->fields['inve'];
				array_push($Inv,$inve);
				$res->MoveNext();			
			}//while(!$res->EOF)	//print_r($Inv); exit;			
			$inv_info = max($Inv);			
		}//($res->RecordCount() > 0)
		//Máxima ubicacion
		$sql = "SELECT Max(axo_ejemplares.ubica) AS ubica FROM axo_ejemplares ";
		$sql.= "UNION ";
		$sql.= "SELECT Max(axo_unidades.uni_ubicacion) AS ubica FROM axo_unidades ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		if($res->RecordCount()>0){$Ubi = array();
			while(!$res->EOF){		
				$ubi = $res->fields['ubica'];
				array_push($Ubi,$ubi);
				$res->MoveNext();			
			}//while(!$res->EOF)	//print_r($Inv);
			$u_info = max($Ubi);			
		}//$can==2
		echo utf8_encode($inv_info."@@".$u_info);
		exit;		
	}//($accion=="info")
	
// ******************************************************************************	
//** $accion = "verTodo" 
// ******************************************************************************	
	
	if($accion=="verTodo" ){
		$sql = "SELECT * FROM axo_ejemplares AS axo_ejemplares ";
		$sql.= "LEFT JOIN axo_indices AS axo_indices ";
		$sql.= "ON axo_ejemplares.id_ejemplar = axo_indices.id_ejemplar ";
		$sql.= "WHERE axo_ejemplares.inventario LIKE '".$inventario."' "; 
		echo $sql; exit;
	}//($accion=="verTodo")
	
	
	
// ******************************************************************************	
//** $accion = "enCardex" 
// ******************************************************************************	
	
	if($accion=="enCardex" ){
		$sql = "SELECT axo_ejemplares.id_ejemplar, axo_ejemplares.inventario, axo_ejemplares.tipo, ";
		$sql.= "axo_ejemplares.tomo, axo_ejemplares.revista, axo_ejemplares.mes, ";
		$sql.= "axo_ejemplares.titulo, axo_ejemplares.tema, axo_ejemplares.autor, ";
		$sql.= "axo_ejemplares.ubica, axo_ejemplares.editorial, axo_ejemplares.aaaa, ";
		$sql.= "axo_ejemplares.paginas, axo_ejemplares.unidades, axo_ejemplares.isbn, ";
		$sql.= "axo_ejemplares.idR, ";
		$sql.= "axo_indices.id_indice, axo_indices.in_autor, axo_indices.in_titulo, ";
		$sql.= "axo_indices.in_tema, axo_indices.pagina, axo_indices.otro, axo_indices.mas ";		
		$sql.= "FROM axo_ejemplares AS axo_ejemplares ";
		$sql.= "LEFT JOIN axo_indices AS axo_indices ";
		$sql.= "ON axo_ejemplares.id_ejemplar = axo_indices.id_ejemplar ";
		$sql.= "WHERE axo_ejemplares.id_ejemplar LIKE '".$dato."' "; 
		//echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$can = $res->RecordCount();
		if($can>0){
			$buscado = armar($db,$res,$can,$accion,$campo,$dato); 
		}
		
		echo utf8_encode($buscado); exit;
	}//($accion=="enCardex")
	
// ******************************************************************************	
//** $accion = "doctrina" 
// ******************************************************************************	

	if($accion=="doctrina" OR $accion=="gestion"){//accion, tipo campo,dato,fila,contador		
		//Posibles valores de $campo: todo, autor, titulo, tema, inventario, ubicacion
		//Posibles valores de $tipo: "all", "libro", "revista"
		$buscado = "";
		if($dato=='*'){$dato='';}
		
		if($campo == "autor"){
			$pos1 = strpos($dato, "(");						
			if($pos1 !== false){
				$autor = substr($dato, 0, $pos1-1);
				$dato = $autor; 
			}		
		}//($campo == "autor")
		//echo $dato; exit;		
		if($dato!=""){
			$D =  explode(" ", $dato); //echo count($D); exit;		
			//echo $D[0]; exit;
		}
		
		$sql = "SELECT axo_ejemplares.inventario, axo_ejemplares.tipo, axo_ejemplares.tomo, axo_ejemplares.revista, axo_ejemplares.titulo, axo_ejemplares.id_ejemplar, axo_ejemplares.tema, axo_ejemplares.autor, axo_ejemplares.editorial, axo_ejemplares.aaaa, axo_ejemplares.paginas, 
axo_ejemplares.unidades, axo_ejemplares.isbn, axo_ejemplares.invenMZ, axo_ejemplares.ej_observaciones, axo_ejemplares.ej_fealta,' ' AS in_autor, ' ' AS in_titulo, ' ' AS in_tema, ' ' AS pagina,
' ',' ',' ',' ' AS id_indice,' ', ' ' AS mas, axo_ejemplares.ubica,axo_ejemplares.idR, 
axo_ejemplares.mes FROM axo_ejemplares "; //echo $sql; exit;
				
		if($tipo=="all"){$sql.= "WHERE (axo_ejemplares.id_ejemplar > 0) "; }
		if($tipo=="ley"){$sql.= "WHERE (axo_ejemplares.tipo LIKE 'Ley') "; }
		if($tipo=="libro"){$sql.= "WHERE (axo_ejemplares.tipo LIKE 'Libro') "; }
		if($tipo=="revista"){$sql.= "WHERE (axo_ejemplares.tipo LIKE 'Revista') "; }
		if($editorial!="0"){$sql.= "AND axo_ejemplares.editorial LIKE '".$editorial."' "; }
		
		if($dato!=""){
			for($i=0;$i < count($D);$i++){	
				if($campo=="todo"){
					$sql.= "AND (CONCAT(axo_ejemplares.titulo, ' ', axo_ejemplares.tema, ' ', axo_ejemplares.autor) LIKE '%".$D[$i]."%') "; 
				}				
				if($campo=="autor"){
					$sql.= "AND ((axo_ejemplares.autor LIKE '".$D[$i]."%') OR (axo_ejemplares.autor LIKE '% ".$D[$i]."%')) ";	}
				if($campo=="titulo"){			
					$sql.= "AND ((axo_ejemplares.titulo LIKE '".$D[$i]."%') OR (axo_ejemplares.titulo LIKE '% ".$D[$i]."%' )) "; }
				if($campo=="tema"){
					$sql.= "AND ((axo_ejemplares.tema LIKE '".$D[$i]."%') OR (axo_ejemplares.tema LIKE '% ".$D[$i]."%' )) "; }		
			}//for				
		
				
		$sql.= "UNION ";
		$sql.= "SELECT v_axo.*,' ',' ', ' ' AS mes FROM v_axo ";
		$sql.= "WHERE (v_axo.id_indice > 0) "; 
		if($tipo=="ley"){$sql.= "AND (v_axo.tipo LIKE 'Ley') "; }
		if($tipo=="libro"){$sql.= "AND (v_axo.tipo LIKE 'Libro') "; }
		if($tipo=="Revista"){$sql.= "AND (v_axo.tipo LIKE 'Revista') "; }
		for($i=0;$i < count($D);$i++){	
			if($campo=="todo"){
				$sql.= "AND (";
				$sql.= "CONCAT(v_axo.in_titulo, ' ', v_axo.in_tema, ' ', v_axo.in_autor) ";
				$sql.= "LIKE '%".$D[$i]."%') ";
			}				
			if($campo=="autor"){
				$sql.= "AND ((v_axo.in_autor LIKE '".$D[$i]."%') OR (v_axo.in_autor LIKE '% ".$D[$i]."%')) "; }
			if($campo=="titulo"){
				$sql.= "AND ((v_axo.in_titulo LIKE '".$D[$i]."%') OR (v_axo.in_titulo LIKE '% ".$D[$i]."%' )) "; }	
			if($campo=="tema"){
				$sql.= "AND ((v_axo.in_tema LIKE '".$D[$i]."%') OR (v_axo.in_tema LIKE '% ".$D[$i]."%' )) "; }			
		}//for
		// Para ordenar la UNION usamos el orden de los campos, no el nombre: 10 es el campo v_axo.aaaa, 
		// 3 es el campo v_axo.tomo, 27 es el campo axo_ejemplares.mes y 11 el campo v_axo.pagina		
		$sql.= "ORDER BY 10 DESC, 3 DESC, 27 DESC, 11 ASC ";  
		
		if($campo=="inventario" OR $campo=="ubicacion"){
			$sql = "SELECT * FROM v_axo WHERE v_axo.id_ejemplar = ";
			if($campo=="inventario"){
				$sql.= "(SELECT DISTINCT axo_ejemplares.id_ejemplar FROM axo_ejemplares WHERE axo_ejemplares.inventario LIKE '".$dato."' UNION SELECT DISTINCT axo_unidades.id_ejemplar FROM axo_unidades WHERE axo_unidades.uni_inventario LIKE '".$dato."') ";
				$sql.= "ORDER BY pagina ASC ";
			}
			if($campo=="ubicacion"){			
				$sql.= "(SELECT DISTINCT axo_ejemplares.id_ejemplar FROM axo_ejemplares WHERE axo_ejemplares.ubica LIKE '".$dato."' UNION SELECT DISTINCT axo_unidades.id_ejemplar FROM axo_unidades WHERE axo_unidades.uni_ubicacion LIKE '".$dato."')";
				$sql.= "ORDER BY v_axo.inventario DESC, v_axo.pagina ASC ";
			}
		}//($campo=="inventario" OR $campo=="ubicacion")
		
		
		}//($dato!="")
		//echo $sql."<br>";// exit;		
	
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;		
		if($can>0){
			$buscado = armar($db,$res,$can,$accion,$campo,$dato); 
		}
		
		echo utf8_encode($buscado); exit;
	}//($accion=="doctrina" OR "gestion")	
	
// ******************************************************************************	
//** $accion = "editarR" 
// ******************************************************************************	
	if($accion=="editarR"){
		$buscado = ""; //$indices=0;
		$sql = "SELECT * FROM axo_ejemplares WHERE axo_ejemplares.id_ejemplar =(";
		$sql.= "SELECT axo_ejemplares.id_ejemplar FROM axo_ejemplares ";
		$sql.= "WHERE axo_ejemplares.inventario LIKE '".$dato."' ";
		$sql.= "UNION ";
		$sql.= "SELECT axo_unidades.id_ejemplar FROM axo_unidades ";
		$sql.= "WHERE axo_unidades.uni_inventario LIKE '".$dato."' )";		//echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;		
		$salida = $can;
		if($can>0){			
			$idE = $res->fields['id_ejemplar'];
			$buscado = armar($db,$res,$can,$accion,$campo,""); 
			$salida.= "@@".$buscado;			
		}//$can>0
		echo utf8_encode($salida); exit;
	}//($accion=="editar")
}	

function duplicados($db,$idE,$uns,$accion){//$uns=$unidades
	$duplicados =""; $dup = "";
	$duplicados.= '<div class="renglon">';
	$duplicados.= '<label>Existen '.$uns.' ejemplares</label></div>'; 
	
	$sD = "SELECT axo_ejemplares.tipo, axo_ejemplares.tomo,
			   axo_ejemplares.revista, axo_ejemplares.aaaa, 
			   axo_ejemplares.paginas, axo_unidades.id_unidad,
			   axo_unidades.uni_inventario, axo_unidades.uni_ubicacion, axo_unidades.estado, 	
			   axo_unidades.observa, axo_unidades.uni_edicion
			   FROM axo_ejemplares
			   LEFT JOIN axo_unidades  ON axo_ejemplares.id_ejemplar = axo_unidades.id_ejemplar
			   WHERE axo_ejemplares.id_ejemplar LIKE '".$idE."' ";
	$sD.= "ORDER BY axo_unidades.uni_inventario ";  //echo $sD; exit;
	$rD = $db->Execute($sD) or die("ERROR en: $sD." . $db->ErrorMsg());
	$cD = $rD->RecordCount();
	if($cD==$uns){		
		while(!$rD->EOF){
			$duplicados="";							
			$tipoD=""; $tomoD=""; $revistaD=""; $editorialD=""; $aaaaD=""; $paginasD="";
			$idUD=""; $inventarioD=""; $ubicacionD="";  
			$estadoD=""; $observaD=""; $edicionD="" ;
				
			if(isset($rD->fields['tipo'])){$tipoD = $rD->fields['tipo']; }	
			if(isset($rD->fields['tomo'])){$tomoD = $rD->fields['tomo']; }					
			if(isset($rD->fields['revista'])){$revistaD = $rD->fields['revista']; }										
			if(isset($rD->fields['editorial'])){$editorialD = $rD->fields['editorial']; }	
			if(isset($rD->fields['aaaa'])){$aaaaD = $rD->fields['aaaa']; }	
			if(isset($rD->fields['paginas'])){$paginasD = $rD->fields['paginas']; }	
			if(isset($rD->fields['id_unidad'])){$idUD = $rD->fields['id_unidad']; }	
			if(isset($rD->fields['uni_inventario'])){$inventarioD = $rD->fields['uni_inventario']; }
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




?>