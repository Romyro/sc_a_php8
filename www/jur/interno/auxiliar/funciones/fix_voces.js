// JavaScript Document
//$(document).ready(function(){ // (obsoleto,usar function)

$(function() {	
});

// AJAX
var aj_fixear = null;

function ajax_Abortar(){
	if ( aj_fixear  && aj_fixear.readyState !== 4) { aj_fixear.abort(); }
}



function fixear(){	
	
	var tabla = $("#tabla").val();
		if ( tabla == "" ) {
		alert("Seleccionar Tabla");
		return;
	}
	
	var parametros = "funcion=fixear";
	parametros+= "&tablaSumarios=" + encodeURIComponent(tabla);	
			
	aj_fixear = $.ajax({	
        data: parametros,
        url: 'funciones/fix_voces.php',
        type: 'POST',
        beforeSend: function () {			
			$("#esRespuesta").text("Espere...");
        },
        success: function (response) {
            var resp = $.trim(response);
			$("#esRespuesta").html(resp);			
        }
    });

}


