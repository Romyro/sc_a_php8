
<?php
$host = "10.20.251.37";
$dbname = "juriscorte";
$user = "juris_carga_corte";
$pass = "jcc_sc1";

/*
try {
    // Crear conexión PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);

    // Configurar modo de errores
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prueba opcional (podés eliminarla en producción)
     echo "✅ Conexión exitosa a la base de datos.";
} catch (PDOException $e) {
    // Mostrar error si falla la conexión
    die("❌ Error de conexión: " . $e->getMessage());
}
    */
// Crear conexión MySQLi
$db = new mysqli($host, $user, $pass, $dbname);

// Verificar conexión
if ($db->connect_error) {
    die("❌ Error de conexión: " . $db->connect_error);
} else {
   // echo "✅ Conexión exitosa a la base de datos.";
}
?>