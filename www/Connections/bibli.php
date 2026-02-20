<?php
/*
$hostname = "linjus2";
//$hostname = "10.20.251.45";
$database = "jurisprudencia";
$username = "aeluani";
$password = "22529898";
//$password = "amira";
*/
$hostname = '10.20.251.37'; 
$database_juris_carga = "juriscorte";
$username_juris_carga = "juris_carga_corte";
$password_juris_carga = "jcc_sc1";
$juris_carga = mysql_pconnect($hostname_juris_carga, $username_juris_carga, $password_juris_carga) or trigger_error(mysql_error(),E_USER_ERROR); 

?>