<?php 
	require("/dat/php/bases.php");
	$xxhostname = basex($coneccion,"hostname");
	$xxdatabase = basex($coneccion,"database");
	$xxusername = basex($coneccion,"username");
	$xxpassword = basex($coneccion,"password");
?><?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:licitaciones|uid=lici_carga|pword=licitayque100" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_licitaciones_HOSTNAME = "$xxhostname";
   $MM_licitaciones_DBTYPE = "mysql";
   $MM_licitaciones_DATABASE = "$xxdatabase";
   $MM_licitaciones_USERNAME = "$xxusername";
   $MM_licitaciones_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_licitaciones_DBTYPE);
   $licitaciones=&ADONewConnection($MM_licitaciones_DBTYPE);
   if($MM_licitaciones_DBTYPE == "access" || $MM_licitaciones_DBTYPE == "odbc"){
   		$licitaciones->Connect($MM_licitaciones_DATABASE, $MM_licitaciones_USERNAME,$MM_licitaciones_PASSWORD);
   }else {
   		$licitaciones->Connect($MM_licitaciones_HOSTNAME,$MM_licitaciones_USERNAME,$MM_licitaciones_PASSWORD,$MM_licitaciones_DATABASE);
   }
?>
