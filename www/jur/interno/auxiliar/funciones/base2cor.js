// JavaScript Document
//$(document).ready(function(){ // (obsoleto,usar function)

$(function() {	
});

// AJAX
var aj_buscarBase = null;
var aj_grabarCOR = null;
function ajax_Abortar(){
	if ( aj_buscarBase  && aj_buscarBase.readyState !== 4) { aj_buscarBase.abort(); }
	if ( aj_grabarCOR  && aj_grabarCOR.readyState !== 4) { aj_grabarCOR.abort(); }
}



function buscarBase(){	

	//var expediente = $("#expediente").val().trim();
	//if ( expediente == "" ){ return; }
	
	var parametros = "funcion=buscarBase";
	//parametros+= "&expediente=" + encodeURIComponent(expediente);	
	
	aj_buscarSC = $.ajax({	
        data: parametros,
        url: 'funciones/base2cor.php',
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
/*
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
*/