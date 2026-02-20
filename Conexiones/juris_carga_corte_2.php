<?php
/*
$hostname = '10.20.251.37'; 
$database_juris_carga = "juriscorte";
$username_juris_carga = "juris_carga_corte";
$password_juris_carga = "jcc_sc1";
$juris_carga = mysql_pconnect($hostname_juris_carga, $username_juris_carga, $password_juris_carga) or trigger_error(mysql_error(),E_USER_ERROR); 
*/
?>

<?php
// Configuración de conexión
$hostname = "10.20.251.37";         // o la IP del servidor MySQL
$username = "juris_carga_corte";
$password = "jcc_sc1";
$database = "juriscorte";

// Conexión con mysqli
$db = mysqli_connect($hostname, $username, $password, $database);

if (mysqli_connect_errno()) {
    exit('ERROR al conectar MySQL: ' . mysqli_connect_error());
}
?>