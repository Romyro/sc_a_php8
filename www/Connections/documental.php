<?php
	require("/dat/php/bases.php");
	$xxhostname = basex($coneccion,"hostname");
	$xxdatabase = basex($coneccion,"database");
	$xxusername = basex($coneccion,"username");
	$xxpassword = basex($coneccion,"password");
?><?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:documental|uid=docum_consulta|pword=dogui631" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/

	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_documental_HOSTNAME = "$xxhostname";
   $MM_documental_DBTYPE = "mysql";
   $MM_documental_DATABASE = "$xxdatabase";
   $MM_documental_USERNAME = "$xxusername";
   $MM_documental_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_documental_DBTYPE);
   $documental=&ADONewConnection($MM_documental_DBTYPE);
   if($MM_documental_DBTYPE == "access" || $MM_documental_DBTYPE == "odbc"){
   		$documental->Connect($MM_documental_DATABASE, $MM_documental_USERNAME,$MM_documental_PASSWORD);
   }else {
   		$documental->Connect($MM_documental_HOSTNAME,$MM_documental_USERNAME,$MM_documental_PASSWORD,$MM_documental_DATABASE);
   }
?>
