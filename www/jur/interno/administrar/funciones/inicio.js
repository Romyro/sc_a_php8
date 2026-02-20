// JavaScript Document
//$(document).ready(function(){ // (obsoleto,usar function)

$(function() {	
	resetear();
	
	
	$("#b_LimpiarFS").click(function(){			
		resetear();
	});
	
	
	$("#sFuero").change(function(){ 
		
		$("#sSC").css("display","none");
		$("#sCC").css("display","none");
		$("#sCF").css("display","none");
		$("#sCT").css("display","none");
		
		var fuero = $("#sFuero").val();
		// alert(fuero);
		
		switch (fuero) {
			case "0": break;
			case "SC": $("#sSC").css("display","block"); break;
			case "CC": $("#sCC").css("display","block"); break;
			case "CF": $("#sCF").css("display","block"); break;
			case "CT": $("#sCT").css("display","block"); break;
		} //
		
  	});	
	
	
	$("#expediente").on({
		
		keydown: function(e){
			var key = e.charCode || e.keyCode || 0;
			//alert(key);
			// allow backspace, tab, delete, arrows, numbers, enter and keypad numbers ONLY
			return (
			  key == 8 ||
			  key == 9 ||
			//  key == 13 ||
			  key == 46 ||
			  (key >= 37 && key <= 40) || 
			  (key >= 48 && key <= 57) ||
			  (key >= 96 && key <= 105) ||
			  key == 109 || // guion medio
			  key == 111 // barra
			);
			//$(this).css("background-color", "lightgray");
		},
		
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			if(key == 13){
				var expe = $(this).val();
				var patron = /^(13\-[0-9]{8}\-[0-9]{1}(\/[0-9]+)*)$|^[0-9]{3,}$|^[0-9]{1,}(\/[0-9]{2})$/g;
				var prueba = patron.test(expe); 
				
				if(prueba === true){
					//$(this).css("background-color", "yellow");
					//validarDatos("listado");
				}
				
				//else{$(this).css("background-color", "red");}
			}  
		  //$(this).val($(this).val().replace(/[^0-9\/\-]/g, ''));
		 
		  
		}  
  	});	
	
});


function resetear(){
	$("#sFuero").val('SC');
	
	$("#sSC").val('SC');
	$("#sSC").css("display","block");
	
	$("#sCC").val('CC');
	$("#sCC").css("display","none");
	
	$("#sCF").val('1CF1');
	$("#sCF").css("display","none");
	
	$("#sCT").val('CT');
	$("#sCT").css("display","none");
	
	$("#sEstado").val("0");
	
	$("#expediente").val("");
	$("#sMes").val("0");
	
	//var yyyy = new Date().getFullYear();	
	//$("#aaaa").val(yyyy);
	
	$("#aaaa").val("");
	$("#esRespuesta").empty();
	
	$("#abm").empty();
	return;
}

// AJAX
var aj_buscar = null;
var aj_subirFS = null;

function ajax_Abortar(){
	if ( aj_buscar  && aj_buscar.readyState !== 4) { aj_buscar.abort(); }
	if ( aj_subirFS  && aj_subirFS.readyState !== 4) { aj_subirFS.abort(); }
}



function buscar(){	

	var accion = "buscar";
	$("#abm").empty();
	$("esRespuesta").empty();	
	var fuero = $("#sFuero").val();
	var tribunal = "";
	switch (fuero) {
		case "SC": tribunal = $("#sSC").val(); break;
		case "CC": tribunal = $("#sCC").val(); break;
		case "CF": tribunal = $("#sCF").val(); break;
		case "CT": tribunal = $("#sCT").val(); break;
		
	} // switch
			
	var estado = $("#sEstado").val();
	var expediente = $("#expediente").val();
	var mes = $("#sMes").val();
	var aaaa = $("#aaaa").val();	
	
	var parametros = "funcion=buscar";
	parametros+= "&fuero=" + encodeURIComponent(fuero);		
	parametros+= "&tribunal=" + encodeURIComponent(tribunal);		
	parametros+= "&expediente=" + encodeURIComponent(expediente);		
	parametros+= "&mes=" + encodeURIComponent(mes);		
	parametros+= "&aaaa=" + encodeURIComponent(aaaa);
	parametros+= "&estado=" + encodeURIComponent(estado);				
	parametros+= "&accion=" + encodeURIComponent(accion);
	
		
	aj_buscar = $.ajax({	
        data: parametros,
        url: 'funciones/inicio.php',
        type: 'POST',
        beforeSend: function () {			
			$("#esRespuesta").text("Buscando...");
        },
        success: function (response) {
            var resp = $.trim(response);
			$("#esRespuesta").html(resp);			
        }
    });

}


function subirFS(fuero,idF,idS,accion){
	
	var parametros = "funcion=subirFS";
	parametros+= "&fuero=" + encodeURIComponent(fuero);
	parametros+= "&idFa=" + encodeURIComponent(idF);		
	parametros+= "&idSu=" + encodeURIComponent(idS);			
	parametros+= "&accion=" + encodeURIComponent(accion);	
	
	
	aj_subirFS = $.ajax({
		data:  parametros,
        url: 'funciones/inicio.php',
		type:  'POST',
		beforeSend: function () {
			$("#abm").html("Procesando..."); 
			$("#esRespuesta").text("Espere...");          
		},
		success: function (response){		
			var resp = response; 
			resp = $.trim(resp); // $fallo_externo."@@".$sum_externo."@@".$msg."@@".$actualizaTesauroInterno;
			var re = resp.split("@@");		
			
			var msg = "<br>Fallo: " + re[0] + " - Sumario: " + re[1];
			msg+= "<br>" + re[2] + "<br>" + re[3] + "<br>";
			$("#abm").html(msg);
			buscar();
		},               
    });	
}

