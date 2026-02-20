//var iniWeb = 'http://www2.jus.mendoza.gov.ar/bib/interno/index.php';
//var valido = false;
$( function() {	
	$("#uname").focus();
});

function verPass(){
	var x = $("#psw");
	var tipo = x.attr("type"); //alert(tipo);
	if(tipo === "password"){ x.attr("type","text"); }
	else{x.attr("type","password"); }
}

function resetPass(){
	$("#datosUser").css("display","none");
	$("#esReset").css("display","block");
	$(".modal-close").css("opacity","1");
	$("#email").focus();
}

function cierraReset(){
	$("#esReset").css("display","none");
	$("#datosUser").css("display","block");
	$(".modal-close").css("opacity","0");
	$("#uname").focus();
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
		
		ajax_Abortar();
		aj_validarUser = $.ajax({	
			data: parametros,
			url: 'funciones/validar.php',
			type: 'POST',
			beforeSend: function () {	
				//$("#modalTop").html("Buscando...");		
				//$("#modalBody").html(espere); 
			},
			success: function (response) {
				var resp = $.trim(response); 
				
				if ( parseInt(resp) === 1 ){
					window.location.assign("https://wwwjuri.jus.mendoza.gov.ar/jur/interno/sc_carga/alta.php"); 	
				} else {
					$("#userMsg").text(resp);
				}
				
				/*
				if ( resp < 1 ){
					if ( resp == -1 ){
						var msg = "ERROR: usuario y/o clave incorrecto!";
					}
					if ( resp == 0 ) {
						var msg = "Usted no tiene los permisos necesarios";
					}
					$("#userMsg").text(msg);
				} else {
					window.location.assign("https://www2.jus.mendoza.gov.ar/jur/interno/sc_carga/alta.php"); 					
				}*/
				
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
		alert("Ingresar email válido");
		$("email").focus();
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
		success: function (response) {
			var resp = $.trim(response);
			$("#correoClave").html(resp);
		}
	});
	
}

