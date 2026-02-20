<?php
	require("/dat/php/bases.php");
	$xxhostname = basex($coneccion,"hostname");
	$xxdatabase = basex($coneccion,"database");
	$xxusername = basex($coneccion,"username");
	$xxpassword = basex($coneccion,"password");
?><?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:scjpenal|uid=root|pword=idocumental" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_jsala2_HOSTNAME = "$xxhostname";
   $MM_jsala2_DBTYPE = "mysql";
   $MM_jsala2_DATABASE = "$xxdatabase";
   $MM_jsala2_USERNAME = "$xxusername";
   $MM_jsala2_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_jsala2_DBTYPE);
   $jsala2=&ADONewConnection($MM_jsala2_DBTYPE);
   if($MM_jsala2_DBTYPE == "access" || $MM_jsala2_DBTYPE == "odbc"){
   		$jsala2->Connect($MM_jsala2_DATABASE, $MM_jsala2_USERNAME,$MM_jsala2_PASSWORD);
   }else {
   		$jsala2->Connect($MM_jsala2_HOSTNAME,$MM_jsala2_USERNAME,$MM_jsala2_PASSWORD,$MM_jsala2_DATABASE);
   }
?>
