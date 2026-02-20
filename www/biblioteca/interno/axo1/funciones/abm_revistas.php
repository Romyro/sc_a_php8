<?php error_reporting(E_ALL);
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('formatos.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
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


//exit;


$Meses = array('Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre', 'Noviembre','Diciembre');



//exit;
/*
$accion = "alta";
$aaaa = 2014;
$funcion = "abmC";
$idR = 16;
$tipo = "Revista";
$titulo = "LA REVISTA DEL FORO";
$tomo = "";
$tema = "";
$revista = "";
$mes = "";
$auto="";
$ubica="";
$isbn="";
$observaciones = "";
$editorial = "EDICIONES DIKE";

for($i=134;$i<144;$i++){
	$tomo = $i;
	$revista = $i." | Meses: ";
	//echo $revista."<br>";
	$funcion = "abmC";
//}


//exit;
*/

if($funcion=="abmC"){
	$salida=""; $afe=0; $can=0; $fealta = date('YmdHis');	

	if($accion=="alta"){		
		////$revista="";
		if($idR==1){$revista = $aaaa." - ".$tomo; }
		if($idR==3 OR $idR==14){$revista = $tomo; }
		if($idR==5 OR $idR==7 OR $idR==8 OR $idR==9 OR $idR==10 OR $idR==11){
			$num = (int)$mes - 1; 
			$revista = $tomo." - ".$Meses[$num]; 
		}
		if($idR==6){$num = (int)$mes - 1; 
			$revista = $Meses[$num]; 
		}
		if($idR==15){$revista = "";}
		
		/*if($idR==16){
			//$revista = $tomo;
			if($observaciones!=""){
				$revista.= " ".$observaciones;
				$observaciones="";
			}
		}
		*/
		//Comprobar que la revista no exista con anterioridad
		$sql = "SELECT * FROM axo_ejemplares WHERE axo_ejemplares.idR LIKE '".$idR."' ";
		$sql.= "AND axo_ejemplares.titulo LIKE '".$titulo."' ";
		$sql.= "AND axo_ejemplares.editorial LIKE '".$editorial."' ";
		$sql.= "AND axo_ejemplares.aaaa = '".$aaaa."' ";
		if($tomo!=""){$sql.= "AND axo_ejemplares.tomo LIKE '".$tomo."' "; } 		
		if($mes!="0"){$sql.= "AND axo_ejemplares.mes = '".$mes."' "; } ///echo $sql."<br>"; 
		
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
		$can = $res->RecordCount(); //echo $can; exit;
		if($can>0){//el ejemplar ya existe
			$idE =  $res->fields['id_ejemplar'];
			$sql = "SELECT * FROM v_axo WHERE id_ejemplar LIKE '".$idE."' ";
			$sql.= "ORDER BY pagina "; //echo $sql; exit;
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$can =  $res->RecordCount(); //echo $can; exit;
			
			$salida.= armar($db,$res,$can,"alta","inventario");			
		}else{
			//Máximo inventario
			$sql = "SELECT Max(axo_ejemplares.inventario) AS inve FROM axo_ejemplares ";
			$sql.= "UNION ";
			$sql.= "SELECT Max(axo_unidades.inventario) AS inve FROM axo_unidades "; 
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			if($res->RecordCount() > 0){ 
				$Inv = array();
				while(!$res->EOF){		
					$inve = $res->fields['inve'];
					array_push($Inv,$inve);
					$res->MoveNext();			
				}//while(!$res->EOF)	//print_r($Inv);
				$inventario = max($Inv) + 1;
				
				$sql = "INSERT INTO axo_ejemplares (inventario, ej_fealta, tipo, tomo, revista, mes, titulo, tema, editorial, ubica, aaaa, idR, isbn, ej_observaciones,autor) ";			
				$sql.= "VALUES ('$inventario','$fealta','Revista', '$tomo', '$revista', '$mes', '$titulo', '$tema', '$editorial', '$ubica', '$aaaa', '$idR', '$isbn','$observaciones','') ";			
				//echo $sql; exit;			
								
				$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
				$afe = $db->Affected_Rows();
				if($afe==1){
					$sq = "SELECT * FROM axo_ejemplares WHERE inventario LIKE '".$inventario."' ";					
					$re = $db->Execute($sq) or die("ERROR en: $sq." . $db->ErrorMsg());
					$ca = $re->RecordCount(); //echo $ca."<br>";
					$salida = armar($db,$re,$ca,"altaE","",""); 
				}
						
			}//$res->RecordCount() > 0
		}//($can > 0)
	}//($accion=="alta")
	echo $can."@@".$afe."@@".$salida;
}



function duplicados($db,$idE,$uns){//$uns=$unidades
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
		
			//$unidadD="";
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
			$duplicados.='</div>';		
			//echo $dup; exit;
			$dup.= $duplicados;							
			$rD->MoveNext();			
		}//while(!$rD->EOF)	
	}//($cD==$uns)			
	if($dup!=""){
		$dup = '<div class="renglon"><label>Existen '.$uns.' ejemplares</label></div>'.$dup; 
	}		
	return $dup;
}
?>
<?php

?>