<?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:asistencia_usuarios|uid=ausuarios_consul|pword=ausuarios101" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	} 
   $MM_A_Usuarios_HOSTNAME = "$xxhostname";
   $MM_A_Usuarios_DBTYPE = "mysql";
   $MM_A_Usuarios_DATABASE = "$xxdatabase";
   $MM_A_Usuarios_USERNAME = "$xxusername";
   $MM_A_Usuarios_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_A_Usuarios_DBTYPE);
   $A_Usuarios=&ADONewConnection($MM_A_Usuarios_DBTYPE);
   if($MM_A_Usuarios_DBTYPE == "access" || $MM_A_Usuarios_DBTYPE == "odbc"){
   		$A_Usuarios->Connect($MM_A_Usuarios_DATABASE, $MM_A_Usuarios_USERNAME,$MM_A_Usuarios_PASSWORD);
   }else {
   		$A_Usuarios->Connect($MM_A_Usuarios_HOSTNAME,$MM_A_Usuarios_USERNAME,$MM_A_Usuarios_PASSWORD,$MM_A_Usuarios_DATABASE);
   }
?>
