<?php

include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
include("basicas.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){//${$clave} = $valor;
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
} //exit;

if($funcion=="busT"){
	//EJECUTAR CONSULTA
	$voz = trim($voz);
	$voz = strtoupper($voz);
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	if($tabla=="sc" OR $tabla=="cc"){
		$query = "SELECT DISTINCT thesauro FROM ".$tabla."_sumarios ";
		$query.= "WHERE thesauro LIKE '".$voz."%' ";
		$query.= "OR thesauro LIKE '%\s".$voz."%' "; 
		$query.= "ORDER BY thesauro "; //echo $query; exit;		
		
	}else{//($tabla=="sc" OR $tabla=="cc")
		if($tabla=="simple"){
			$query = "SELECT DISTINCT thesauro FROM tesauro ";
			$query.= "WHERE thesauro LIKE '".$voz."%' ";
			$query.= "OR thesauro LIKE '%\s".$voz."%' "; 
			$query.= "ORDER BY thesauro "; //echo $query; exit;	
		}else{//($tabla=="simple")
			if($tabla="jc"){
				$query = "SELECT DISTINCT thesauro FROM jc_tesauro ";
				$query.= "WHERE thesauro LIKE '".$voz."%' ";
				$query.= "OR thesauro LIKE '% ".$voz."%' "; 
				$query.= "ORDER BY thesauro ";//echo $query; exit;	
			}else{exit; }
		}//($tabla=="simple")
		
	}//($tabla=="sc" OR $tabla=="cc")

	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$total = $result->RecordCount(); //echo $total." - ".$query; exit;
	$registro = '<div align="right" style="font-size:90%; ">';
	$registro.= 'Cerrar&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="cierraT()" />|X|</a></span>';
	$registro.= '</div><hr>';
	$registro.= '<div style="overflow:auto;height:219px;max-height:218px; z-index:3;font-size:90%;  ">';
	
	if($total > 0){		
		while(!$result->EOF){
			$tesauro = $result->fields['thesauro']; //echo $tesauro."<br>"; //exit;			
			$t= '<span class="blanco"><a href="index.php" onclick="eliT(\''.$tesauro.'\'); return false" >'.$tesauro.'</a></span>';
			$registro.= $t."<br>";
			$result->MoveNext();
		}//while		
	}else{//($total > 0)
		$encontrados = "";
		$registro.= "<br>Sin Coincidencias<br>";		
	}//($total > 0)
	$registro.= '</div>';
	$db->Close();
	echo utf8_encode($registro);	
}

function armaNorma($id,$norma,$descripcion,$numero,$articulo,$inciso){
	if($descripcion==""){$nor = $norma;
	}else{$nor = $descripcion;}
	if($numero!=""){$nor.= " Ley ".$numero; }
	if($articulo!=""){
		$nor.= " art.: ".$articulo;
		if($inciso!=""){
			$nor.= " inc.: ".$inciso;
		}
	}
	$norma= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp; ".$nor."<br>";
	return $norma;
}

function armaReg($fallo,$fecha,$expediente,$actor,$demandado,$objeto,$magistrados,$disidentes,$tribunal,$tipo,$libro,$fojas,$existefallo,$web,$sumario,$materia,$tesauro,$voces,$texto,$tabla,$normativas){
	$reg = ""; //"<div id=subReg>";
	$link = "";
//materia	
	if($materia==""){$materia="Sin Consignar";}
	else{$materia=strtoupper($materia); $materia=sinBlancos($materia);}
	//$reg.= "<div align='right' style='padding-right:2%; '><span class='eti'>Materia: </span>";
	$reg.= "<div align='right' style='padding-right:2%; '><span class='eti'>&nbsp;</span>";
	$reg.= "<span class='resp'>".$materia."&nbsp;&nbsp;</span></div><br>";
//voces	
	$vo="";
	if($tesauro!=""){$vo=strtoupper($tesauro);}
	if($voces!=""){$vo.=" - ".strtoupper($voces);}
	$vo=sinBlancos($vo);
	$reg.= "<p class=tex>";
	$reg.= "<span class='eti'>Voces:</span><br>";
	$reg.= "<span class='resp'>".$vo."</span></p>";
//texto
	$reg.= "<p class=tex><span class='eti'>Texto: </span><br>";
	$reg.= sinBlancos($texto)."</p>";
//expediente	
	$expte = sinBlancos($actor);
	if($demandado!=""){$expte.= " - ".sinBlancos($demandado);}
	if($objeto!=""){$expte.= " ".sinBlancos($objeto);}	
	$expte = sinBlancos($expte);
	$expte = $expediente." - ".strtoupper($expte);
	//$reg.= "<p class='tex'><span class='eti'>Expte.: </span>";
	$reg.= "<p class='tex'>";
	//$reg.= "<span class='respu'>".$expte."</span></p>";
	//$reg.= "<span class='respu'>".$expte."</span><br>";
//fecha - tipo	
	if($tipo!=""){
		$ti = " - ";
		switch($tipo){	
			case "S": $ti.= "SENTENCIA"; break;
			case "A": $ti.= "AUTO"; break;
			case "CP": $ti.= "CORTE EN PLENO"; break;
			case "P": $ti.= "PLENARIO"; break;
			default: $ti.= "";		
		}
	}else{$ti="";}
	//$reg.= "<p class='tex'><span class='eti'>Fecha: </span><span class='respu'>".$fecha;
	$reg.= "<span class='eti'>Fecha: </span><span class='respu'>".$fecha;
	$reg.=  $ti."</span><br>";
//tribunal
	$tri = strtoupper($tribunal);
	//$reg.= "<p class='tex'><span class='eti'>Tribunal: </span>";
	$reg.= "<span class='eti'>Tribunal: </span>";
	$reg.= "<span class='respu'>".$tri."</span><br>";
//magistrados	
	$mag = strtoupper($magistrados);	
	if($disidentes!=""){$mag.= " - ".strtoupper($disidentes);}
	$mag = sinBlancos($magistrados);
	//$reg.= "<p class='tex'><span class='eti'>Magistrados: </span>";
	$reg.= "<span class='eti'>Magistrados: </span>";
	$reg.= "<span class='respu'>".$mag."</span><br>";
//ubicación	
	if($fojas=="000"){$ubi="No Proporcionada Por El Tribunal De Origen.";}
	else{$ubi="L".$libro;}
	//$reg.= "<p class='tex'><span class='eti'>Ubicación: </span><span class='respu'>".$ubi."-";
	$reg.= "<span class='eti'>Ubicación: </span><span class='respu'>".$ubi."-";
	$reg.= $fojas."</span><br>";
	
//normativas
	if($normativas!=""){
		$reg.= "<span class='eti'>Normativa:</span><br>";
		//$reg.= '<ul style="margin:0;">';
		$reg.= "<span class='respu'>".$normativas."</span>";
		//$reg.= $normativas;
//		$reg.= '</ul>';
	}
//	
	$reg.="</p>";
	$reg = normalHtml($reg);
//Links texto completo del fallo	y para seleccionar par imprimir
//Link Ver Fallo
	$eF = $existefallo;
	if($tabla=="sc_fallos" OR $tabla=="cc_fallos"){
		switch($eF){
			case "s":
				$link = '<a href="fallo.php?fallo='.$fallo.'&ta='.$tabla.'" target="_blank" >';
				$link.= 'Fallo Completo</a>&nbsp;&nbsp;&nbsp;';				
			break;
			case "w":
				$link = '<a href="'.$web.'" target="_blank" >Fallo Completo</a>&nbsp;&nbsp;&nbsp;';
			break;
			case "m": $link = ""; break;
			case "n": $link = ""; break;
			case "v": $link = ""; break;
		}		
	}else{$link="";}
//Link Seleccionar
	$elige= '<div id="loElige">'.$link.'<a href="consulta.php" onclick="elig(\''.$sumario.'\',\''.$tabla.'\',\''.$vo.'\'); return false" >Seleccionar</a></div>';
	$reg.=$elige;
//************************
//	$reg.= '</div> <!--subReg-->';
	
	$reg = guiones($reg);
	$reg = sinBlancos($reg);
	return $reg;
}


if($funcion=="falloTexto"){
	//fallo, ta	
	$query = "SELECT f_completo FROM ".$ta." ";
	$query.= "WHERE fallo LIKE '".$fallo."'"; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()>0){
		$f_completo = $result->fields['f_completo'];
	}else{$f_completo="";}
	echo utf8_encode($f_completo);
}

?>
