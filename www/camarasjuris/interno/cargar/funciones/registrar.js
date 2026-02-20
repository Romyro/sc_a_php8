
function validarUser(){ 
	// datos ingresados por formularios
	var uname = $('#uname').val();
	var psw = $('#psw').val();
	if(uname != "" && psw != ""){
		var parametros = "funcion=validarUser";			
		parametros+= "&uname=" + encodeURIComponent(uname);
		parametros+= "&psw=" + encodeURIComponent(psw);		
		//alert(parametros)
		
		var response = null;
		response = $.ajax({
			data:  parametros,
			url:  'funciones/registrar.php',
			type:  'POST',
			beforeSend: function () {
				$("#esRespuesta").html("Buscando, espere por favor...");
				if (response !== null) {response.abort(); }                   
			},
			success: function (response){
				
				var resp = response; 
				//var r = resp.split("@@");
				//alert(resp);
				if(resp == 0){
					$('#userMsg').html('<div class="centro">Error en el nombre de usuario o contraseña</div>');
				}
				if(resp != 0){
					$('#id01').css('display','none');
					$('#userMsg').html();
					window.location.assign("http://www2.jus.mendoza.gov.ar/camarasjuris/interno/cargar/index.php")
					//$('#lUser').html = '<i class="fas fa-user"></i> ' + resp; 
					//existeUsuario(resp);
					
				}
				
				
			},
				   
		});


		
		
	} // (uname != "" && psw != "")
}

function resetPass(){
	$('#datosUser').css("display","none");
	$('#esReset').css("display","block");
}

function verPass(){
	var x = document.getElementById("psw");
	if(x.type === "password"){x.type = "text"; }
	else{x.type = "password"; }
}



function esUsuario(accion){	
	//alert(accion); return;
	var email = "";
	if(accion == "veMail"){
		email = $('email').value; 
		if(email == ""){
			alert("Ingresar email válido");
			$('email').focus();
			return;
		}
	}
	
	var parametros = "funcion=esUsuario";	
	parametros+= "&email=" + encodeURIComponent(email);	
	parametros+= "&accion=" + encodeURIComponent(accion);	
	

	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/registrar.php',
		type:  'POST',
		beforeSend: function () {
			$("#esRespuesta").html("Buscando, espere por favor...");
			if (response !== null) {response.abort(); }                   
		},
		success: function (response){
			
			var resp = response; 
			//var r = resp.split("@@");
			//alert(resp);
			if(resp == 0){
				$('#userMsg').html('<div class="centro">Error en el nombre de usuario o contraseña</div>');
			}
			if(resp != 0){
				$('#id01').css('display','none');
				$('#userMsg').html();
				window.location.assign("http://www2.jus.mendoza.gov.ar/camarasjuris/interno/cargar/index.php")
				//$('#lUser').html = '<i class="fas fa-user"></i> ' + resp; 
				//existeUsuario(resp);
				
			}
			
			
		},
			   
	});

	
	
	/*abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "../interno/usuario/funciones/usuario.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText;	
			$('correoClave').innerHTML = resp;
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  */
}



function datosUser(id_user,accion){
	
	var parametros = "funcion=datosUser";	
	parametros+= "&id_user=" + encodeURIComponent(id_user);		
	parametros+= "&accion=" + encodeURIComponent(accion);	
	
	alert(parametros);
	
	//
//	abortarAjax();
//	ajax = crearInstancia();   
//	if(ajax){
//		ajax.abort();
//		var url = "../interno/usuario/funciones/usuario.php";
//		ajax.open("POST",url,true); 
//		ajax.onreadystatechange=function(){
//		if(ajax.readyState==4 && ajax.status==200){
//			var resp = ajax.responseText;	
//			
//			
//			
//		}//(ajax.readyState==4 && ajax.status==200)
//		}//function()
//		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
//		ajax.send(parametros);   
//		return;
//	}//else{alert("No se pudo crear la instancia");}  


}

