var availableJuez = ["ADARO","DAY","GARAY CUELI","GOMEZ","LLORENTE","PALERMO","VALERIO"];

$( function() {	
	
	resetear();
	
	$("#canLista").empty();
	$("#yearLista tbody").empty();	
		
// Armar selects de los jueces que firman el fallo		
//	opcionesJueces("juez1");
	juez_select_crear(1)

	
//Botón buscadorcito
	$("#buscadorcito").on("click", function() {		
		resetear();
		$("#miniBuscador").css("display","block");  
		$('#busnumero').focus();    	
    });
	
	
	// Campos minibuscador	
	$('#busnumero').on({
	    keydown: function(event) { 
			if ( ($('#busnumero').val().trim() != "" || $('#buscaratula').val().trim() != "") &&  event.keyCode === 13 ) {  
				buscar_mini();
			} 
		}
    });	
	
	$('#buscaratula').on({
	    keydown: function(event) { 
			if ( ($('#busnumero').val().trim() != "" || $('#buscaratula').val().trim() != "") &&  event.keyCode === 13 ) {  
				buscar_mini();
			} 
		}
    });	
	
	// Fin minibuscador
	
			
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
//
//	$('#magistrados').on({   
//		keydown: function(event) { saltar(event, 'libro'); }
//    });
//	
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
	//
//	function split( val ) { return val.split( /,\s*/ ); } 	
//	
//	function extractLast( term ) { return split( term ).pop(); }
//	
//	$("#magistrados").on("keydown", function (event) {
//		// Allow only letters
//		if (!/^[a-zA-Z\s\,]*$/.test(event.key)) { event.preventDefault(); }
//
//		if (event.keyCode === $.ui.keyCode.TAB && $(this).autocomplete("instance").menu.active) {
//       		event.preventDefault();
//   		}
//		})
//		.autocomplete({
//			minLength: 0,
//			source: function (request, response) {
//				response($.ui.autocomplete.filter(availableJuez, extractLast(request.term)));
//			},
//			focus: function () {
//				return false;
//			},
//			select: function (event, ui) {
//				var terms = split(this.value);
//				terms.pop();
//				terms.push(ui.item.value);
//				terms.push("");
//				this.value = terms.join(", ");
//				return false;
//			}	
//	});	
//	
	/////////


// Texto: campo de Sumario
	$("#texto").on("focus", function() {
        closeNav();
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
	
// Boton flotante a la izquierda nuevo Sumario	
	$("#bflotanteNeoS").on("click", function() {	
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
		$('#bflotanteNeoS').removeClass('show');	
	});

// Botones ir a arriba e ir a abajo

	// Mostrar/ocultar el botón dependiendo del desplazamiento
	$(window).scroll(function() {
		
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
		
	// Boton hacer scroll al inicio de la página
		if ( $(this).scrollTop() > 50 ) { 
			$('.go-top').css("display","block");
			$('.go-top-inhabil').css("display","none");  
		} else { 
			$('.go-top').css("display","none");
			$('.go-top-inhabil').css("display","block");
		}
		
	//  Boton hacer scroll hacia arriba solo una pantalla	
		if ($(this).scrollTop() > 50 ) {
			$('.go-top-pantalla').css("display","block");
			$('.go-top-pantalla-inhabil').css("display","none");
		} else {
			$('.go-top-pantalla').css("display","none");
			$('.go-top-pantalla-inhabil').css("display","block");
		}
		
	//  Boton hacer scroll hacia abajo solo una pantalla
		if ( $(this).scrollTop() < $(document).height() - $(window).height() - 5 ) {
			$('.go-down-pantalla').css("display","block");
			$('.go-down-pantalla-inhabil').css("display","none");
		} else {
			$('.go-down-pantalla').css("display","none");
			$('.go-down-pantalla-inhabil').css("display","block");
		}
		
	// Boton hacer scroll al fin de la página
		if ( $(this).scrollTop() < $(document).height() - $(window).height() - 5 ) {
			$('.go-down').css("display","block");
			$('.go-down-inhabil').css("display","none");
		} else {
			$('.go-down').css("display","none");
			$('.go-down-inhabil').css("display","block");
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

// Salir - Desloguearse	

    $("#logoutBtn").click(function(){
        $.ajax({
			data: 'funcion=logout',
            url: '../../interno/sc_usuarios/funciones/logout.php',
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert('Sesión cerrada correctamente.');
                    // Redireccionar a la página de inicio, por ejemplo
                    window.location.href = 'https://www2.jus.mendoza.gov.ar/jur/interno/sc_carga/alta.php';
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

// AJAX
var aj_yearListar = null;
var aj_buscar_mini = null;
var aj_verFS = null;
var aj_buscarAntes = null;
var aj_abmF = null;

function ajax_Abortar(){		
	 if ( aj_yearListar && aj_yearListar.readyState !== 4) { aj_yearListar.abort(); }	
	 if ( aj_buscar_mini && aj_buscar_mini.readyState !== 4) { aj_buscar_mini.abort(); }
	 if ( aj_verFS && aj_verFS.readyState !== 4) { aj_verFS.abort(); }
	 if ( aj_buscarAntes && aj_buscarAntes.readyState !== 4) { aj_buscarAntes.abort(); }
	 if ( aj_abmF && aj_abmF.readyState !== 4) { aj_abmF.abort(); }
}


function verificarSesion() {
	$.ajax({
		url: 'funciones/inicio.php', // Archivo PHP para verificar la sesión
		type: 'POST', 
		success: function(response) {
			if (response.status === 'logout') {
				// Si la sesión no está activa, redirigir a la página de login
				window.location.href = 'https://www2.jus.mendoza.gov.ar/jur/interno/sc_usuarios/index.php';
			}
		}
	});
}


function resetear(){
	
	noListaYear();
	
	$("#miniBuscador").css("display","none");
	limpia_mini_bus();
	/*
	$("#elFallo").empty();
	$("#losSumarios").empty();
	
	limpiaDatosF(); 
	$("#datosF").css("display","none");		
	limpiarDatosS(); //sumarios.js
	$("#datosS").css("display","none");
	$("#losSumarios").css("display","block");		
	*/
}


function limpiaDatosF(){
	$("#competencia, #tipo, #numero, #fecha, #caratula, #libro, #fojas, #ubicacion, #web").val("");
	$("#ubicacion, #id_fallo").empty();
	$("#esAntes").empty();	
	jueces_borrar();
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




/*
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

*/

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