var availableJuez = ["ADARO","DAY","GARAY CUELI","GOMEZ","LLORENTE","PALERMO","VALERIO"];

$( function() {	

	resetear();	
	
	$("#canLista").empty();
	$("#yearLista tbody").empty();	
	
// Armar selects de los jueces que firman el fallo		
	
	opcionesJueces("juez1");
	
	$(".sJuez").on('change', function(event) { 	
		if ( $(this).val() == "" ) { opcionJuezVacio( $(this).attr('id') ); } 
		else { 
			var siguienteSelect = $(this).next('.sJuez');
			// Verificar si hay un siguiente <select> encontrado
			if (siguienteSelect.length > 0) {
				// Obtener el ID del siguiente <select>
				var idSiguienteSelect = siguienteSelect.attr('id');
				opcionesJueces(idSiguienteSelect);				
			}  
		}
	});
	
	
// Botón buscadorcito
	$("#buscadorcito").on("click", function() {		
		resetear();
		$("#miniBuscador").css("display","block");      	
    });
	
// Campos minibuscador	
	$('#busnumero').on({
	    keydown: function(event) { 
			if ( $('#busnumero').val().trim() != "" &&  event.keyCode === 13) {  
				buscar();
			} 
		}
    });	

// Botón Cargar nuevo Fallo
	$("#neoF").on("click", function() {	
		configurarEventoBlur("altaF");
		resetear();	 
		$("#datosF").css("display","block");
		$("#numero").focus();
        botonesF("altaF", "");		
    });
	
// FALLO //
	

// Caratula: campo de Fallo	
	$('#caratula').on({   
		keydown: function(event) { saltar(event, 'magistrados'); }
    });	

// SUMARIO //

// Texto: campo de Sumario
	$("#texto").on("focus", function() {
        closeNav();
		// Desvincular el evento 'focus' después de ejecutarlo una vez
        // textareaElement.off("focus");
    });


// Tesauro
	//$('#voz').on('keypress', function(event) { buscaVoz(); });
		

// Votos: campo de Sumario
	$("#tipoVotoS").on("change", function() {	//alert( $(this).val() );	
		if ( $(this).val() == "" ) {
			$("#sVotante").empty();
			$("#eliigeVotante").css("display","none");
		} else {			
			$("#eliigeVotante").css("display","block");
			tipoVoto( $(this).val() );
		}		
    });
	
// Votos - Selección Jueces	
	$("#sVotante").on("change", function() {		
		$("#sAdherente").empty();
		if ( $(this).val() == "" ) { }
		else {
			losAdherentes( $(this).val() ); // sumarios.js
		}
		
	});
	
	
// Botones para borrar cada dato de los formularios datosF	y datoS
	$(".btnx").on("click", function() {    	
		var valorData = $(this).attr("data-borra"); 				
		var Vd = valorData.split(",");
		for ( var i = 0; i < Vd.length; i++ ){
			var nombreEtiqueta = $("#" + Vd[i]).prop("tagName").toLowerCase();           			
			$("#" + Vd[i]).val(""); 
			if ( nombreEtiqueta != "div" ){ $("#" + Vd[i]).focus(); }
		}				
	});	
	

// Pseudo Botón para abrir cerrar el div donde está el tesauro	
	closeNav(); // inicialmente cerrado
	$("#abrecierra").on("click", function() {	
		// Obtener el valor de la clase del elemento con id "esDerecha"
		var claseDelElemento = $("#esDerecha").attr("class"); // alert(claseDelElemento);
		if ( claseDelElemento == derecha_abierto ) { // esta abierto, entonces cerrar						
			closeNav();			
		} else if ( claseDelElemento == derecha_cerrado ) { // esta cerrado, entonces abrir  ){
			openNav();	
		}				   	
    });
	
// Boton flotante a la derecha nuevo Sumario	
	$("#bderechaNeoS").on("click", function() {	
		if ($('#fallo').length) {
			var valor = parseFloat($('#fallo').text());
			if (!isNaN(valor) && valor > 1) {
				console.log("El valor del span con id 'fallo' es un número mayor a 1: " + valor);
				neoS(valor);	
			} else {
				console.log("El valor del span con id 'fallo' no es un número mayor a 1 o no es un número.");
			}
		} else {
			console.log("El elemento con id 'fallo' no existe.");
		}		
		//$('#bderechaNeoS').removeClass('show');	
	});


// Botones Scroll - ir a arriba e ir a abajo
	var lastHeight = $(document).height();
	var lastWidth = $(document).width();

	setInterval(function() {
		var newHeight = $(document).height();
		var newWidth = $(document).width();

		if (newHeight != lastHeight || newWidth != lastWidth) {
		  lastHeight = newHeight;
		  lastWidth = newWidth;
		  //alert("El tamaño del documento ha cambiado.");
		  actualizar_scroll();
	 	 // Aquí puedes agregar el código que deseas ejecutar cuando cambie el tamaño
		}
	}, 500); // Verifica cada 500 ms. Puedes ajustar el intervalo de tiempo según sea necesario.

	$(window).scroll(function() { 
		actualizar_scroll(); 
	});
	
	// Manejar el evento de clic para hacer scroll al inicio de la pagina
	$('.go-top').click(function() {
		$('html, body').animate({ scrollTop: 0 }, '300');		
	});

	// Manejar el evento de clic para hacer scroll hacia arriba solo una pantalla
	$('.go-top-pantalla').click(function() {
		var windowHeight = $(window).height(); 		
		var currentPage = Math.floor($(window).scrollTop() / windowHeight); 
		var y =  $(window).scrollTop() - $(window).height()
		$('html, body').animate({ scrollTop: y }, '300');		
	});

	// Manejar el evento de clic para hacer scroll hacia abajo solo una pantalla
	$('.go-down-pantalla').click(function() {
		var windowHeight = $(window).height(); //alert("windowHeight: " + windowHeight); 
		var currentPage = Math.floor($(window).scrollTop() / windowHeight);
		//alert("currentPage: " + currentPage);
		var scrollPosition = (currentPage) * windowHeight; // alert( "scrollPosition: +" + scrollPosition );
		var y =  $(window).scrollTop() + $(window).height(); // alert("y: " + y);
		$('html, body').animate({ scrollTop: y }, '300');			
	});

	// Manejar el evento de clic para hacer scroll hasta abajo
	$('.go-down').click(function() {
		$('html, body').animate({ scrollTop: $(document).height() - $(window).height() }, '300');
	});
	

/*
	
	// Mostrar/ocultar el botón dependiendo del desplazamiento
	$(window).scroll(function() {
		
		// Boton hacer scroll al inicio de la pÃ¡gina
		if ( $(this).scrollTop() > 50 ) { 
			$('.go-top').css("display","block");
			$('.go-top.inhabil').css("display","none");  
		} else { 
			$('.go-top').css("display","none");
			$('.go-top.inhabil').css("display","block");
		}
		
		//  Boton hacer scroll hacia arriba solo una pantalla	
		if ($(this).scrollTop() > 50 ) {
			$('.go-top-pantalla').css("display","block");
			$('.go-top-pantalla.inhabil').css("display","none");
		} else {
			$('.go-top-pantalla').css("display","none");
			$('.go-top-pantalla.inhabil').css("display","block");
		}
		
		//  Boton hacer scroll hacia abajo solo una pantalla
		if ( $(this).scrollTop() < $(document).height() - $(window).height() - 5 ) {
			$('.go-down-pantalla').css("display","block");
			$('.go-down-pantalla.inhabil').css("display","none");
			} else {
			$('.go-down-pantalla').css("display","none");
			$('.go-down-pantalla.inhabil').css("display","block");
		}
		
		// Boton hacer scroll al fin de la pÃ¡gina
		if ( $(this).scrollTop() < $(document).height() - $(window).height() - 5 ) {
			$('.go-down').css("display","block");
			$('.go-down.inhabil').css("display","none");
			} else {
			$('.go-down').css("display","none");
			$('.go-down.inhabil').css("display","block");
		}
		
	});
	
	// Manejar el evento de clic para hacer scroll al inicio de la pagina
	$('.go-top').click(function() {
		$('html, body').animate({ scrollTop: 0 }, '300');		
	});
	
	// Manejar el evento de clic para hacer scroll hacia arriba solo una pantalla
	$('.go-top-pantalla').click(function() {
		var windowHeight = $(window).height(); 		
		var currentPage = Math.floor($(window).scrollTop() / windowHeight); 
		var y =  $(window).scrollTop() - $(window).height()
		$('html, body').animate({ scrollTop: y }, '300');		
	});
	
	// Manejar el evento de clic para hacer scroll hacia abajo solo una pantalla
	$('.go-down-pantalla').click(function() {
		var windowHeight = $(window).height(); //alert("windowHeight: " + windowHeight); 
		var currentPage = Math.floor($(window).scrollTop() / windowHeight);
		//alert("currentPage: " + currentPage);
		var scrollPosition = (currentPage) * windowHeight; // alert( "scrollPosition: +" + scrollPosition );
		var y =  $(window).scrollTop() + $(window).height(); // alert("y: " + y);
		$('html, body').animate({ scrollTop: y }, '300');			
	});
	
	// Manejar el evento de clic para hacer scroll hasta abajo
	$('.go-down').click(function() {
		$('html, body').animate({ scrollTop: $(document).height() - $(window).height() }, '300');
	});

*/

// Botones ir a arriba e ir a abajo


	/*
	// Mostrar/ocultar el botón dependiendo del desplazamiento
	$(window).scroll(function() {
	// Boton ir a arriba
		if ($(this).scrollTop() > 100) {
			$('#scrollToTopBtn').addClass('show');
		} else {
			$('#scrollToTopBtn').removeClass('show');
		}
	// Boton ir a abajo		
		if ($(this).scrollTop() < $(document).height() - $(window).height() - 100) {
			$('#scrollToBottomBtn').addClass('show');
		} else {
			$('#scrollToBottomBtn').removeClass('show');
		}
	});

	// Manejar el evento de clic para hacer scroll hasta arriba
	$('#scrollToTopBtn').click(function() {
		$('html, body').animate({ scrollTop: 0 }, '300');
	});

	// Manejar el evento de clic para hacer scroll hasta abajo
	$('#scrollToBottomBtn').click(function() {
		$('html, body').animate({ scrollTop: $(document).height() - $(window).height() }, '300');
	});
	*/
 
 
 
// Salir - Desloguearse	

    $("#logoutBtn").click(function(){
        $.ajax({
			data: 'funcion=logout',
            url: '../../interno/user_basico/funciones/logout.php',
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert('Sesión cerrada correctamente.');
                    // Redireccionar a la página de inicio, por ejemplo
                    window.location.href = 'https://wwwjuri.jus.mendoza.gov.ar/jur/interno/basico/nuevo.php';
                } else {
                    alert('Hubo un problema al cerrar la sesión.');
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });



});



function actualizar_scroll(){	
	// Boton hacer scroll al inicio de la página
	if ( $(this).scrollTop() > 50 ) { 
		$('.go-top').css("display","block");
		$('.go-top.inhabil').css("display","none");  
	} else { 
		$('.go-top').css("display","none");
		$('.go-top.inhabil').css("display","block");
	}
	
	//  Boton hacer scroll hacia arriba solo una pantalla	
	if ($(this).scrollTop() > 50 ) {
		$('.go-top-pantalla').css("display","block");
		$('.go-top-pantalla.inhabil').css("display","none");
	} else {
		$('.go-top-pantalla').css("display","none");
		$('.go-top-pantalla.inhabil').css("display","block");
	}
	
	//  Boton hacer scroll hacia abajo solo una pantalla
	if ( $(this).scrollTop() < $(document).height() - $(window).height() - 5 ) {
		$('.go-down-pantalla').css("display","block");
		$('.go-down-pantalla.inhabil').css("display","none");
	} else {
		$('.go-down-pantalla').css("display","none");
		$('.go-down-pantalla.inhabil').css("display","block");
	}
	
	// Boton hacer scroll al fin de la página
	if ( $(this).scrollTop() < $(document).height() - $(window).height() - 5 ) {
		$('.go-down').css("display","block");
		$('.go-down.inhabil').css("display","none");
	} else {
		$('.go-down').css("display","none");
		$('.go-down.inhabil').css("display","block");
	}
}

// Función para manejar el evento blur en #numero
function configurarEventoBlur(origen) {
	
	//alert("Origen en configurar..." + origen);
	// origen: altaF, modificaF
	var numeroOriginal = "";
	var fechaOriginal = "";
	
	var numero = "";
	var fecha = "";
	
	
	$('#numero').on({   
		
		focus: function() { 		
			
			numeroOriginal = $("#numero").val(); 
			fechaOriginal = $("#fecha").val();
		}, 
		
		keydown: function() {
			fecha = $("#fecha").val();
			// Obtiene el valor de la tecla presionada
        	var key = event.key;        
        	// Verifica si la tecla es un número, una barra o un guion
			if ( key === 'Enter' ){
				var numero = $('#numero').val();
				if (!isValidNumero(numero)) {
					return false;
					// buscar.js
                } else { 
					//alert("Si"); 
					buscarAntes(origen,numeroOriginal,fechaOriginal,numero,fecha); 				
				}
			}
			
			if ((key >= '0' && key <= '9') || key === '/' || key === '-' || key === 'Delete' || key === 'Backspace')  {
				// Permite la entrada
				/*if (key === 'Enter') {
                	var numero = $('#numero').val();
                	// Ejecuta la función isValidNumero()
                	if (isValidNumero(numero)) {
						buscarAntes(origen,numeroOriginal,fechaOriginal,numero,fecha); // buscar.js
                	}else{alert(numero); }
            	}*/
				return true;
			} else {
				// Deniega la entrada
				return false;
			}
		}
		/*
		blur: function() { 
			numero = $('#numero').val()
			fecha = $('#fecha').val();
			if (isValidNumero(numero)) {
				//alert("Bien");
				buscarAntes(origen,numeroOriginal,fechaOriginal,numero,fecha); // buscar.js
			}
			
		} */ 
	});
	
	$('#fecha').on({
		
		focus: function() { 
			numeroOriginal = $("#numero").val(); 
			fechaOriginal = $("#fecha").val();
		},
		//keydown: function(event) { saltar(event, 'caratula'); }, 
		
		blur: function() {
			numero = $('#numero').val()
			fecha = $('#fecha').val();
			if ( numero != "" ){
				if ( fecha != "" ) {
					//alert("si valor fecha");
					if ( isValidDate(fecha) ) {				
						//alert("fecha valida");
						buscarAntes(origen,numeroOriginal,fechaOriginal,numero,fecha); 
					} else { 
						//alert("NO fecha valida"); 
					}
				} else { 
					//alert("no valor fecha"); 
				}
			}
			
		}
		
		//blur: function() { buscarAntes(origen,numeroOriginal,fechaOriginal); }  // buscar.js
	})
}

function isValidNumero(numeroString){
	if ( numeroString == "" ) {
		return false;
	}
	// Verifica si solo son números y tiene una longitud igual o menor a 6
    if (/^\d{1,6}$/.test(numeroString)) {
        var numero = parseInt(numeroString);
        // Verifica si está entre 40000 y 130000
        if (numero >= 40000 && numero <= 130000) {
            return true;
        } else {
            // Muestra un mensaje de alerta
            alert("El número debe estar entre 40000 y 130000 si tiene 6 caracteres o menos.");
            return false;
        }
    }
    // Verifica si la longitud es mayor a 6 y tiene el formato adecuado
    else if (numeroString.length > 6 && /^(13-\d{8}-\d)(\/\d{1,2})?$/.test(numeroString)) {
        return true;
    }
    // Si no cumple ninguna de las condiciones
    else {
        // Muestra un mensaje de alerta
        alert("El número ingresado no cumple con el formato requerido.");
        return false;
    }

}



function isValidDate(dateString) {	
	// Verifica que la fecha ingresada sea correcta y que no supere a la fecha actual
	var dateObject = new Date(dateString);
	var fechaActual = new Date();
	
	if (isNaN(dateObject.getTime()) || dateString === '') {
		
		return false;
	} else {
		if ( dateObject > fechaActual ) { 
			alert('La fecha es mayor a la fecha actual.');
			return false; 
		} else {
			return true;
		}
	}
}

// AJAX
var aj_yearListar = null; // year.js
var aj_verFS = null; // buscar.js
var aj_buscar = null; // buscar.js
var aj_buscarAntes = null; // buscar.js
var aj_abmF = null; // fallos.js
var aj_abmS = null; // sumarios.js
//var aj_paginarSumarios = null;
//var aj_listarVoces = null;


function ajax_Abortar(){
		
	if ( aj_yearListar  && aj_yearListar.readyState !== 4) { aj_yearListar.abort(); }	
	if ( aj_verFS && aj_verFS.readyState !== 4 ) { aj_verFS.abort(); }	
	if ( aj_buscar && aj_buscar.readyState !== 4 ) { aj_buscar.abort(); }	
	if ( aj_buscarAntes && aj_buscarAntes.readyState !== 4 ) { aj_buscarAntes.abort(); }	 
	 if ( aj_abmF && aj_abmF.readyState !== 4  ) { aj_abmF.abort(); }	 
	 if ( aj_abmS && aj_abmS.readyState !== 4  ) { aj_abmS.abort(); }
//	 
//	 if ( aj_paginarSumarios && aj_paginarSumarios.readyState !== 4 ) { aj_paginarSumarios.abort(); }
//	 
//	 if ( aj_listarVoces && aj_listarVoces.readyState !== 4 ) { aj_listarVoces.abort(); }
	 
}


function verificarSesion() {
	$.ajax({
		url: 'funciones/inicio.php', // Archivo PHP para verificar la sesión
		type: 'POST', 
		success: function(response) {
			if (response.status === 'logout') {
				// Si la sesión no está activa, redirigir a la página de login
				window.location.href = 'https://wwwjuri.jus.mendoza.gov.ar/jur/interno/usuarios/index.php';
			}
		}
	});
}


function resetear(){
	
	
	noListaYear();
		
	$("#bderechaNeoS").css("display","none");
		
	$("#elFallo").empty();
	$("#losSumarios").empty();	
	
	limpiarDatosF(); 
	$("#botoneraF").empty();
	$("#datosF").css("display","none");	
			
	limpiarDatosS(); 
	$("#botoneraS").empty();
	$("#datosS").css("display","none");
	
	limpiaTes(); // tesauro.js
	
	limpiaBus();
	$("#miniBuscador").css("display","none");
}




/*
function eliminarEspacios(inputElement) {
  // Esperar un breve momento para que el evento se complete antes de manipular el valor
  setTimeout(function() {
    // Obtener el valor y eliminar espacios en blanco al principio y al final
    var valorSinEspacios = inputElement.value.trim();
    // Asignar el valor modificado de nuevo al input
    inputElement.value = valorSinEspacios;
  }, 0);
}

*/
function saltar(event, siguienteInputID) {
	if (event.keyCode === 13) {
		var siguienteInput = document.getElementById(siguienteInputID);
		if (siguienteInput) { siguienteInput.focus(); }
	}
}


function quitarAcentos(cadena) {
    // Reemplazar letras minúsculas con acentos
    cadena = cadena.replace(/[áäâà]/g, 'a')
                   .replace(/[éëêè]/g, 'e')
                   .replace(/[íïîì]/g, 'i')
                   .replace(/[óöôò]/g, 'o')
                   .replace(/[úüûù]/g, 'u')
                   // Reemplazar letras mayúsculas con acentos
                   .replace(/[ÁÄÂÀ]/g, 'A')
                   .replace(/[ÉËÊÈ]/g, 'E')
                   .replace(/[ÍÏÎÌ]/g, 'I')
                   .replace(/[ÓÖÔÒ]/g, 'O')
                   .replace(/[ÚÜÛÙ]/g, 'U');
                   // .replace(/[ñ]/g, 'n')
                   // .replace(/[ç]/g, 'c')
                   // .replace(/[Ñ]/g, 'N')
                   // .replace(/[Ç]/g, 'C');
    
    return cadena;
}




/*
*/


