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
	$permitidos='<br><p>';
	$cadena = strip_tags($cadena, $permitidos);//sacamos etiquetas que no interesen;
	$longVe = count($vector);
	$longCa = str_word_count($cadena, 0);
	for($i=0; $i<$longVe; $i++){
		$buscar = $vector[$i];
		$buscar = strtoupper($buscar);
		if(strlen($buscar)>3 OR $buscar=="art" OR $buscar=="ART") {
			$reemplazo = '<span style="background-color:'.$color.'; font-size:90%; font-weight:bold;  ">'.$buscar.'</span>';
			$cadena = str_ireplace($buscar,$reemplazo,$cadena);	
		}	
	}//for				
	return $cadena;	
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