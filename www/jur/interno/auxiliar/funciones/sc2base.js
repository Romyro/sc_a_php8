// JavaScript Document
//$(document).ready(function(){ // (obsoleto,usar function)

$(function() {	
});

// AJAX
var aj_buscarSC = null;
var aj_grabarCOR = null;
function ajax_Abortar(){
	if ( aj_buscarSC  && aj_buscarSC.readyState !== 4) { aj_buscarSC.abort(); }
	if ( aj_grabarCOR  && aj_grabarCOR.readyState !== 4) { aj_grabarCOR.abort(); }
}



function buscarSC(){	

	var expediente = $("#expediente").val().trim();
	//if ( expediente == "" ){ return; }
	
	var parametros = "funcion=buscarSC";
	parametros+= "&expediente=" + encodeURIComponent(expediente);	
	
	aj_buscarSC = $.ajax({	
        data: parametros,
        url: 'funciones/sc2base.php',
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

function grabarCOR(fallo_sc) {	
	
	var parametros = "funcion=grabarCOR";
	parametros+= "&fallo_sc=" + encodeURIComponent(fallo_sc);	
	
	aj_buscarSC = $.ajax({	
        data: parametros,
        url: 'funciones/sc2base.php',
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
