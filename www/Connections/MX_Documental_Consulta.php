<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_MX_Documental_Consulta = "linjus2";
$database_MX_Documental_Consulta = "documental";
$username_MX_Documental_Consulta = "docum_consulta";
$password_MX_Documental_Consulta = "dogui631";
$MX_Documental_Consulta = mysql_connect($hostname_MX_Documental_Consulta, $username_MX_Documental_Consulta, $password_MX_Documental_Consulta) or trigger_error(mysql_error(),E_USER_ERROR); 
?>
