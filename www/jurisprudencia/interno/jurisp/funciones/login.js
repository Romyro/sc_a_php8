// JavaScript Document
function validarUsuario(){
	XMLHttp = crearInstancia();
	if (XMLHttp) {
  		var usuario = $('usuario').value; 
  		var clave = $('clave').value;
		url="funciones/login.php?usuario=" + usuario + "&clave=" + clave; //alert(url);
  		XMLHttp.open("GET",url,true)
  		XMLHttp.onreadystatechange=cambiaEstado 
  		XMLHttp.send(null)
 	}else{alert('No se pudo crear la instancia'); }
}

function cambiaEstado(){ 
	if (XMLHttp.readyState==4){// 	alert(XMLHttp.responseText);
		if(XMLHttp.responseText == 1) {
			var usuario = document.getElementById('ip').innerHTML;			
			grabarCookie(usuario);
			respuesta = "Bienvenido !";
			$('form').submit();
		}else 
			if(XMLHttp.responseText == 2){
				var respuesta = "Complete Usuario y Password";		
				$('loguin').style.visibility = "visible";
			}else{
			var respuesta = "Usuario / Password Incorrectos";	
		}
		$('respuesta').innerHTML=respuesta;
 	} 
}