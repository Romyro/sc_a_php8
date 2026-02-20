var availableJuez = ["ADARO","DAY","GARAY CUELI","GOMEZ","LLORENTE","PALERMO","VALERIO"];

$( function() {	

	resetear();
	
	$("#canLista").empty();
	$("#yearLista tbody").empty();	
		
	//Botón buscadorcito
	$("#buscadorcito").on("click", function() {		
		resetear();
		$("#miniBuscador").css("display","block");      	
    });
	
	// Campos minibuscador	
	$('#busnumero').on({
	    keydown: function(event) { 
			if ( $('#busnumero').val().trim() != "" ) {  } // buscar.js
			else { saltar(event, 'busfecha');  }
		}
    });
	
		
	// Botón Cargar nuevo Fallo
	$("#neoF").on("click", function() {	
		resetear();	 
		$("#datosF").css("display","block");
        botonesF("altaF", "");		
    });
	
	$('#numero').on({   
		paste: function() {
			// Esperar un breve momento para que el valor se actualice después de pegar
			setTimeout(function() { buscarAntes("antesE"); }, 100); // buscar.js
		},
	    keydown: function(event) { saltar(event, 'fecha'); },       
        blur: function() { buscarAntes('antesE'); }  // buscar.js
    });
	
	
	$('#fecha').on({   
		keydown: function(event) { saltar(event, 'caratula'); },       
        blur: function() {
			 if ( $('#fecha').val() != "" ){ 
			 	var fechaLimite = new Date();
				// Restar 10 años a la fecha actual
				fechaLimite.setFullYear(fechaLimite.getFullYear() - 10); //alert(fechaLimite); 
				var fecha = new Date( $('#fecha').val() ); //alert(fecha);
				// Comparar las fechas
				if (fecha > fechaLimite) { buscarAntes("antesEF"); }
			 } // if
		}
    });	
	
	$('#magistrados').on({   
		keydown: function(event) { saltar(event, 'libro'); }
    });
	
	$('#libro').on({   
		keydown: function(event) { saltar(event, 'fojas'); }
    });
	
	$('#fojas').on({   
		keydown: function(event) { saltar(event, 'web'); }
    });



	// Botones para borrar cada dato del formulario datosF	
	$(".btnx").on("click", function() {
    	var valorData = $(this).attr("data-borra");
		var Vd = valorData.split(",");
		for ( var i = 0; i < Vd.length; i++ ){
			var nombreEtiqueta = $("#" + Vd[i]).prop("tagName").toLowerCase();           			
			$("#" + Vd[i]).val(""); 
			if ( nombreEtiqueta != "div" ){ $("#" + Vd[i]).focus(); }
		}		
	});	
			
// Autocompletar Jueces
	function split( val ) { return val.split( /,\s*/ ); } 	
	
	function extractLast( term ) { return split( term ).pop(); }

	$("#magistrados").on("keydown", function (event) {
		// Allow only letters
		if (!/^[a-zA-Z\s]*$/.test(event.key)) { event.preventDefault(); }

		if (event.keyCode === $.ui.keyCode.TAB && $(this).autocomplete("instance").menu.active) {
       		event.preventDefault();
   		}
		})
		.autocomplete({
			minLength: 0,
			source: function (request, response) {
				response($.ui.autocomplete.filter(availableJuez, extractLast(request.term)));
			},
			focus: function () {
				return false;
			},
			select: function (event, ui) {
				var terms = split(this.value);
				terms.pop();
				terms.push(ui.item.value);
				terms.push("");
				this.value = terms.join(", ");
				return false;
			}
	});	
	
	/////////


// Texto: campo de Sumario
	$("#texto").on("focus", function() {
        closeNav();
		// Desvincular el evento 'focus' después de ejecutarlo una vez
        // textareaElement.off("focus");
    });

	
// Tesauro
	$('#voz').on('keypress', function(event) { buscaVoz(); });
		

// Votos	
	$("#tipoVotoS").on("change", function() {
      	// Obtener el valor seleccionado
		var valorSeleccionado = $(this).val();		
		// Llamar a la función tipoVoto con el valor seleccionado
		tipoVoto(valorSeleccionado);
    });
   
 	$("#sPreopiane").on("change", function() {
    	//llenarAdhiere("V");
  	});
   
 	$("#sDisidente").on("change", function() {
    	llenarAdhiere("D");
  	});
	
	$("#sAmpliatorio").on("change", function() {
    	llenarAdhiere("A");
  	});
	
	$("#sOtrovoto").on("change", function() {
    	llenarAdhiere("O");
  	});



// Pseudo Botón para abrir cerrar el div donde está el tesauro	
	$("#abrecierra").on("click", function() {	
		// Obtener el valor de la clase del elemento con id "Der"
		var claseDelElemento = $("#Der").attr("class");		
		if ( claseDelElemento == derecha_abierto ) { // esta abierto, entonces cerrar
			closeNav();			
		} else if ( claseDelElemento == derecha_cerrado ) { // esta cerrado, entonces abrir  ){
			openNav();
		}
		   	
    });
	
// Botones - Lateral Derecho	
	
// Pseudo Botón para abrir cerrar el div donde está el tesauro	
	$("#abrecierra").on("click", function() {	
		// Obtener el valor de la clase del elemento con id "esDerecha"
		var claseDelElemento = $("#esDerecha").attr("class");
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
		$('#bderechaNeoS').removeClass('show');	
	});

// Botones ir a arriba e ir a abajo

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


	
	
// Salir - Desloguearse	
    $("#logoutBtn").click(function(){
        $.ajax({
			data: 'funcion=logout',
            url: '../../interno/usuarios/funciones/logout.php',
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert('Sesión cerrada correctamente.');
                    // Redireccionar a la página de inicio, por ejemplo
                    window.location.href = 'https://wwwjuri.jus.mendoza.gov.ar/jur/interno/cargar/alta.php';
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
	$("#miniBuscador").css("display","none");
	limpiaBus();
	noListaYear();
	
	$("#elFallo").empty();
	$("#losSumarios").empty();
	
	limpiaDatosF(); 
	$("#datosF").css("display","none");		
	limpiarDatosS(); //sumarios.js
	$("#datosS").css("display","none");
	$("#losSumarios").css("display","block");		
}


function limpiaDatosF(){
	$("#competencia, #tipo, #numero, #fecha, #caratula, #magistrados, #libro, #fojas, #ubicacion, #web").val("");
	$("#ubicacion, #id_fallo").empty();
	$("#esAntes").empty();	
}


function eliminarEspacios(inputElement) {
  // Esperar un breve momento para que el evento se complete antes de manipular el valor
  setTimeout(function() {
    // Obtener el valor y eliminar espacios en blanco al principio y al final
    var valorSinEspacios = inputElement.value.trim();
    // Asignar el valor modificado de nuevo al input
    inputElement.value = valorSinEspacios;
  }, 0);
}


function saltar(event, siguienteInputID) {
	if (event.keyCode === 13) {
		var siguienteInput = document.getElementById(siguienteInputID);
		if (siguienteInput) { siguienteInput.focus(); }
	}
}


function botonesF(accion, idF) {
	$("#datosF").css("display","block");
	
	var botoneraF = $("#botoneraF");
	botoneraF.empty();
	$("#elFallo").empty();
	$("#losSumarios").empty();
	
	var textoBoton = "";
	if ( accion == "altaF" ) { textoBoton = "Grabar"; }
	if ( accion == "modificaF" ) { textoBoton = "Modificar"; }
	
	botoneraF.append('<button id="babmF">' + textoBoton + '</button>');	
	$("#babmF").on("click", function() {abmF(accion, idF); });
	
	if ( accion == "altaF" ) { 	
    	botoneraF.append('<button id="bLimpiarF">Limpiar</button>');	
		$("#bLimpiarF").on("click", function() {limpiaDatosF(); });
	}
	
    botoneraF.append('<button id="bCancelarF">Cancelar</button>');	
	$("#bCancelarF").on("click", function() { 	
		limpiaDatosF(); 
		$("#datosF").css("display","none");
		if ( idF > 0 ){ verFS( idF, "", "verFS" ); }
	});  
}


function botonesS(accion, idF, idS) {
	var botoneraS = $("#botoneraS");
	botoneraS.empty();
	var textoBoton = "";
	if ( accion == "altaS" ) { textoBoton = "Grabar"; }
	if ( accion == "modificaS" ) { textoBoton = "Modificar"; }
	
	botoneraS.append('<button id="babmS">' + textoBoton + '</button>');	
	$("#babmS").on("click", function() {abmS(accion, idF, idS); });
	
	if ( accion == "altaS" ) { 	
    	botoneraS.append('<button id="bLimpiarS">Limpiar</button>');	
		$("#bLimpiarS").on("click", function() {limpiaDatosS(); });
	}
	
    botoneraS.append('<button id="bCancelarS">Cancelar</button>');	
	$("#bCancelarS").on("click", function() { 		
		limpiarDatosS(); 
		$("#datosS").css("display","none");
		$("#losSumarios").css("display","block");	
		if ( idS > 0 ){ verFS( idF, idS, "verFS" ); }
	});
}



/*
// Funciones para Scroll personalizado
function handleResize() {
	console.log('La altura del body ha cambiado');
	updateButtonStates()
}

function updateButtonStates() {
	var windowHeight = $(window).height(); //alert(windowHeight);
	var documentHeight = $('body').prop('scrollHeight'); //alert(documentHeight);
	var currentPage = Math.floor($(window).scrollTop() / windowHeight);
	
	$('#scroll-to-top').prop('disabled', currentPage === 0);
	$('#scroll-to-bottom').prop('disabled', currentPage >= Math.floor(documentHeight / windowHeight) - 1);
	$('#go-to-start').prop('disabled', currentPage === 0);
	$('#go-to-end').prop('disabled', currentPage >= Math.floor(documentHeight / windowHeight) - 1);
	// $('#go-to-end').prop('disabled', currentPage >= Math.floor(documentHeight / windowHeight) );
}

function scrollPage(direction) {
	var windowHeight = $(window).height();
	var currentPage = Math.floor($(window).scrollTop() / windowHeight);
	var scrollPosition = (currentPage + direction) * windowHeight;
	$('html, body').animate({ scrollTop: scrollPosition }, 'slow');
}

function goToPosition(position) {
	if ( position === 0 ){
		$('html, body').animate({ scrollTop: position }, 'slow');
	} else { alert(position); }
}
 
function goToEnd() {
	var targetElement = $('#esPie');
	$('html, body').animate({ scrollTop: targetElement.offset().top }, 'slow');
}
*/
// Fin Funciones para Scroll personalizado