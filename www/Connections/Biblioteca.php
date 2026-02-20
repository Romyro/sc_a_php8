<?php
	require("/dat/php/bases.php");
	$xxhostname = basex($coneccion,"hostname");
	$xxdatabase = basex($coneccion,"database");
	$xxusername = basex($coneccion,"username");
	$xxpassword = basex($coneccion,"password");
?><?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:bibliote|uid=bibli_consulta|pword=bibleta301" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_Biblioteca_HOSTNAME = "$xxhostname";
   $MM_Biblioteca_DBTYPE = "mysql";
   $MM_Biblioteca_DATABASE = "$xxdatabase";
   $MM_Biblioteca_USERNAME = "$xxusername";
   $MM_Biblioteca_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_Biblioteca_DBTYPE);
   $Biblioteca=&ADONewConnection($MM_Biblioteca_DBTYPE);
   if($MM_Biblioteca_DBTYPE == "access" || $MM_Biblioteca_DBTYPE == "odbc"){
   		$Biblioteca->Connect($MM_Biblioteca_DATABASE, $MM_Biblioteca_USERNAME,$MM_Biblioteca_PASSWORD);
   }else {
   		$Biblioteca->Connect($MM_Biblioteca_HOSTNAME,$MM_Biblioteca_USERNAME,$MM_Biblioteca_PASSWORD,$MM_Biblioteca_DATABASE);
   }
?>
