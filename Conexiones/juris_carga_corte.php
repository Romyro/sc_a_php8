<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
//$hostname_juris_carga = "linjus2";
$hostname = '10.20.251.37'; //Desarrollo
$database_juris_carga = "juriscorte";
$username_juris_carga = "juris_carga_corte";
$password_juris_carga = "jcc_sc1";
$juris_carga = mysql_pconnect($hostname_juris_carga, $username_juris_carga, $password_juris_carga) or trigger_error(mysql_error(),E_USER_ERROR); 
?>