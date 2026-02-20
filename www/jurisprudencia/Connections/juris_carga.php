<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_juris_carga = "linjus2";
$database_juris_carga = "jurisprudencia";
$username_juris_carga = "juris_consulta";
$password_juris_carga = "juristate732";
$juris_carga = mysql_connect($hostname_juris_carga, $username_juris_carga, $password_juris_carga) or trigger_error(mysql_error(),E_USER_ERROR); 
?>
