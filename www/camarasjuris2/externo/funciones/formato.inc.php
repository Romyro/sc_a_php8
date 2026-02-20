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
	
	while(!$rs->EOF) {				
		$idF = $rs->fields['id_fallo'];			
		$tr = $rs->fields['tribunal'];	
		$fe = $rs->fields['fecha']; 
		$fe = date("d/m/Y",strtotime($fe)); 
		$nu = $rs->fields['numero'];
		$ca = $rs->fields['caratula']; 
		$ju = $rs->fields['juez'];
		$ub = $rs->fields['ubicacion'];
		$ww = $rs->fields['www'];		
		$idS = $rs->fields['id_sumario'];	
		$voces = $rs->fields['voces'];	
		$sumario = $rs->fields['sumario'];	
		$mantiene = $rs->fields['mantiene'];	
		$modifica = $rs->fields['modifica'];	
		
		//tesauro
		if($voces!=""){
			//tomar las voces y agregar espacio antes y después de guión			
			$voz = guiones($voces); 
			//resaltar($cadena,$vector,$color){//recibe: texto, vector con la/s paralabras a resaltar y color.			
			//Resaltar
			if($tesauro!="" OR $libre!=""){
				$vector1 = split('-', $tesauro);
				$vector2 = split(" ", strtoupper($libre)); 
				$vector = array_merge($vector1, $vector2);
				$voz = resaltar($voz,$vector,"#D1FAFA");
			}
			/*if($tesauro!=""){$vector = split('-', $tesauro);
				$voz = resaltar($voz,$vector,"#D1FAFA");
			}
			
			
			if($libre!=""){
				$libre = strtoupper($libre);
				$vector = split(" ", $libre); 
				$voz = resaltar($voz,$vector,"#FFFADB");	
			}
			*/
			$fila.= '<div class="lineaV">'.strtoupper($voz).'</div>'; 
		}
		//texto sumario
		if($sumario!=""){
			//resaltar
					
			if($libre!=""){$vector = split(" ", strtolower($libre)); 
				$sumario = resaltar($sumario,$vector,"#FFFADB");
			}
			if($tesauro!=""){$vector = split(' ', $libre);
				//$voz = resaltar($voz,$vector,"#D1FAFA");
			}
			$fila.= '<div class="linea">'.$sumario.'</div>'; 
		}
		
		$e = '<div class="expte">';
		//numero
		if($nu!=""){
			//resaltar
			if($libre!=""){$vector = split(" ", $libre); 
				$nu = resaltar($nu,$vector,"#FFFADB");
			}
			$e.=$nu."&nbsp;&nbsp;&nbsp;"; 
		}
		//caratula
		if($ca!=""){
			//resaltar
			if($libre!=""){$vector = split(" ", $libre); 
				$ca = resaltar($ca,$vector,"#FFFADB");
			}
			$e.=strtoupper($ca); 
		}
		$e.= '</div>';
		$fila.=$e;		
		//número sumario
		if($idS){$fila.='<div class="lineaMas"><label>Sumario N&deg;: </label>'.$idS.'</div>'; }
		//fecha
		if($fe!=""){$fila.='<div class="lineaMas"><label>Fecha: </label>'.$fe.'</div>'; }
		//ubicacion
		if($ub!=""){$fila.='<div class="lineaMas"><label>Ubicacion: </label>'.$ub.'</div>'; }
		//juez
		if($ju!=""){			
			//resaltar
			if($libre!=""){$vector = split(" ", $libre); 
				$ju = resaltar($ju,$vector,"#FFFADB");
			}
			$fila.='<div class="lineaMas"><label>Juez: </label>'.strtoupper($ju).'</div>'; 
		}		
		//tribunal	
		$t= '<div class="lineaMas"><label>Tribunal: </label>';
		switch($tr){
			case "1CC1": $t.= "1&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CC2": $t.= "2&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CC3": $t.= "3&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CC4": $t.= "4&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CC5": $t.= "5&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CM1": $t.= "C&aacute;mara de Apelaciones de Familia - 1&deg; Circunsc. Judicial"; break;
			default: $t.= " - "; break;
		}
		$t.='</div>';
		$fila.=$t;
			
		if($mantiene>0){$fila.='<div class="lineaMas"><label>Mantiene: </label><a style="margin:2px 1px;" id="s'.$mantiene.'" href="#" onclick="buscarS(\''.$mantiene.'\',event)">Ver Sumario que Mantiene</a></div><div id="aso'.$mantiene.'" class="asociados"></div>'; }
			
		if($ww!=""){$web = '<a href="'.$ww.'" target="_blank" class="l_elige" >Fallo Completo</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'; }					
		
		$links = '<div class="lineaLinks">'.$web;
		$links.= '<a id="'.$idS.'" class="l_elige" onclick="elig(\''.$idS.'\',\''.$voces.'\')" title="Seleccionar" >Seleccionar</a>';
		$links.= '</div>';
			
		$fila.= $links;				

		$rs->MoveNext();
	}//while
	
	$fila = normalHtml($fila);	
	echo utf8_encode($fila);
}
/*
function guiones($s){
	$s = eregi_replace("^-+|-+$","", $s);
	$s = eregi_replace("-{1,}"," - ",$s);	
	$s = eregi_replace("  ", " ", $s);
	return $s;
}
/*
function sinBlancos(&$frase){
  //sacar espacios blancos de inicio y final
  $frase = trim($frase);
  do{
     $frase = eregi_replace("  ", " ", $frase); //sacar posibles espacios blancos demás intermedios
  }while (eregi("  ", $frase));
  return $frase;
}//end function Procesar($frase)


function normalHtml($cadena){
	$cadena = eregi_replace('á', '&aacute;', $cadena); 
	$cadena = eregi_replace('é', '&eacute;', $cadena);
	$cadena = eregi_replace('í', '&iacute;', $cadena);
	$cadena = eregi_replace('ó', '&oacute;', $cadena);
	$cadena = eregi_replace('ö', '&ouml;', $cadena);
	$cadena = eregi_replace('ú', '&uacute;', $cadena);
	$cadena = eregi_replace('ü', '&uuml;', $cadena);
	$cadena = eregi_replace('Á', '&Aacute;', $cadena);	
	$cadena = eregi_replace('É', '&Eacute;', $cadena);
	$cadena = eregi_replace('Í', '&Iacute;', $cadena);
	$cadena = eregi_replace('Ó', '&Oacute;', $cadena);
	$cadena = eregi_replace('Ö', '&Ouml;', $cadena);
	$cadena = eregi_replace('Ú', '&Uacute;', $cadena);
	$cadena = eregi_replace('Ü', '&Uuml;', $cadena);
	$cadena = eregi_replace('ñ', '&ntilde;', $cadena);
	$cadena = eregi_replace('Ñ', '&Ntilde;', $cadena);
	//$cadena = str_replace('"', '&quot;', $cadena);
	//$cadena = str_replace('‘', '&lsquo;', $cadena);
	//$cadena = str_replace('’', '&rsquo;', $cadena);
	$cadena = eregi_replace('¿', '&iquest;', $cadena);
	$cadena = eregi_replace('º', '&deg;', $cadena);
	$cadena = eregi_replace('°', '&deg;', $cadena);
	$cadena = eregi_replace("”","",$cadena);
	$cadena = eregi_replace('“','',$cadena);
	$cadena = eregi_replace('–',' - ',$cadena);  
	$cadena = eregi_replace('—','&ndash;',$cadena);
	return $cadena;
}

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