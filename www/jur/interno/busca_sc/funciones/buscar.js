$(document).ready(function() {
    // Alternar visibilidad de masBuscador
    $("#verMas").on("click", function() {
        $("#masBuscador").slideToggle(300, function() { 
			// Cambiar ícono solo cuando la animación haya terminado
			if ($(this).is(":visible")) {
				$("#verMas").find("i").removeClass("fa-plus").addClass("fa-minus");
			} else {
				$("#verMas").find("i").removeClass("fa-minus").addClass("fa-plus");
			}
   	 	});
    });

    // Borrar contenido de inputs
    $("#borraTes").on("click", function() {
        $("#da_voz").val("");
    });

    $("#borraFec").on("click", function() {
        $("#da_fecha").val("");
    });

    $("#borraLib").on("click", function() {
        $("#da_libre").val("");
    });
});


function buscarTodo(){
	
	if ($(window).width() <= 768) {
       // $(".sidebar").hide(); // Oculta el sidebar
	   $(".sidebar").addClass("collapsed");
    }
	
	boton_resetear_driver();
	
	$("#losSumarios").empty();
	$("#navPagination").empty();
	
	ajax_Abortar();
	
	// Leer datos / filtros para búsqueda	
	var [v, p] = losParametros(); //alert(v); alert(p); 
	if ( v == false ) {	
		resetear();
		//listarMaterias();
		buscarMaterias("")
		return;
	} 	
	
	
	buscarSum(p);
	menuVotos(p);
	buscarMaterias(p);
	buscarVocesAsociadas(p);
	buscarCausas(p);	//return;
}

function buscarSum(datos_filtros){	
	//$("#esFallo").empty();	
	var parametros = "funcion=buscarSum";
	parametros+= datos_filtros;	

	aj_buscarSum = $.ajax({	
        data: parametros,
        url: 'funciones/buscar.php',
        type: 'POST',
        beforeSend: function () {			
			$("#losSumarios").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
            //var re = resp.split("@@");
			
			if ( resp.trim()!= "" ) {
				var re = resp.split("@@");					
				if(re[0] > 0){
					$("#sql").text(re[1]);
					paginarSumarios("1",re[0]);	
								
				} else {
					$("#losSumarios").html("Sin Coincidencias"); 
					$("#sql").empty();
				}
				
			} else { 
				$("#losSumarios").html("Sin Coincidencias"); 
				$("#sql").empty();
			}
			
        }
    });
}

function paginarSumarios(next_p,total){
	
	var mostrar = 10; 
	
	var sql = $("#sql").text();
	
	var parametros =  "funcion=paginarSumarios";	
	parametros+= "&next_p=" + encodeURIComponent(next_p);	
	parametros+= "&total=" + encodeURIComponent(total);	
	parametros+= "&mostrar=" + encodeURIComponent(mostrar);			
	parametros+= "&sql=" + encodeURIComponent(sql);	
		
	aj_paginarSumarios = $.ajax({
		data:  parametros,
		url:  'funciones/buscar.php',
		type:  'POST',
		beforeSend: function () {			
			$("#losSumarios").html(espere);                
		},
		success: function (response){		
			var resp = response; 
			var re = resp.split("@@");
			$("#navPagination").html(re[0].trim())			
			$("#losSumarios").html(re[1]);	
			
			//var visible = $("#masBuscador").css("display");
								
	
			
		},               
    });	
}


function menuVotos(datos_filtros){
	
	//$("#menuVotos").empty();
		
	var parametros = "funcion=menuVotos";
	parametros+= datos_filtros;
	
	aj_menuVotos = $.ajax({	
        data: parametros,
        url: 'funciones/buscar.php',
        type: 'POST',
        beforeSend: function () {			
			//$("#menuVotos").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);			
			$("#menuVotos").html(resp);
        }
    });

}

function buscarMaterias(datos_filtros){
	
	$("#lasMaterias").empty();
	$("#can_materias").empty();
	//$("#letra").val("");
	
	var parametros = "funcion=buscarMaterias";		
	parametros+= datos_filtros;
		
	aj_buscarMaterias = $.ajax({	
        data: parametros,
        url: 'funciones/buscar.php',
        type: 'POST',
        beforeSend: function () {			
			$("#can_materias").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
            var re = resp.split("@@");
			$("#can_materias").text(re[0])
            $("#lasMaterias").html(re[1]);
        }
    });
}



function buscarVocesAsociadas(datos_filtros){
	muestra_voces = 15
	
	$('#lasVoces').attr('size', muestra_voces);
	$("#can_voces").empty();
	$("#lasVoces").empty();
	
	$("#letra").css('display','none');
	$("#lasVoces").css("display","none");
	
	var alturaOpcion = $('#lasVoces option').outerHeight(); // Obtener la altura de una opción
	
	if (alturaOpcion > 0 ){$('#lasVoces').height("1px"); }
	
	var parametros = "funcion=buscarVocesAsociadas";
	parametros+= datos_filtros;
		
	aj_buscarVocesAsociadas = $.ajax({	
        data: parametros,
        url: 'funciones/buscar.php',
        type: 'POST',
        beforeSend: function () {			
			$("#can_voces").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
            var re = resp.split("@@");
			
			if ( re[0] == 0 ){ 
				$("#can_voces").text("");				
				return;
			}
			
			if ( re[0] > muestra_voces ){
				$("#letra").css('display','block');
			}
			
			$("#lasVoces").css("display","block");
			
			$("#can_voces").text(re[0]);
			$("#lasVoces").append(re[1]);		
			           
			
			$("#lasVoces").selectedIndex = 1;
			var size = $('#lasVoces').attr('size'); // Obtener el valor de size
			var alturaOpcion = $('#lasVoces option').outerHeight(); // Obtener la altura de una opción
			if ( alturaOpcion > 0 ) {
				if ( re[0] > 20 ) {
					var alturaTotal = size * alturaOpcion;
					
				} else {
					var alturaTotal = re[0] * alturaOpcion;
				}
			}
				
			
			if ( alturaOpcion > 0 ) {
				// Establecer la altura del select
				$('#lasVoces').height(alturaTotal);
			}
						
        }
    });
}



function buscarCausas(datos_filtros){
	
	$("#lasCausas").empty();
	$("#can_causas").empty();
	
	var parametros = "funcion=buscarCausas";
	parametros+= datos_filtros;

	aj_buscarCausas = $.ajax({	
        data: parametros,
        url: 'funciones/buscar.php',
        type: 'POST',
        beforeSend: function () {			
			$("#can_causas").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
            var re = resp.split("@@");
			$("#can_causas").text(re[0])
            $("#lasCausas").html(re[1]);
			//
			
			var totalAltura = $(".sidebar").height(); // Obtiene el alto total de la pantalla
    		var sumaBotones = 0;

			$(".sideba-accordion button").each(function() {
				sumaBotones += $(this).outerHeight(true); // Suma la altura de cada botón con márgenes incluidos
			});

    		var nuevaAltura = totalAltura - sumaBotones - (60 + 10 + 10 + 20 + 20 +55); // Resta el total de botones al alto de la ventana
			 
			// 200 = 60px padding top de .sidebar + 10px padding-top de . panel + 10px padding-bottom de .panel + 
			// 20px padding-top de .sidebar-accordion + 20px padding-bottom de .sidebar-accordion
//alert(nuevaAltura);
			$("#lasCausas").css("height", nuevaAltura + "px"); // Ajusta la altura del div "panel"
		}
	});

}

function selCausa(fallo){	

	/*$("#esModal").css("display","block");
	
	$(".modal-content").css("width","95%");
	$(".modal-content").css("margin-left","auto");*/
	$("#modal-causa").fadeIn();
	var parametros = "funcion=selCausa";
	parametros+= "&fallo=" + encodeURIComponent(fallo);

	aj_verCausa = $.ajax({	
        data: parametros,
        url: 'funciones/buscar.php',
        type: 'POST',
        beforeSend: function () {	
			$("#modal-fallo").html("Buscando...");		
			$("#modal-sumarios").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
            var re = resp.split("@@");
			$("#modal-fallo").html(re[0]);
			$("#modal-sumarios").empty();
            $("#modal-sumarios").html(re[1]);
        }
    });

}