<?php 
	require("/dat/php/bases.php");
	$xxhostname = basex($coneccion,"hostname");
	$xxdatabase = basex($coneccion,"database");
	$xxusername = basex($coneccion,"username");
	$xxpassword = basex($coneccion,"password");
?><?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_Concursos = $xxhostname;
$database_Concursos = $xxdatabase;
$username_Concursos = $xxusername;
$password_Concursos = $xxpassword;
$Concursos = mysql_pconnect($hostname_Concursos, $username_Concursos, $password_Concursos) or trigger_error(mysql_error(),E_USER_ERROR); 
?>