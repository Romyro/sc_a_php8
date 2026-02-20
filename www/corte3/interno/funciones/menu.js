function menu(o){
	limpiar("f");
	limpiar("s");
	ocultarTodo();
	var botonF = $('babmF');	
	if(o=="j"){//Cargar - Alta		
		$('sonDatosF').style.display = "block";			
		botonF.value = "Grabar";
		eval('botonF.onclick= function(){abmF("a")}');
		$('tipo').focus();
	}
}
