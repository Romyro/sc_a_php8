function historial_fallo(fallo){
	var url = "https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_sc/historial_sc.php?fallo=" + fallo;
    window.open(url, "_blank"); // Abrir en un nueva página
	//window.location.href = url; // Redirecciona en la misma página
}

function verFS(fallo,sumario,accion){
	
	resetear(); // inicio.js
	//verificarSesion();	// inicio.js
	
	//alert("Fallo: " + fallo);
	//alert("Sumario: " + sumario);
	//alert("Accion: " + accion);
	
	var parametros = "funcion=verFS";
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	parametros+= "&sumario=" + encodeURIComponent(sumario);	
	parametros+= "&accion=" + encodeURIComponent(accion);	
		
	aj_verFS = $.ajax({
		data:  parametros,
		url:  'funciones/buscar.php',
		type:  'POST',
		beforeSend: function () {
			//if (response !== null) {response.abort(); }          
		},
		
		success: function (response){			
			var resp = $.trim(response); //alert(resp);
			var re = resp.split("@@"); // $can."@@"$voces
			if ( accion == "verFS" ){ 
				$("#elFallo").html(re[0]);	
				$("#losSumarios").html(re[1]);	
				
				if ( sumario != "" ){
					var f_s = fallo + "_" + sumario;
					if ( $("#"+f_s).length ){
						$(window).scrollTop($("#"+f_s).offset().top);
					}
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
	
	//verificarSesion();
		
	aj_buscarAntes = $.ajax({
		data:  parametros,
		url:  'funciones/buscar.php',
		type:  'POST',
		beforeSend: function () {
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);//		
			var re = resp.split("@@"); // $can."@@"$voces
			
			if ( accion == "antesE" ){ 	
				if ( re[0] == 0 ) { }
						
				if ( re[0] == 1 ) { 
					if ( fecha != '' ) {verFS(re[2],"","verFS");  }
					else{ $('#caratula').val(re[1]); }				
				}
				
				if ( re[0] > 1 ){ 
					$('#caratula').val(re[1]);
					$('#esAntes').html(re[2]); 
					//$("#fecha").focus();		
				}
						
				
			} // accion == "antesE" 
						
		}
	});
	
}
