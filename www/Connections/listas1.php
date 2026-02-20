<?php 
	require_once("/dat/php/bases.php");
	$xxhostname = basex($coneccion,"hostname");
	$xxdatabase = basex($coneccion,"database");
	$xxusername = basex($coneccion,"username");
	$xxpassword = basex($coneccion,"password");
?>
<?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:listas|uid=lista_consulta|pword=listaconx960" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_listas_HOSTNAME = "$xxhostname:6666";
   $MM_listas_DBTYPE = "postgres7";
   $MM_listas_DATABASE = "$xxdatabase";
   $MM_listas_USERNAME = "$xxusername";
   $MM_listas_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_listas_DBTYPE);
   $listas=&ADONewConnection($MM_listas_DBTYPE);
   if($MM_listas_DBTYPE == "access" || $MM_listas_DBTYPE == "odbc"){
   		$listas->Connect($MM_listas_DATABASE, $MM_listas_USERNAME,$MM_listas_PASSWORD);
   }else {
   		$listas->Connect($MM_listas_HOSTNAME,$MM_listas_USERNAME,$MM_listas_PASSWORD,$MM_listas_DATABASE);
   }
?>
