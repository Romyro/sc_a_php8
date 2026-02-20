<?php

function acentos($cadena){	
	$buscar = array("á", "é", "í", "ó", "ú");
	$reemplazo = array("Á", "É", "Í", "Ó", "Ú");
	$cadena = str_ireplace($buscar,$reemplazo,$cadena);
	$buscar = array("-","_");
	$reemplazo = array(" - ", " - ");
	$cadena = str_ireplace($buscar,$reemplazo,$cadena);
	$buscar = array("  ","  -","-  ");
	$reemplazo = array(" ", " -","- ");
	$cadena = str_ireplace($buscar,$reemplazo,$cadena);	
	$cadena = str_ireplace("  "," ",$cadena);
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
		$reemplazo = '<span style="background-color:'.$color.'; font-size:90%; font-weight:bold;  ">'.$buscar.'</span>';
		$cadena = str_ireplace($buscar,$reemplazo,$cadena);		
	}//for				
	return $cadena;	
}
//<span style="font-weight:bold; color:#666666">

function strip_tags_attributes($sSource, $aAllowedTags = array(), $aDisabledAttributes = array('onabort', 'onactivate', 'onafterprint', 'onafterupdate', 'onbeforeactivate', 'onbeforecopy', 'onbeforecut', 'onbeforedeactivate', 'onbeforeeditfocus', 'onbeforepaste', 'onbeforeprint', 'onbeforeunload', 'onbeforeupdate', 'onblur', 'onbounce', 'oncellchange', 'onchange', 'onclick', 'oncontextmenu', 'oncontrolselect', 'oncopy', 'oncut', 'ondataavaible', 'ondatasetchanged', 'ondatasetcomplete', 'ondblclick', 'ondeactivate', 'ondrag', 'ondragdrop', 'ondragend', 'ondragenter', 'ondragleave', 'ondragover', 'ondragstart', 'ondrop', 'onerror', 'onerrorupdate', 'onfilterupdate', 'onfinish', 'onfocus', 'onfocusin', 'onfocusout', 'onhelp', 'onkeydown', 'onkeypress', 'onkeyup', 'onlayoutcomplete', 'onload', 'onlosecapture', 'onmousedown', 'onmouseenter', 'onmouseleave', 'onmousemove', 'onmoveout', 'onmouseover', 'onmouseup', 'onmousewheel', 'onmove', 'onmoveend', 'onmovestart', 'onpaste', 'onpropertychange', 'onreadystatechange', 'onreset', 'onresize', 'onresizeend', 'onresizestart', 'onrowexit', 'onrowsdelete', 'onrowsinserted', 'onscroll', 'onselect', 'onselectionchange', 'onselectstart', 'onstart', 'onstop', 'onsubmit', 'onunload'))
    {
        if (empty($aDisabledAttributes)) return strip_tags($sSource, implode('', $aAllowedTags));

        return preg_replace('/\s(' . implode('|', $aDisabledAttributes) . ').*?([\s\>])/', '\\2', preg_replace('/<(.*?)>/ie', "'<' . preg_replace(array('/javascript:[^\"\']*/i', '/(" . implode('|', $aDisabledAttributes) . ")[ \\t\\n]*=[ \\t\\n]*[\"\'][^\"\']*[\"\']/i', '/\s+/'), array('', '', ' '), stripslashes('\\1')) . '>'", strip_tags($sSource, implode('', $aAllowedTags))) );
    }


function removeEvilAttributes($tagSource)
{
      /* $stripAttrib = "'\\s(class)=\"(.*?)\"'i"; //remove classes from html tags;
       $htmlText = stripslashes($htmlText);
       $htmlText = preg_replace($stripAttrib, '', $htmlText);
       $stripAttrib = "/(font\-size|color|font\-family|line\-height):\\s".
              "(\\d+(\\x2E\\d+\\w+|\\W)|\\w+)(;|)(\\s|)/i";
//remove font-style,color,font-family,line-height from style tags in the text;
       $htmlText = stripslashes($tagSource);
       $htmlText = preg_replace($stripAttrib, '', $htmlText);
       $htmlText = str_replace(" style=\"\"", '', $htmlText); //remove empty style tags, after the preg_replace above (style="");
       return $htmlText;*/
	
	   $stripAttrib = "' (style|class)=\"(.*?)\"'i";
       $tagSource = stripslashes($tagSource);
       $tagSource = preg_replace($stripAttrib, '', $tagSource);
       return $tagSource;
}

function removeEvilTags($source)
{
   //return preg_replace('/<(.*?)>/ie', "'<'.removeEvilAttributes('\\1').'>'", $source);
   
   $allowedTags='<a><br><b><h1><h2><h3><hr><i>' . 
   				'<img><li><ol><strong><table>' .
   				'<tr><td><th><u><ul><span>';
    $source = strip_tags($source, $allowedTags);
    return preg_replace('/<(.*?)>/ie', "'<'.removeEvilAttributes('\\1').'>'", $source);   
}
$str='“esta es una prueba”';
//echo normalUtf8($str);
function normalUtf8($cadena){
	$entrada = '“'; $salida = '"';
	$entrada.= '”'; $salida.= '"';
	$entrada.= '—'; $salida.= '-';
	$entrada.= '—'; $salida.= '-';
	
	$normal = strtr($cadena,$entrada,$salida);
	return $normal;
}

function normaliza($string){
	$string = "11";
	return $string;
	/* $a = 'Ã¡Ã©Ã­Ã³ÃºÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏĞÑÒÓÔÕÖØÙÚÛÜİŞ
ßàáâãäåæçèéêëìíîïğñòóôõöøùúûıışÿRr';
    $b = 'áéíóúaaaaaaaceeeeiiiidnoooooouuuuy
bsaaaaaaaceeeeiiiidnoooooouuuyybyRr';
    $string = utf8_decode($string);    
    $string = strtr($string, utf8_decode($a), $b);
    $string = strtolower($string);
    return utf8_encode($string); 
	/*
	$entrada = "Ã¡"; $salida = "á";
	$entrada.= "Ã"; $salida.= "Á";
	$entrada.= "Ã©"; $salida.= "é";
	$entrada.= "Ã‰"; $salida.= "É";
	$entrada.= "Ã­"; $salida.= "í";
	$entrada.= "Ã"; $salida.= "Í";
	$entrada.= "Ã³"; $salida.= "ó";
	$entrada.= "Ã“"; $salida.= "Ó";
	$entrada.= "Ãº"; $salida.= "ú";
	$entrada.= "Ãš"; $salida.= "Ú";
	$normal = strtr($cadena,$entrada,$salida);
	//echo $normal; exit;
	return $normal;
	*/
}
//echo normalUtf8($str); exit;
//$prueba = strtr($palabra,'“”','""');
//echo "PALABRA: ".$palabra."  PRUEBA: ".$prueba; exit;
/*
$text = '<p  class="MsoNormal"><span style="font-size: 10.5pt; line-height: 150%; font-family: Verdana">Com o compromisso de pioneirismo e aprimoramento, caracter&iacute;sticas da Oftalmocl&iacute;nica, novos equipamentos foram adquiridos para exames e diagn&oacute;sticos ainda mais precisos:</span></p>'; //This text is in brazillian portuguese ;D

$t = removeEvilTags($text);
echo $t."<br><br>";
//echo htmlentities(removeEvilTags($text))."\r\n";

//This is return: <p style="font-weight: bold"><span>Com o compromisso de pioneirismo e aprimoramento, caracter&iacute;sticas da Oftalmocl&iacute;nica, novos equipamentos foram adquiridos para exames e diagn&oacute;sticos ainda mais precisos:</span></p>
*/




function makeASCII($a){
  $find[] = "=\r\n";
  $replace[] = "";
 
  for($i=0; $i < 256; $i++){
    $find[] = "=".dechex($i)."";
    $replace[] = chr($i);
  }
  $a = str_replace($find,$replace,$a);
  return $a;
 } 
 
 

function niceURL($string)
    {
$que = array( 'Ã¡','Ã©','Ã­','Ã³','Ãº','Ã¡','Ã','Ã‰','Ã','Ã“','Ãš' );
$por = array( 'á','é','í','ó','ú','Á','É','Í','Ó','Ú' );

  return  str_replace( $que,$por,$string );
}

function bien($cadena){
$que = array('ñ','Ñ','á',"é",'í','ó','ú','Á','É','Í','Ó','Ú','â','Â','ä','Ä','ê','Ê','ë','Ë','î','Î','ï','Ï','ô','Ô','ö','Ö','û','Û','ü','Ü','"','¿','¡','º','°','ª','à','è','ì','ò','ú');
$por = array('&ntilde;','&Ntilde;','&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&acirc;','&Acirc;','&auml;','&Auml;','&ecirc;','&Ecirc;','&euml;','&Euml;','&icirc;','&Icirc;','&iuml;','&Iuml;','&ocirc;','&Ocirc;','&ouml;','&Ouml;','&ucirc;','&Ucirc;','&uuml;','&Uuml;','&quot;','&iquest;','&iexcl;','&ordm;','&deg;','&ordf;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;');	
 return  str_replace($que,$por,$cadena);
}

function noBlancos($cadena){
$cadena = trim($cadena);
$que = '  ';
$por = ' ';
 return  str_replace($que,$por,$cadena);
}

/*
$ver ="áéíóú";
echo "<br>".$ver;
$v = urlencode($ver);
//$v = ord($ver);
echo "<br>".$v;


/*
function utf2latin($text) {
   $text=htmlentities($text,ENT_COMPAT,'UTF-8');
   //return $text;
   return html_entity_decode($text,ENT_COMPAT,'ISO-8859-1');
}
*/
?>