<?php session_start(); ?>
<?php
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

function normalHtml($cadena){
	$cadena = str_replace('á', '&aacute;', $cadena); 
	$cadena = str_replace('é', '&eacute;', $cadena);
	$cadena = str_replace('í', '&iacute;', $cadena);
	$cadena = str_replace('ó', '&oacute;', $cadena);
	$cadena = str_replace('ö', '&ouml;', $cadena);
	$cadena = str_replace('ú', '&uacute;', $cadena);
	$cadena = str_replace('ü', '&uuml;', $cadena);
	$cadena = str_replace('Á', '&Aacute;', $cadena);	
	$cadena = str_replace('É', '&Eacute;', $cadena);
	$cadena = str_replace('Í', '&Iacute;', $cadena);
	$cadena = str_replace('Ó', '&Oacute;', $cadena);
	$cadena = str_replace('Ö', '&Ouml;', $cadena);
	$cadena = str_replace('Ú', '&Uacute;', $cadena);
	$cadena = str_replace('Ü', '&Uuml;', $cadena);
	$cadena = str_replace('ñ', '&ntilde;', $cadena);
	$cadena = str_replace('Ñ', '&Ntilde;', $cadena);
	$cadena = str_replace('º', '&deg;', $cadena);
	$cadena = str_replace('°', '&deg;', $cadena);
	$cadena = str_replace('"', '&quot;', $cadena);
	$cadena = str_replace('‘', '&lsquo;', $cadena);
	$cadena = str_replace('’', '&rsquo;', $cadena);
	$cadena = str_replace('“', '&ldquo;', $cadena);
	$cadena = str_replace('”', '&rdquo;', $cadena);
	//$cadena = str_replace('-', '&shy;', $cadena);	
	
	return $cadena;
}

function utfVer($cadena) {
	$cadena = str_replace('Ã¡', 'á', $cadena); //á
	$cadena = str_replace('Ã©', 'é', $cadena); //é
	$cadena = str_replace('Ã', 'í', $cadena); //í
	$cadena = str_replace('í³', 'ó', $cadena); //ó
	$cadena = str_replace('í¶', 'ö', $cadena); //ö
	$cadena = str_replace('íº', 'ú', $cadena);//ú
	$cadena = str_replace('í¼', 'ü', $cadena);//ü
	$cadena = str_replace('í', 'Á', $cadena);//Á
	$cadena = str_replace('í‰', 'É', $cadena);//É
	$cadena = str_replace('í', 'Í', $cadena);//Í
	$cadena = str_replace('í“', 'Ó', $cadena);//Ó
	$cadena = str_replace('íš', 'Ú', $cadena);//Ú
	$cadena = str_replace('í–', 'Ö', $cadena);//Ö 
	$cadena = str_replace('íœ', 'Ü', $cadena);//Ü
	$cadena = str_replace('í±', 'ñ', $cadena);//ñ
	$cadena = str_replace('í‘', 'Ñ', $cadena);//Ñ	
	$cadena = str_replace('Âº', 'º', $cadena);
	$cadena = str_replace('Â°', '°', $cadena);
	$cadena = str_replace('\"', '"', $cadena);
	$cadena = str_replace('â€˜', '‘', $cadena);
	$cadena = str_replace('â€™', '’', $cadena);
	$cadena = str_replace('â€œ', '“', $cadena);
	$cadena = str_replace('â€', '”', $cadena);
	$cadena = str_replace('Â¿', '¿', $cadena);//¿
	return $cadena;
}

function sinBlancos(&$frase){
  //sacar espacios blancos de inicio y final
  $frase = trim($frase);
  do{
     $frase = eregi_replace("  ", " ", $frase); //sacar posibles espacios blancos demás intermedios
  }while (eregi("  ", $frase));
  return $frase;
}//end function Procesar($frase)

function Vectorizar($frase){
	$vector = split(" ", $frase);
  	$longitud = count($vector);
	return $vector;
}

function comparaFechas($fecha1,$fecha2){
	if (preg_match("/[0-9]{1,2}\/[0-9]{1,2}\/([0-9][0-9]){1,2}/",$fecha1))
		list($dia1,$mes1,$año1)=split("/",$fecha1);
    if (preg_match("/[0-9]{1,2}-[0-9]{1,2}-([0-9][0-9]){1,2}/",$fecha1))
        list($dia1,$mes1,$año1)=split("-",$fecha1);
    if (preg_match("/[0-9]{1,2}\/[0-9]{1,2}\/([0-9][0-9]){1,2}/",$fecha2))
        list($dia2,$mes2,$año2)=split("/",$fecha2);
	if (preg_match("/[0-9]{1,2}-[0-9]{1,2}-([0-9][0-9]){1,2}/",$fecha2))
		list($dia2,$mes2,$año2)=split("-",$fecha2);
        $dif = mktime(0,0,0,$mes1,$dia1,$año1) - mktime(0,0,0, $mes2,$dia2,$año2);
        return ($dif);                         
}
?>