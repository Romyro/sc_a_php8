// JavaScript Document
function validarUsuario() {
 XMLHttp = crearInstancia();

 if (XMLHttp) {
  usuario = document.form.usuario.value;
  clave = document.form.clave.value;

  url="funciones/login.php?usuario=" + usuario + "&clave=" + clave;
 // alert(url);
  XMLHttp.open("GET",url,true)
  XMLHttp.onreadystatechange=cambiaEstado 
  XMLHttp.send(null)
 } else {
  alert('No se pudo crear la instancia');
 }
}

function cambiaEstado() { 
 var respuesta;
 var r;
 if (XMLHttp.readyState==4) { 
 	//alert(XMLHttp.responseText);
	if (XMLHttp.responseText == 1) {
		var usuario = document.getElementById('usuario').value;
		var nombre = "usuario";
		grabarCookie(nombre,usuario);
		respuesta = "Bienvenido !";;
		document.getElementById('loguin').style.visibility = "hidden";	
		armarMenu();
		
		document.getElementById('derecha').innerHTML = "";
		
		
		return;
	} else if (XMLHttp.responseText == 2) {
		respuesta = "Complete Usuario y Password";		
		document.getElementById('loguin').style.visibility = "visible";
		//document.getElementById('mmenu').style.visibility = "hidden";
	} else {
		respuesta = "Usuario / Password Incorrectos";	
	}
	document.getElementById('respuesta').innerHTML=respuesta;
 } 

}