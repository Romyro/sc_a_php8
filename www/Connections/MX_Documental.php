<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
//$hostname_MX_Documental = "localhost"; Desarrollo
$hostname_MX_Documental = "linjus2";
$database_MX_Documental = "documental";
$username_MX_Documental = "docum_carga";
$password_MX_Documental = "doquita429";
$MX_Documental = mysql_connect($hostname_MX_Documental, $username_MX_Documental, $password_MX_Documental) or trigger_error(mysql_error(),E_USER_ERROR); 
?>
