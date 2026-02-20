// JavaScript Document
//$(document).ready(function(){ // (obsoleto,usar function)
$(function() {	
	resetear();
	
	$("#b_BuscarFS").click(function(){		
		validarDatos("0","listado");
	});
	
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

function irCarga(fallo,sumario,accion){
	
	// Prevenir el comportamiento predeterminado del enlace (navegar a la URL directamente)
	event.preventDefault();
	
	var url = 'https://wwwjuri.jus.mendoza.gov.ar/jur/interno/cargar/alta.php';
	url+= '?fallo=' + fallo + '&sumario=' + sumario + '&accion=' + accion;
	
	var ventanaCorregir = window.open('', 'corregir');
    if (ventanaCorregir && !ventanaCorregir.closed) {
        // La ventana "corregir" ya está abierta, cerrarla
        ventanaCorregir.close();
    }
    // Abrir una nueva ventana con la URL especificada
    ventanaCorregir = window.open(url, 'corregir');
	
}