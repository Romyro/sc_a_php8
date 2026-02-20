<?php
$db_host="linjus2"; //localhost server 
$db_user="aeluani";	//database username
$db_password="22529898";	//database password   
$db_name="jurisprudencia";	//database name

try
{
	$db=new PDO("mysql:host={$db_host};dbname={$db_name}",$db_user,$db_password);
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOEXCEPTION $e)
{
	$e->getMessage();
}

?>



