function limpiaBus() {
	$('#busnumero').val("");
	$('#busfecha').val("");
	$("#buscaratula").val("");
	$("#canBus").empty();
	$("#miniBus").css("display","none");
}

function buscar() {
	$("#miniBus").css("display","none");
	$("#miniBus tbody").empty();
	
	var numero = $('#busnumero').val().trim().replace(/[^\d\-\/]/g, '');
	$('#busnumero').val(numero);	
	var fecha = $('#busfecha').val();
	var caratula = $("#buscaratula").val().trim();
	
	
	if ( numero == "" && fecha == "" && caratula == "" ){
		alert("\nIngresar algún valor.\n");
		return;
	}
	
	var parametros = "funcion=buscar";
	parametros+= "&numero=" + encodeURIComponent(numero);	
	parametros+= "&fecha=" + encodeURIComponent(fecha);	
	parametros+= "&caratula=" + encodeURIComponent(caratula);	
	
	verificarSesion();
		
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/buscar.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }    
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);//		
			var re = resp.split("@@"); // $can."@@"$fallo ó $can."@@".listado
			if ( resp != "" ) {
				var re = resp.split("@@");
				
				if ( re[0] == 0 ) { alert("\nSin coincidencias.\n"); }
								
				if ( re[0] == 1 ) { 
					limpiaBus();
					$("#miniBuscador").css("display","none");
					verFS(re[1],"","verFS"); 
				}
				
				if ( re[0] > 1 ) {	
					$("#canBus").html("Coincidencias: " + re[0]);
					$("#miniBus tbody").append(re[1]);
					$("#miniBus").css("display","table");
				}
			}			
		
		
		
		}
	});	
}




function buscarAntes(accion) {
	
	$("#esAntes").empty();
	
	var numero = $('#numero').val().trim().replace(/[^\d\-\/]/g, '');
	$('#numero').val(numero);	
	var fecha = $('#fecha').val();
	 

	var parametros = "funcion=buscarAntes";
	parametros+= "&numero=" + encodeURIComponent(numero);	
	parametros+= "&fecha=" + encodeURIComponent(fecha);	
	parametros+= "&accion=" + encodeURIComponent(accion);	
	
	verificarSesion();
		
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/buscar.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }    
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);//		
			var re = resp.split("@@"); // $can."@@"$voces
			
			if ( accion == "antesE" ){ 					
				if ( re[0] == 1 ) { // $actor;
					$("#caratula").val(re[1]);
					$("#fecha").focus();					
				} else {
					if ( re[0] == 0 ) {
						$("#magistrados").focus();
					}					
				} 					
				
			} // accion == "antesE" 
			
			if ( accion == "antesEF" ){
				if ( re[0] == 1 ) { // fallo
					verFS(re[1],"","verFS");
				} else if ( re[0] > 1 ) { $("#esAntes").html(re[1]); }
			} //  accion == "antesEF"
			
		}
	});
	
}

function mayoria_minoria(id_adherentes){
	// Obtener el div que contiene los checkboxes
var div = document.getElementById(id_adherentes);

// Obtener todos los checkboxes dentro del div
var checkboxes = div.querySelectorAll('input[type="checkbox"]');

// Variable para almacenar los ID de los checkboxes seleccionados
var Adh = [];

// Iterar sobre los checkboxes y verificar cuáles están seleccionados
checkboxes.forEach(function(checkbox) {
    if (checkbox.checked) {
        Adh.push(checkbox.id);
    }
});



	var ma = 0; // mayoritario
	var mi = 0; // minoritario
	
	var firmantesF = $("#firmantesF").text()
	var F = firmantesF.replace(/ - /g, "-").split("-");
	var totalJueces = F.length; 
	var mitad = totalJueces / 2;
	//var Adh = adherentes.replace(/ - /g, "-").split("-");
	
	if (Adh.length >= 1 && Adh.length <= totalJueces) {		
		if ( (Adh.length + 1) > mitad ) {  
			ma = 1;
			mi = 0; 
		} else { 
			ma = 0; 
			mi = 1; 			
		} 		
	} // if
	
	return [ma,mi];
}



function verificaVotosTesauro(voces,preopinante,adhiereV,disidente,adhiereD,ampliatorio,adhiereA){
	
	var votosTesauro = ["VOTO AMPLIATORIO", "VOTO DE ADHESION", "VOTO EN DISIDENCIA", "VOTO EN MINORIA", "VOTO MAYORITARIO"];
	
	var msg_v = "";
	var verificaVoTe = false;
	var Voz = voces.replace(/ - /g, "-").split("-");	
	
	var votoAmpliatorio = 0;
	var votoDeAdhesion = 0;
	var votoEnDisidencia = 0;
	var votoEnMinoria = 0;
	var votoMayoritario = 0;	
	var [mayoritario,minoritario] = [0,0];
	
	// Controlar voces para vericar si está incluido algunos de los votos
	for (var i = 0; i < Voz.length; i++) {
		
		var voz_aux = Voz[i].trim();
		
		if ( votosTesauro.includes(voz_aux) ) {
			
			switch ( voz_aux ){
				case "VOTO AMPLIATORIO": votoAmpliatorio = 1; break;
				case "VOTO DE ADHESION": votoDeAdhesion = 1; break;
				case "VOTO EN DISIDENCIA": votoEnDisidencia = 1; break;
				case "VOTO EN MINORIA": votoEnMinoria = 1; break;
				case "VOTO MAYORITARIO": votoMayoritario = 1; break;
			} // switch
		
		} // if
	} // for	
	//var verlos = "votoAmpliatorio " + votoAmpliatorio + '\n' + "votoEnDisidencia " + votoEnDisidencia;
	alert("VOTO EN MINORIA = " + votoEnMinoria);
	alert("preopinante: " + preopinante);
	
	// Juez Preopinante SI cargado
	if ( preopinante != "" ) {
		
		if ( votoEnDisidencia == 1 ){
			msg_v+= "\nEliminar voz VOTO EN DISIDENCIA";
			verificaVoTe = false;
			alert(msg_v);
			return verificaVoTe;	
		}
		
		if ( votoAmpliatorio == 1 ){
			msg_v+= "\nEliminar voz VOTO AMPLIATORIO";
			verificaVoTe = false;
			alert(msg_v);
			return verificaVoTe;	
		}
		
		if ( votoDeAdhesion == 1 ){
			msg_v+= "\nEliminar voz VOTO DE ADHESION";
			verificaVoTe = false;
			alert(msg_v);
			return verificaVoTe;	
		}
		
		var [mayoritario,minoritario] = mayoria_minoria("sAdhiereV"); 
		alert("mayoritario: " + mayoritario);
		alert("minoritario: " + minoritario);
		
		
		
		
	} //  preopinante != "" 
	
	
	
	// Existe voz "VOTO EN DISIDENCIA"
	if ( votoEnDisidencia == 1 ) {
		// Juez con voto disidente NO cargado
		if ( preopinante == "" &&  disidente == "" && ampliatorio == "" ){
			msg_v+= "Cargar Voto en Disidencia ";
			//msg_v+= "o \nEliminar voz VOTO EN DISIDENCIA";
			togglePanel("acoVoto");
			$("#tipoVotoS").val("disidente");
			tipoVoto("disidente");		
			llenarAdhiere("D");
			verificaVoTe = false;
			alert(msg_v);
			return verificaVoTe;		
		} else {
			verificaVoTe = true;
		}
	} // votoEnDisidencia == 1
	
	// Existe voz "VOTO AMPLIATORIO"
	if ( votoAmpliatorio == 1 ) {
		// Juez con voto ampliatorio NO cargado
		if ( preopinante == "" &&  disidente == "" && ampliatorio == "" ){
			msg_v+= "Cargar Voto Ampliatorio";
			togglePanel("acoVoto");
			$("#tipoVotoS").val("ampliatorio");
			tipoVoto("ampliatorio");		
			llenarAdhiere("A");
			verificaVoTe = false;
			alert(msg_v);
			return verificaVoTe;		
		} else {
			verificaVoTe = true;
		}		
	} // votoAmpliatorio == 1
	
	// Juez disidente SI cargado 
	if ( disidente != "" ){
		// NO está cargada la voz "VOTO EN DISIDENCIA"
		if ( votoEnDisidencia == 0 ) {
			msg_v+= "Cargar en voces: VOTO EN DISIDENCIA";						
			$("#sMetodo").val("3");
			$("#voz").val("VOTO EN DISIDENCIA");
			busTesauro('VOTO EN DISIDENCIA');
			verificaVoTe = false;
			alert(msg_v);
			return verificaVoTe;
		} else {
			verificaVoTe = true;		
		}
	} //  disidente != ""
	
	// Juez con voto ampliatorio SI cargado 
	if ( ampliatorio != "" ){
		// NO está cargada la voz "VOTO AMPLIATORIO"
		if ( votoAmpliatorio == 0 ) {
			msg_v+= "Cargar en voces: VOTO AMPLIATORIO";						
			$("#sMetodo").val("3");
			$("#voz").val("VOTO AMPLIATORIO");
			busTesauro('VOTO AMPLIATORIO');
			verificaVoTe = false;
			alert(msg_v);
			return verificaVoTe;
		} else {
			verificaVoTe = true;		
		}
	} //  ampliatorio != ""
	
	
	if ( votoEnDisidencia == 1 && disidente != "" ){ verificaVoTe = true; }
	if ( votoEnDisidencia == 0 && disidente == "" ){ verificaVoTe = true; }
	
	if ( votoAmpliatorio == 1 && ampliatorio != "" ){ verificaVoTe = true; }
	if ( votoAmpliatorio == 0 && ampliatorio == "" ){ verificaVoTe = true; }
	
	
	// Existe voz "VOTO EN MINORIA"
	if ( votoEnMinoria == 1 ){	
		
		verificaVoTe = false;	
		
		if ( preopinante != "" ) {
			if ( adhiereV == "" ) { verificaVoTe = true; }
			else { var [mayoritario,minoritario] = mayoria_minoria(adhiereV); }
		}
		
		if ( disidente != "" ){
			if ( adhiereD == "" ) { verificaVoTe = true; } 
			else { var [mayoritario,minoritario] = mayoria_minoria(adhiereD); }
		}
		
		if ( ampliatorio != "" ){
			if ( adhiereA == "" ) { verificaVoTe = true; } 
			else { var [mayoritario,minoritario] = mayoria_minoria(adhiereA); }
		}
		
		if ( minoritario == 1 ) { verificaVoTe = true; }	
		else {			
			verificaVoTe = false;
			msg_v+= "ERROR: ELIMINAR voz VOTO EN MINORIA\n";
			
			if ( mayoritario == 1 ) {
				msg_v+= "Agregar voz VOTO MAYORITARIO";					
				$("#sMetodo").val("3");
				$("#voz").val("VOTO MAYORITARIO");
				busTesauro('VOTO MAYORITARIO');			
			} // mayoritario == 1
			
			alert(msg_v);
			return verificaVoTe;			
		} // minoritario == 1 	
	
	} // votoEnMinoria == 1
	
	// Existe voz "VOTO MAYORITARIO"
	if ( votoMayoritario == 1 ){	
		
		verificaVoTe = false;	
		
		if ( preopinante != "" ) {
			if ( adhiereV == "" ) { verificaVoTe = true; }
			else { var [mayoritario,minoritario] = mayoria_minoria(adhiereV); }
		}
		
		if ( disidente != "" ){
			if ( adhiereD == "" ) { verificaVoTe = true; } 
			else { var [mayoritario,minoritario] = mayoria_minoria(adhiereD); }
		}
		
		if ( ampliatorio != "" ){
			if ( adhiereA == "" ) { verificaVoTe = true; } 
			else { var [mayoritario,minoritario] = mayoria_minoria(adhiereA); }
		}
		
		if ( mayoritario == 1 ) { verificaVoTe = true; }	
		else {			
			verificaVoTe = false;
			msg_v+= "ERROR: ELIMINAR voz VOTO MAYORITARIO\n";
			
			if ( minoritario == 1 ) {
				msg_v+= "Agregar voz VOTO EN MINORIA";					
				$("#sMetodo").val("3");
				$("#voz").val("VOTO EN MINORIA");
				busTesauro('VOTO EN MINORIA');			
			} // minoritario == 1
			
			alert(msg_v);
			return verificaVoTe;			
		} // mayoritario == 1 	
	
	} // votoMayoritario == 1
	
	// NO Existen las voces "VOTO MAYORITARIO" ni "VOTO EN MINORIA"
	if ( votoEnMinoria == 0 && votoMayoritario == 0 ) {
		
		if ( adhiereV != "" ) { var [mayoritario,minoritario] = mayoria_minoria(adhiereV); }
		//if ( adhiereD != "" ) { var [mayoritario,minoritario] = mayoria_minoria(adhiereD); }
		if ( adhiereA != "" ) { var [mayoritario,minoritario] = mayoria_minoria(adhiereA); }		
		
		if ( mayoritario == 1 ) {
			verificaVoTe = false;
			msg_v+= "Agregar voz VOTO MAYORITARIO";					
			$("#sMetodo").val("3");
			$("#voz").val("VOTO MAYORITARIO");
			busTesauro('VOTO MAYORITARIO');		
			alert(msg_v);
			return verificaVoTe;		
		} // mayoritario == 1
		
		if ( minoritario == 1 ) {
			verificaVoTe = false;
			msg_v+= "Agregar voz VOTO EN MINORIA";					
			$("#sMetodo").val("3");
			$("#voz").val("VOTO EN MINORIA");
			busTesauro('VOTO EN MINORIA');			
			alert(msg_v);
			return verificaVoTe;			
		} // minoritario == 1

		
	} // votoEnMinoria == 0 && votoMayoritario == 0
	
	
	return verificaVoTe;	

}




function verificaVotosTesauro2(voces,ampliatorio,disidente,mayoritario,minoritario) {
	
	var votosTesauro = ["VOTO AMPLIATORIO", "VOTO DE ADHESION","VOTO EN DISIDENCIA", "VOTO EN MINORIA", "VOTO MAYORITARIO"];
	
	var msg_v = "";
	var verificaVoTe = false;
	var Voz = voces.replace(/ - /g, "-").split("-");

	
	var votoAmpliatorio = 0;
	var votoDeAdhesion = 0;
	var votoEnDisidencia = 0;
	var votoEnMinoria = 0;
	var votoMayoritario = 0;
	
	// Controlar voces para vericar si está incluido algunos de los votos
		
	for (var i = 0; i < Voz.length; i++) {
		
		var voz_aux = Voz[i].trim();
		
		if ( votosTesauro.includes(voz_aux) ) {
			
			switch ( voz_aux ){
				case "VOTO AMPLIATORIO": votoAmpliatorio = 1; break;
				case "VOTO DE ADHESION": votoDeAdhesion = 1; break;
				case "VOTO EN DISIDENCIA": votoEnDisidencia = 1; break;
				case "VOTO EN MINORIA": votoEnMinoria = 1; break;
				case "VOTO MAYORITARIO": votoMayoritario = 1; break;
			} // switch
		
		} // if
	} // for
	
	//var verlos = "votoAmpliatorio " + votoAmpliatorio + '\n' + "votoEnDisidencia " + votoEnDisidencia;
	//alert(verlos);
	
	// VOTO EN DISIDENCIA
	if ( ( votoEnDisidencia == 0 && disidente == "" ) || ( votoEnDisidencia == 1 && disidente != "" ) ){
		verificaVoTe = true;		
		
		// Cargada voz "VOTO EN DISIDENCIA", cargado Juez Disidente
		if ( votoEnDisidencia == 1 && disidente != "" ) {
			
			if ( votoAmpliatorio == 1){				
				msg_v+= "Eliminar voz VOTO AMPLIATORIO\n";
				verificaVoTe = false;	
				alert(msg_v);
				return verificaVoTe;				
			}
			// Ver votos mayoria / minoria
			if ( mayoritario == 1 ){								
				if ( votoEnMinoria == 1 ){
					msg_v+= "Los Jueces adherentes son mayoria\n";
					msg_v+= "Eliminar voz: VOTO EN MINORIA\n";
					verificaVoTe = false;
				} else { verificaVoTe = true; }
				
				if ( votoMayoritario == 1 ){
					verificaVoTe = true;
				} else {
					msg_v+= "Los Jueces adherentes son mayoria\n";
					msg_v+= "Cargar voz: VOTO MAYORITARIO\n";
					$("#sMetodo").val("3");
					$("#voz").val("VOTO MAYORITARIO");
					busTesauro('VOTO MAYORITARIO');
					verificaVoTe = false;
				}
			} //  mayoritario == 1
			
			if ( minoritario == 1 ){						
				if ( votoMayoritario == 1 ){
					msg_v+= "Eliminar voz: VOTO MAYORITARIO\n";
					verificaVoTe = false;
				} else { verificaVoTe = true; }
				
				if ( votoEnMinoria == 1 ){
					verificaVoTe = true;
				} else {}// Si el voto es en Disidencia y en minoría no hace falta agregar la voz VOTO EN MINORIA					
				
			} //  minoritario == 1
			
		} // votoEnDisidencia == 1 && disidente != ""		
		
	} else {
		
		if ( ampliatorio != "" ){
			verificaVoTe = false;
			if ( votoEnDisidencia == 1 ) {
				msg_v+= "Eliminar voz VOTO EN DISIDENCIA\n";
				alert(msg_v);
			}
			return verificaVoTe;
		} else {
			if ( votoAmpliatorio == 1 ){
				msg_v+= "Eliminar voz VOTO AMPLIATORIO\n";
				verificaVoTe = false;
			}
		}
		// Está la voz "VOTO EN DISIDENCIA", no está cargado el Juez disidente		
		if ( votoEnDisidencia == 1 && disidente == "" ){			
			msg_v+= "Cargar Voto en Disidencia";
			togglePanel("acoVoto");
			$("#tipoVotoS").val("disidente");
			tipoVoto("disidente");		
			llenarAdhiere("D");		
			verificaVoTe = false;
		}
		// No está cargada la voz "VOTO EN DISIDENCIA" pero sí está especificado el Juez disidente
		if ( disidente != "" && votoEnDisidencia == 0 ){
			msg_v+= "Cargar en voces: VOTO EN DISIDENCIA";						
			$("#sMetodo").val("3");
			$("#voz").val("VOTO EN DISIDENCIA");
			busTesauro('VOTO EN DISIDENCIA');
			verificaVoTe = false;
		}
			
	}
	
	
	// VOTO AMPLIATORIO
	if ( ( votoAmpliatorio == 0 && ampliatorio == "" ) || ( votoAmpliatorio == 1 && ampliatorio != "" ) ){
		verificaVoTe = true;
		// Cargada voz VOTO AMPLIATORIO y cargardo JUEZ del voto ampliatorio
		if ( votoAmpliatorio == 1 && ampliatorio != "" ) {
			
			if (votoEnDisidencia == 1 ){			
				msg_v+= "Eliminar voz VOTO EN DISIDENCIA\n";
				verificaVoTe = false;	
				alert(msg_v);
				return verificaVoTe;		
			}
			
			
			if ( mayoritario == 1 ){
												
				if ( votoEnMinoria == 1 ){
					msg_v+= "Los Jueces adherentes son mayoria\n";
					msg_v+= "Eliminar voz: VOTO EN MINORIA\n";
					verificaVoTe = false;
				} else { verificaVoTe = true; }
				
				if ( votoMayoritario == 1 ){
					verificaVoTe = true;
				} else {
					msg_v+= "Los Jueces adherentes son mayoria\n";
					msg_v+= "Cargar voz: VOTO MAYORITARIO\n";
					$("#sMetodo").val("3");
					$("#voz").val("VOTO MAYORITARIO");
					busTesauro('VOTO MAYORITARIO');
					verificaVoTe = false;
				}
			} //  mayoritario == 1
			
			if ( minoritario == 1 ){						
				if ( votoMayoritario == 1 ){
					msg_v+= "Eliminar voz: VOTO MAYORITARIO\n";
					verificaVoTe = false;
				} else { verificaVoTe = true; }
				
				if ( votoEnMinoria == 1 ){
					verificaVoTe = true;
				} else {} // Si el voto es Ampliatorio y en minoría no hace falta agregar la voz VOTO EN MINORIA					
				
			} //  minoritario == 1					
			
		} // votoAmpliatorio == 1 && ampliatorio != ""			
		
	} else {
		if ( disidente != "" ){
			verificaVoTe = false;
			if ( votoEnDisidencia == 1 ) {
				msg_v+= "Eliminar voz VOTO AMPLIATORIO\n";
				alert(msg_v);
			}
			return verificaVoTe;
		}
		// Está la voz "VOTO AMPLIATORIO" pero no está especificado el Juez votante
		if ( votoAmpliatorio == 1 && ampliatorio == "" ){
			msg_v+= "Cargar Voto Ampliatorio";
			togglePanel("acoVoto");
			$("#tipoVotoS").val("ampliatorio");
			tipoVoto("ampliatorio");		
			llenarAdhiere("A");		
			verificaVoTe = false;		
		}
		// No está la voz "VOTO AMPLIATORIO pero si está especificado el Juez con voto ampliatorio
		if (  votoAmpliatorio == 0 && ampliatorio != "" ){
			msg_v+= "Cargar en voces: VOTO AMPLIATORIO";
			$("#sMetodo").val("3");
			$("#voz").val("VOTO AMPLIATORIO");
			busTesauro('VOTO AMPLIATORIO');
			verificaVoTe = false;
		}
	}

	alert(msg_v);
	
	if ( msg_v != "" ){
		alert(msg_v);
	}
	// alert("verificaVoTe: " + verificaVoTe);
	return verificaVoTe;
}







