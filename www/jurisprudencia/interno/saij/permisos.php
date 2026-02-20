<?php
error_reporting(E_ALL);
?>

<?php
// El nombre de fichero y el nombre de usuario a emplear
$nombre_fichero= "prueba.txt";
$ruta = "/dat/www/jurisprudencia/interno/saij/" . $nombre_fichero ;
$nombre_usuario = "root";

// Establecer el usuario
chown($ruta, $nombre_usuario);

// Verificar el resultado
$stat = stat($ruta);
print_r(posix_getpwuid($stat['uid']));

?>
