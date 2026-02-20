<?php
exit;
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
//include('formato.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
$vv = "{\rtf1\ansi\deff0{\fonttbl{\f0 Times New Roman;}}\deflang2058\widowctrl {\header\pard\ql\plain\f0{\noproof\ La dame} p.\chpgn\par}\lang2058\fs36 {\pard\ql\fs30\La dame\par} {\pard\sb300\li900 Toc toc Il a ferm\'e9 la porte\line Les lys du jardin sont fl\'e9tris\line Quel est donc ce mort  emporte \par} {\pard\sb300\li900 Tu viens de toquer \'e0 sa porte\line  Et trotte trotte\line Trotte la petite souris \par} {\pard\sb900\li900\scaps\fs44 \endash  Guillaume Apollinaire, {\i Alcools}\par} \page\lang1033\fs32  {\pard\b\ul\fs40 Vocabulary\par} {\pard\li300\fi-150{\noproof\b toc }{\i(n.m.)} \endash  tap; knock\par} {\pard\li300\fi-150{\noproof\b lys }{\i(n.m.)} \endash  lily\par} {\pard\li300\fi-150{\noproof\b fl\'e9trir } {\i(v.itr.)} \endash  to wilt; for a flower or beauty to fade;  for a plant to wither\par} {\pard\li300\fi-150{\noproof\b mort } {\i(adj., here used as a masc. noun)} \endash  dead\par} {\pard\li300\fi-150{\noproof\b emporter }  {\i(v.tr.)} \endash  to take a person or thing [somewhere];  to take\~[out/away/etc.] or carry\~[away] a thing\par}  {\pard\li300\fi-150{\noproof\b toquer } {\i(v.itr.)} \endash  to tap; to knock\par} {\pard\li300\fi-150{\noproof\b trotter } {\i(v.itr.)} \endash  to trot; to scurry\par} {\pard\li300\fi-150{\noproof\b souris }{\i(n.f.)} \endash  mouse\par} {\pard\sb200\b\ul\fs40 Free Translation\par} {\pard Click click He closed the door / Garden lilies faded / Which body is today // You just tapped on the door / And tip toe / Taps the little mouse \line  \_Translation Sean M. Burke, 2001  \par} }";
  
//$id = $_GET['id']; echo $id;
if(isset($_GET['id'])){
	//header("Content-type: application/vnd.ms-word");
	header('Content-type: application/msword');
	header('Content-Disposition: inline; filename=doctrina.rtf');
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
		$text = $titulo."<br>".$autor."<br>".$editorial."<hr>".$texto;
		
		$titulo = addText($titulo);
		$titulo = parseDocument($titulo);
		$autor = addText($autor);
		$autor = parseDocument($autor);
		$editorial = addText($editorial);
		$editorial = parseDocument($editorial);
		$texto = addText($texto); //SACAR SALTOS DE PAGINA
		$texto = parseDocument($texto);		
		//$datos = addText($datos); //SACAR SALTOS DE PAGINA
		
		$doc = "{\\rtf1\ansi\deff0{\fonttbl{\f0 Arial;}}\deflang2058\widowctrl";
		$doc.= "\\margl1500\margr1500\lang2058\fs30";
		$doc.= "{\\pard\ql\f0\ "; 
		$doc.= $titulo." \par}";
		$doc.= "{\par}";
		$doc.= "{\pard\ql\fs24\ Autor: \fs27\ ".$autor. "\par}"; 		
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
