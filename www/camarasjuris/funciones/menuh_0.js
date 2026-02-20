// JavaScript Document
function menu(o){	
	//limpiarTodo();
	//ocultarTodo();
	var botonF = document.getElementById('babmF');	
	if(o=="a"){//Cargar - Alta
		document.getElementById('titulo').style.display = "block";
		document.getElementById('titulo').innerHTML = "CARGAR FALLO";
		document.getElementById('sonDatosF').style.display = "block";			
		botonF.value = "Grabar";
		eval('botonF.onclick= function(){abmF("a")}');
		document.getElementById('numero').focus();
	}//(o=="a")
	
}