<?php 
	require_once("/dat/php/bases.php");
	$xxhostname = basex($coneccion,"hostname");
	$xxdatabase = basex($coneccion,"database");
	$xxusername = basex($coneccion,"username");
	$xxpassword = basex($coneccion,"password");
?>
<?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:jurisprudencia_mysql|uid=juris_consulta|pword=juristate732" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_jurisprudencia_HOSTNAME = "$xxhostname";
   $MM_jurisprudencia_DBTYPE = "mysql";
   $MM_jurisprudencia_DATABASE = "$xxdatabase";
   $MM_jurisprudencia_USERNAME = "$xxusername";
   $MM_jurisprudencia_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_jurisprudencia_DBTYPE);
   $jurisprudencia=&ADONewConnection($MM_jurisprudencia_DBTYPE);
   if($MM_jurisprudencia_DBTYPE == "access" || $MM_jurisprudencia_DBTYPE == "odbc"){
   		$jurisprudencia->Connect($MM_jurisprudencia_DATABASE, $MM_jurisprudencia_USERNAME,$MM_jurisprudencia_PASSWORD);
   }else {
   		$jurisprudencia->Connect($MM_jurisprudencia_HOSTNAME,$MM_jurisprudencia_USERNAME,$MM_jurisprudencia_PASSWORD,$MM_jurisprudencia_DATABASE);
   }
?>
