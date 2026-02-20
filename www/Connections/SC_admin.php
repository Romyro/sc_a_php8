<?php 
	require("/dat/php/bases.php");
	$xxhostname = basex($coneccion,"hostname");
	$xxdatabase = basex($coneccion,"database");
	$xxusername = basex($coneccion,"username");
	$xxpassword = basex($coneccion,"password");
?><?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:SC_Admin|uid=corte_carga|pword=cortecar111x" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_SC_admin_HOSTNAME = "$xxhostname";
   $MM_SC_admin_DBTYPE = "mysql";
   $MM_SC_admin_DATABASE = "$xxdatabase";
   $MM_SC_admin_USERNAME = "$xxusername";
   $MM_SC_admin_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_SC_admin_DBTYPE);
   $SC_admin=&ADONewConnection($MM_SC_admin_DBTYPE);
   if($MM_SC_admin_DBTYPE == "access" || $MM_SC_admin_DBTYPE == "odbc"){
   		$SC_admin->Connect($MM_SC_admin_DATABASE, $MM_SC_admin_USERNAME,$MM_SC_admin_PASSWORD);
   }else {
   		$SC_admin->Connect($MM_SC_admin_HOSTNAME,$MM_SC_admin_USERNAME,$MM_SC_admin_PASSWORD,$MM_SC_admin_DATABASE);
   }
?>
