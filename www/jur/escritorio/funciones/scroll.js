$( function() {	
	$(window).scroll(function() { 		
		actualizar_scroll(); 		
	});
	
	// Manejar el evento de clic para hacer scroll al inicio de la pagina
	$('#bTop').click(function() {
		$('html, body').animate({ scrollTop: 0 }, '300');		
	});

	// Manejar el evento de clic para hacer scroll hasta abajo
	$('#bPie').click(function() {
		$('html, body').animate({ scrollTop: $(document).height() - $(window).height() }, '300');
	});
	
});


function actualizar_scroll(){

	var scrollPos = $(this).scrollTop();
	var $bTop = $('#bTop');
	var $bPie = $('#bPie');
	var docHeight = $(document).height();
	var winHeight = $(window).height();
	
	// Para el botón de subir
	if (scrollPos > 100) {
		// Si el scroll es mayor a 100px, habilitar el botón
		$bTop.css('display','block');
	} else {
		// Si el scroll es menor o igual a 100px, deshabilitar el botón
		$bTop.css('display','none');
	}

	// Para el botón de pie
	if (scrollPos < docHeight - winHeight - 5) {
		// Si no hemos llegado al final de la página
		$bPie.css('display','block');
	} else {
		// Si hemos llegado al final de la página
		$bPie.css('display','none');
	}

}
