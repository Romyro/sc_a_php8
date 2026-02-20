$(document).ready(function() {
  
   /* $("#userForm").on("submit", function(event) {
        event.preventDefault(); // Evita el envío del formulario
        validarUser(); // Ejecuta la función de validación
    });*/
	
    $("#uname").on("keydown", function(event) {
        if (event.key === "Enter") { // Verifica si la tecla presionada es "Enter"
            event.preventDefault(); // Evita el envío del formulario
            $("#psw").focus(); // Mueve el foco al campo de contraseña
        }
    });
	
	$("#psw").on("keydown", function(event) {
        if (event.key === "Enter") { // Verifica si la tecla presionada es "Enter"
            event.preventDefault(); // Evita el envío del formulario
            validarUser(); // Llama a la función
        }
    });
});


function verPass(){
	var x = $("#psw");
	var tipo = x.attr("type"); //alert(tipo);
	if(tipo === "password"){ x.attr("type","text"); }
	else{x.attr("type","password"); }
}

function resetPass(){
	$("#psw").val("");
	$("#datosUser").css("display","none");
	$("#esReset").css("display","block");
	$("#email").focus();
	$(".modal-close").css("display","block");
}

function cerrar_resetPass(){
	$("#datosUser").css("display","block");
	$("#esReset").css("display","none");	
	$(".modal-close").css("display","none");
}

// AJAX
var aj_validarUser = null;
var aj_resetearPassword = null;

function ajax_Abortar(){		
	 if ( aj_validarUser  && aj_validarUser.readyState !== 4) { aj_validarUser.abort(); }	
	 if ( aj_resetearPassword  && aj_resetearPassword.readyState !== 4) { aj_resetearPassword.abort(); }
}


function validarUser(){
	var uname = $('#uname').val()
	var psw = $('#psw').val()
	
	if(uname != "" && psw != ""){
		var parametros = "funcion=validarUser";			
		parametros+= "&username=" + encodeURIComponent(uname);
		parametros+= "&pass=" + encodeURIComponent(psw);		
		//alert(parametros); return;
		ajax_Abortar();
		aj_validarUser = $.ajax({	
			data: parametros,
			url: 'funciones/index_validar.php',
			type: 'POST',
			beforeSend: function () {	
				//$("#modalTop").html("Buscando...");		
				//$("#modalBody").html(espere); 
			},
			success: function (response) {
				var resp = $.trim(response); //alert(resp); //return;
				if ( resp == "0" ){
					var msg = "ERROR: usuario y/o clave incorrecto!";
					$("#userMsg").text(msg);
				} else {
					window.location.assign("https://juriscorte.jus.mendoza.gov.ar/jur/interno/carga_sc/menu_sc.php"); 					
				}
				
			}
		});
	} // (uname != "" && psw != "")
}


function resetearPassword(){	
	var email = "";
	email = $("#email").val();
	//var regex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
	var regex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
	if (!regex.test(email)) {
		$("#correoClave").html("Ingresar email válido");
		$("#email").focus();
		return;
	}
	
	var parametros = "funcion=emailResetear";	
	parametros+= "&email=" + encodeURIComponent(email);	
	
	ajax_Abortar();
	aj_resetearPassword = $.ajax({	
		data: parametros,
		url: 'funciones/usuario.php',
		type: 'POST',
		beforeSend: function () {	
			//$("#modalTop").html("Buscando...");		
			//$("#modalBody").html(espere); 
		},
		success: function (response) { //alert(response);
			var resp = response.trim();
			$("#correoClave").html(resp);
		}
	});
	
}

