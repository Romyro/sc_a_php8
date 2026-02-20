
$(document).ready(function(){
	
	so_voces(); return;
//	sc_jueces(); return;
//	sc_votos();
	

});

// AJAX
var aj_voces = null;
var aj_jueces = null;
var aj_votos = null;

function ajax_Abortar(){
		
	 if ( aj_voces  && aj_voces.readyState !== 4) { aj_voces.abort(); }
	
	 if ( aj_jueces && aj_jueces.readyState !== 4 ) { aj_jueces.abort(); }
	
	 if ( aj_votos && aj_votos.readyState !== 4 ) { aj_votos.abort(); }
}

function so_voces(){
	
	ajax_Abortar();		
	
	var parametros = "funcion=sc_voces";	
	
	aj_voces = $.ajax({
		data:  parametros,
		url:  'funciones/prueba.php',
		type:  'POST',
		beforeSend: function () {
			 $("#esPrueba").html("ESPERE...");               
		},
		
		success: function (response){			
			var resp = $.trim(response);
			$("#esPrueba").html(resp);			
		}
	});
}


function sc_jueces() {	

	ajax_Abortar();
	var parametros = "funcion=sc_jueces";
	
	var response = null;
	aj_jueces = $.ajax({
		data:  parametros,
		url:  'funciones/prueba.php',
		type:  'POST',
		beforeSend: function () {			
			$("#esPrueba").html("ESPERE...");	     
		},
		
		success: function (response){			
			var resp = $.trim(response);
			$("#esPrueba").html(resp);			
		}
	});
}

function sc_votos() {	

	ajax_Abortar();	
	var parametros = "funcion=sc_votos";
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/prueba.php',
		type:  'POST',
		beforeSend: function () {
			$("#esPrueba").html("ESPERE...");	                 
		},
		
		success: function (response){			
			var resp = $.trim(response);
			$("#esPrueba").html(resp);			
		}
	});
}
