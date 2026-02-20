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
 if (XMLHttp.readyState==4) { 
// 	alert(XMLHttp.responseText);
	if (XMLHttp.responseText == 1) {
		var usuario = document.getElementById('usuario').value;
		var nombre = "usuario";
		grabarCookie(nombre,usuario);
		respuesta = "Bienvenido !";;
		/*document.form.action="carga.php";*/
		document.form.submit();
	
	} else if (XMLHttp.responseText == 2) {
		var respuesta = "Complete Usuario y Password";		
		document.getElementById('loguin').style.visibility = "visible";
		//document.getElementById('mmenu').style.visibility = "hidden";
	} else {
		var respuesta = "Usuario / Password Incorrectos";	
	}
	document.getElementById('respuesta').innerHTML=respuesta;
 } 

}