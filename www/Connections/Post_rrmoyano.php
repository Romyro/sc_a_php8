<?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:post_prueba|uid=rmoyano|pword=joela" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_Post_rrmoyano_HOSTNAME = "srvmec";
   $MM_Post_rrmoyano_DBTYPE = "postgres7";
   $MM_Post_rrmoyano_DATABASE = "rrmoyano";
   $MM_Post_rrmoyano_USERNAME = "rmoyano";
   $MM_Post_rrmoyano_PASSWORD = "joela";
   ADOLoadCode($MM_Post_rrmoyano_DBTYPE);
   $Post_rrmoyano=&ADONewConnection($MM_Post_rrmoyano_DBTYPE);
   if($MM_Post_rrmoyano_DBTYPE == "access" || $MM_Post_rrmoyano_DBTYPE == "odbc"){
   		$Post_rrmoyano->Connect($MM_Post_rrmoyano_DATABASE, $MM_Post_rrmoyano_USERNAME,$MM_Post_rrmoyano_PASSWORD);
   }else {
   		$Post_rrmoyano->Connect($MM_Post_rrmoyano_HOSTNAME,$MM_Post_rrmoyano_USERNAME,$MM_Post_rrmoyano_PASSWORD,$MM_Post_rrmoyano_DATABASE);
   }
?>
