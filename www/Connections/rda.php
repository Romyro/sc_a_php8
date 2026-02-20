<?php 
	require("/dat/php/bases.php");
	$xxhostname = basex($coneccion,"hostname");
	$xxdatabase = basex($coneccion,"database");
	$xxusername = basex($coneccion,"username");
	$xxpassword = basex($coneccion,"password");
?><?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:RDA|uid=rda_carga|pword=rdaadrcargon301" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_rda_HOSTNAME = "$xxhostname";
   $MM_rda_DBTYPE = "mysql";
   $MM_rda_DATABASE = "$xxdatabase";
   $MM_rda_USERNAME = "$xxusername";
   $MM_rda_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_rda_DBTYPE);
   $rda=&ADONewConnection($MM_rda_DBTYPE);
   if($MM_rda_DBTYPE == "access" || $MM_rda_DBTYPE == "odbc"){
   		$rda->Connect($MM_rda_DATABASE, $MM_rda_USERNAME,$MM_rda_PASSWORD);
   }else {
   		$rda->Connect($MM_rda_HOSTNAME,$MM_rda_USERNAME,$MM_rda_PASSWORD,$MM_rda_DATABASE);
   }
?>
