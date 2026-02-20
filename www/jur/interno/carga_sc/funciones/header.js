$( function() {	    
	armar_header();	
});

// AJAX
var aj_armar_header = null;
var aj_logout = null;

function ajax_Abortar(){		
	 if ( aj_armar_header  && aj_armar_header.readyState !== 4) { aj_armar_header.abort(); }	
	 if ( aj_logout  && aj_logout.readyState !== 4) { aj_logout.abort(); }	
}


function armar_header(){	
	var parametros = "funcion=armar_header";	
	ajax_Abortar();
	aj_validarUser = $.ajax({	
		data: parametros,
		url: '../carga_sc/funciones/header.php',
		type: 'POST',
		beforeSend: function () {
			//$("#modalBody").html(espere); 
		},
		success: function (response) {
			var resp = $.trim(response); //alert(resp); //return;
			$('body').prepend(resp);
			
			if ( $('header').length > 0 ){
				$('.header-right').append('<a href="#" id="logoutBtn"><i class="fa-solid fa-right-from-bracket"></i> Salir</a>');
				$('#logoutBtn').on('click', function(event) {
        			event.preventDefault();
        			logout();
    			});
				
				if ( $("#menu_responsive").length ){				
					$("#menu_responsive").click(function(){
						$("#navMenu").toggle(); // Alterna la visibilidad del menú
					});
				}
			}
		}
	});
}


function logout(){
    ajax_Abortar();
	aj_logout = $.ajax({	
	//$.ajax({
		data: 'funcion=logout',
		url: '../carga_sc/funciones/logout.php',
		type: 'POST',
		dataType: 'json',
		success: function(response) {
			if (response.status === 'success') {
				alert('Sesión cerrada correctamente.');
				// Redireccionar a la página de inicio, por ejemplo
				window.location.href = 'https://juriscorte.jus.mendoza.gov.ar/jur/interno/carga_sc/index_sc.php';
			} else {
				alert('Hubo un problema al cerrar la sesión.');
			}
		},
		error: function(xhr, status, error) {
			console.error(xhr.responseText);
		}
	});
}
