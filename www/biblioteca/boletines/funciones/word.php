<?php
if (isset($_POST['cargar']))
{
header("Content-type: application/vnd.ms-word");
header('Content-type: application/msword');
header('Content-Disposition: inline; filename=word.rtf');

$doc = "{\\rtf1";
$doc.= "{\\fs50 Nombre de la persona}";
$doc.= "\\par ";
$doc.= "Nombre: ".$_POST['nom'];
$doc.= "\\par ";
$doc.= "Apellido: ".$_POST['ape'];
$doc.= "\\par ";
$doc.= $_POST['prueba'];
$doc.= "}";
echo $doc;
exit;
} // cierra if
?>
<html>
<head><script language="javascript" type="text/javascript"> p = document.getElementById('prueba').innerHTML; </script>
<title>word desde php</title>
</head>

<body>
<form action="word.php" method="post">
Nombre: <input type="text" name="nom"> <br>
Apellido: <input type="text" name="ape"> <br>
<textarea id="prueba" name="prueba" cols="" rows="">
estoy probando</textarea>
<input type="submit" name="cargar" value="generar">
</form>

</body>

</html>
