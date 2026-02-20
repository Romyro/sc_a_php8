$(document).ready(function(){
    // Mostrar el modal
  //  $("#open-modal").click(function(){
//        $("#notepad-modal").fadeIn();
//    });

    // Cerrar el modal al tocar la "X"
    $(".close").click(function(){
        $("#notepad-modal").fadeOut();
    });

    // Cerrar el modal al hacer clic fuera del contenido
	$(window).on("click", function(event) {
		if ($(event.target).is("#notepad-modal")) {
			//$("#notepad-modal").hide();
			$("#notepad-modal").fadeOut();
		}
	});
	
    $("#nota-titulo").on("input", function(){
        var maxLength = 50;
        var inputValue = $(this).val();
        
        if(inputValue.length > maxLength) {
            $(this).val(inputValue.substring(0, maxLength)); // Recorta el texto
            $("#char-warning").css("display","block"); // Muestra el aviso
        } else {
            $("#char-warning").css("display","none"); // Oculta el aviso cuando está dentro del límite
        }
    });
	
	
	$("#nota-nueva").on("input", function(){
        var maxLength = 255;
        var remaining = maxLength - $(this).val().length;
        $("#char-count").text(remaining + " caracteres restantes");
    });
	
});


function notas_fallo(fallo){
	
	var parametros = "funcion=notas_fallo";
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	parametros+= "&accion=" + encodeURIComponent("buscar");	
	
	borrar_datos_nota()
		
	aj_notas_fallo = $.ajax({
		data:  parametros,
		url:  'funciones/notas.php',
		type:  'POST',
		beforeSend: function () {
			//if (response !== null) {response.abort(); }          
		},
		
		success: function (response){			
			var resp = $.trim(response); //alert(resp);
			var re = resp.split("@@"); // $can."@@".$notas
			$("#notepad").html(re[1]);
			$("#notepad-modal").fadeIn();
			if ( re[0] < 2 ){
				$("#nota-datos").css("display","block");
				$("#nota-titulo").focus();
				
				$("#nota-agregar").on("click", function(){
        			graba_nota(fallo);
				});
				
			} else {
				$("#nota-datos").css("display","none")
			}
			
		}
	});	

}

function graba_nota(fallo){
	
	var titulo = $("#nota-titulo").val().trim();
	var nota_nueva = $("#nota-nueva").val().trim();
	
	if ( nota_nueva === "" ){ return; }
	
	var parametros = "funcion=graba_nota";
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	parametros+= "&titulo=" + encodeURIComponent(titulo);	
	parametros+= "&nota=" + encodeURIComponent(nota_nueva);
	parametros+= "&accion=" + encodeURIComponent("grabar");	
			
	aj_graba_nota = $.ajax({
		data:  parametros,
		url:  'funciones/notas.php',
		type:  'POST',
		beforeSend: function () {
			//if (response !== null) {response.abort(); }          
		},
		
		success: function (response){			
			var resp = $.trim(response); // $afe
			//var re = resp.split("@@"); 
			if ( resp == 1 ){ 
				notas_fallo(fallo);
			} 
		
			
		}
	});	

	
	
}


function borra_nota(fallo,id_nota){
	
	var msg = "\nEliminar Nota?\n";
	if (confirm(msg) == false) {
		text = "\nNOOOOOO\n";
		alert(text);
		return;
	}
	
	var parametros = "funcion=borra_nota";
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	parametros+= "&id_nota=" + encodeURIComponent(id_nota);
	parametros+= "&accion=" + encodeURIComponent("borrar");
	
	aj_borra_nota = $.ajax({
		data:  parametros,
		url:  'funciones/notas.php',
		type:  'POST',
		beforeSend: function () {
			//if (response !== null) {response.abort(); }          
		},
		
		success: function (response){			
			var resp = $.trim(response); // $afe
			//var re = resp.split("@@"); // $afe."@@"$can."@@".$notas			
						
			if ( resp == 1 ){
				notas_fallo(fallo);
				alert("Nota Eliminada");
			} else { alert( "Error al eliminar"); }	
					
			
		}
	});	
	
	
}


function borrar_datos_nota(){
	$("#notepad").empty();
	$("#nota-titulo").val("");
	$("#char-warning").css("display","none");
	$("#nota-nueva").val("");
	$("#char-count").text("255 caracteres restantes");
	
	$("#nota-agregar").off("click"); // Quita el evento click asignado a #add-note
}