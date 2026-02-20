<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_ptexto = "linjus2";
$database_ptexto = "juzgados";
$username_ptexto = "root";
$password_ptexto = "idocumental";
$ptexto = mysql_connect($hostname_ptexto, $username_ptexto, $password_ptexto) or trigger_error(mysql_error(),E_USER_ERROR); 
?>
