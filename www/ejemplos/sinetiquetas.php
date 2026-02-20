<?php 
//http://php.net/manual/es/function.strip-tags.php
$html = '
<div>
<p style="color:blue;">color is blue</p><p>size is <span style="font-size:200%;">huge</span></p>
<p>material is wood</p>
</div>
'; 

$html ='<br><B><FONT COLOR="#04B4AE">Sala de lectura </FONT></B> Ub 3027<br>';

$str = strip_tags($html); 
echo $html."<br>".$str; 
$otro = rip_tags($html);
echo "<hr><br>".$otro;



function rip_tags($string) {
   
    // ----- remove HTML TAGs -----
    $string = preg_replace ('/<[^>]*>/', ' ', $string);
   
    // ----- remove control characters -----
    $string = str_replace("\r", '', $string);    // --- replace with empty space
    $string = str_replace("\n", ' ', $string);   // --- replace with space
    $string = str_replace("\t", ' ', $string);   // --- replace with space
   
    // ----- remove multiple spaces -----
    $string = trim(preg_replace('/ {2,}/', ' ', $string));
   
    return $string;

}

?>