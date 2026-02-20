// Botón abrecierra tesauro
var izquierda_abierto = "c90";
var derecha_cerrado = "c10"
var izquierda_cerrado = "c50"
var derecha_abierto = "c50";

function closeNav() {	
	$("#Der").removeClass().addClass(derecha_cerrado);
	$("#Izq").removeClass().addClass(izquierda_abierto);		
	$("#Der > div:not(#abrecierra)").each(function() { 
		$(this).css("display", "none"); 
	});
	$("#cerrar").css("display","none");
	$("#abrir").css("display","inline");
}

function openNav() {
	$("#Der").removeClass().addClass(derecha_abierto);
	$("#Izq").removeClass().addClass(izquierda_cerrado);
    $("#Der > div").each(function() { 
		$(this).css("display", "block");
    });
	
	$("#cerrar").css("display","inline");
	$("#abrir").css("display","none");
}



function abmS(accion, fallo, sumario){
	// alert("accion: " + accion);
	//	alert("fallo: " + fallo);
	//	alert("sumario: " + sumario);	
	
	verificarSesion();
	
	var parametros = "funcion=abmS"; 
	 
	parametros+= "&accion=" + encodeURIComponent(accion);
	parametros+= "&fallo=" + encodeURIComponent(fallo);
	parametros+= "&sumario=" + encodeURIComponent(sumario);
	
	if ( accion == "altaS" || accion == "modificaS" ) {
		var [v,p] = datosS();
		if ( v == false ) { return; }
		else { parametros+= p; }
	}
	
	//return;
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/cargar.php',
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
					msg = "ERROR el sumario no fue modificado"; 
					//alert(msg);
					limpiarDatosS(); 
					$("#datosS").css("display","none");
					$("#losSumarios").css("display","block");	
					verFS( fallo, "", "verFS" );
					return;
					
				}
				if ( accion == "eliminaS" ) { msg = "ERROR el sumario no fue eliminado"; }
				if ( accion == "editaS" ) {
					msg = "ERROR el sumario " + sumario + " no fue encontrado"; 
				} //  accion == "editaS" 
				msg+= "\n" + resp;
				alert(msg);
				return;
			}
			
			
			if ( re[0] == 1 ) {
				
				if ( accion == "altaS" ) { 
					// resp =  $afe."@@".$neo_sumario."@@".$afe_relacionados;
					if ( re[1] == 0 ) {
						msg =  "ERROR GRAVE: el valor del campo sumario es 0";
						alert(msg); 
					} else {
						if ( re[2] == 0 ){
							msg = "ERROR: el sumario " + re[1] + " no se grabó en fallo " + fallo + " campo relacionados ";
							alert(msg); 
						}
						limpiarDatosS();
						verFS(fallo,"","verFS");
					}								
				} // accion == "altaS"
				
				
				if ( accion == "modificaS" ) { //resp =  $afe."@@";					
					limpiarDatosS();
					verFS(fallo,"","verFS");					
				}
				
				if ( accion == "eliminaS" ) { 
					//$afe."@@".$afe_relacionados;			
					if ( re[1] == 0 ){
						msg = "ERROR: el sumario " + sumario + " no se eliminó en fallo " + fallo + " campo relacionados ";
						alert(msg); 
					}
					limpiarDatosS();
					verFS(fallo,"","verFS");					
				}
				
				if ( accion == "editaS" ) {
					$("#losSumarios").empty();
					$("#datosS").css("display","block");
					limpiarDatosS();	
					botonesS("modificaS", fallo, sumario);	
					/*
					  0  $registros = $cant
					  1  $registros.= $materia."@@";
					  2  $registros.= $voces."@@";
					  3  $registros.= $texto."@@"; 3
					  4  $registros.= $sumensc."@@"; 4
					  5  $registros.= $estado."@@"; 5
					  6  $registros.= $mantieneF."@@"; 6
					  7  $registros.= $mantieneS."@@"; 7
					  8  $registros.= $voto."@@"; 8
					  9  $registros.= $adhiereV."@@"; 9
					  10 $registros.= $disidente."@@"; 10
					  11 $registros.= $adhiereD."@@"; 11
					  12 $registros.= $minoria."@@"; 12
					  13 $registros.= $adhiereM."@@"; 13
					  14 $registros.= $ampliatorio."@@"; 14
					  15 $registros.= $adhiereA."@@"; 15
					  16 $registros.= $otrovoto."@@"; 16
					  17 $registros.= $adhiereO."@@"; 17
					  18 $registros.= $enlace_idem."@@"; 18
					  19 $registros.= $sumario."@@"; 19	
					  20 $registros.= $idem_fecha."@@"; 20
					*/
					
					$("#materia").val(re[1]);						
					armarVoces(re[2]);										
					$("#texto").val(re[3]);					
					
					// Idems
					if ( re[6] != "" && re[18] != "" && re[20] != "" ){
						$("#esIdem").css("display","block");
						$("#mfallo").text(re[6]);
						$("#mfecha").text(re[20]);
						
						if ( re[7] > 0 ) { $("#msumario").text(re[7]); }
						$("#dato_idem").html(re[18] + " ");
						var no_idem_enlace = $('<a href="javascript:void(0)" onclick=noMantieneFS(\'' + re[6] +'\',\'' + re[7] + '\')>Eliminar Idem</a>') 
						$("#dato_idem").append(no_idem_enlace);
					}
					
					// Voto Preopinante				
					if ( re[8] != "" ){
						togglePanel("acoVoto");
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
					}
					
					// Voto Disidente	
					if ( re[10] != "" ) {						
						togglePanel("acoVoto");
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
					}
					
					// Voto Ampliatorio
					if ( re[14] != "" ) {						
						togglePanel("acoVoto");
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
					}
						
					// Otro voto
					if ( re[16] != "" ) {						
						togglePanel("acoVoto");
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
					}				
					
					$("#id_sumario").text(sumario);		
				
				
				} //  accion == "editaS" 
			
			} // re[0] == 1
				
			
		} // success: function (response)
	}); // response = $.ajax({
}





















///////////////////////////////////////////////////////////////////////////////////////////////////////////////

// Obtener la cadena de consulta de la URL
var queryString = window.location.search;

// Crear un objeto URLSearchParams para analizar la cadena de consulta
var params = new URLSearchParams(queryString);

// Obtener los valores de los parámetros fallo, sumario y accion
var fallo = params.get('fallo');
var sumario = params.get('sumario');
var accion = params.get('accion');

// Verificar si los parámetros están presentes
if (fallo === null && sumario === null && accion === null) {
    console.log("No se encontraron los parámetros 'fallo', 'sumario' y 'accion' en la URL.");
} else {
    console.log("Valor de 'fallo':", fallo);
    console.log("Valor de 'sumario':", sumario);
    console.log("Valor de 'accion':", accion);
	
	verFS(fallo, '', 'verFS');
	//setTimeout( editaS(sumario), 60000 );
	setTimeout(function() {
		//alert("ahora");
    	//abmS(accion, fallo, sumario);
		editaS(sumario);
	}, 500);
	//abmS(accion, fallo, sumario);
}





function editaS(sumario){
	if ( sumario == "" || sumario == 0 ) { 
		alert("\nERROR GRAVE en function editaS.\n sumario debe ser mayor que cero.\n");
		return;
	}
	var accion = "editaS";
	var fallo = "";
	if ( document.getElementById("fallo") ) { fallo = document.getElementById("fallo").innerHTML; }
	if ( fallo != "" ) {
		abmS(accion, fallo, sumario);
	} else {
		alert("\nERROR GRAVE en function editaS.\n fallo desconocido.\n");
		return;
	}
}


function armarVoces(v){
	var sonVoces = "";
	var V = v.split(" - ");
	for ( var i = 0; i < V.length; i++ ) {
		 agregaT(V[i])
	}
	//return;	
}



function neoS(fallo){
	limpiarDatosS(); //sumarios.js
	botonesS("altaS", fallo, "" );	
	$("#datosS").css("display","block");
	$("#losSumarios").css("display","none");		
}




function limpiarDatosS(){
	// Ocultar todos los paneles al inicio
	var panels = document.querySelectorAll('.panel');
	panels.forEach( function(panel) { panel.style.display = 'none'; });
	
	limpiaVotos()
	ocultarVotos()
	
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
	limpiaVotos();
	ocultarVotos();
	
	$("#id_sumario").empty();
	
	
	$("#sMetodo").val("1");
	$("#voz").val("");
	$("#listadoV").empty();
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

    // Mostrar los valores seleccionados en la consola (puedes ajustar según tus necesidades)
    console.log("Valores seleccionados en " + divId + ": " + valoresSeleccionados.join(", "));
	return valoresSeleccionados.join("-")
  }


function ocultarVotos(){
	$("#vPreopinante").css("display","none");
	$("#vDisidente").css("display","none");
	$("#vAmpliatorio").css("display","none");
	$("#vPorsuvoto").css("display","none");
	
}

function limpiaVotos(){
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
	limpiaVotos(); 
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
		
		
	
	}
	
	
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


function obtenerEnlaceActivo() {
        const enlaces = document.querySelectorAll('.topnav a');
        for (const enlace of enlaces) {
            if (enlace.classList.contains('active')) {
                return enlace;
            }
        }
        // Si no hay ningún enlace activo, se establece como activo el enlace "mostrar_all"
        return document.getElementById('mostrar_all');
}
