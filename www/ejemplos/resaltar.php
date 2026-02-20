<?php 
/*$word = "romy";
echo $word."<br>";
$text = preg_replace("|($word)|", "<span class=\"highlight\">".strtoupper($word)."</span>", $text, $count);
echo $text; exit;*/

// PRIMERA FUNCION
// http://w3webtools.com/highlight-function-keywords-in-search-results-using-php/

$content = 'This is demo highlight the search keywords in the text or search results page<BR><BR>';
$keyword = "search DEMO";
echo HighlightKeywords($content, $keyword);

function HighlightKeywords($text, $keyword){
	$output = ''; 
	$words = array();
	preg_match_all('#(?:"([^"]+)"|(?:[^\s\+\-"\(\)>< ~\*\'\|\`\!@\#\$%^&_=\[\]\{\}:;,\./\?]+))#si', $keyword, $matches, PREG_SET_ORDER);
	foreach ($matches as $match){
		if (2 === count($match)) {
			$words[] = $match[1];
		} else {
			$words[] = $match[0];
		}
	}
 	$words = implode('|', $words);
 
	$textParts = preg_split('#(<.+?>)#si', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
 
	foreach ($textParts as $byHtmlPart){
		if ($byHtmlPart{0} != '< ') {
			$byHtmlPart = preg_replace('#(' . $words . ')#si', '<span class="highlight">\1</span>', $byHtmlPart);
		}
		$output .= $byHtmlPart;
	}
  	return $output;
}

?>
<?php

//SEGUNDA FUNCION
//http://stackoverflow.com/questions/2757556/highlight-multiple-keywords-in-search
function highlight($text, $words) {
    preg_match_all('~\w+~', $words, $m); 
    if(!$m)
        return $text;
    $re = '~\\b(' . implode('|', $m[0]) . ')\\b~';
    return preg_replace($re, '<b>$0</b>', $text);
}

$text = 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
consequat.<br><br>';

$words = 'ipsum labore';

print highlight($text, $words); 
//To match in a case-insensitive manner, add 'i' to the regular expression
//$re = '~\\b(' . implode('|', $m[0]) . ')\\b~i';
?>

<?PHP
//TERCERA FUNCION

$haystack = $text;
$needle = $words;

function highlightKeyword2($haystack, $needle, $color='#FF00CC')
{
return preg_replace('/($needle)/i', sprintf('$1', $color), $haystack);
}

print highlightKeyword2($haystack,$needle,$color);

?>
<?php
// CUARTA FUNCION
// http://www.webdevdoor.com/php/highlight-search-keyword-string-function/
$string = "The monkey hangs from the door";
$keyword = "the";

function highlightkeyword($str, $search) {
	$highlightcolor = "#daa732";
	$occurrences = substr_count(strtolower($str), strtolower($search));
	$newstring = $str;
	$match = array();

	for ($i=0;$i<$occurrences;$i++) {
		$match[$i] = stripos($str, $search, $i);
		$match[$i] = substr($str, $match[$i], strlen($search));
		$newstring = str_replace($match[$i], '[#]'.$match[$i].'[@]', strip_tags($newstring));
	}

	$newstring = str_replace('[#]', '<span style="color: '.$highlightcolor.';">', $newstring);
	$newstring = str_replace('[@]', '</span>', $newstring);
	return $newstring;
}
echo highlightkeyword($string, $keyword);
?>


<?PHP
// QUINTA FUNCION
//
$text = "<br>The monkey hangs from the door.<br>";
$l = " from ";
$text = preg_replace('/(?<!<sp)(?<!<\/sp)(an)/i', '<span class="highlight">$1</span>', $text);
echo $text;

//SEXTA FUNCION
highlight_string('<?php phpinfo(); ?>');


//SEPTIMA FUNCION
//http://esotalk.org/api/source-function-highlight.html#19-39
$text = "The monkey hangs from the door";
$words = "the monkey";
echo "<br>".$text."<br>";

function highlight7($text,$words){
    if(!is_array($words)){return $text; }
	foreach ($words as $word) {
         if (!($word = trim($word))) continue;
         // Make sure we only highlight whole words that would've been matched by a fulltext search.
         $text = preg_replace('/(?<=[\s>]|^)('.preg_quote($word, "/").')(?=[\s<,\.?!:\/-]|$)/iu', '<span class="highlight">$1</span>', $text);
     }
    return $text;
}
echo highlight7($text,$words);




$pattern = array('/one/', '/two/');
$replace = array('uno', 'dos');
$subject = "test one, one two, one two three";

echo preg_replace($pattern, $replace, $subject, 1);
echo "<br><br>";
echo preg_replace($pattern, $replace, $subject);






// OCTAVA FUNCION


function resaltar($cadena,$V){ 
//print_r($V); echo $cadena."<br>"; //exit;
	$S = array(":",";",",",".","?","!"); //$S=signos de puntuacion
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],$S[$i].' ',$cadena); }
	$S = array("-","_"); //$S=signos separados por espacios antes y despues
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],' '.$S[$i].' ',$cadena); }		
	$cadena = trim($cadena);
	
	//$V = explode(" ",$V);
	$L = count($V); // echo $L; return;
	for($j=0;$j<$L;$j++){
		if(strlen($V[$j])>2){
			$vj = $V[$j];
			$vj = trim($vj);
			$patron = '/';
			$patron.= '(^|:|;|,|\-|_|\.|\s)'.$vj.'([sS]*|:|;|,|\-_|\.|\s)';		
			$patron.= '|'.$vj.'[sS:;,\-_]*$';
			$patron.= '/i';
			
			$encontrado = preg_match_all($patron,$cadena,$coincidencias,PREG_OFFSET_CAPTURE);
			if($encontrado){
				foreach($coincidencias[0] as $coincide){
					$v1 = "/".trim($coincide[0])."/"; //echo "v1 ".$v1."<br>";
					$v2 = '<span class="resaltado">'.$coincide[0].'</span>'; //echo $v2; return;
					$cadena = preg_replace($v1,$v2,$cadena);
				}
				
			}//else{print "No se han encontrado coincidencias.<br>"; }						
		}//if(strlen($V[$j])>2)
	}//for
	return $cadena;
}


?>