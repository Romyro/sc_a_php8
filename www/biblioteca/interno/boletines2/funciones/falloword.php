<?php
exit;
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
  
if(isset($_GET['id'])){
	//header("Content-type: application/vnd.ms-word");
	header('Content-type: application/msword');
	header('Content-Disposition: inline; filename=fallo.rtf');
	$id = $_GET[id]; 
	$query = "SELECT * FROM bol_fallo WHERE id_fallo = ".$id;		
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());	
	$cant =$result->RecordCount(); 
	if($cant==0){
		$datos = "";		
		$texto = "";
	}else{//$cant==0
		$id = $result->fields['id_fallo'];	
		$numero = $result->fields['numero'];	
		$caratula = $result->fields['caratula'];
		$expte = $numero." - ".$caratula;	
		$expte = addText($expte);
		$expte = parseDocument($expte);
		
		//hasta aca
		$origen = $result->fields['origen'];
		$origen = addText($origen); //SACAR SALTOS DE PAGINA
		$origen = parseDocument($origen);	
		$voces = $result->fields['voces'];
		$voces = addText($voces);
		$voces = parseDocument($voces);	
		$editorial = $result->fields['editorial'];
		$editorial = addText($editorial);
		$editorial = parseDocument($editorial);	
		$texto = $result->fields['texto']; 
		$texto = addText($texto); //SACAR SALTOS DE PAGINA
		$texto = parseDocument($texto);	
		
		$doc = "{\\rtf1\ansi\deff0{\fonttbl{\f0 Arial;}}\deflang2058\widowctrl";
		$doc.= "\\margl1400\margr1400\lang2058\fs30";
		$doc.= "{\\pard\ql\f0\ "; 
		$doc.= $voces." \par}";
		$doc.= "{\par}";
		$doc.= "{\pard\ql\fs24\ Expte: \fs27\ ".$expte. "\par}"; 	
		$doc.= "{\pard\ql\fs24\ Origen: \fs27\ ".$origen. "\par}";		
		$doc.= "{\pard\ql\fs24\ Editorial: \fs27\ ".$editorial. "\par}"; 
		$doc.= "{\par}";
		$doc.= "{\pard\qj\fs27\ ".$texto. "\par}"; 
		$doc.= "}";
		echo $doc; //exit; 		
	}//$cant==0
	$db->Close();
} // cierra if

	
// Add a text string to the document buffer
function addText($text) {
	$text = str_replace("\n", "", $text); //echo "1 ".$text."<br>";
	$text = str_replace("\t", "", $text); //echo "2 ".$text."<br>";
	$text = str_replace("\r", "", $text); //echo "3  ".$text."<br>";
	$text = str_replace("&nbsp;", " ", $text); //echo "4 ".$text."<br>";
	$text = str_replace("&gt;", ">", $text); //echo "5 ".$text."<br>"; exit;
	return $text;	
}

// Convert special characters to ASCII
function specialCharacters($text) {
	$text_buffer = "";
	for($i = 0; $i < strlen($text); $i++)
		$text_buffer .= escapeCharacter($text[$i]);
		return $text_buffer;
}
	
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
}
	
// Parse the text input to RTF
function parseDocument($text) {
	$doc_buffer = specialCharacters($text); 
	$doc_buffer = $text; //echo $doc_buffer; exit;	
	
	//limpiar el contenido del interior de las etiquetas ej: <p class=".."> queda <p>
	$allow = '<p><ul><li><b><strong>';
	$doc_buffer = strip_tags($text,$allow);	
 	preg_match_all("/<([^>]+)>/i",$allow,$allTags,PREG_PATTERN_ORDER);

    foreach ($allTags[1] as $tag){
        $doc_buffer = preg_replace("/<".$tag."[^>]*>/i","<".$tag.">",$doc_buffer);
    }
//fin
			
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
	$doc_buffer = str_replace("<BR>", " <BR> ", $doc_buffer);
	$doc_buffer = str_replace("<BR>", " \\par ", $doc_buffer);
	$doc_buffer = str_replace("<br>", " <br> ", $doc_buffer);
	$doc_buffer = str_replace("<br>", " \\par ", $doc_buffer);
	$doc_buffer = str_replace("<TAB>", "\\tab ", $doc_buffer);
	$doc_buffer = nl2par($doc_buffer);	
	
	return $doc_buffer;
}

// Convert newlines into \par
function nl2par($text) {
	$text = str_replace("\n", "\\par ", $text);
	return $text;
}
	
	
function bien($cadena){
$que = array('ñ','Ñ','á','é','í','ó','ú','Á','É','Í','Ó','Ú','â','Â','ä','Ä','ê','Ê','ë','Ë','î','Î','ï','Ï','ô','Ô','ö','Ö','û','Û','ü','Ü','"','¿','¡','º','°','ª');
$por = array('&ntilde;','&Ntilde;','&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&acirc;','&Acirc;','&auml;','&Auml;','&ecirc;','&Ecirc;','&euml;','&Euml;','&icirc;','&Icirc;','&iuml;','&Iuml;','&ocirc;','&Ocirc;','&ouml;','&Ouml;','&ucirc;','&Ucirc;','&uuml;','&Uuml;','&quot;','&iquest;','&iexcl;','&ordm;','&deg;','&ordf;');	
 return  str_replace($que,$por,$cadena);
}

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
}

?>
<?php 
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


?>
