<?php
include("../../interno/adodb/adodb.inc.php"); 
include('../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
hola();
function hola(){echo "Romy"; }
//$id = $_GET['id']; echo $id;
//echo "hola"; 
if(isset($_GET['id'])){echo "hola"; 
/*	//header("Content-type: application/vnd.ms-word");
	header('Content-type: application/msword');
	header('Content-Disposition: inline; filename=word.rtf');
	$id = $_GET[id]; //echo $id; exit;
	$query = "SELECT * FROM bol_doctrina WHERE id_doctrina = ".$id;		//echo $query; //exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());	//echo $result;
	$cant =$result->RecordCount(); //echo $cant; //exit;
	if($cant==0){
		$datos = "";		
		$texto = "";
	}else{//$cant==0
		$id = $result->fields['id_doctrina'];	
		$fecha = $result->fields['fecha']; $fecha = date('d/m/Y', strtotime($dia));	
		$fecha = "Publicado en Boletín Virtual del ".$fecha;
		$titulo = $result->fields['titulo'];// echo $titulo;
		$autor = $result->fields['autor'];	//echo $autor;
		$editorial = $result->fields['editorial'];		
		$texto = $result->fields['texto']; //echo $texto; 
		//$text = armaDoctrina($id,$fecha,$titulo,$autor,$editorial,$texto,"","");
		//$text = $titulo."<br>".$autor."<br>".$editorial."<hr>".$texto;
		
		$texto = addText($text); //echo $todo;
		$texto = parseDocument($texto);		
		$datos = addText($datos); //SACAR SALTOS DE PAGINA
		$datos = parseDocument($datos); //echo $word; exit;
		$doc = "{\\rtf1";
		$doc.= $datos;
		$doc.= '\\par';
		$doc.= "\\par ";
		$doc.= $texto;
		$doc.= "}";
		echo $doc; //exit; 
	}//$cant==0
	$db->Close();*/
} // cierra if

	
// Add a text string to the document buffer
/*function addText($text) {
	$text = str_replace("\n", "", $text);
	$text = str_replace("\t", "", $text);
	$text = str_replace("\r", "", $text);
	$text = str_replace("&nbsp;", " ", $text);
	$text = str_replace("&gt;", ">", $text);
	return $text;	
}*/
/*
// Convert special characters to ASCII
function specialCharacters($text) {
	$text_buffer = "";
	for($i = 0; $i < strlen($text); $i++)
		$text_buffer .= escapeCharacter($text[$i]);		
		return $text_buffer;
}*/
/*
	
// Convert special characters to ASCII
function escapeCharacter($character) {
	$escaped = "";
	if(ord($character) >= 0x00 && ord($character) < 0x20)
		$escaped = "\\'".dechex(ord($character));
		
	if ((ord($character) >= 0x20 && ord($character) < 0x80) || ord($character) == 0x09 || ord($character) == 0x0A)
		$escaped = $character;
		
	if (ord($character) >= 0x80 and ord($character) < 0xFF)
		$escaped = "\\'".dechex(ord($character));

	switch(ord($character)) {
		case 0x5C:
		case 0x7B:
		case 0x7D:
			$escaped = "\\".$character;
			break;
	}		
	return $escaped;
}*/
/*
	
// Parse the text input to RTF
function parseDocument($text) {
//	$doc_buffer = specialCharacters($text); 
	$doc_buffer = $text; //echo $doc_buffer; exit;
	if(preg_match("/<UL>(.*?)<\/UL>/mi", $doc_buffer)) {
		$doc_buffer = str_replace("<UL>", "", $doc_buffer);
		$doc_buffer = str_replace("</UL>", "", $doc_buffer);
		$doc_buffer = preg_replace("/<LI>(.*?)<\/LI>/mi", "\\f3\\'B7\\tab\\f{'0'} \\1\\par", $doc_buffer);
	}
		
	$doc_buffer = preg_replace("/<P>(.*?)<\/P>/mi", "\\1\\par ", $doc_buffer);
	$doc_buffer = preg_replace("/<STRONG>(.*?)<\/STRONG>/mi", "\\b \\1\\b0 ", $doc_buffer);
	$doc_buffer = preg_replace("/<B>(.*?)<\/B>/mi", "\\b \\1\\b0 ", $doc_buffer);
	$doc_buffer = preg_replace("/<EM>(.*?)<\/EM>/mi", "\\i \\1\\i0 ", $doc_buffer);
	$doc_buffer = preg_replace("/<U>(.*?)<\/U>/mi", "\\ul \\1\\ul0 ", $doc_buffer);
	$doc_buffer = preg_replace("/<STRIKE>(.*?)<\/STRIKE>/mi", "\\strike \\1\\strike0 ", $doc_buffer);
	$doc_buffer = preg_replace("/<SUB>(.*?)<\/SUB>/mi", "{\\sub \\1}", $doc_buffer);
	$doc_buffer = preg_replace("/<SUP>(.*?)<\/SUP>/mi", "{\\super \\1}", $doc_buffer);
		
	//$doc_buffer = preg_replace("/<H1>(.*?)<\/H1>/mi", "\\pard\\qc\\fs40 \\1\\par\\pard\\fs{$this->font_size} ", $doc_buffer);
	//$doc_buffer = preg_replace("/<H2>(.*?)<\/H2>/mi", "\\pard\\qc\\fs32 \\1\\par\\pard\\fs{$this->font_size} ", $doc_buffer);
	
	$doc_buffer = preg_replace("/<H1>(.*?)<\/H1>/mi", "\\fs48\\b \\1\\b0\\fs{'24'}\\par ", $doc_buffer);
	$doc_buffer = preg_replace("/<H2>(.*?)<\/H2>/mi", "\\fs36\\b \\1\\b0\\fs{'24'}\\par ", $doc_buffer);
	$doc_buffer = preg_replace("/<H3>(.*?)<\/H3>/mi", "\\fs27\\b \\1\\b0\\fs{'24'}\\par ", $doc_buffer);
	$doc_buffer = preg_replace("/<HR(.*?)>/i", "\\brdrb\\brdrs\\brdrw30\\brsp20 \\pard\\par ", $doc_buffer);
	$doc_buffer = str_replace("<BR>", "\\par ", $doc_buffer);
	$doc_buffer = str_replace("<br>", "\\par ", $doc_buffer);
	$doc_buffer = str_replace("<TAB>", "\\tab ", $doc_buffer);
	$doc_buffer = nl2par($doc_buffer);	
	return $doc_buffer;
}
*/
/*
// Convert newlines into \par
function nl2par($text) {
	$text = str_replace("\n", "\\par ", $text);
	return $text;
}
	
	*/
/*
function bien($cadena){
$que = array('ñ','Ñ','á','é','í','ó','ú','Á','É','Í','Ó','Ú','â','Â','ä','Ä','ê','Ê','ë','Ë','î','Î','ï','Ï','ô','Ô','ö','Ö','û','Û','ü','Ü','"','¿','¡','º','°','ª');
$por = array('&ntilde;','&Ntilde;','&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&acirc;','&Acirc;','&auml;','&Auml;','&ecirc;','&Ecirc;','&euml;','&Euml;','&icirc;','&Icirc;','&iuml;','&Iuml;','&ocirc;','&Ocirc;','&ouml;','&Ouml;','&ucirc;','&Ucirc;','&uuml;','&Uuml;','&quot;','&iquest;','&iexcl;','&ordm;','&deg;','&ordf;');	
 return  str_replace($que,$por,$cadena);
}
*/
/*
function verFal($numero,$caratula,$origen,$voces,$fuente){	
	$voc= $voces."<br>";
	$car= $caratula;
	if($numero!=""){
		$num= $numero;
		$car= $num." - ".$car;
	}	
	$car= $car."<br>";
	$ori= $origen."<br>";
	
	$fue= $fuente;
	if($fue!=""){
		$fue= $fue."<br>";	
	}
	$reg= $voc.$car.$ori.$fue;
	return $reg;
}*/

?>
<?php 
*/
/*
// Measurements
// 1 inch = 1440 twips
// 1 cm = 567 twips
// 1 mm = 56.7 twips
$inch = 1440;
$cm = 567;
$mm = 56.7;

// Fonts
$fonts_array = array();
// Array structure - array(
//	"name"		=>	Name given to the font,
//	"family"	=>	[nil, roman, swiss, modern, script, decor, tech, bidi],
//	"charset"	=>	0
// );

$fonts_array[] = array(
	"name"		=>	"Arial",
	"family"	=>	"swiss",
	"charset"	=>	0
);

$fonts_array[] = array(
	"name"		=>	"Times New Roman",
	"family"	=>	"roman",
	"charset"	=>	0
);

$fonts_array[] = array(
	"name"		=>	"Verdana",
	"family"	=>	"swiss",
	"charset"	=>	0
);

$fonts_array[] = array(
	"name"		=>	"Symbol",
	"family"	=>	"roman",
	"charset"	=>	2
);

// Control Words
$control_array = array();
*/

?>
