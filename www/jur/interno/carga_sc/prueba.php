<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Derecho Colapsable</title>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        #datosS {
            display: flex;
            width: 90%;
            height: 90%;
            border: 1px solid #ddd;
        }
        #contenidoS {
            flex-grow: 1;
            padding: 20px;
            background: #f4f4f4;
        }
        #panelDerecho {
            width: 250px;
            background: #333;
            color: white;
            transition: width 0.3s;
            overflow: hidden;
            position: relative;
        }
        #panelDerecho.collapsed {
            width: 50px;
        }
        #panelDerecho h3,
        #panelDerecho > div {
            opacity: 1;
            transition: opacity 0.3s;
        }
        #panelDerecho.collapsed h3,
        #panelDerecho.collapsed > div {
            opacity: 0;
            visibility: hidden;
            height: 0;
        }
        #togglePanel {
            background: #444;
            color: white;
            border: none;
            width: 100%;
            padding: 10px;
            text-align: left;
            cursor: pointer;
            position: absolute;
            top: 0;
            left: 0;
        }
    </style>
	
	<script>
        document.addEventListener("DOMContentLoaded", function() {
            const eventSource = new EventSource("sse.php");

            eventSource.onmessage = function(event) {
                const data = JSON.parse(event.data);
                document.getElementById("contenidoSSE").innerHTML = `Última actualizaciónn: ${data.hora} - ${data.mensaje}`;
            };

            eventSource.onerror = function() {
                console.log("Error en la conexión SSE");
            };
        });
    </script>
</head>
<body>
    <div id="datosS">
        <div id="contenidoS">
            <h1>Contenido Principal</h1>
            <p>Aquí va el contenidoS principal de la página.</p>
            <div id="texto" contenteditable="true"></div>
            <button id="guardar">Grabar</button>
            
            <div id="contenidoSSE">Esperando actualizaciones...</div>
        </div>
        
        
        <div id="panelDerecho" class="collapsed">
            <button id="togglePanel">☰</button>
            <h3>Sección 1</h3>
            <div>
                <p>Contenido de la sección 1.</p>
            </div>
            <h3>Sección 2</h3>
            <div>
                <p>Contenido de la sección 2.</p>
            </div>
            
            
            
            
            
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $("#togglePanel").click(function() {
                $("#panelDerecho").toggleClass("collapsed");
            });

            // Colapsar el panel derecho cuando se hace clic en la parte izquierda
            $("#contenidoS").click(function() {
                if (!$("#panelDerecho").hasClass("collapsed")) {
                    $("#panelDerecho").addClass("collapsed");
                }
            });
       
			$("#texto").on("paste", function(e) {
				e.preventDefault(); // Evita el pegado predeterminado
		
				// Obtiene el texto plano del portapapeles
				var text = (e.originalEvent.clipboardData || window.clipboardData).getData("text");
		
				// Reemplaza los saltos de línea por espacios
				text = text.replace(/\r?\n/g, ' ');
		
				// Inserta el texto limpio en el `div`
				document.execCommand("insertText", false, text);
			});
			
			
			// Ejemplo de uso al guardar
			$("#guardar").on("click", function() {
				var contenido = $("#texto").html(); // Obtiene el contenido
				var contenidoLimpio = limpiarHTML(contenido); // Limpia el HTML
			
				console.log(contenidoLimpio); // Aquí podrías enviarlo a tu base de datos
			});


});

function limpiarHTML(html) {
    var doc = new DOMParser().parseFromString(html, "text/html");
    
    // Obtiene todos los elementos y elimina los que no sean <a>
    doc.body.querySelectorAll("*:not(a)").forEach(el => {
        el.replaceWith(el.textContent); // Sustituye la etiqueta por su contenido de texto
    });

    return doc.body.innerHTML;
}


    </script>
</body>
</html>
