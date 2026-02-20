
function resetPass(){
	$('datosUser').style.display = "none";
	$('esReset').style.display = "block";
}

function verPass(){
	var x = $("psw");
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
	
	abortarAjax();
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
	}//else{alert("No se pudo crear la instancia");}  
}



function datosUser(id_user,accion){
	
	var parametros = "funcion=datosUser";	
	parametros+= "&id_user=" + encodeURIComponent(id_user);	
	parametros+= "&accion=" + encodeURIComponent(accion);	
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "../interno/usuario/funciones/usuario.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText;	
			
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  


}

