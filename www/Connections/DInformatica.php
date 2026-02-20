<?php 
	require("/dat/php/bases.php");
	$xxhostname = basex($coneccion,"hostname");
	$xxdatabase = basex($coneccion,"database");
	$xxusername = basex($coneccion,"username");
	$xxpassword = basex($coneccion,"password");
?><?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:Dinformatica|uid=dinformatica_car|pword=dinformatica100" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_DInformatica_HOSTNAME = "$xxhostname";
   $MM_DInformatica_DBTYPE = "mysql";
   $MM_DInformatica_DATABASE = "$xxdatabase";
   $MM_DInformatica_USERNAME = "$xxusername";
   $MM_DInformatica_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_DInformatica_DBTYPE);
   $DInformatica=&ADONewConnection($MM_DInformatica_DBTYPE);
   if($MM_DInformatica_DBTYPE == "access" || $MM_DInformatica_DBTYPE == "odbc"){
   		$DInformatica->Connect($MM_DInformatica_DATABASE, $MM_DInformatica_USERNAME,$MM_DInformatica_PASSWORD);
   }else {
   		$DInformatica->Connect($MM_DInformatica_HOSTNAME,$MM_DInformatica_USERNAME,$MM_DInformatica_PASSWORD,$MM_DInformatica_DATABASE);
   }
?>
