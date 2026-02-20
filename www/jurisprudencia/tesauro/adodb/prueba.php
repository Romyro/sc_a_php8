<?php 
//Incluir la biblioteca ADOdb 
include("adodb.inc.php"); 
//Crear un objeto instancia
//Configurarlo para una conexión MySQL
$db = NewADOConnection("mysql"); 
// Abrir la conexión con la base de datos
$db-> Connect("desarrollo", "aeluani", "22529898", "jurisprudencia") or die ("No es posible conectar!"); 
// Ejecutar consulta
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
$query = "SELECT * FROM tribunales";
$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
// Iterar a través de resultset

while (!$result->EOF){
   echo $result->fields['juzgado']." - ".$result->fields['breve']."<br>";
   $result->MoveNext();
}

/* no borrar es otra forma
while (!$result->EOF){ 
	echo $result->fields[0]." - ".$result->fields[2]."<br>";
	$result->MoveNext(); 
}
*/

echo "<br>[Total: ".$result->RecordCount()." Filas devueltas] <br>";
echo $result->RecordCount()." Filas Devueltas<br>";
echo $result->FieldCount()." Campos Devueltos<br><br>";
// get field information
for($x=0; $x<$result->FieldCount(); $x++)
{
   print_r ($result->FetchField($x));  
   echo "<br><br>";
}

// close database connection / / Cerrar la conexión de bases de datos
$db->Close();





 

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
