<?php
	require("/dat/php/bases.php");
	$xxhostname = basex($coneccion,"hostname");
	$xxdatabase = basex($coneccion,"database");
	$xxusername = basex($coneccion,"username");
	$xxpassword = basex($coneccion,"password");
?><?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:spa|uid=spa_consulta|pword=spa61728" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_spa_HOSTNAME = "$xxhostname";
   $MM_spa_DBTYPE = "mysql";
   $MM_spa_DATABASE = "$xxdatabase";
   $MM_spa_USERNAME = "$xxusername";
   $MM_spa_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_spa_DBTYPE);
   $spa=&ADONewConnection($MM_spa_DBTYPE);
   if($MM_spa_DBTYPE == "access" || $MM_spa_DBTYPE == "odbc"){
   		$spa->Connect($MM_spa_DATABASE, $MM_spa_USERNAME,$MM_spa_PASSWORD);
   }else {
   		$spa->Connect($MM_spa_HOSTNAME,$MM_spa_USERNAME,$MM_spa_PASSWORD,$MM_spa_DATABASE);
   }
?>
