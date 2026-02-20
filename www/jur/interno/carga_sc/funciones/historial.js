$( function() {	
    // Obtener la cadena de consulta de la URL
	var queryString = window.location.search;
	
	// Crear un objeto URLSearchParams para analizar la cadena de consulta
	var params = new URLSearchParams(queryString); 
	// Obtener los valores codificado en base64de de los parámetros fallo y tabla
	var fallo = params.get('fallo');
	
	// Verificar si los parámetros están presentes
	if ( fallo === null ) {
		console.log("No se encontró el parámetro 'fallo'");
	} else {
		console.log("Fallo = " + fallo);
		historialFS(fallo,"historialFS");
	}
		
});

function historialFS(fallo, accion){
	
	var parametros = "funcion=historialFS";
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	parametros+= "&accion=" + encodeURIComponent(accion);	
		
	aj_verFS = $.ajax({
		data:  parametros,
		url:  'funciones/historial.php',
		type:  'POST',
		beforeSend: function () {
			//if (response !== null) {response.abort(); }          
		},
		
		success: function (response){			
			var resp = $.trim(response); //alert(resp);
			var re = resp.split("@@"); // $can."@@"$voces
			if ( accion == "historialFS" ){ 
				$("#elFallo").html(re[0]);	
				//$("#losSumarios").html(re[1]);	
				
				/*if ( sumario != "" ){
					var f_s = fallo + "_" + sumario;
					if ( $("#"+f_s).length ){
						$(window).scrollTop($("#"+f_s).offset().top);
					}
				}
				*/
			}
		}
	});	
}

function historico_abm_F(id_abm_f){
	var accion = "historico_abm_F";
	var parametros = "funcion=historico_abm_F";
	parametros+= "&id_abm_f=" + encodeURIComponent(id_abm_f);	
	parametros+= "&accion=" + encodeURIComponent(accion);	
		
	aj_verFS = $.ajax({
		data:  parametros,
		url:  'funciones/historial.php',
		type:  'POST',
		beforeSend: function () {
			//if (response !== null) {response.abort(); }          
		},
		
		success: function (response){			
			var resp = $.trim(response); //alert(resp);
			var re = resp.split("@@"); // $can."@@"$voces
			if ( accion == "historico_abm_F" ){ 
				$("#abm_Fallo").html(re[0]);	
				//$("#losSumarios").html(re[1]);	
				
				/*if ( sumario != "" ){
					var f_s = fallo + "_" + sumario;
					if ( $("#"+f_s).length ){
						$(window).scrollTop($("#"+f_s).offset().top);
					}
				}
				*/
			}
		}
	});	
}