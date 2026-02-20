<?php
	require("/dat/php/bases.php");
	$xxhostname = basex($coneccion,"hostname");
	$xxdatabase = basex($coneccion,"database");
	$xxusername = basex($coneccion,"username");
	$xxpassword = basex($coneccion,"password");
?><?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:Guia|uid=guia_carga|pword=cargoguion319" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_Guia_Judicial_HOSTNAME = "$xxhostname";
   $MM_Guia_Judicial_DBTYPE = "mysql";
   $MM_Guia_Judicial_DATABASE = "$xxdatabase";
   $MM_Guia_Judicial_USERNAME = "$xxusername";
   $MM_Guia_Judicial_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_Guia_Judicial_DBTYPE);
   $Guia_Judicial=&ADONewConnection($MM_Guia_Judicial_DBTYPE);
   if($MM_Guia_Judicial_DBTYPE == "access" || $MM_Guia_Judicial_DBTYPE == "odbc"){
   		$Guia_Judicial->Connect($MM_Guia_Judicial_DATABASE, $MM_Guia_Judicial_USERNAME,$MM_Guia_Judicial_PASSWORD);
   }else {
   		$Guia_Judicial->Connect($MM_Guia_Judicial_HOSTNAME,$MM_Guia_Judicial_USERNAME,$MM_Guia_Judicial_PASSWORD,$MM_Guia_Judicial_DATABASE);
   }
?>
