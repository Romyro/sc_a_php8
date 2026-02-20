<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajuste de Altura de Iframe con CSS Grid</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Reseteo básico para que el body y html ocupen toda la altura */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .info-box {
            background-color: #e0f2fe;
            border-left: 4px solid #0ea5e9;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 0.5rem;
        }
        
        /* Contenedor principal usando CSS Grid */
        .page-container {
            display: grid;
            /* Define dos filas: la primera automática, la segunda ocupa el resto */
            grid-template-rows: auto 1fr; 
            height: 100vh; /* Usa la altura total del viewport */
            padding: 1rem 2rem;
            box-sizing: border-box; /* Asegura que el padding no afecte la altura total */
        }
        
        /* Contenedor para todo el contenido que va ANTES del iframe */
        .page-header {
           /* Este contenedor no necesita estilos especiales para su altura */
        }

        /* Estilos para el contenedor del iframe */
        .cont_ifrm_css {
            display: flex; /* Mantenemos flex para que el iframe se estire dentro */
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
            overflow: hidden;
            /* Solución para evitar que el iframe desborde su contenedor en Grid/Flex */
            min-height: 0; 
        }

        /* Estilos para el iframe */
        #ifrm_css {
            width: 100%;
            height: 100%;
            border: none;
        }
    </style>
</head>
<body>

    <div class="page-container">
        <!-- Todo el contenido variable debe ir dentro de este 'header' -->
        <header class="page-header">
            <h1 class="text-3xl font-bold text-slate-800 mb-2">Solución de Iframe con CSS Grid</h1>
            <p class="text-slate-600 mb-4">Esta es una solución robusta para contenido dinámico sobre el iframe.</p>
            
            <div class="info-box">
                <p class="font-semibold text-sky-800">
                    <strong>¿Cómo funciona?</strong> Usamos <code>display: grid</code> y <code>grid-template-rows: auto 1fr</code>. La primera fila (<code>auto</code>) se ajusta al contenido dinámico, y la segunda (<code>1fr</code>) toma todo el espacio restante de la pantalla para el iframe.
                </p>
            </div>
        </header>
        
        <!-- El contenedor del iframe es el segundo elemento del Grid -->
        <div class="cont_ifrm_css">
            <iframe id="ifrm_css" src="https://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=9840967713" title="Contenido Externo"></iframe> 
        </div>
    </div>

</body>
</html>