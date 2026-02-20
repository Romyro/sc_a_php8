<?php
/*function guiones($r){
	$r = str_replace("-"," - ", $r);
	return $r;
}*/

/*$d = "EMPLEO PUBLICO - SUMARIO - SUSPENSION PREVENTIVA - RETENCI”N DE SALARIOS - ";
$t = guiones($d);
echo $d."<br>";
echo $t;*/


function sinGuiones($s){
	//string ereg_replace  ($modelo, $reemplazo, $stringRecibido)
	do{
		$s = eregi_replace(" -","-",$s);
	}while(eregi(" -",$s));
	do{
		$s = eregi_replace("- ","-",$s);
	}while(eregi("- ",$s));
	do{$s=eregi_replace("--","-",$s);}while(eregi("--",$s));
//	do{$s=eregi_replace("-"," - ",$s);}while(eregi("-",$s));
//	$s = eregi_replace("&nbsp;&nbsp;", "&nbsp;",$s);
	$s = eregi_replace("^-+|-+$","", $s);
	$s = eregi_replace("-{1,}"," - ",$s);	
	//$s = eregi_replace(" {0,}"," ", $s);
	return $s;
}

function guiones($s){
	//string ereg_replace  ($modelo, $reemplazo, $stringRecibido)
	do{
		$s = eregi_replace(" -","-",$s);
	}while(eregi(" -",$s));
	do{
		$s = eregi_replace("- ","-",$s);
	}while(eregi("- ",$s));
	do{$s=eregi_replace("--","-",$s);}while(eregi("--",$s));
//	do{$s=eregi_replace("-"," - ",$s);}while(eregi("-",$s));
//	$s = eregi_replace("&nbsp;&nbsp;", "&nbsp;",$s);
	$s = eregi_replace("^-+|-+$","", $s);
	$s = eregi_replace("-{1,}"," - ",$s);	
	//$s = eregi_replace(" {0,}"," ", $s);
	return $s;
}

function sinBlancos(&$frase){
  //sacar espacios blancos de inicio y final
  $frase = trim($frase);
  do{
     $frase = eregi_replace("  ", " ", $frase); //sacar posibles espacios blancos dem·s intermedios
  }while (eregi("  ", $frase));
  return $frase;
}//end function Procesar($frase)


function normalHtml($cadena){
	$cadena = str_replace('·', '&aacute;', $cadena); 
	$cadena = str_replace('È', '&eacute;', $cadena);
	$cadena = str_replace('Ì', '&iacute;', $cadena);
	$cadena = str_replace('Û', '&oacute;', $cadena);
	$cadena = str_replace('ˆ', '&ouml;', $cadena);
	$cadena = str_replace('˙', '&uacute;', $cadena);
	$cadena = str_replace('¸', '&uuml;', $cadena);
	$cadena = str_replace('¡', '&Aacute;', $cadena);	
	$cadena = str_replace('…', '&Eacute;', $cadena);
	$cadena = str_replace('Õ', '&Iacute;', $cadena);
	$cadena = str_replace('”', '&Oacute;', $cadena);
	$cadena = str_replace('÷', '&Ouml;', $cadena);
	$cadena = str_replace('⁄', '&Uacute;', $cadena);
	$cadena = str_replace('‹', '&Uuml;', $cadena);
	$cadena = str_replace('Ò', '&ntilde;', $cadena);
	$cadena = str_replace('—', '&Ntilde;', $cadena);
	$cadena = str_replace('∫', '&deg;', $cadena);
	$cadena = str_replace('∞', '&deg;', $cadena);
	$cadena = str_replace('"', '&quot;', $cadena);
	$cadena = str_replace('ë', '&lsquo;', $cadena);
	$cadena = str_replace('í', '&rsquo;', $cadena);
	$cadena = str_replace('ì', '&ldquo;', $cadena);
	$cadena = str_replace('î', '&rdquo;', $cadena);
	$cadena = str_replace('ñ', '-', $cadena);	
	
	return $cadena;
}
/*
function Vectorizar($frase){
	$vector = split(" ", $frase);
  	$longitud = count($vector);
	return $vector;
}

function comparaFechas($fecha1,$fecha2){
	if (preg_match("/[0-9]{1,2}\/[0-9]{1,2}\/([0-9][0-9]){1,2}/",$fecha1))
		list($dia1,$mes1,$aÒo1)=split("/",$fecha1);
    if (preg_match("/[0-9]{1,2}-[0-9]{1,2}-([0-9][0-9]){1,2}/",$fecha1))
        list($dia1,$mes1,$aÒo1)=split("-",$fecha1);
    if (preg_match("/[0-9]{1,2}\/[0-9]{1,2}\/([0-9][0-9]){1,2}/",$fecha2))
        list($dia2,$mes2,$aÒo2)=split("/",$fecha2);
	if (preg_match("/[0-9]{1,2}-[0-9]{1,2}-([0-9][0-9]){1,2}/",$fecha2))
		list($dia2,$mes2,$aÒo2)=split("-",$fecha2);
        $dif = mktime(0,0,0,$mes1,$dia1,$aÒo1) - mktime(0,0,0, $mes2,$dia2,$aÒo2);
        return ($dif);                         
}
function convertirFecha($fe)//$fe=fecha
{
  $vector_fe = split("/", $fe);
  $dd = $vector_fe[0];
  //echo "<br>".$dd."<br>";
  $mm = $vector_fe[1];
  //echo $mm."<br>";
  $aa = $vector_fe[2];
  //echo $aa."<br>";
  //$fe = $aa."-".$mm."-".$dd;
  $fe = $aa.$mm.$dd;
  //echo $fe;
  return $fe;
}//end function


function sacarComillas($cadena){
	$ca = str_replace("\"","\'", $cadena);
	return $ca;
}

function modificarEtiquetas($cadena){
	$ca = str_replace("<", "&lt;", $cadena);
	$ca = str_replace(">", "&gt;", $cadena);
	return $ca;
}



function utfVer($cadena) {
	$cadena = str_replace('√°', '·', $cadena); //·
	$cadena = str_replace('√©', 'È', $cadena); //È
	$cadena = str_replace('√', 'Ì', $cadena); //Ì
	$cadena = str_replace('Ì≥', 'Û', $cadena); //Û
	$cadena = str_replace('Ì∂', 'ˆ', $cadena); //ˆ
	$cadena = str_replace('Ì∫', '˙', $cadena);//˙
	$cadena = str_replace('Ìº', '¸', $cadena);//¸
	$cadena = str_replace('ÌÅ', '¡', $cadena);//¡
	$cadena = str_replace('Ìâ', '…', $cadena);//…
	$cadena = str_replace('Ìç', 'Õ', $cadena);//Õ
	$cadena = str_replace('Ìì', '”', $cadena);//”
	$cadena = str_replace('Ìö', '⁄', $cadena);//⁄
	$cadena = str_replace('Ìñ', '÷', $cadena);//÷ 
	$cadena = str_replace('Ìú', '‹', $cadena);//‹
	$cadena = str_replace('Ì±', 'Ò', $cadena);//Ò
	$cadena = str_replace('Ìë', '—', $cadena);//—	
	$cadena = str_replace('¬∫', '∫', $cadena);
	$cadena = str_replace('¬∞', '∞', $cadena);
	$cadena = str_replace('\"', '"', $cadena);
	$cadena = str_replace('‚Äò', 'ë', $cadena);
	$cadena = str_replace('‚Äô', 'í', $cadena);
	$cadena = str_replace('‚Äú', 'ì', $cadena);
	$cadena = str_replace('‚Äù', 'î', $cadena);
	$cadena = str_replace('¬ø', 'ø', $cadena);//ø
	return $cadena;
}
*/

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
$str='ìesta es una pruebaî';
//echo normalUtf8($str);
function normalUtf8($cadena){
	$entrada = 'ì'; $salida = '"';
	$entrada.= 'î'; $salida.= '"';
	$entrada.= 'ó'; $salida.= '-';
	$entrada.= 'ó'; $salida.= '-';
	
	$normal = strtr($cadena,$entrada,$salida);
	return $normal;
}
//echo normalUtf8($str); exit;
//$prueba = strtr($palabra,'ìî','""');
//echo "PALABRA: ".$palabra."  PRUEBA: ".$prueba; exit;
/*
$text = '<p  class="MsoNormal"><span style="font-size: 10.5pt; line-height: 150%; font-family: Verdana">Com o compromisso de pioneirismo e aprimoramento, caracter&iacute;sticas da Oftalmocl&iacute;nica, novos equipamentos foram adquiridos para exames e diagn&oacute;sticos ainda mais precisos:</span></p>'; //This text is in brazillian portuguese ;D

$t = removeEvilTags($text);
echo $t."<br><br>";
//echo htmlentities(removeEvilTags($text))."\r\n";

//This is return: <p style="font-weight: bold"><span>Com o compromisso de pioneirismo e aprimoramento, caracter&iacute;sticas da Oftalmocl&iacute;nica, novos equipamentos foram adquiridos para exames e diagn&oacute;sticos ainda mais precisos:</span></p>
*/
?>