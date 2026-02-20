// Botón abrecierra tesauro
var izquierda_abierto = "c90";
var derecha_cerrado = "c10"
var izquierda_cerrado = "c50"
var derecha_abierto = "c50";

function closeNav() {	
	$("#esDerecha").removeClass().addClass(derecha_cerrado);
	$("#esIzquierda").removeClass().addClass(izquierda_abierto);		
	$("#esDerecha > div:not(#abrecierra)").each(function() { $(this).css("display", "none"); });
	$("#cerrar").css("display","none");
	$("#abrir").css("display","inline");
}

function openNav() {
	$("#esDerecha").removeClass().addClass(derecha_abierto);
	$("#esIzquierda").removeClass().addClass(izquierda_cerrado);
	// Seleccionar todos los divs hijos del div con id "esDerecha"
    $("#esDerecha > div").each(function() {
        // Ocultar cada div hijo estableciendo display a "block"
        $(this).css("display", "block");
    });
	
	$("#cerrar").css("display","inline");
	$("#abrir").css("display","none");
}



function abmS(accion, fallo, sumario){
	// alert("accion: " + accion);
	//	alert("fallo: " + fallo);
	//	alert("sumario: " + sumario);	
	
//	verificarSesion();
	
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
	
	aj_abmS = $.ajax({
		data:  parametros,
		url:  'funciones/abmS.php',
		type:  'POST',
		beforeSend: function () {
			//if (response !== null) {response.abort(); }    
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);
			var re = resp.split("@@"); // $afe."@@".$neo_sumario
			
			var msg = "";
			
///////////////////////////////////////////////////////////////////////////////////////////////////////////
// Alta		
///////////////////////////////////////////////////////////////////////////////////////////////////////////
	
			if ( accion == "altaS" ){ // $afe."@@".$neo_sumario."@@".$afe_relacionados;
				
				if ( re[0] == "0" ) {
					 msg = "ERROR el sumario no fue grabado";
					 alert(msg);
					 return;
				}
				
				if ( re[0] == "1" ) {					
					if ( re[1] == 0 ) {
						msg =  "ERROR GRAVE: el valor del campo sumario es 0";
						alert(msg); 
						$("#babmS").remove();
						$("#bLimpiarS").remove();
						return;
					} 
					
					if ( re[1] > 0 ) {
						if ( re[2] == 0 ) {
							msg = "ERROR: el sumario " + re[1] + " no se grabó en fallo " + fallo + " campo relacionados ";
							alert(msg); 
						}
						verFS(fallo,"","verFS");
					}					
				} // re[0] == "1"				
						
			} // accion == "altaS"
			
///////////////////////////////////////////////////////////////////////////////////////////////////////////
// Edita
///////////////////////////////////////////////////////////////////////////////////////////////////////////
			
			if ( accion == "editaS" ) {
//				0  $registros = $cant
//				1  $registros.= $materia."@@";
//				2  $registros.= $voces."@@";
//				3  $registros.= $texto."@@"; 3
//				4  $registros.= $voto."@@"; 4
//				5  $registros.= $adhiereV."@@"; 5
//				6  $registros.= $disidente."@@"; 6
//				7  $registros.= $adhiereD."@@"; 7
//				8  $registros.= $ampliatorio."@@"; 8
//				9  $registros.= $adhiereA."@@"; 9
//				10 $registros.= $otrovoto."@@"; 10
//				11 $registros.= $adhiereO."@@"; 11
//				12 $registros.= $sumario."@@"; 12
				
				botonesS("modificaS", fallo, sumario);
				$("#datosS").css("display","block");
				
				if ( re[0] == "0" ) {
					 msg = "ERROR el sumario no fue encontrado";
					 alert(msg);
					 return;
				}				
				// Materia re[1]
				$("#materia").val(re[1]);						
				// Voces re[2]
				armarVoces(re[2]);				
				// Texto re[3]
				$("#texto").val(re[3]);				
				// Voto - Preopinante
				if ( re[4] != "" ){ editaVotos("preopinante",re[4],re[5]); }
				// Voto - Disidente
				if ( re[6] != "" ){ editaVotos("disidente",re[6],re[7]); }
				// Voto - Ampliatorio
				if ( re[8] != "" ){ editaVotos("ampliatorio",re[8],re[9]); }
				// Voto - Por su voto
				if ( re[10] != "" ){ editaVotos("otrovoto",re[10],re[11]); }
				
				$("#id_sumario").text(re[12]);
			} // accion == "editaS"

// Modificar
			if ( accion == "modificaS" ) { //resp =  $afe."@@";					
				if ( re[0] == "0" ) {}				
				verFS(fallo,"","verFS");					
			}
// Eliminar	
			if ( accion == "eliminaS" ) { // resp = $afe."@@".$afe_relacionados;			
				if ( re[0] == 0 ) {
					msg = "ERROR: sumario " + sumario + " NO ELIMINADO\n";
					alert(msg);
				} else {
					msg = "Sumario " + sumario + " eliminado\n"
					if ( re[1] == 0 ) {
						msg+= "Advertencia: el sumario " + sumario + " no se eliminó en fallo " + fallo + " campo relacionados ";
					}
					alert(msg);
				}				
				verFS(fallo,"","verFS");					
			}
		
			/*
			if ( re[0] == "0" ) { 
				if ( accion == "altaS" ) { } 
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
				} //  accion == "editaS" 
			
			} // re[0] == 1
			*/	
			
		} // success: function (response)
	}); // response = $.ajax({
}

function editaVotos(voto_tipo,voto_juez,voto_adhi){
		
	togglePanel("acoVoto");
	$("#tipoVotoS").val(voto_tipo); 
	$("#eliigeVotante").css("display","block");
	tipoVoto(voto_tipo);
	
	if ( voto_tipo != "preopinante" ) {
		$("#sVotante").val(voto_juez.toUpperCase());
		losAdherentes( voto_juez.toUpperCase() ); 
	}
	
	if ( voto_adhi != "" ){
		var Aux = voto_adhi.toUpperCase().split("-");
		for ( var i = 0; i < Aux.length; i++ ) {								
			var aux = Aux[i].trim();
			document.getElementById(aux).setAttribute("checked", "checked");
		}
	}
	
}
	
	
	


function editaS(sumario){
	
	limpiarDatosS();
	$("#bderechaNeoS").css("display","none");
	
	if ( sumario == "" || sumario == 0 ) { 
		alert("\nERROR GRAVE en function editaS.\n sumario debe ser mayor que cero.\n");
		return;
	}
	var accion = "editaS";
	var fallo = "";
	if ( document.getElementById("fallo") ) { fallo = document.getElementById("fallo").innerHTML; }
	
	if ( fallo == "" ) {
		alert("\nERROR GRAVE en function editaS.\n fallo desconocido.\n");
		return;
	} else {
		$("#bNeoS").css("display","none");
		$("#losSumarios").empty();
		abmS(accion, fallo, sumario);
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
	$("#bNeoS").css("display","none");
	$('#bderechaNeoS').css("display","none");
	limpiarDatosS(); //sumarios.js
	
	//botonera	
	botonesS("altaS", fallo, "" );	
	$("#datosS").css("display","block");		
	$("#losSumarios").empty();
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
		$("#bLimpiarS").on("click", function() {limpiarDatosS(); });
	}
	
    botoneraS.append('<button id="bCancelarS">Cancelar</button>');	
	$("#bCancelarS").on("click", function() { 		
		limpiarDatosS(); 
		$("#datosS").css("display","none");
		$("#losSumarios").css("display","block");	
		//if ( idS > 0 ){ verFS( idF, idS, "verFS" ); }
		verFS( idF, idS, "verFS" );
	});
}


function limpiarDatosS(){	
	$("#materia").val("");
//	$("#vozT").val("");	
	$("#lasVoces").empty();
	$("#texto").val("");
	limpiaVotos();
}

/*
function agregaV(){
	
	var voz_id = $("#vozT").val().trim();
	if ( voz_id == "" ) { return; }
	
	voz_id = quitarAcentos(voz_id);
	// Reemplazar posibles espacios en blanco intermedios
	voz_id = voz_id.replace(/\s{2,}/g, ' ');
	// Eliminar caracteres que no sean letras y espacios
    voz_id = voz_id.replace(/[^a-zA-ZñÑ\s]/g, '');    
	// Pasar a mayusculas 
	voz_id = voz_id.toUpperCase().trim();	
	
	$("#vozT").val(voz_id);
	
	if ( voz_id.length < 4 ){
		alert("La voz debe tener más de tres caracteres");
		return;
	}
		  
    var elemento = document.getElementById(voz_id);
 
    if (elemento) {
        console.log('El div con id="' + voz_id + '" ya existe.');
    } else {
		agregaT(voz_id);
		$("#vozT").val("");
    }	
}

function agregaT(v){

	// Crear el nuevo elemento div
	var nuevoElemento = document.createElement('div');
	nuevoElemento.id = v;
	nuevoElemento.className = 'container';
	nuevoElemento.innerHTML = v + '<a href="javascript:void(0)" onclick="subeT(\'' + v + '\')" class="sube" title="Subir"><i class="fa-regular fa-square-caret-up"></i></a><a href="javascript:void(0)" onclick="sacaT(\'' + v + '\')" class="saca" title="Eliminar"><i class="fa-regular fa-rectangle-xmark"></i></a>';
	
	// Agregar el nuevo elemento al contenedor "#lasVoces" 
	var contenedor = document.getElementById('lasVoces');
	if (contenedor) {
		contenedor.appendChild(nuevoElemento);
		//console.log('Se ha creado el div con id="' + v + '".');
	} else {
		//console.error('El contenedor "#lasVoces" no existe.');
	}
    
}

function subeT(id) {
    // Obtener el contenedor del elemento actual
    var container = document.getElementById(id);

    // Obtener el índice del contenedor actual
    var index = Array.from(document.querySelectorAll('.container')).indexOf(container);

    // Mover el contenedor actual antes del contenedor anterior
    if (index > 0) {
      var prevContainer = document.querySelectorAll('.container')[index - 1];
      prevContainer.parentNode.insertBefore(container, prevContainer);
    }
}

function sacaT(id) {   
    var container = document.getElementById(id);
    container.parentNode.removeChild(container);
}
*/

function limpiaVotos(){
	$("#tipoVotoS").val("");
	$("#sVotante").empty();
	$("sAdherente").empty();
	$("#eliigeVotante").css("display","none");// Cerrar panel votos
	$(".panel").css("display", "none");
	var signo = document.getElementById("acoVoto").querySelector('.signo');
	signo.innerHTML = "+";
	
}


function losAdherentes(votante){
	
	$("#sAdherente").empty();
	
	var etiqueta = $('<span class="adh">Adherente/s</span>');
	$("#sAdherente").append(etiqueta);
	
	var preopi = "";
	var firmantes = $("#firmantesF").text().toUpperCase();	
	if ( firmantes != "" ) {	//alert(firmantes);	
		firmantes = firmantes.replace(/  -  /g, '-');
		var Fir =  firmantes.split("-");
		preopi = Fir[0].trim();
	} // if
	
	for ( var i = 0; i < availableJuez.length; i++ ){
		if ( availableJuez[i] != votante  && availableJuez[i] != preopi) {
			var checkbox = $('<input>', { type: 'checkbox', id: availableJuez[i].trim(), value: availableJuez[i].trim() });				 
			// Crear una etiqueta (label) para el checkbox
			var label = $('<label>', { for: availableJuez[i].trim(), text: availableJuez[i].trim() });				
			// Agregar el checkbox y la etiqueta al contenedor
			$("#sAdherente").append(checkbox, label, '<br>');
		}
		
	} // for
	
}


function tipoVoto(valor) {
	
	$("#sVotante").empty();
	$("#sAdherente").empty();
	
	var firmantes = $("#firmantesF").text().toUpperCase();	
	if ( firmantes != "" ) {	//alert(firmantes);	
		firmantes = firmantes.replace(/  -  /g, '-');
		var Fir =  firmantes.split("-");
	} // if
    	
	if ( valor == "preopinante" ) { 
		//votante
		var o = $("<option value=\"" + Fir[0].trim() + "\">" + Fir[0].trim() + "</option>");
		$("#sVotante").append(o);
		losAdherentes( Fir[0].trim() );
		//$("#vPreopinante").css("display","block");		
	} else {
		
		var Jueces_Disponibles = availableJuez.filter(function(juez) {
    			return juez !== Fir[0].trim();
		});
		
		var o = $("<option></option>").text("Juez...");
		o.val("");
		$("#sVotante").append(o);
		
		for ( var i = 0; i < Jueces_Disponibles.length; i++ ){
			var o = $("<option></option>").text(Jueces_Disponibles[i].trim());
			o.val(Jueces_Disponibles[i].trim());
			$("#sVotante").append(o);
		} // for
	}
	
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

    // Mostrar los valores seleccionados en la consola
    //console.log("Valores seleccionados en " + divId + ": " + valoresSeleccionados.join(", "));
	return valoresSeleccionados.join("-")
  }

/*
function ocultarVotos(){
	$("#vPreopinante").css("display","none");
	$("#vDisidente").css("display","none");
	$("#vAmpliatorio").css("display","none");
	$("#vPorsuvoto").css("display","none");
	
}
*/
/*


*/
/*

*/
/*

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
*/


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
/**/

/*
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
*/

/*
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
*/