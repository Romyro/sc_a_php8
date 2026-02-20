<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head> 
	<meta charset="UTF-8"> 
	<meta name="viewport" content= 
		"width=device-width, initial-scale=1.0"> 
		
	<title>Slide and Fade Transition</title> 

	<style> 
		.container { 
			overflow: hidden; 
			height: 0; 
			opacity: 0; 
			transition: height 0.5s ease, opacity 0.5s ease; 
		} 

		.container.open { 
			height: 100px; 
			opacity: 1; 
		} 

		.content { 
			padding: 20px; 
			background-color: lightgreen; 
		} 
	</style> 
</head> 

<body> 
	<div class="container" id="container"> 
		<div class="content"> 
			Welcome to GeeksforGeeks 
		</div> 
	</div> 

	<button onclick="toggleContainer()"> 
		Toggle Container 
	</button> 

	<script> 
		function toggleContainer() { 
			document.getElementById('container') 
				.classList.toggle('open'); 
		} 
	</script> 
</body> 

</html>
