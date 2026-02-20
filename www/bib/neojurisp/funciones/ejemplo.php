<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');

if(isset($_GET['url'])) {
    // Obtener la URL del archivo PDF desde el parámetro GET
    $url_pdf = $_GET['url'];

    // Obtener el nombre del archivo PDF
    $nombre_archivo = basename($url_pdf);

    // Establecer encabezados para forzar la descarga del archivo
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $nombre_archivo . '"');

    // Leer el archivo PDF y enviar su contenido al cliente
    readfile($url_pdf);
} else {
    echo "No se especificó ninguna URL de archivo PDF.";
}
?>

