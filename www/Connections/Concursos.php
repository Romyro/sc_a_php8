<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
//$hostname_Concursos = "linjus2";
$hostname = "10.20.251.33";
$database_Concursos = "documental";
$username_Concursos = "docum_carga";
$password_Concursos = "doquita429";
$Concursos = mysql_connect($hostname_Concursos, $username_Concursos, $password_Concursos) or trigger_error(mysql_error(),E_USER_ERROR); 
?>
