<?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:E_ctas|uid=root|pword=idocumental" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_Alquiler_HOSTNAME = "linjus1";
   $MM_Alquiler_DBTYPE = "mysql";
   $MM_Alquiler_DATABASE = "uv0524_demendoza";
   $MM_Alquiler_USERNAME = "root";
   $MM_Alquiler_PASSWORD = "idocumental";
   ADOLoadCode($MM_Alquiler_DBTYPE);
   $Alquiler=&ADONewConnection($MM_Alquiler_DBTYPE);
   if($MM_Alquiler_DBTYPE == "access" || $MM_Alquiler_DBTYPE == "odbc"){
   		$Alquiler->Connect($MM_Alquiler_DATABASE, $MM_Alquiler_USERNAME,$MM_Alquiler_PASSWORD);
   }else {
   		$Alquiler->Connect($MM_Alquiler_HOSTNAME,$MM_Alquiler_USERNAME,$MM_Alquiler_PASSWORD,$MM_Alquiler_DATABASE);
   }
?>
