<?php
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
if (isset($_GET['id'])){
	//header("Content-type: application/vnd.ms-word");
	header('Content-type: application/msword');
	header('Content-Disposition: inline; filename=word.rtf');
	$id = $_GET[id];	
	$query = "SELECT * FROM bol_doctrinas WHERE id_doctrina = ".$id;
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	
	if($result->RecordCount()==0){
		$datos = "";		
		$texto = "";
	}else{//$result->RecordCount()=0
		$id = $result->fields['id_doctrina'];
		$titulo = $result->fields['doc_titulo'];			
		$autor = $result->fields['doc_autor'];
		$fuente = $result->fields['doc_fuente'];	
		$texto = $result->fields['doc_texto'];	
		$datos = verDoc($titulo,$autor,$fuente);		
		$texto = "<b>".$datos."</b><br>".$texto;		//echo $texto; exit;
		$texto = addText($texto);
		$texto = parseDocument($texto);
		$doc = "{\\rtf1";
		$doc.= $texto;
		$doc.= "}";
		echo $doc; exit;		
	}//$result->RecordCount()=0		
	$db->Close();
	
}

// Add a text string to the document buffer
function addText($text) {
	$text = str_replace("\n", "", $text);
	$text = str_replace("\t", "", $text);
	$text = str_replace("\r", "", $text);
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

// Convert newlines into \par
function nl2par($text) {
	$text = str_replace("\n", "\\par ", $text);
	return $text;
}
function verDoc($titulo,$autor,$fuente){
	$tit= $titulo."<br>";
	$aut=strtolower($autor);
	$aut="  -Por: ".ucwords($autor)."<br>";
	$fue="  -Fuente: ".$fuente."<br>";	
	$reg=$tit.$aut.$fue;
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
