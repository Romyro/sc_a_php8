function neoS(fallo){
	limpiarDatosS(); //sumarios.js
	botonesS("altaS", fallo, "" );	
	$("#datosS").css("display","block");
	$("#losSumarios").css("display","none");		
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



function limpiarDatosS(){
	// Ocultar todos los paneles al inicio
	var panels = document.querySelectorAll('.panel');
	panels.forEach( function(panel) { panel.style.display = 'none'; });
	
	//limpiaVotos()
	//ocultarVotos()
	
	$("#materia, #texto").val("");
	$("#lasVoces").empty();
	$("#texto").val("");
	
	$("#dato_idem").empty();
	$("#mfallo").empty();
	$("#msumario").empty();
	$("#esMantiene").empty();
	$("#esIdem").css("display","none");
	
	
	$("#m_libro, #m_fojas, #m_expte").val("");	
	$("#m_texto").val("");
	
	$("#tipoVotoS").val("unanime");
	//limpiaVotos();
	//ocultarVotos();
	
	$("#id_sumario").empty();
	
	
	$("#sMetodo").val("1");
	$("#voz").val("");
	$("#listadoV").empty();
}


function mostrar_fichaS(ver) {
	// Buscar todos los elementos con la clase "fichaS"
	const elementos = document.querySelectorAll('.caja .fichaS');

	// Variable para verificar si existe alguna clase si_subido
	var siSubidoExistente = false;

	// Iterar sobre los elementos encontrados
	elementos.forEach(elemento => {
		if (ver === "si_subido") {
			if (elemento.classList.contains('si_subido')) {
				// Hacer visible el elemento
				elemento.style.display = 'block';
				siSubidoExistente = true;
			} else if (elemento.classList.contains('no_subido')) {
				// Hacer invisible el elemento
				elemento.style.display = 'none';
			}
			// Cambiar el estado activo de los enlaces
			document.getElementById('mostrar_all').classList.remove('active');
			document.getElementById('mostrar_si_subido').classList.add('active');
			document.getElementById('mostrar_no_subido').classList.remove('active');
		} else if (ver === "no_subido") {
			if (elemento.classList.contains('no_subido')) {
				// Hacer visible el elemento
				elemento.style.display = 'block';
			} else if (elemento.classList.contains('si_subido')) {
				// Hacer invisible el elemento
				elemento.style.display = 'none';
			}
			// Cambiar el estado activo de los enlaces
			document.getElementById('mostrar_all').classList.remove('active');
			document.getElementById('mostrar_si_subido').classList.remove('active');
			document.getElementById('mostrar_no_subido').classList.add('active');
		} else if (ver === "all") {
			// Hacer visible todos los elementos
			elemento.style.display = 'block';
			// Cambiar el estado activo de los enlaces
			document.getElementById('mostrar_all').classList.add('active');
			document.getElementById('mostrar_si_subido').classList.remove('active');
			document.getElementById('mostrar_no_subido').classList.remove('active');
		}
	});

	// Si no hay elementos con clase si_subido, desactivar el enlace correspondiente
	if (!siSubidoExistente && ver === "si_subido") {
		
		document.getElementById('mostrar_si_subido').classList.remove('active');
	}
}