<?php 
	require("/dat/php/bases.php");
	$xxhostname = basex("rju_consulta","hostname");
	$xxdatabase = basex("rju_consulta","database");
	$xxusername = basex("rju_consulta","username");
	$xxpassword = basex("rju_consulta","password");
?><?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:prosecretaria_mysql|uid=rju_consulta|pword=rjuconsulton992" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/

	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_prosecretaria_HOSTNAME = "$xxhostname";
   $MM_prosecretaria_DBTYPE = "mysql";
   $MM_prosecretaria_DATABASE = "$xxdatabase";
   $MM_prosecretaria_USERNAME = "$xxusername";
   $MM_prosecretaria_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_prosecretaria_DBTYPE);
   $prosecretaria=&ADONewConnection($MM_prosecretaria_DBTYPE);
   if($MM_prosecretaria_DBTYPE == "access" || $MM_prosecretaria_DBTYPE == "odbc"){
   		$prosecretaria->Connect($MM_prosecretaria_DATABASE, $MM_prosecretaria_USERNAME,$MM_prosecretaria_PASSWORD);
   }else {
   		$prosecretaria->Connect($MM_prosecretaria_HOSTNAME,$MM_prosecretaria_USERNAME,$MM_prosecretaria_PASSWORD,$MM_prosecretaria_DATABASE);
   }
?>
