<?php 
	require("/dat/php/bases.php");
	$xxhostname = basex($coneccion,"hostname");
	$xxdatabase = basex($coneccion,"database");
	$xxusername = basex($coneccion,"username");
	$xxpassword = basex($coneccion,"password");
?><?php 
/* FileName="Connection_php_direct.htm" "driver=sun.jdbc.odbc.JdbcOdbcDriver|url=jdbc:odbc:misql|uid=lista_consulta|pword=listaconx960" 
 Type="JDBC" 
 Catalog="" 
 Schema=""
 HTTP="false" 
*/
	if(!isset($PHP_SELF)){ 
		$PHP_SELF=getenv("SCRIPT_NAME"); 
	}
	if (!isset($QUERY_STRING)){
		$QUERY_STRING="";
	}
	if (!isset($REQUEST_URI)){
		$REQUEST_URI=$PHP_SELF;
	}
   $MM_listadora_HOSTNAME = "$xxhostname";
   $MM_listadora_DBTYPE = "mysql";
   $MM_listadora_DATABASE = "$xxdatabase";
   $MM_listadora_USERNAME = "$xxusername";
   $MM_listadora_PASSWORD = "$xxpassword";
   ADOLoadCode($MM_listadora_DBTYPE);
   $listadora=&ADONewConnection($MM_listadora_DBTYPE);
   if($MM_listadora_DBTYPE == "access" || $MM_listadora_DBTYPE == "odbc"){
   		$listadora->Connect($MM_listadora_DATABASE, $MM_listadora_USERNAME,$MM_listadora_PASSWORD);
   } else if($MM_listadora_DBTYPE == "ibase") {
   		$listadora->Connect($MM_listadora_HOSTNAME.":".$MM_listadora_DATABASE,$MM_listadora_USERNAME,$MM_listadora_PASSWORD);
   } else {
   		$listadora->Connect($MM_listadora_HOSTNAME,$MM_listadora_USERNAME,$MM_listadora_PASSWORD,$MM_listadora_DATABASE);
   }
?>
