<?php
//$string = "This is a test";
//echo ereg_replace( " is", " was", $string );
//salida This was a test 
/*$relacionados="40-41-42-43";
echo $relacionados."<br>";
$rel = ereg_replace( "43", "", $relacionados );			
$rela= ereg_replace( "^(-)|(-)$", "", $rel );	
$rela= ereg_replace( "(--)", "-", $rela );	
echo $rel."<br>".$rela;
*/
$cadena ='<a href="../carga/sumModifica.php?sumario=44&id=">Modificar Sumario</a>';
$cadena.='     -     <a href="javascript:eliminaSum(44,)">Eliminar Sumario</a>    -';
$cadena.='     <a href="../carga/refCarga.php?sumario=44&id=">Normativa</a></p>';
$cad = ereg_replace("(\<a).*(\/a>)","",$cadena);
echo "Cadena: ".$cadena."<br><br>";
echo $cad;



?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
</head>

<body>

</body>
</html>
