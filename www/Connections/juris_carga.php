<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
//$hostname_juris_carga = "linjus2";
$hostname = '10.20.251.33'; //Desarrollo
$database_juris_carga = "jurisprudencia";
$username_juris_carga = "aeluani";
$password_juris_carga = "22529898";
$juris_carga = mysql_pconnect($hostname_juris_carga, $username_juris_carga, $password_juris_carga) or trigger_error(mysql_error(),E_USER_ERROR); 
?>