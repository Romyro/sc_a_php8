
$(document).ready(function(){
	
	$("#da_voz").on({
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			//alert($(this).val().length);
			var v = $(this).val(); 
			if ( $(this).val().length == 0 ){
				//$("#esPrueba").html("no");
			}
			if ( $(this).val().length > 0 ){
				listarVoces(v);
			} else { $("#listarVoces").empty(); }
			
			if( key == 13 && $(this).val().length == 0 ){
				$("#listarVoces").empty();
			}
			
			if( key == 13 && $(this).val().length > 0 ){				
				listarVoces(v);
			} 
		  //$(this).val($(this).val().replace(/[^0-9\/\-]/g, ''));
		 
		  
		}  
  	});
});


function listarVoces(v){ //alert(voz); //return;
	voz = v;
	var parametros = "funcion=listarVoces";
	parametros+= "&voz=" + encodeURIComponent(voz);	
		
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/buscador.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }    
			$("#listarVoces").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);
			var re = resp.split("@@"); // $can."@@"$voces
			$("#listarVoces").html(re[1]);
			modal.style.display = "block";						
		}
	});
}


function elegirVoz(v,tabla){
	voz = v; //alert(voz);
	$("#esModal").css("display","none");
	$("#da_voz").val(voz);
	
	$("#side_voces").css("display","block");
	$("acord_precedentes").css("display","none");
	
	$("acord_sucesores").css("display","none");
	$("#esCausa").empty();
	$("#laVoz").html(voz);
	$("#cantV").empty();
	$("#cantS").empty();
	/*
	$("#si_verLista").css("display","block");
	$("#no_verLista").css("display","none");
	$(".panel_caja").css("max-height","0");
	*/
	$("#listarVoces").empty();
	limpiarFiltros();
	//alert(voz)
	buscar(voz,tabla);
}


