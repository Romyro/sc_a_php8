$( function() {	
/*
	$('#voz').on('input', function(event) {
		// Obtener el valor del campo de entrada
		var valorVoz = $(this).val().trim();
		if (valorVoz.length <= 3) { $('#listadoV').empty(); }
	});
	
	// Agregar un event listener para el evento 'keydown' en el campo de entrada
	$('#voz').on('keydown', function(event) {
		if (event.keyCode === 13) {
			var valorVoz = $(this).val().trim();
			if (valorVoz.length > 3) { buscaVoz(); }
		}
	});
*/
});




var aj_Tesauro = null;

function ajax_Abortar_Tesauro(){		
	if ( aj_Tesauro  && aj_Tesauro.readyState !== 4) { aj_Tesauro.abort(); }	
}

function buscaVoz(){
		
	var voz = $("#voz").val().trim();
	
	var metodo = $("#sMetodo").val();
	
	if ( voz.length < 3) {
		$("#listadoV").empty();
		return;	
	}
	
	ajax_Abortar_Tesauro();
	
	var parametros = "funcion=buscaVoz";
	parametros+= "&accion=" + encodeURIComponent("buscaVoz");
	parametros+= "&voz=" + encodeURIComponent(voz);
	parametros+= "&metodo=" + encodeURIComponent(metodo);
			
	aj_Tesauro = $.ajax({
		data:  parametros,
		url:  'funciones/tesauro.php',
		type:  'POST',
		beforeSend: function () {
			//if (response !== null) {response.abort(); }    
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);
			$("#listadoV").html(resp);
		}
	});
	
}

function busTesauro(termino){
	var parametros = "funcion=busTesauro";
	if(termino==""){alert("\nERROR GRAVE.\n"); return; }
	parametros+= "&termino=" + encodeURIComponent(termino);		
	
		
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/tesauro.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }    
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);
			$("#listadoV").html(resp);
		}
	});
	
}



function agregaT(id){
    
    var elemento = document.getElementById(id);

    if (elemento) {
        console.log('El div con id="' + id + '" ya existe.');
    } else {
		
        // Verificar que las voces "VOTO AMPLIATORIO" y "VOTO EN DISIDENCIA" no estén juntas		
		if ( id == "VOTO AMPLIATORIO" ) {
			if ( document.getElementById("VOTO EN DISIDENCIA") ) {
				var msg_v = "VOTO AMPLIATORIO no puede ir con VOTO EN DISIDENCIA";
				alert(msg_v);
				return;
			}
		}		
		if ( id == "VOTO EN DISIDENCIA" ) {
			if ( document.getElementById("VOTO AMPLIATORIO") ) {
				var msg_v = "VOTO EN DISIDENCIA no puede ir con VOTO AMPLIATORIO";
				alert(msg_v);
				return;
			}		
		}
		// Verificar que las voces "VOTO EN MINORIA" y "VOTO MAYORITARIO" no estén juntas		
		if ( id == "VOTO EN MINORIA" ) {
			if ( document.getElementById("VOTO MAYORITARIO") ) {
				var msg_v = "VOTO EN MINORIA no puede ir con VOTO MAYORITARIO";
				alert(msg_v);
				return;
			}
		}		
		if ( id == "VOTO MAYORITARIO" ) {
			if ( document.getElementById("VOTO EN MINORIA") ) {
				var msg_v = "VOTO MAYORITARIO no puede ir con VOTO EN MINORIA";
				alert(msg_v);
				return;
			}
		}			
				
		// Crear el nuevo elemento div
        var nuevoElemento = document.createElement('div');
        nuevoElemento.id = id;
        nuevoElemento.className = 'container';
        nuevoElemento.innerHTML = id + '<a href="javascript:void(0)" onclick="subeT(\'' + id + '\')" class="sube" title="Subir"><i class="fa-regular fa-square-caret-up"></i></a><a href="javascript:void(0)" onclick="sacaT(\'' + id + '\')" class="saca" title="Eliminar"><i class="fa-regular fa-rectangle-xmark"></i></a>';

        // Agregar el nuevo elemento al contenedor "#lasVoces" 
        var contenedor = document.getElementById('lasVoces');
        if (contenedor) {
            contenedor.appendChild(nuevoElemento);
            console.log('Se ha creado el div con id="' + id + '".');
        } else {
            console.error('El contenedor "#lasVoces" no existe.');
        }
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
    // Aquí puedes agregar lógica para eliminar el elemento si es necesario
    var container = document.getElementById(id);
    container.parentNode.removeChild(container);
}


function leerVoces() {

	var lasVoces = document.getElementById('lasVoces');
	var divs = lasVoces.getElementsByTagName('div');
	
	// Almacenar los IDs en un array
	var ids = Array.from(divs).map(function(div) {
		return div.id;
	});
	
	// Unir los IDs con " - " y mostrar en formato texto
	var textoIds = ids.join(" - ");
	
	return textoIds;
}


function limpiaTes(){
	$("#sMetodo").val("1");
	$("#voz").val("");
	$("#listadoV").empty();
}