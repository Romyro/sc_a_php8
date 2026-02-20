$( function() {
	
	$("#togglePanel").on("click", function () {
		const $panelDerecho = $("#panelDerecho");
	
		if ($panelDerecho.hasClass("collapsed")) {
			// Expande el panel
			$panelDerecho.removeClass("collapsed").addClass("expanded");
		} else {
			// Colapsa el panel
			$panelDerecho.removeClass("expanded").addClass("collapsed");
		}
	});	
	
	$( "#accordion" ).accordion({
		active: false,
		collapsible: true,
		heightStyle: "content" // Ajusta el acordeón para que el contenido se ajuste dinámicamente
	});	
	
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
	
	
	
// Texto del Sumario
	// Inicializar el placeholder
	/*$("#texto").text("Texto del Sumario...");
	$("#texto").addClass("placeholder");

	// Eliminar el placeholder al hacer foco
	 $("#texto").on("focus", function () {
		if ($("#texto").hasClass("placeholder")) {
			$("#texto").text("");
			$("#texto").removeClass("placeholder");
		}
	});

	// Restaurar el placeholder si está vacío al perder el foco
	$("#texto").on("blur", function () {
		if ($("#texto").text().trim() === "") {
			$("#texto").text("Escribe aquí...");
			$("#texto").addClass("placeholder");
		}
	});*/
	
	// Si se pega texto elimina las posibles etiquetas
	$("#texto").on("paste", function(e) {
        e.preventDefault(); // Evita el pegado predeterminado

        // Obtiene el texto plano del portapapeles
		var text = (e.originalEvent.clipboardData || window.clipboardData).getData("text");
	
		// Limpia el texto eliminando etiquetas HTML, espacios no rompibles y saltos de línea
		text = $("<div>").html(text).text() // Convierte HTML en texto plano
			.replace(/&nbsp;/g, ' ')  // Reemplaza &nbsp; por espacios normales
			.replace(/\r?\n/g, ' ')   // Reemplaza saltos de línea por espacios
			.replace(/\s+/g, ' ');    // Reemplaza múltiples espacios por uno solo
	
		// Inserta el texto limpio en el `div`
		document.execCommand("insertText", false, text);
    });
	
	
	var enlaceSeleccionado = null;

	function actualizarEstadoAgregarEnlace() {
		var selectedText = window.getSelection().toString().trim();
		$("#agregarEnlace").prop("disabled", selectedText === "");
	}

	$("#texto").on("mouseup keyup", actualizarEstadoAgregarEnlace);

	$("#agregarEnlace").click(function() {
		var selectedText = window.getSelection().toString().trim();
		if (selectedText) {
			var url = prompt("Ingrese la URL:");
			if (url) {
				var enlace = '<a href="' + url + '" target="_blank">' + selectedText + '</a>';
				var selection = window.getSelection();
				if (selection.rangeCount) {
					var range = selection.getRangeAt(0);
					range.deleteContents();
					var el = document.createElement('div');
					el.innerHTML = enlace;
					var frag = document.createDocumentFragment();
					while ( (node = el.firstChild) ) {
						frag.appendChild(node);
					}
					range.insertNode(frag);
				}
			}
		} else {
			alert("Selecciona texto.");
		}
	});

	$("#texto").on("click", "a", function(event) {
		event.preventDefault();
		if (enlaceSeleccionado) {
			$(enlaceSeleccionado).removeClass("enlace-seleccionado");
		}
		enlaceSeleccionado = this;
		$(enlaceSeleccionado).addClass("enlace-seleccionado");
		$("#editarEnlaceExistente").prop("disabled", false);
		$("#borrarEnlaceExistente").prop("disabled", false);
		$("#agregarEnlace").prop("disabled", true);
	});

	$("#texto").on("click", function(event) {
		if (event.target.tagName !== 'A' && enlaceSeleccionado) {
			$(enlaceSeleccionado).removeClass("enlace-seleccionado");
			enlaceSeleccionado = null;
			$("#editarEnlaceExistente").prop("disabled", true);
			$("#borrarEnlaceExistente").prop("disabled", true);
			actualizarEstadoAgregarEnlace();
		}
	});

	$("#editarEnlaceExistente").click(function() {
		if (enlaceSeleccionado) {
			var currentUrl = $(enlaceSeleccionado).attr("href");
			var currentText = $(enlaceSeleccionado).text();
			var newUrl = prompt("Editar URL:", currentUrl);
			if (newUrl !== null) {
				var newText = prompt("Editar texto:", currentText);
				if (newText !== null) {
					$(enlaceSeleccionado).attr("href", newUrl).text(newText);
				}
			}
			$(enlaceSeleccionado).removeClass("enlace-seleccionado");
			enlaceSeleccionado = null;
			$("#editarEnlaceExistente").prop("disabled", true);
			$("#borrarEnlaceExistente").prop("disabled", true);
			actualizarEstadoAgregarEnlace();
		} else {
			alert("Selecciona un enlace.");
		}
	});

	$("#borrarEnlaceExistente").click(function() {
		if (enlaceSeleccionado) {
			var textoEnlace = $(enlaceSeleccionado).text();
			if (confirm("¿Borrar enlace '" + textoEnlace + "'?")) {
				$(enlaceSeleccionado).replaceWith(textoEnlace);
				enlaceSeleccionado = null;
				$("#editarEnlaceExistente").prop("disabled", true);
				$("#borrarEnlaceExistente").prop("disabled", true);
				actualizarEstadoAgregarEnlace();
			} else {
				$(enlaceSeleccionado).removeClass("enlace-seleccionado");
				enlaceSeleccionado = null;
				$("#editarEnlaceExistente").prop("disabled", true);
				$("#borrarEnlaceExistente").prop("disabled", true);
				actualizarEstadoAgregarEnlace();
			}
		} else {
			alert("Selecciona un enlace.");
		}
	});

	actualizarEstadoAgregarEnlace();
	

});


function neoS(fallo){
	limpiarDatosS(); //sumarios.js
	botonesS("altaS", fallo, "" );	
	$("#datosS").css("display","flex");
	$("#losSumarios").empty()	
}


function botonesS(accion, idF, idS) {
	var botoneraS = $("#botoneraS");
	botoneraS.empty();
	var textoBoton = "";
	if ( accion == "altaS" ) { textoBoton = "Grabar"; }
	if ( accion == "modificaS" ) { textoBoton = "Modificar"; }
	
	botoneraS.append('<button id="babmS">' + textoBoton + '</button>');	
	$("#babmS").on("click", function() {
		$(this).prop("disabled", true); // Inhabilita el botón
		abmS(accion, idF, idS); 
	});
	
	if ( accion == "altaS" ) { 	
    	botoneraS.append('<button id="bLimpiarS">Limpiar</button>');	
		$("#bLimpiarS").on("click", function() {limpiaDatosS(); });
	}
	
    botoneraS.append('<button id="bCancelarS">Cancelar</button>');	
	$("#bCancelarS").on("click", function() { 	
		verFS( idF, idS, "verFS" );    
	});
}



function limpiarDatosS(){
	// Ocultar todos los paneles al inicio
	//var panels = document.querySelectorAll('.panel');
//	panels.forEach( function(panel) { panel.style.display = 'none'; });
	
	limpiar_mantiene();
	
	limpiarVotos();
	ocultarVotos();
	
	$("#materia, #texto").val("");
	$("#lasVoces").empty();
	$("#texto").html("");
	$("#esIdem").empty();
	
	$("#tipoVotoS").val("unanime");
	
	$("#id_sumario").empty();	
	
	$("#sMetodo").val("1");
	$("#voz").val("");
	$("#listadoV").empty();
}


function limpiar_mantiene(){
	$("#m_libro, #m_fojas, #m_expte").val("");	
	$("#esMantiene").empty();
}

function ocultarVotos(){
	$("#vPreopinante").css("display","none");
	$("#vDisidente").css("display","none");
	$("#vAmpliatorio").css("display","none");
	$("#vPorsuvoto").css("display","none");
	
}

function limpiarVotos(){
	$("#sPreopinante").empty();
	$("#sAdhiereV").empty();
	$("#sDisidente").empty();
	$("#sAdhiereD").empty();
	$("#sAmpliatorio").empty();
	$("#sAdhiereA").empty();
	$("#sOtrovoto").empty();
	$("#sAdhiereO").empty();
}


function tipoVoto(valor) {
	limpiarVotos(); 
	ocultarVotos();
	
	var firmantes = $("#firmantesF").text();	
	if ( firmantes != "" ) {		
		var Fir =  firmantes.replace(/  -  /g, '-').split("-");
	} // if
    
	
	var lFir = Fir.length;
	
	if ( valor == "preopinante" ) { 
		var o = $("<option value=\"" + Fir[0].trim() + "\">" + Fir[0] + "</option>");
		$("#sPreopinante").append(o);
		if ( lFir > 2 ){
			for ( var i = 1; i < lFir; i++ ){
				// var o = $("<option value=\"" + Fir[i] + "\">" + Fir[i] + "</option>");
				// $("#sAdhiereM").append(o);
				var checkbox = $('<input>', { type: 'checkbox', id: Fir[i].trim(), value: Fir[i].trim() });				 
				// Crear una etiqueta (label) para el checkbox
				var label = $('<label>', { for: Fir[i].trim(), text: Fir[i].trim() });				
				// Agregar el checkbox y la etiqueta al contenedor
				$("#sAdhiereV").append(checkbox, label, '<br>');
			}
		}
		$("#vPreopinante").css("display","block");		
	} // valor == "minoria"
	
	if ( valor == "disidente" ) { 
		if ( lFir > 2 ){
			var o = $("<option value=\"\">Seleccionar...</option>");
			$("#sDisidente").append(o);				
			for ( var i = 1; i < lFir; i++ ){
				var o = $("<option value=\"" + Fir[i].trim() + "\">" + Fir[i].trim() + "</option>");
				$("#sDisidente").append(o);
			}	
		}			
		$("#vDisidente").css("display","block");			
	} // valor == "disidente"
	
	if ( valor == "ampliatorio" ) {
		var o = $("<option value=\"\">Seleccionar...</option>");
		$("#sAmpliatorio").append(o);	
		for ( var i = 0; i < lFir; i++ ){
			var o = $("<option value=\"" + Fir[i].trim() + "\">" + Fir[i].trim() + "</option>");
			$("#sAmpliatorio").append(o); 
		} // for 
		$("#vAmpliatorio").css("display","block");
	} // valor == "ampliatorio"
	
	if ( valor == "otrovoto" ) {
		var o = $("<option value=\"\">Seleccionar...</option>");
		$("#sAmpliatorio").append(o);	
		
		for ( var i = 0; i < lFir; i++ ){
			var o = $("<option value=\"" + Fir[i].trim() + "\">" + Fir[i].trim() + "</option>");
			$("#sOtrovoto").append(o); 
		} // for 
		
		$("#vPorsuvoto").css("display","block");
	} // valor == "otrovoto"
		
}



function llenarAdhiere(dest){
	var firmantes = "";
	var Fir = [];
	firmantes = $("#firmantesF").text();	
	if ( firmantes != "" ) { 
		Fir =  firmantes.replace(/  -  /g, '-').split("-");
	} // if
	
	var destino = "";
	var seleccionado = "";
  	var opcionesNuevas = [];
	
	switch(dest){
		case "D": 
			// Obtener el valor seleccionado en sDisidente
			seleccionado = $("#sDisidente").val(); 
			$("#sAdhiereD").empty();
		break;
		case "A": 
			seleccionado = $("#sAmpliatorio").val(); 
			$("#sAdhiereA").empty();
		break;
		case "O": 
			seleccionado = $("#sOtrovoto").val(); 
			$("#sAdhiereO").empty();
		break;
	}
	
	
	if ( seleccionado == "" ){ return; 	}

	for ( var i = 0; i < Fir.length ; i++ ){
		
		if ( dest == "D" ) { 
			seleccionado = $("#sDisidente").val();
			if ( i > 0 && Fir[i].trim() != seleccionado.trim() ) { opcionesNuevas.push(Fir[i].trim()); }
		}	
		
		if ( dest == "A" ) { 
			seleccionado = $("#sAmpliatorio").val();
			if ( Fir[i].trim() != seleccionado.trim() ) { opcionesNuevas.push(Fir[i].trim()); }
		}
		
		if ( dest == "O" ) { 
			seleccionado = $("#sOtrovoto").val();
			if ( Fir[i].trim() != seleccionado.trim() ) { opcionesNuevas.push(Fir[i].trim()); }
		}
	
	} // for
	
	
	$.each(opcionesNuevas, function(index, valor) {
		
		var checkbox = $('<input>', { type: 'checkbox', id: valor, value: valor });				 
		var label = $('<label>', { for: valor, text: valor });			
		switch(dest){
			case "D": $("#sAdhiereD").append(checkbox, label, '<br>'); break;
			case "A": $("#sAdhiereA").append(checkbox, label, '<br>'); break;
			case "O": $("#sAdhiereO").append(checkbox, label, '<br>'); break;
		} // switch;
		
	});
}


function obtenerAdhiere(divId) {  // Obtener el div especificado por su ID
    var div = document.getElementById(divId);

    // Obtener todos los checkboxes dentro del div
    var checkboxes = div.getElementsByTagName('input');

    // Array para almacenar los valores seleccionados
    var valoresSeleccionados = [];

    // Recorrer los checkboxes y agregar los valores seleccionados al array
    for (var i = 0; i < checkboxes.length; i++) {
      if (checkboxes[i].type === 'checkbox' && checkboxes[i].checked) {
        valoresSeleccionados.push(checkboxes[i].value);
      }
    }

    // Mostrar los valores seleccionados en la consola (puedes ajustar segÃºn tus necesidades)
    console.log("Valores seleccionados en " + divId + ": " + valoresSeleccionados.join(", "));
	return valoresSeleccionados.join("-")
}


function mostrar_fichaS(ver) {
	// Buscar todos los elementos con la clase "fichaS"
	const elementos = document.querySelectorAll('.fichaS');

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


function editaS(fallo,sumario){
	
	var accion = "editaS";
	var msg = "\nERROR GRAVE en function editaS.\n";
	if ( fallo != "" && sumario > 0 ){
		abmS(accion, fallo, sumario);
	} else {
		if ( fallo == "" ){ msg+= "Fallo desconocido.\n"; }
		if ( sumario == "" || sumario < 1 ){ msg+= "Sumario debe ser mayor que cero.\n"; }
		alert(msg);
		return;
	}
	
}


function abmS(accion, fallo, sumario){
	// alert("accion: " + accion);
	// alert("fallo: " + fallo);
	// alert("sumario: " + sumario);	
	
	var parametros = "funcion=abmS"; 
	 
	parametros+= "&accion=" + encodeURIComponent(accion);
	parametros+= "&fallo=" + encodeURIComponent(fallo);
	parametros+= "&sumario=" + encodeURIComponent(sumario);
	
	if ( accion == "altaS" || accion == "modificaS" ) {
		var [v,p] = datosS();
		if ( v == false ) { 
			$("#babmS").prop("disabled", false); // Habilita el botón
			return; 
		} else { parametros+= p; }
	}
	
	var botonelimina = "botonelimina" + sumario; 
	if ( accion == "eliminaS" ){		
		$("#" + botonelimina).prop("disabled", true); // Inhabilita el botón
	}
	//alert(parametros);
	//return;
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/sumarios.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }    
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);
			var re = resp.split("@@"); // $afe."@@".$neo_sumario
			
			var msg = "";
			
			
			if ( re[0] == "0" ) { 
				if ( accion == "altaS" ) { msg = "ERROR el sumario no fue grabado"; } 
				if ( accion == "modificaS" ){ 
					msg = "Sin modificaciones"; 
					alert(msg);
					$("#babmS").prop("disabled", false); // Habilita el botón
					//verFS( fallo, "", "verFS" );
					
					return;
					
				}
				if ( accion == "eliminaS" ) { 
					msg = "ERROR el sumario no fue eliminado"; 
					$("#" + botonelimina).prop("disabled", false); // Habilita el botón
				}
				if ( accion == "editaS" ) {
					msg = "ERROR el sumario " + sumario + " no fue encontrado"; 
				} //  accion == "editaS" 
				msg+= "\n" + resp;
				alert(msg);
				return;
			}
			
			
			if ( re[0] == 1 ) {
				
				if ( accion == "altaS" ) { 
					// resp =  $afe."@@".$neo_sumario."@@".$afe_relacionados."@@".$modifica_cor_voces;
					if ( re[1] == 0 ) {
						msg =  "ERROR GRAVE: el valor del campo sumario es 0";
						alert(msg); 
					} else {
						if ( re[2] == 0 ){
							msg = "ERROR: el sumario " + re[1] + " no se grabó en fallo " + fallo + " campo relacionados ";
							alert(msg); 
						}
						console.log(re[3]);
						verFS(fallo,re[1],"verFS");
					}								
				} // accion == "altaS"
				
				
				if ( accion == "modificaS" ) { //resp =  $afe."@@".$modifica_cor_voces;					
					console.log(re[1]);
					verFS(fallo,sumario,"verFS");					
				}
				
				if ( accion == "eliminaS" ) { 
					//$afe."@@".$afe_relacionados."@@".$modifica_cor_voces;			
					if ( re[1] == 0 ){
						msg = "ERROR: el sumario " + sumario + " no se eliminó en fallo " + fallo + " campo relacionados ";
						alert(msg); 
					}
					console.log(re[2]);
					alert("Sumario Eliminado");
					verFS(fallo,"","verFS");					
				}
				
				if ( accion == "editaS" ) {
					$("#losSumarios").empty();
					$("#datosS").css("display","flex");
					limpiarDatosS();	
					botonesS("modificaS", fallo, sumario);	
					/*
					  $registros = $materia."@@"; // 1
			$registros.= $voces."@@"; // 2
			$registros.= str_replace("'", '"', $texto)."@@"; // 3
			$registros.= $sumensc."@@"; // 4
			$registros.= $estado."@@"; // 5
			$registros.= $mantieneF."@@"; // 6
			$registros.= $mantieneS."@@"; // 7
			$registros.= $voto."@@"; // 8
			$registros.= ucwords(strtolower($adhiereV))."@@"; // 9
			$registros.= ucwords(strtolower($disidente))."@@"; // 10 
			$registros.= ucwords(strtolower($adhiereD))."@@"; // 11
			$registros.= ucwords(strtolower($minoria))."@@"; // 12
			$registros.= ucwords(strtolower($adhiereM))."@@"; // 13
			$registros.= ucwords(strtolower($ampliatorio))."@@"; // 14
			$registros.= ucwords(strtolower($adhiereA))."@@"; // 15
			$registros.= ucwords(strtolower($otrovoto))."@@"; // 16
			$registros.= ucwords(strtolower($adhiereO))."@@"; // 17
			$registros.= $enlace."@@"; // 18
			$registros.= $sumario."@@"; // 19 
			$registros.= $esIdem_html."@@"; // 20
					*/
					$("#id_sumario").text(sumario);	
					$("#sMateria").val(re[1]);						
					armarVoces(re[2]);										
					$("#texto").html(re[3]);					
					
					// Idems 
					$("#esIdem").empty();					
					if ( re[20] != "" ){ //alert(re[20]);
						//$("#esIdem").css("display","block");					
						$("#esIdem").html(re[20]);
					}
					
					// Votos
					if ( re[8] != "" || re[10] != "" || re[14] != "" || re[16] != "" ) {
						$("#accordion").accordion({
							active: 1 // Abre el segundo panel ('Votos')
						});
						
						// Voto Preopinante				
						if ( re[8] != "" ){
							$("#tipoVotoS").val("preopinante");
							tipoVoto("preopinante");
							if ( re[9] != ""){
								var Av = re[9].split("-");
								for ( var i = 0; i < Av.length; i++ ) {								
									var aux = Av[i].trim();
									aux = aux.replace(/\b./g, function(m){ return m.toUpperCase(); });
									//$("#" + aux).prop("checked", true);
									document.getElementById(aux).setAttribute("checked", "checked");
								}
							}
						} // re[8] != ""
						
						// Voto Disidente	
						if ( re[10] != "" ) {
							$("#tipoVotoS").val("disidente");
							tipoVoto("disidente");
							$("#sDisidente").val(re[10].trim());
							llenarAdhiere("D");
							if ( re[11] != ""){
								var Ad = re[11].split("-");
								for ( var i = 0; i < Ad.length; i++ ) {
									//alert(Ad[i].trim());
									var aux = Ad[i].trim();
									aux = aux.replace(/\b./g, function(m){ return m.toUpperCase(); });
									document.getElementById(aux).checked = true;
								}
							}
						} // re[10] != ""
							
						// Voto Ampliatorio
						if ( re[14] != "" ) {	
							$("#tipoVotoS").val("ampliatorio");
							tipoVoto("ampliatorio");
							$("#sAmpliatorio").val(re[14].trim());
							llenarAdhiere("A");
							if ( re[15] != ""){
								var Aa = re[15].split("-");
								for ( var i = 0; i < Aa.length; i++ ) {
									var aux = Aa[i].trim();
									aux = aux.replace(/\b./g, function(m){ return m.toUpperCase(); });
									document.getElementById(aux).checked = true;
								}
							}
						} // re[14] != ""						
								
						// Otro voto
						if ( re[16] != "" ) {
							$("#tipoVotoS").val("otrovoto");
							tipoVoto("otrovoto");
							$("#sOtrovoto").val(re[16].trim());
							llenarAdhiere("O");
							if ( re[17] != ""){
								var Ao = re[17].split("-");
								for ( var i = 0; i < Ao.length; i++ ) {
									var aux = Ao[i].trim();
									aux = aux.replace(/\b./g, function(m){ return m.toUpperCase(); });
									//alert(Ao[i].trim());
									document.getElementById(aux).checked = true;
								}
							}
						} // re[16] != ""							
					} // re[8] != "" || re[10] != "" || re[14] != "" || re[16] != ""
					// Fin Votos
									
				} //  accion == "editaS" 
			
			} // re[0] == 1
				
			
		} // success: function (response)
	}); // response = $.ajax({
}


function eliminaS(fallo,sumario) {
	var msg = "\nEliminar Sumario?\n";
	 if (confirm(msg) == true) {
   		//text = "SI borrar!";
		abmS("eliminaS", fallo, sumario);		
		
	 } else {
		text = "\nNOOOOOO\n";
		alert(text);
	 } 
}

function armarVoces(v){
	var sonVoces = "";
	var V = v.split(" - ");
	for ( var i = 0; i < V.length; i++ ) {
		 agregaT(V[i]); // tesauro.js
	}
	//return;	
}


