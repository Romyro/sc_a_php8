<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_MX_Jurisprudencia = "linjus2";
$database_MX_Jurisprudencia = "jurisprudencia";
$username_MX_Jurisprudencia = "juris_consulta";
$password_MX_Jurisprudencia = "juristate732";
$MX_Jurisprudencia = mysql_connect($hostname_MX_Jurisprudencia, $username_MX_Jurisprudencia, $password_MX_Jurisprudencia) or trigger_error(mysql_error(),E_USER_ERROR); 
?>
