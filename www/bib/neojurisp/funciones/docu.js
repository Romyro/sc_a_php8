$(document).ready(function(){
	//esPrueba();
	//sc_jueces();
	if ( fallo != "" && tabla != "") { 
		esFallo(fallo,tabla); 
		lasVoces(fallo,tabla);
		losPrecedentes(fallo,tabla);
		losSucesores(fallo,tabla);
		losSumarios(fallo,tabla);
//		
//		if ( sumario != "" ) {
			
			//losAntecedentes(fallo,sumario,tabla);	
//		}
	} // ( fallo != "" && tabla != "")
	
	
	$("#botSumarios").click(function(){
		$("#botSumarios").toggleClass("activo");
		$("#panel_sumarios").toggleClass("panel");
		
		
	});
	
});
/*
//function esPrueba(){
function sc_jueces() {	
	$("#esPrueba").html("ESPERE...");	
	//var parametros = "funcion=esPrueba";
	var parametros = "funcion=sc_jueces";
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/docu.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = $.trim(response);
			$("#esPrueba").html(resp);			
		}
	});
}

*/

function losSumarios(fallo,tabla) {

	var parametros = "funcion=losSumarios";
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/docu.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = $.trim(response);
			$("#losSumarios").html(resp);			
		}
	});
}



function losPrecedentes(fallo,tabla) {
	var parametros = "funcion=losPrecedentes";
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/docu.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = $.trim(response);
			
			if ( resp != "" ) {
				$("#losPrecedentes").html(resp);
				$("#aco_precedentes").css("display","block"); }
			else { 
				$("#losPrecedentes").empty();
				$("#aco_precedentes").css("display","none"); 
			}
			
		}
	});
}


function losSucesores(fallo,tabla){
	var parametros = "funcion=losSucesores";
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/docu.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) { 
				$("#losSucesores").html(resp);
				$("#aco_sucesores").css("display","block"); }
			else { 
				$("#losSucesores").empty();
				$("#aco_sucesores").css("display","none"); 
			}				
		}
	});
}



function lasVoces(fallo,tabla){
	var parametros = "funcion=lasVoces";
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/docu.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = response;
			$("#lasVoces").html(resp);
		}
	});
}


function esFallo(fallo,tabla){
	var parametros = "funcion=esFallo";
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
//	parametros+= "&accion=" + encodeURIComponent(accion);
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/docu.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = response;
			var re = resp.split("@@");			
			var C = re[0].split(" ");			
			document.title =  $.trim(C[0]) + " " + re[4]; 
			
			$("#caratula").html(re[0]);
			$("#tribunal").html(re[1]);
			$("#jueces").html(re[2]);
			$("#fecha").html(re[3]);
			$("#causa").html(re[4]);
			if ( re[5] == "" ) {
				$("#eti_ubi").empty();
				$("#ubi").empty();
			} else {
				$("#eti_ubi").html("Ubicación:");
				$("#ubi").html(re[5]);
			}
			
		} // success: function (response)			   
	}); // response = $.ajax
}

