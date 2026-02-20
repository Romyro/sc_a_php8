<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
$url = "https://wwwjuri.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=1932709500";
$url = "https://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=1932709500";
//$url = "https://wwwjuri.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=1932709500";
$url = "https://wwwjuri.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=1932709500";
/*$url = "https://wwwjuri.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=1932709500";
$headers = get_headers($url);

if (strpos($headers[0], "200") !== false) {
    echo "La página tiene contenido.";
} else {
    echo "La página no tiene contenido o no existe.";
}*/

$url = "https://wwwjuri.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=1932709500";

$url = "https://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=1932709500";

$url = "https://wwwjuri.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=5833872352";
$url = "https://wwwjuri.jus.mendoza.gov.ar/fallos/SC/240613_FcCAP.pdf";
$url = "https://wwwjuri.jus.mendoza.gov.ar/fallos/todo/180510_Garay.php#r100518";
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_NOBODY, true); // Solo obtiene los headers, sin contenido
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Establece un tiempo máximo de espera de 5 segundos
curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code == 200) {
    echo "La página ".$url." tiene contenido.";
} else {
    echo "La página ".$url. " no tiene contenido o no existe.";
}
//$url = "https://wwwjuri.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=1932709500";

/*$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
$data = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code == 200 && !empty(trim($data))) {
    echo "La página ".$url." tiene contenido.";
} else {
    echo "La página ".$url." no tiene contenido o no existe.";
}
*/
exit;
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >    
<title>Untitled Document</title>
    <!-- Incluir la librería html2pdf.js 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>-->
    
    <style>
	th, td{border:none; }
	</style>
    
    
    <script>
	var web = "https://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=1932709500";
	var web = "https://wwwjuri.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=1932709500";
	
	async function verificarPagina(url) {
    try {
        const response = await fetch(url);

        if (!response.ok) {
            throw new Error(`Error HTTP ${response.status}: La página no existe o no tiene contenido.`);
        }

        const data = await response.text();

        if (!data.trim()) {
            console.log("La página está vacía.");
        } else {
            console.log("La página tiene contenido.");
        }
    } catch (error) {
        if (error.message.includes("Failed to fetch")) {
            console.log("Error de red: No se pudo conectar con el servidor.");
        } else if (error.message.includes("ERR_NAME_NOT_RESOLVED")) {
            console.log("Error DNS: No se pudo resolver el nombre del dominio.");
        } else {
            console.log(`Error desconocido: ${error.message}`);
        }
    }
}

// Prueba con una URL real y una inexistente
verificarPagina("https://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=1932709500");
//verificarPagina("https://via.placeholder.com/150");

	/*
	$.ajax({
    url: "",
    method: "GET",
    success: function(data) {//alert(data);
        if ($.trim(data) === "") {
            console.log("La página está vacía.");
        } else {
            console.log("La página tiene contenido.");
        }
    },
    error: function() {
        console.log("Error al acceder a la página.");
   
	
});
 }*/
	</script>
</head>
<body>

    <!-- Contenido que queremos convertir en PDF -->
    <div id="contenedor">
        <h1>Sumarios</h1>
        <p>Este es un ejemplo de contenido con <a href="https://www.example.com" target="_blank">un enlace</a>.</p>
    
        <table border="1">
            <tr>
                <th>Nombre</th>
                <th>Edad</th>
            </tr>
            <tr>
                <td style="width:auto">Juan</td>
                <td>30</td>
            </tr>
            <tr>
                <td>Maria</td>
                <td>25</td>
            </tr>
        </table>
    
        <p>A continuación, una imagen:</p>
        <img src="https://via.placeholder.com/150" alt="Imagen de ejemplo" />
    </div>

    <button id="generatePDF">Generar PDF</button>

    
<script>
    function prueba() {
        // Seleccionar el elemento HTML a convertir
        var element = document.getElementById('contenedor');

        // Configuración de html2pdf
        var opt = {
            margin: [10, 10, 10, 10], // Márgenes en milímetros (arriba, izquierda, abajo, derecha)
            filename: 'sumarios.pdf',
            image: { type: 'jpeg', quality: 0.98 }, // Calidad de imagen
            html2canvas: { scale: 2 }, // Mejora la resolución del canvas
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' } // Configuración del PDF
        };

        // Generar y descargar el PDF
        html2pdf().set(opt).from(element).save();
    }

    // Llamar a la función de prueba cuando se haga clic en el botón
    document.getElementById('generatePDF').addEventListener('click', prueba);
</script>
</body>
</html>