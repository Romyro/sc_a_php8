<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>PRUEBA</title>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    
	<script src="https://code.jquery.com/jquery-3.6.0.js"></script> 
    
    <!--  
	<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>	
    <script src="funciones/inicio.js"></script>
    <script src="funciones/year.js"></script>
    <script src="funciones/buscar.js"></script>
    <script src="funciones/datos.js"></script>
    <script src="funciones/fallos.js"></script>
    <script src="funciones/sumarios.js"></script> 
	<script src="funciones/cargar.js"></script>
    <script src="funciones/externo.js"></script>
    <script src="funciones/tesauro.js"></script>
    <!--<script src="funciones/abreviaturas.js"></script>-->


<style>
</style>
<script>

var availableJuez = ["ADARO","DAY","GARAY CUELI","GOMEZ","LLORENTE","PALERMO","VALERIO","OTRO"];
var tipo= "CP";
var O = ['juez1', 'juez2', 'juez3'];
for ( i = 0; i < O.length; i++){
	//var nombre_variable = 'j' + (i + 1)
	 window['j' + (i + 1)] = "hola";
}
// Usando el contexto global (no recomendado para muchas variables)
/*O.forEach((juez, index) => {
    window['j' + (index + 1)] = juez;
});*/

// Ejemplo de acceso a las variables creadas
console.log(j1); // Imprime: juez1
console.log(j2); // Imprime: juez2
console.log(j3); // Imprime: juez3
</script>

</head>

<body id="esbody">
	<div id="selects_jueces">
    </div>

<script>
crearSelect(tipo)
function crearSelect(tipo){
	var can_juez = 3;
	var can_selects = $("#selects_jueces select").length;
	alert(can_selects);
	if ( can_selects < can_juez ){
	
		var selector = '<select class="s_juez">'
		var i = 0;
		for ( i = 0; i < availableJuez.length; i++ ){
		
		}
	
	}
	
}

</script>
</body>
</html>