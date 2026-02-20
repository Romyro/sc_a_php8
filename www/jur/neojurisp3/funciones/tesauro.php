<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');

$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>



<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	${$clave} = $valor; 
	//echo $clave."=".$valor."<br>";	
} //exit;

if ( $funcion == "listarVoces" ){ 
	// $voz	
	
	$listadoT = "";
	
	$sql = "SELECT DISTINCT v.voz AS voz_tesauro
			FROM sc_voces AS v 
			WHERE v.voz LIKE '%".$voz."%' 
			ORDER BY v.voz"; 
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	
	if ( $can > 0 ) {		
		$listadoT = '<div id="listado_voces">';
		while (!$res->EOF) {
			if(isset($res->fields['voz_tesauro'])){
				$listadoT.= '<a class="vozT" title="'.$res->fields['voz_tesauro'].'" href="javascript:void(0)" ';
				$listadoT.= 'onclick="selTesauro(\''.$res->fields['voz_tesauro'].'\')">'.$res->fields['voz_tesauro'].'</a>';
			}
			$res->MoveNext();				
		} // while
		$listadoT.= '</div>';		
	} else {
		$listadoT = 'Sin Coincidencias';
	}

	echo utf8_encode($can."@@".$listadoT);	
}

/*
if($funcion=="busT"){
	
	$salida = "";
	$voz = trim($voz); 
	//$voz = str_replace("Ñ","&Ntilde;",$voz);
	//$voz = str_replace("&Ntilde;","Ñ",$voz);//echo $voz; exit;
	$voz = htmlentities($voz, ENT_COMPAT, "UTF-8"); //echo $voz; exit
	$voz = str_replace("&Ntilde;","Ñ",$voz);
	$voz = str_replace("&ntilde;","ñ",$voz);
	//$voz = mb_strtoupper($voz, 'UTF-8'); //echo $voz; exit;
	//$voz = html_entity_decode($voz, ENT_COMPAT, "UTF-8");
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	
	$sql = "SELECT DISTINCT t.Termino AS termino 
			FROM thesauro AS t 
			WHERE t.Termino LIKE '".$voz."%'   
			ORDER BY t.Termino ASC ";
	$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	//echo $sql." - can: ".$can; exit;
	
	if($can > 0){		
		while(!$res->EOF){
			$termino = $res->fields['termino']; //echo $tesauro."<br>"; //exit;			
			$t = '<a href="#" onclick="eliT(\''.$termino.'\'); return false" >'.$termino.'</a>';
			$salida.= $t; 
			
			$res->MoveNext();
		}//while		
	}else{
		$salida.= "<br>Sin Coincidencias<br>";		
	}
	
	$db->Close();
	echo utf8_encode($salida);	
}
*/

/*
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
*/

/*
function armaReg($fallo,$fecha,$expediente,$actor,$demandado,$objeto,$magistrados,$disidentes,$tribunal,$tipo,$libro,$fojas,$existefallo,$web,$sumario,$materia,$tesauro,$voces,$texto,$tabla,$normativas){
	$reg = ""; 
	$link = "";
//materia	
	if($materia==""){$materia="Sin Consignar";}
	else{$materia=strtoupper($materia); $materia=sinBlancos($materia);}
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
	$reg.= "<p class='tex'>";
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
	$reg.= "<span class='eti'>Fecha: </span><span class='respu'>".$fecha;
	$reg.=  $ti."</span><br>";
//tribunal
	$tri = strtoupper($tribunal);
	$reg.= "<span class='eti'>Tribunal: </span>";
	$reg.= "<span class='respu'>".$tri."</span><br>";
//magistrados	
	$mag = strtoupper($magistrados);	
	if($disidentes!=""){$mag.= " - ".strtoupper($disidentes);}
	$mag = sinBlancos($magistrados);	
	$reg.= "<span class='eti'>Magistrados: </span>";
	$reg.= "<span class='respu'>".$mag."</span><br>";
//ubicación	
	if($fojas=="000"){$ubi="No Proporcionada Por El Tribunal De Origen.";}
	else{$ubi="L".$libro;}
	$reg.= "<span class='eti'>Ubicación: </span><span class='respu'>".$ubi."-";
	$reg.= $fojas."</span><br>";	
//normativas
	if($normativas!=""){
		$reg.= "<span class='eti'>Normativa:</span><br>";
		$reg.= "<span class='respu'>".$normativas."</span>";
	}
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
	$reg = guiones($reg);
	$reg = sinBlancos($reg);
	return $reg;
}

if($funcion=="falloTexto"){
	$query = "SELECT f_completo FROM ".$ta." ";
	$query.= "WHERE fallo LIKE '".$fallo."'"; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()>0){
		$f_completo = $result->fields['f_completo'];
	}else{$f_completo="";}
	echo utf8_encode($f_completo);
}
*/
?>
