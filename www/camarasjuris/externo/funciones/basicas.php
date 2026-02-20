<?php

function guiones($s){
	$s = eregi_replace("^-+|-+$","", $s);
	$s = eregi_replace("-{1,}"," - ",$s);	
	$s = eregi_replace("  ", " ", $s);
	return $s;
}

function sinBlancos(&$frase){
  //sacar espacios blancos de inicio y final
  $frase = trim($frase);
  do{
     $frase = eregi_replace("  ", " ", $frase); //sacar posibles espacios blancos demás intermedios
  }while (eregi("  ", $frase));
  return $frase;
}//end function Procesar($frase)


function normalHtml($cadena){
	/*$cadena = eregi_replace('á', '&aacute;', $cadena); 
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
*/
}

function highlightStr($haystack, $needle, $highlightStyle) {

    if (strlen($haystack) < 1 || strlen($needle) < 1) {
       return $haystack;
    }

    preg_match_all("/$needle+/i", $haystack, $matches);

    $matches[0] = array_unique($matches[0]);

    if (is_array($matches[0]) && count($matches[0]) >= 1) {
        foreach ($matches[0] as $ii=>$match)
            $replace[$ii]='<span class="resaltado">'.$match.'</span>';

        $haystack = str_replace($matches[0], $replace, $haystack);
    }

    return $haystack;
}


function resaltar($cadena,$V,$color){ 
	// Eliminar vacíos y saltos de lineas
	$cadena = preg_replace('/\s\s+/', ' ', $cadena);	
	
	for($j=0; $j < count($V); $j++){
		
		if(strlen(trim($V[$j])) > 2){				
			
			$pos = strpos($V[$j], '/');
			if ($pos !== false){$V[$j] = str_replace('/','\/',$V[$j]); }
			
			$regex = '/';
			$regex.= '(^|:|;|,|\-|_|\.|\/|\s)'.$V[$j].'([sS]*|:|;|,|\-_|\.|\s)';	
			$regex.= '|'.$V[$j].'[sS:;,\-_]*';
			$regex.= '/i';// echo "<hr>regex/patron: ". $regex."<br>";  
			
			$v1 = "/".trim($V[$j])."/i"; //echo "v1 ".$v1."<br>";
			$v2 = '<span class="resaltado">'.$V[$j].'</span>'; //echo "v2: ". $v2."<br>"; 
			
			// Verificar si la cadena tienes enlaces
			$c = preg_match_all('/(?=<a)|(?<=\/a>)/',$cadena,$estar);
			if($c >1){
				$Cadena = preg_split('/(?=<a)|(?<=\/a>)/', $cadena); //print_r($Cadena); //exit;
				
				for($i=0; $i < count($Cadena); $i++) {
					$anchor = preg_match_all('/(?=<a)|(?<=\/a>)/',$Cadena[$i],$coinciden,PREG_OFFSET_CAPTURE);  					
					if($anchor === 0){//echo "<br>Cadena[".$i."]: ".$Cadena[$i]."<br>";
						if(strlen(trim($V[$j])) > 2){							
							$encontrado = preg_match_all($regex,$Cadena[$i],$coincidencias); //echo $encontrado."<br>";							
							if($encontrado > 0 ){							
								$v1 = "/".trim($V[$j])."/i"; echo "v1 ".$v1."<br>";
								$v2 = ' <span class="resaltado">'.$V[$j].'</span> '; //echo "v2: ". $v2."<br>"; 
								$Cadena[$i] = preg_replace($v1,$v2,$Cadena[$i]); //echo $Cadena[$i]."<hr>";							
							}// if($encontrado)							
						} // if(strlen(trim($V[$j])) > 2)
					} //if($anchor === 0)
				} // for($i=0; $i < count($Cadena); $i++)

				$cadena = implode(" ",$Cadena);				
			}else{		
			
				//echo $regex."<br>";
				$encontrado = preg_match_all($regex, $cadena, $coincidencias, PREG_OFFSET_CAPTURE);				
				if($encontrado){
					//print "Se han encontrado $encontrado coincidencias.<br>";
					
					foreach($coincidencias[0] as $coincide){
						//print "Cadena: '$coincide[0]' - Posición: $coincide[1]<br>";					
						//echo 'Reemplazar '.$coincide[0].' con <span style="font-weight:bold;color:#FF6000;">'.$coincide[0].'</span><br>';
					
					//	$v1 = "/".$coincide[0]."/i"; echo "v1 ".$v1."<br>";
					//	$v2 = '<span class="resaltado">'.$coincide[0].'</span>'; echo "v2: ". $v2."<br>"; 
						
						$vi = $coincide[0];
						$v2 = '<span  class="resaltado">'.$coincide[0].'</span>';
						
						//echo '<hr>'.$cadena."<br>";
						
						$cadena = preg_replace($v1,$v2,$cadena);
					} // foreach				
				} // if{$encontrado)					
				
			} // if($c >1){		
			
		} // (strlen(trim($V[$j])) > 2)
		
	} // ($j=0; $j < count($V); $j++)
	
	// Reemplazar posibles '\/'
	$pos =  strpos($cadena, '\/');
	if ($pos !== false){$cadena = str_replace('\/','/',$cadena); }
	
	return $cadena;
}


function resaltarTe($cadena,$V){
	$C = array();
	// Estamos trando las voces o sea el Tesauro
	$pos = strpos($cadena, '-');
	if($pos !== false){$C = explode(' - ',$cadena); }
	else{array_push($C,$cadena); } // print_r($C);
	
	for($i = 0; $i < count($V); $i++){
		for($j = 0; $j < count($C); $j++){
			if($V[$i] == $C[$j]){			
				$C[$j] = '<span class="resaltado">'.$C[$j].'</span>';			
			}
		} // for $j			
	} // for $i
	
	$ca = implode(' - ', $C);
	return $ca;
}




function subrayar($cadena, $V){
	
	$no_permitidas= array ("á","é","í","ó","ú","Á","É","Í","Ó","Ú");
	$permitidas= array ("a","e","i","o","u","A","E","I","O","U");

	for($i=0; $i<count($V); $i++){
		// Pasar a mayúsculas
		$buscar = mb_strtoupper($V[$i], 'UTF-8'); 
		// Sacar acentos
		$buscar = str_replace($no_permitidas, $permitidas ,$buscar);
		//echo $buscar."<br>";
		$reemplazo = '<span class="subraya">'.$buscar.'</span>';
		$cadena = str_ireplace($buscar,$reemplazo,$cadena);
	} // for
	
	return $cadena;
	
}



function resaltar22($cadena,$V,$color){ //echo $cadena; exit;
	// Eliminar vacíos y saltos de lineas
	$cadena = preg_replace('/\s{2,}/', ' ', $cadena);	
	//print_r($V); exit;
	for($j=0; $j < count($V); $j++){ 
		if(strlen(trim($V[$j])) > 2){				
			
			$regex = '/';
			$regex.= '(^|:|;|,|\-|_|\.|\s)'.trim($V[$j]).'([sS]*|:|;|,|\-_|\.|\s)';	
			$regex.= '|'.trim($V[$j]).'[sS:;,\-_]*';
			$regex.= '/i'; //echo "<hr>regex/patron: ". $regex."<br>";  exit;
			
			$v1 = "/".trim($V[$j])."/i"; //echo "v1 ".$v1."<br>";
			$v2 = '<span class="resaltado">'.trim($V[$j]).'</span>'; //echo "v2: ". $v2."<br>"; 
			
			// Verificar si la cadena tienes enlaces
			$c = preg_match_all('/(?=<a)|(?<=\/a>)/',$cadena,$estar);
			if($c >1){
				$Cadena = preg_split('/(?=<a)|(?<=\/a>)/', $cadena); //print_r($Cadena); //exit;
				
				for($i=0; $i < count($Cadena); $i++) {
					$anchor = preg_match_all('/(?=<a)|(?<=\/a>)/',$Cadena[$i],$coinciden,PREG_OFFSET_CAPTURE);  
					//echo "anchor: ". $anchor."<br>";
					if($anchor === 0){
						//echo "<br>Cadena[".$i."]: ".$Cadena[$i]."<br>";
						if(strlen(trim($V[$j])) > 2){							
							$encontrado = preg_match_all($regex,$Cadena[$i],$coincidencias); //echo $encontrado."<br>";							
							if($encontrado > 0 ){							
								$v1 = "/".trim($V[$j])."/"; //echo "v1 ".$v1."<br>";
								$v2 = '<span class="resaltado">'.trim($V[$j]).'</span>'; //echo "v2: ". $v2."<br>"; 
								$Cadena[$i] = preg_replace($v1,$v2,$Cadena[$i]);
								//echo $Cadena[$i]."<hr>";							
							}// if($encontrado)
							
						} // if(strlen(trim($V[$j])) > 2)
					} //if($anchor === 0)
				} // for($i=0; $i < count($Cadena); $i++)

				$cadena = implode(" ",$Cadena);				
			}else{		
				$encontrado = preg_match_all($regex, $cadena, $coincidencias, PREG_OFFSET_CAPTURE);				
				if($encontrado){
					//print "Se han encontrado $encontrado coincidencias.<br>";
					foreach($coincidencias[0] as $coincide){
						//print "Cadena: '$coincide[0]' - Posición: $coincide[1]<br>";					
						//echo 'Reemplazar '.$coincide[0].' con <span style="font-weight:bold;color:#FF6000;">'.$coincide[0].'</span><br>';
						$v1 = "/".trim($coincide[0])."/";
						$v2 = '<span class="resaltado">'.trim($coincide[0]).'</span>';
						$cadena = preg_replace($v1,$v2,$cadena);
					} // foreach				
				} // if{$encontrado)					
				
			} // if($c >1){		
			
		} // (strlen(trim($V[$j])) > 2)
		
	} // ($j=0; $j < count($V); $j++)
	
	return $cadena;
}


	
function highlight($astring, $aword) {
	if (!is_array ($aword) || !is_string ($astring) || empty ($aword) ) {
    	return false;
        }

        $aword = implode ('|', $aword);
        return preg_replace ('@\b('.$aword.')\b@si', '<span class="resaltado">$1</span>', $astring);
}









function resaltar2($cadena,$vector,$color){//recibe: texto, vector con la/s paralabras a resaltar y color.
//echo $cadena; exit;
	$permitidos='<br><p>';
	$cadena = strip_tags($cadena, $permitidos);//sacamos etiquetas que no interesen;
	$longVe = count($vector);
	$longCa = str_word_count($cadena, 0);
	for($i=0; $i<$longVe; $i++){
		$buscar = $vector[$i];
	//	$buscar = strtoupper($buscar);
		if(strlen($buscar)>3 OR $buscar=="art" OR $buscar=="ART") {
			//$reemplazo = '<span style="background-color:'.$color.'; font-size:90%; font-weight:bold;  ">'.$buscar.'</span>';
		//	$reemplazo = '<span style="background-color:'.$color.'; font-size:inherit; font-weight:inherit;  ">'.$buscar.'</span>';
			$reemplazo ='<span class="resaltado">'.$buscar.'</span>';
			$cadena = str_ireplace($buscar,$reemplazo,$cadena);	
		}	
	}//for				
	return $cadena;	
}




function resaltar3($contentBlock, array $keywords, $color) {
	$highlightedContentBlock = $contentBlock;
    foreach ($keywords as $singleKeyword) {
	    $highlightedKeyword = '<span class = "resaltado">' . $singleKeyword . '</span>';
    	$highlightedContentBlock = str_ireplace($singleKeyword, $highlightedKeyword, $highlightedContentBlock);
    }   
    return $highlightedContentBlock;
}





function resaltar4($cadena, $V, $color){ 
//echo "cadena: ".$cadena."<br>vector";
//print_r($V); exit;
	
	$S = array(":",";",",",".","?","!"); //$S=signos de puntuacion
	for($i=0;$i<count($S);$i++){
		$cadena = str_replace($S[$i],$S[$i].' ',$cadena); //echo $cadena; 
	}
	$S = array('-','_'); //$S=signos separados por espacios antes y despues
	for($i=0;$i<count($S);$i++){$cadena = str_replace($S[$i],' '.$S[$i].' ',$cadena); }		
	$cadena = trim($cadena);
	//echo $cadena; exit;

	for($k=0; $k < count($V); $k++){
		if(strlen($V[$k])>2){
				$vj = $V[$k];
				$vj = trim($vj); //echo $vj; exit;
				$patron = '/';
				$patron.= '(^|:|;|,|\-|_|\.|\s)'.$vj.'([sS]*|:|;|,|\-_|\.|\s)';		
				$patron.= '|'.$vj.'[sS:;,\-_]*$';
				$patron.= '/i'; //echo $patron; exit;
				preg_match_all($patron,$cadena,$coincidencias); //echo $cadena; exit;
				
				foreach($coincidencias as $coincide){
					
					//print_r($coincide); exit;
					
					$v1 = "/".trim($coincide[0])."/"; // echo "v1 ".$v1; echo "<br>"; exit;
					$v2 = '<span class="resaltado">'.$coincide[0].'</span>'; //echo $v2; return;
					$cadena = preg_replace($v1,$v2,$cadena);
				} 
		}
    
	} // for

	return $cadena;

/*

	$L = count($V);  //echo $L; exit; //return;
	for($j=0;$j<$L;$j++){
		if(strlen($V[$j])>2){
			$vj = $V[$j];
			$vj = trim($vj);
			$patron = '/';
			$patron.= '(^|:|;|,|\-|_|\.|\s)'.$vj.'([sS]*|:|;|,|\-_|\.|\s)';		
			$patron.= '|'.$vj.'[sS:;,\-_]*$';
			$patron.= '/i';
			
			//$encontrado = preg_match_all($patron,$cadena,$coincidencias,PREG_OFFSET_CAPTURE); //echo $encontrado; exit;
			preg_match_all($patron,$cadena,$coincidencias); //echo $encontrado; exit;
			//if($encontrado){
				print_r($coincidencias); exit;
				foreach($coincidencias as $coincide){
					$v1 = "/".trim($coincide[0])."/"; //echo "v1 ".$v1."<br>";
					$v2 = '<span class="resaltado">'.$coincide[0].'</span>'; //echo $v2; return;
					$cadena = preg_replace($v1,$v2,$cadena);
				}
				
			//}else{}	//print "No se han encontrado coincidencias.<br>"; 					
		}//if(strlen($V[$j])>2)
	}//for
	//echo $cadena; exit;
	return $cadena;
	*/

}






function strip_tags_attributes($sSource, $aAllowedTags = array(), $aDisabledAttributes = array('onabort', 'onactivate', 'onafterprint', 'onafterupdate', 'onbeforeactivate', 'onbeforecopy', 'onbeforecut', 'onbeforedeactivate', 'onbeforeeditfocus', 'onbeforepaste', 'onbeforeprint', 'onbeforeunload', 'onbeforeupdate', 'onblur', 'onbounce', 'oncellchange', 'onchange', 'onclick', 'oncontextmenu', 'oncontrolselect', 'oncopy', 'oncut', 'ondataavaible', 'ondatasetchanged', 'ondatasetcomplete', 'ondblclick', 'ondeactivate', 'ondrag', 'ondragdrop', 'ondragend', 'ondragenter', 'ondragleave', 'ondragover', 'ondragstart', 'ondrop', 'onerror', 'onerrorupdate', 'onfilterupdate', 'onfinish', 'onfocus', 'onfocusin', 'onfocusout', 'onhelp', 'onkeydown', 'onkeypress', 'onkeyup', 'onlayoutcomplete', 'onload', 'onlosecapture', 'onmousedown', 'onmouseenter', 'onmouseleave', 'onmousemove', 'onmoveout', 'onmouseover', 'onmouseup', 'onmousewheel', 'onmove', 'onmoveend', 'onmovestart', 'onpaste', 'onpropertychange', 'onreadystatechange', 'onreset', 'onresize', 'onresizeend', 'onresizestart', 'onrowexit', 'onrowsdelete', 'onrowsinserted', 'onscroll', 'onselect', 'onselectionchange', 'onselectstart', 'onstart', 'onstop', 'onsubmit', 'onunload'))
    {
        if (empty($aDisabledAttributes)) return strip_tags($sSource, implode('', $aAllowedTags));

        return preg_replace('/\s(' . implode('|', $aDisabledAttributes) . ').*?([\s\>])/', '\\2', preg_replace('/<(.*?)>/ie', "'<' . preg_replace(array('/javascript:[^\"\']*/i', '/(" . implode('|', $aDisabledAttributes) . ")[ \\t\\n]*=[ \\t\\n]*[\"\'][^\"\']*[\"\']/i', '/\s+/'), array('', '', ' '), stripslashes('\\1')) . '>'", strip_tags($sSource, implode('', $aAllowedTags))) );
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

?>