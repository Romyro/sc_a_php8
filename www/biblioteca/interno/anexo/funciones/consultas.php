<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../adodb/adodb.inc.php"); 
include("../../../adodb/tohtml.inc.php"); 
include('../../../../Connections/bibli.php');
include('pruebaformatos.php');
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
	//Posibles Valores de $accion: "doctrina" 
	//Posibles valores de $tipo: "all", "libro", "revista"
	//Posibles valores de $campo: todo, autor, titulo, tema, inventario, ubicacion
	
	if($dato==""){echo ""; exit; }
	
	$D = array(); $buscado="";
	
	if($accion=="doctrina"){	
	
		if($campo=="inventario" OR $campo=="ubicacion"){//Busca dentro de los posibles duplicados-> tabla axo_unidades
			
			$sql = "SELECT axo_ejemplares.*, ";
			$sql.= "axo_indices.id_indice, axo_indices.in_autor, axo_indices.in_titulo, axo_indices.in_tema, axo_indices.pagina, ";
			$sql.= "axo_indices.mas, axo_indices.otro, axo_indices.in_fealta, axo_indices.mfnMZ ";
			$sql.= "FROM axo_ejemplares AS axo_ejemplares ";
			$sql.= "LEFT JOIN axo_indices AS axo_indices ON axo_ejemplares.id_ejemplar = axo_indices.id_ejemplar ";
			$sql.= "WHERE axo_ejemplares.id_ejemplar IN (";
			$sql.= "SELECT DISTINCT id_ejemplar FROM (SELECT axo_ejemplares.id_ejemplar, axo_ejemplares.inventario FROM axo_ejemplares WHERE inventario LIKE '".$dato."' ";
			$sql.= "UNION ";
			$sql.= "SELECT axo_unidades.id_ejemplar, axo_unidades.uni_inventario AS inventario FROM axo_unidades WHERE uni_inventario LIKE '".$dato."') AS axo_une) ";		
		
		}else{
					
			if($campo == "autor"){
				$pos1 = strpos($dato, "("); //echo $pos1;	
				if($pos1 !== false){
					$autor = substr($dato, 0, $pos1-1);
					$dato = $autor; 
				}		
			}//($campo == "autor")			
						
			$pos = strpos($dato, " ");	
			if($pos!== false){$D =  explode(" ", $dato); }
			else{array_push($D,$dato);}
			//print_r($D); exit;
			
			$sql = "SELECT axo_ejemplares.inventario, axo_ejemplares.tipo, axo_ejemplares.tomo, axo_ejemplares.revista, axo_ejemplares.titulo, axo_ejemplares.id_ejemplar, axo_ejemplares.tema, axo_ejemplares.autor, axo_ejemplares.editorial, axo_ejemplares.aaaa, axo_ejemplares.paginas, 
axo_ejemplares.unidades, axo_ejemplares.isbn, axo_ejemplares.invenMZ, axo_ejemplares.ej_observaciones, axo_ejemplares.ej_fealta,' ' AS in_autor, ' ' AS in_titulo, ' ' AS in_tema, ' ' AS pagina,
' ',' ',' ',' ' AS id_indice,' ', ' ' AS mas, axo_ejemplares.ubica,axo_ejemplares.idR, 
axo_ejemplares.mes FROM axo_ejemplares "; //echo $sql; exit;
				
			if($tipo=="all"){$sql.= "WHERE (axo_ejemplares.id_ejemplar > 0) "; }
			if($tipo=="ley"){$sql.= "WHERE (axo_ejemplares.tipo LIKE 'Ley') "; }
			if($tipo=="libro"){$sql.= "WHERE (axo_ejemplares.tipo LIKE 'Libro') "; }
			if($tipo=="revista"){$sql.= "WHERE (axo_ejemplares.tipo LIKE 'Revista') "; }
			if($editorial!="0"){$sql.= "AND axo_ejemplares.editorial LIKE '".$editorial."' "; }
			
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
		
		}//($campo=="inventario" OR $campo=="ubicacion")
	}//($accion=="doctrina")

	//echo $sql."<br>";// exit;		
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;	
	
	$buscado = '<div class="coincidencias"> Coincidencias: '.$can.'</div>';
	//echo  rs2html($res);	
	if($can>0){$buscado.= armar($db,$res,$can,$accion,$campo,$dato); }		//formatos.php
	
	
	
	echo utf8_encode($buscado); //exit;
		
	exit;	
}


if($funcion=="bEditorial"){
	$sale = "";
	$sql = "SELECT DISTINCT(editorial) FROM axo_editoriales ";
	$sql.= "ORDER BY editorial ASC ";
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){
		$sale = armarEditorial($db,$res,$can,$accion);
	}
	echo $sale;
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

?>