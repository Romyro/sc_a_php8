// Definir las variables globales antes del DOM Ready

var datosCodificados = obtenerCookie("sc_usuario");

if (datosCodificados) {
    var datos = atob(datosCodificados).split("|"); // Decodifica base64 y separa valores
    window.usuarioGlobal = datos[0]; //alert(usuarioGlobal);
    window.nivelGlobal = datos[1];
} else {}


$(function() {
    console.log("Usuario:", window.usuarioGlobal);
    console.log("Nivel:", window.nivelGlobal);
	
	if ( window.nivelGlobal < 40) {
		$(".bloque-idems").css("display","none");
	}

    function actualizarBotonesScroll() {
        var scrollPos = $(window).scrollTop();
        var alturaBody = $("body").height();
        var alturaVentana = $(window).height();

        // Botón "Ir arriba"
        if (scrollPos > 100) {
            $('#scrollUp').addClass('show');
        } else {
            $('#scrollUp').removeClass('show');
        }

        // Botón "Ir abajo"
        if (scrollPos < alturaBody - alturaVentana - 100) {
            $('#scrollDown').addClass('show');
        } else {
            $('#scrollDown').removeClass('show');
        }
		
		
		/*if ( $("#scrollNeoS").length ) { 
			$("#scrollNeoS").remove();
		}
		*/
		if ( $("#maneja_sumarios .menu-right .nuevo_sumario").length ){
			
				var fallo = $("#fallo").text()
					
				if ( $("#fallo").text() == "" ){
					$("#scrollNeoS").css("display","none");
					$("#scrollNeoS").removeAttr("onclick"); // Elimina el atributo onclick del botón
				} else {
					$("#scrollNeoS").css("display","block")
					$("#scrollNeoS").click(function() {
						neoS(fallo);
					});
				}
		} else {
			$("#scrollNeoS").css("display","none");
		  	$("#scrollNeoS").removeAttr("onclick"); // Elimina el atributo onclick del botón
		}
		
		
		
		
		
		
	}

    // Detectar scroll para actualizar los botones
    $(window).scroll(actualizarBotonesScroll);

    // Detectar cambios en el tamaño del `body`
    var observer = new MutationObserver(() => actualizarBotonesScroll());
    observer.observe(document.body, { attributes: true, childList: true, subtree: true });

    // Manejar clic en "Ir arriba"
    $('#scrollUp').click(function () {
        $('html, body').animate({ scrollTop: 0 }, '300');
    });

    // Manejar clic en "Ir abajo"
    $('#scrollDown').click(function () {
        $('html, body').animate({ scrollTop: $(document).height() - $(window).height() }, '300');
    });

    // Ajuste inicial al cargar la página
    actualizarBotonesScroll();
	
	// Botones ir a arriba e ir a abajo
/*
	// Mostrar/ocultar el botón dependiendo del desplazamiento
	$(window).scroll(function() {
	// Boton ir a arriba
		if ($(this).scrollTop() > 100) {
			$('#scrollUp').addClass('show');
		} else {
			$('#scrollUp').removeClass('show');
		}
	// Boton ir a abajo		
		if ($(this).scrollTop() < $(document).height() - $(window).height() - 100) {
			$('#scrollDown').addClass('show');
		} else {
			$('#scrollDown').removeClass('show');
		}
	});

	// Manejar el evento de clic para hacer scroll hasta arriba
	$('#scrollUp').click(function() {
		$('html, body').animate({ scrollTop: 0 }, '300');
	});

	// Manejar el evento de clic para hacer scroll hasta abajo
	$('#scrollDown').click(function() {
		$('html, body').animate({ scrollTop: $(document).height() - $(window).height() }, '300');
	});
*/

	
 /*   function actualizarPosicionBotones() {
        let posicionActual = $(window).scrollTop();
        let alturaPagina = $(document).height();
        let alturaVentana = $(window).height();

        // Ajustar la posición de los botones en función del contenido visible
        $(".botones-scroll").css({
            top: posicionActual + alturaVentana / 2 + "px"
        });
    }

    // Observador para detectar cambios en el tamaño del body
    let resizeObserver = new ResizeObserver(function () {
        actualizarPosicionBotones();
    });
    resizeObserver.observe(document.body);

    // También actualizar al hacer scroll
    $(window).on("scroll", function () {
        actualizarPosicionBotones();
    });

    // Botón para subir
    $("#scrollUp").click(function () {
        $("html, body").animate({ scrollTop: 0 }, "slow");
    });

    // Botón para bajar
    $("#scrollDown").click(function () {
        $("html, body").animate({ scrollTop: $(document).height() }, "slow");
    });

    // Establecer la posición inicial de los botones
    actualizarPosicionBotones();*/
	
});


// AJAX
//var aj_yearListar = null;
var aj_verFS = null; // buscar.js
var aj_buscarAntes = null;  // buscar.js
var aj_listar_causas = null; // listar.js
var aj_subirFS = null; // externo.js
var aj_mantieneFS = null; // externo.js
var aj_verificar_session = null; // externo.js
var aj_historialFS = null; // historial.js
var aj_notas_fallo = null; // notas.js
var aj_borra_nota = null; // notas.js 
var aj_graba_nota = null;

function ajax_Abortar(){
	 if ( aj_verFS && aj_verFS.readyState !== 4) { aj_verFS.abort(); }
	 if ( aj_buscarAntes && aj_buscarAntes.readyState !== 4) { aj_buscarAntes.abort(); }
	 if ( aj_listar_causas && aj_listar_causas.readyState !== 4) { aj_listar_causas.abort(); }
	 if ( aj_subirFS && aj_subirFS.readyState !== 4) {aj_subirFS.abort(); }
	 if ( aj_mantieneFS && aj_mantieneFS.readyState !== 4) {aj_mantieneFS.abort(); }		
	 if ( aj_verificar_session && aj_verificar_session.readyState !== 4) { aj_verificar_session.abort(); }	
	 if ( aj_historialFS && aj_historialFS.readyState !== 4) { aj_historialFS.abort(); }	
	 if ( aj_notas_fallo && aj_notas_fallo.readyState !== 4) { aj_notas_fallo.abort(); }
	 if ( aj_borra_nota && aj_borra_nota.readyState !== 4) { aj_borra_nota.abort(); }
	 if ( aj_graba_nota && aj_graba_nota.readyState !== 4) { aj_graba_nota.abort(); }
}


function obtenerCookie(nombre) {
    var cookies = document.cookie.split("; ");
    for (var i = 0; i < cookies.length; i++) {
        var cookie = cookies[i].split("=");
        if (cookie[0] === nombre) {
            return decodeURIComponent(cookie[1]); // Decodifica el contenido
        }
    }
    return null; // Si la cookie no existe
}


function resetear(){	
	//noListaYear();
	$('#elFallo').empty();
	$('#losSumarios').empty();
	
	$('#lista-causas').empty();
	
	limpiarDatosF();
	$('#datosF').css('display','none');
	$('#botoneraF').empty();
	
	limpiar_mini_bus();
	$("#miniBuscador").css("display","none"); 
	
	$("#datosF").css("display","none");	
	
	limpiarDatosS();
	$("#datosS").css("display","none"); 	
}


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


function eliminarEspacios(inputElement) {
  // Esperar un breve momento para que el evento se complete antes de manipular el valor
  setTimeout(function() {
    // Obtener el valor y eliminar espacios en blanco al principio y al final
    var valorSinEspacios = inputElement.value.trim();
    // Asignar el valor modificado de nuevo al input
    inputElement.value = valorSinEspacios;
  }, 0);
}

