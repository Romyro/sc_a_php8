$(document).ready(function(){
	
	if ( fallo != "" && tabla != "") { 
		esFallo(fallo,tabla); 
		losPrecedentes(fallo,tabla);
		losSucesores(fallo,tabla);
		//lasVoces(fallo,tabla);
		losSumarios(fallo,tabla);
		
		if ( sumario != "" ) {
			
			//losAntecedentes(fallo,sumario,tabla);	
		}
	} // ( fallo != "" && tabla != "")
});



function losSumarios(fallo,tabla) {

	var parametros = "funcion=losSumarios";
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/examen.php',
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
		url:  'funciones/examen.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = $.trim(response);
			
			if ( resp != "" ) {
				 $("#nesting-precedentes").html(resp);
				$("#nesting-precedentes").parent().css("display","block");
			}
			else { $("#nesting-precedentes").parent().css("display","none"); }
			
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
		url:  'funciones/examen.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) { 
				$("#nesting-sucesores").html(resp); 
				$("#nesting-sucesores").parent().css("display","block");
			}
			else { $("#nesting-sucesores").parent().css("display","none"); }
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
		url:  'funciones/examen.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = response;
			$("#nesting-voces").html(resp);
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
		url:  'funciones/examen.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = response;
			var re = resp.split("@@");
			// re[0] = $caratula | re[1] = $tri 
			// re[2] = $magistrados | re[3] = $fecha
			// re[4] = $expediente | re[5] = $ubi		
			
			// Título de la página
			var C = re[0].split(" ");			
			document.title =  $.trim(C[0]) + " " + re[4];  
			//
			document.getElementById("laCausaCelular").innerHTML+= '<br>' + re[0] + '<br>';
			document.getElementById("laCausaCelular").innerHTML+= 'Tribunal: ' + re[1] + '<br>';
			document.getElementById("laCausaCelular").innerHTML+= 'Jueces: ' + re[2] + '<br>';
			document.getElementById("laCausaCelular").innerHTML+= 'Causa: ' + re[4] + ' | ';
			document.getElementById("laCausaCelular").innerHTML+= 'Fecha: ' + re[3];
			
			if ( re[5] != "" ) {document.getElementById("laCausaCelular").innerHTML+= ' | Ubicación: ' + re[5]; }
			
			$("#cel_caratula").html(re[0]);
			$("#cel_tri").html(re[1]);
			$("#cel_juez").html(re[2]);
			$("#cel_fec").html(re[3]);
			$("#cel_expte").html(re[4]);
			$("#cel_ubi").html(re[5]);	
			
		} // success: function (response)			   
	}); // response = $.ajax
}


//////////////////////////////////////////////////////////////////////
/*function buscarMaterias(v,tabla){
	//alert(v);
	
	var parametros = "funcion=buscarMaterias";
	parametros+= "&voz=" + encodeURIComponent(v);		
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/examen.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = response;
			$("#otrosSumarios").html(resp);
		}
	});
}
*/

function buscarVoz(v,fallo,tabla){
	
	var parametros = "funcion=buscarVoz";
	parametros+= "&voz=" + encodeURIComponent(v);	
	parametros+= "&fallo=" + encodeURIComponent(fallo);			
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/examen.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = response;
			$("#modal_main").html(resp);
			modal.style.display = "block";
		}
	});
	
}