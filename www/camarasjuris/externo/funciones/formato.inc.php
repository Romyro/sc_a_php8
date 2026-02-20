<?php
GLOBAL $gSQLMaxRows,$gSQLBlockRows,$ADODB_ROUND;
$ADODB_ROUND=4; // rounding
$gSQLMaxRows = 1000; // max no of rows to download
$gSQLBlockRows=20; // max no of rows per table block

function rs2html(&$rs,$ztabhtml=false,$zheaderarray=false,$htmlspecialchars=true,&$db,$tesauro,$libre,$echo = true){ 
	//echo "rs2html en formato"; exit;
	$rows=0; $fila=''; $idS=''; $numeros=''; $caratulas=''; $expe=''; $voc=''; $web=''; $links='';
	
	
	
	GLOBAL $gSQLMaxRows,$gSQLBlockRows,$ADODB_ROUND;
	if(!$rs){printf(ADODB_BAD_RS,'rs2html'); return false; }
	
	$Libre = $Tesa = array();
	
	if($libre!=""){$Libre = split(' ', $libre); }		
	if($tesauro!=""){$Tesa = split('-', $tesauro);	}
	//echo count($Tesa); exit;
	
	while(!$rs->EOF) {	 
		$idF = $tr = $fe = $nu = $ca = $ju = $ub = $ww = $recurso = $idS = $voces = $sumario = $mantiene = $modifica = "";
		$e = "";
				
		$idF = $rs->fields['id_fallo'];			
		$tr = $rs->fields['tribunal'];	
		$fe = $rs->fields['fecha']; 
		$fe = date("d/m/Y",strtotime($fe)); 
		$nu = $rs->fields['numero'];
		$ca = $rs->fields['caratula']; 
		$ju = trim($rs->fields['juez']);
		$ub = $rs->fields['ubicacion'];
		$ww = $rs->fields['www'];		
		//$recurso = $rs->fields['recurso'];		
		$idS = $rs->fields['id_sumario'];	
		$voces = strtoupper($rs->fields['voces']);	
		$sumario = $rs->fields['sumario'];	
		//$mantiene = $rs->fields['mantiene'];	
		//$modifica = $rs->fields['modifica'];	
		
		// expediente
		$e = $nu."&nbsp;";
		$e.= mb_strtoupper($ca, 'UTF-8');
		
		$voz = $voces;
				
		if($libre != ""){
			if($sumario!=""){$sumario = resaltar($sumario,$Libre,"#D1FAFA");  }	
			if($voz != "" AND $tesauro == ""){$voz = subrayar($voz,$Libre); }
			
			if($e != ""){$e = resaltar($e,$Libre,"#D1FAFA");  }
			if($ju != ""){$ju = resaltar($ju,$Libre,"#D1FAFA");  }			
		} // ($libre != "")

		if($tesauro != ""){			
			$voz = resaltarTe($voz, $Tesa);
		}
		
		$fila.= '<div class="lineaV">'.$voz.'</div>'; 
		$fila.= '<div class="linea">'.$sumario.'</div>'; 
		$fila.= '<div class="expte">'.$e.'</div>';		
		//fecha
		if($fe!=""){$fila.='<div class="lineaMas"><span class="eti">Fecha: </span>'.$fe.'</div>'; }
		//ubicacion
		if($ub!=""){$fila.='<div class="lineaMas"><span class="eti">Ubicacion: </span>'.$ub.'</div>'; }
		//juez
		if($ju!=""){$fila.='<div class="lineaMas"><span class="eti">Juez: </span>'.$ju.'</div>'; }				
		//tribunal	
		$t= '<div class="lineaMas"><span class="eti">Tribunal: </span>';
		switch($tr){
			case "1CC1": $t.= "1&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CC2": $t.= "2&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CC3": $t.= "3&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CC4": $t.= "4&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CC5": $t.= "5&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CF1": $t.= "C&aacute;mara de Apelaciones de Familia - 1&deg; Circunsc. Judicial"; break;
			case "2CC1": $t.= "1&deg; C&aacute;mara en lo Civil - 2&deg; Circunsc. Judicial"; break;
			case "2CC2": $t.= "2&deg; C&aacute;mara en lo Civil - 2&deg; Circunsc. Judicial"; break;
			default: $t.= " - "; break;
		}
		$t.='</div>';	
		$fila.=$t;	
		//número sumario
		if($idS){$fila.='<div class="lineaMas"><span class="eti">Sumario: '.$idS.'</span></div>'; }

		if($ww!=""){$web = '<a class="l_elige"  href="'.$ww.'" target="_blank" title="Fallo" ><i class="fas fa-receipt"></i>&nbsp;&nbsp;Fallo Completo</a>&nbsp;'; }	
		
		$links = '<div class="lineaLinks">'.$web;
		$links.= '<a id="'.$idS.'" class="sisel" onclick="elig(\''.$idS.'\',\''.$voces.'\')" title="Seleccionar" ><i class="far fa-square"></i>&nbsp;Seleccionar</a>';
		$links.= '</div>';
			
		$fila.= $links;				

		$rs->MoveNext();
	}//while
	
	//$fila = normalHtml($fila);	
	echo utf8_encode($fila);
}

/*
function resaltar($cadena,$vector,$color){//recibe: texto, vector con la/s paralabras a resaltar y color.
	$permitidos='<br><p><span>';
	$cadena = strip_tags($cadena, $permitidos);//sacamos etiquetas que no interesen;
	//echo $cadena; exit;	
	$longVe = count($vector); //echo $longVe; exit;
	$longCa = str_word_count($cadena, 0); //echo $longCa; exit;
	for($i=0; $i<$longVe; $i++){		
		$buscar = $vector[$i]; //echo utf8_encode($buscar); exit;
		if(strlen($buscar)>3){
			//$buscar = strtoupper($buscar);
			$reemplazo = '<span style="background-color:'.$color.'; font-weight:bold;  ">'.$buscar.'</span>'; //echo $reemplazo; exit;
			$cadena = str_ireplace($buscar,$reemplazo,$cadena);		//echo $cadena; exit;
		}else{
			if($buscar>0){
				$reemplazo = '<span style="background-color:'.$color.'; font-weight:bold;  ">'.$buscar.'</span>'; //echo $reemplazo; exit;
				$cadena = str_ireplace($buscar,$reemplazo,$cadena);		//echo $cadena; exit;
			}
		}
	}//for				
	return $cadena;	
}


function removeEvilAttributes($tagSource){
	   $stripAttrib = "' (style|class)=\"(.*?)\"'i";
       $tagSource = stripslashes($tagSource);
       $tagSource = preg_replace($stripAttrib, '', $tagSource);
       return $tagSource;
}

function removeEvilTags($source){
   //return preg_replace('/<(.*?)>/ie', "'<'.removeEvilAttributes('\\1').'>'", $source);   
   $allowedTags='<a><br><b><h1><h2><h3><hr><i>' . 
   				'<img><li><ol><strong><table>' .
   				'<tr><td><th><u><ul><span>';
    $source = strip_tags($source, $allowedTags);
    return preg_replace('/<(.*?)>/ie', "'<'.removeEvilAttributes('\\1').'>'", $source);   
}
//$str='“esta es una prueba”';
//echo normalUtf8($str);
function normalUtf8($cadena){
	$entrada = '“'; $salida = '"';
	$entrada.= '”'; $salida.= '"';
	$entrada.= '—'; $salida.= '-';
	$entrada.= '—'; $salida.= '-';
	
	$normal = strtr($cadena,$entrada,$salida);
	return $normal;
}

*/
?>