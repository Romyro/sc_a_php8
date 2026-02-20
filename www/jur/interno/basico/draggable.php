<?php
header('Content-Type: text/html; charset=UTF-8');
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Div Draggable con Elementos Internos Funcionales</title>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <style>
        #miDivDraggable {
            width: 200px;
            height: 150px;
            border: 1px solid black;
            padding: 10px;
            background-color: #f0f0f0;
			position:absolute;
			right:20px;
			top:50px;
        }
    </style>
</head>
<body>

<div id="miDivDraggable">
    <div class="encabezado" style="cursor: move;">Arrastrar aquí</div>
    <select>
        <option value="1">Opción 1</option>
        <option value="2">Opción 2</option>
        <option value="3">Opción 3</option>
    </select>
    <br>
    <input type="text" placeholder="Escribe aquí">
</div>

<script>
    $(function() {
        // Configurar el div como draggable y permitir interacción con elementos internos
        $('#miDivDraggable').draggable({
            handle: '.encabezado', // Utilizar solo el elemento con clase 'encabezado' como manija
            cancel: 'select, input', // Cancelar el arrastre al interactuar con select y input
        });
    });
</script>

</body>
</html>
