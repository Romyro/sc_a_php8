<?php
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

function normaliza($cadena){
	//str_replace  ( mixed $search  , mixed $replace  , mixed $subject  [, int &$count  ] )
	$entrada ='“'; $salida =''; $cadena = str_replace($entrada,$salida,$cadena); 
	$entrada= '”'; $salida= ''; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '"'; $salida= ''; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '\''; $salida= ''; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '—'; $salida= '-'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '—'; $salida= '-'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= 'Á'; $salida= 'A'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= 'É'; $salida= 'E'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= 'Í'; $salida= 'I'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= 'Ó'; $salida= 'O'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= 'Ú'; $salida= 'U'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= 'á'; $salida= 'a'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= 'é'; $salida= 'e'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= 'í'; $salida= 'i'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= 'ó'; $salida= 'o'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= 'ú'; $salida= 'u'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= 'º'; $salida= ''; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '°'; $salida= ''; $cadena= str_replace($entrada,$salida,$cadena);
	$entrada= '?'; $salida= ''; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '  '; $salida= ' '; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '.-'; $salida= ''; $cadena= str_replace($entrada,$salida,$cadena);
	$entrada= '..'; $salida= '.'; $cadena= str_replace($entrada,$salida,$cadena);
	return $cadena;
}

function normalTexto($cadena){
	//str_replace  ( mixed $search  , mixed $replace  , mixed $subject  [, int &$count  ] )
	$entrada ='“'; $salida ='"'; $cadena = str_replace($entrada,$salida,$cadena); 
	$entrada= '”'; $salida= '"'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '"'; $salida= '"'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '\\'; $salida= ''; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '—'; $salida= '-'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '—'; $salida= '-'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= 'º'; $salida= ''; $cadena= str_replace($entrada,$salida,$cadena); 
//	$entrada= 'o'; $salida= '&deg;'; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '°'; $salida= '&deg;'; $cadena= str_replace($entrada,$salida,$cadena);
	//$entrada= '?'; $salida= ''; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '  '; $salida= ' '; $cadena= str_replace($entrada,$salida,$cadena); 
	$entrada= '.-'; $salida= '.'; $cadena= str_replace($entrada,$salida,$cadena);
	$entrada= '..'; $salida= '.'; $cadena= str_replace($entrada,$salida,$cadena);
	return $cadena;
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
?>