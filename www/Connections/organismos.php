<?php 
	require("/dat/php/bases.php");
	$xxhostname = basex("deci_consulta","hostname");
	$xxdatabase = basex("deci_consulta","database");
	$xxusername = basex("deci_consulta","username");
	$xxpassword = basex("deci_consulta","password");

?>
<?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:organismos_mysql|uid=deci_consulta|pword=decilogan329" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/

	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_organismos_HOSTNAME = "$xxhostname";
   $MM_organismos_DBTYPE = "mysql";
   $MM_organismos_DATABASE = "$xxdatabase";
   $MM_organismos_USERNAME = "$xxusername";
   $MM_organismos_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_organismos_DBTYPE);
   $organismos=&ADONewConnection($MM_organismos_DBTYPE);
   if($MM_organismos_DBTYPE == "access" || $MM_organismos_DBTYPE == "odbc"){
   		$organismos->Connect($MM_organismos_DATABASE, $MM_organismos_USERNAME,$MM_organismos_PASSWORD);
   }else {
   		$organismos->Connect($MM_organismos_HOSTNAME,$MM_organismos_USERNAME,$MM_organismos_PASSWORD,$MM_organismos_DATABASE);
   }
?>
