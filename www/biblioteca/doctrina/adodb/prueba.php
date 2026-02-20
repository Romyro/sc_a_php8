<?php 
//Incluir la biblioteca ADOdb 
include("adodb.inc.php"); 
include("tohtml.inc.php");
include("adodb-pager.inc.php");
session_start();
//Crear un objeto instancia
//Configurarlo para una conexión MySQL
$db = NewADOConnection("mysql"); 
// Abrir la conexión con la base de datos
$db-> Connect("desarrollo", "aeluani", "22529898", "jurisprudencia") or die ("No es posible conectar!"); 
// Ejecutar consulta
//$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
$query = "SELECT * FROM tribunales";
$result = $db->Execute($query);// or die("Error in query: $query. " . $db->ErrorMsg());
//rs2html($result,'border=2 cellpadding=3',array('Juzgado','Circunscripcion'));
$pager = new ADODB_Pager($db,$query);
$pager->Render($rows_per_page=1);

/*
if ($result) {
	while ($o = $result->FetchNextObject()) {
		print "$o->JUZGADO, $o->CIRCUNSCRIPCION<BR>";
	}
}
// Iterar a través de resultset
/*
while (!$result->EOF){
   echo $result->fields['juzgado']." - ".$result->fields['breve']."<br>";
   $result->MoveNext();
}
*/

// no borrar es otra forma sin $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
/*while (!$result->EOF){ 
	print $result->fields[1]." - ".$result->fields[2]."<br>";
	$result->MoveNext(); 
}
*/
/*
if ($result === false) die("failed");
while (!$result->EOF) {
	for ($i=0, $max=$result->FieldCount(); $i < $max; $i++)
		print "<br>n";
		print $result->fields[2].' ';
		$result->MoveNext();
		
}
*/


echo "<br>[Total: ".$result->RecordCount()." Filas devueltas] <br>";
echo $result->RecordCount()." Filas Devueltas<br>";
echo $result->FieldCount()." Campos Devueltos<br><br>";/*
// get field information
for($x=0; $x<$result->FieldCount(); $x++)
{
   print_r ($result->FetchField($x));  
   echo "<br><br>";
}

// close database connection / / Cerrar la conexión de bases de datos
$db->Close();
*/

//otro ejemplo
/*
$result = $db->GetAll($query) or die("Error in query: $query. " . $db->ErrorMsg());
// clean up
$db->Close();

// uncomment the following line to see the returned array.
print_r($result);

// iterate through resultset
// print column data in format TITLE - AUTHOR
/*foreach ($result as $row)
{
   echo $row[1] . " - " . $row[2] . "\n";
}

// get and print number of rows in resultset
echo "\n[" . sizeof($result) . " rows returned]\n";
*/

//EJEMPLO -mostrar todas las tablas de la base de datos.
/*
// get database list
echo "Databases:\n";
foreach($db->MetaDatabases() as $d)
{
   echo "* $d\n";  
}

// get table list
echo "\nTables in current database:\n";
foreach($db->MetaTables() as $table)
{
   echo "* $table\n";  
}

// clean up
$db->Close();
 */
//EJEMPLO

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
