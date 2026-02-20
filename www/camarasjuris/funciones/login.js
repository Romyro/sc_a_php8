// JavaScript Document
function validarUsuario(){		
	var usuario = document.getElementById('usuario').value;
  	var clave = document.getElementById('clave').value;
    ajax = crearInstancia();   
    if(ajax){
		ajax.abort();
		var url = "login.php?usuario=" + usuario + "&clave=" + clave;
		ajax.open("GET",url,true);
		ajax.onreadystatechange = function() {
			if((ajax.readyState==4) && (ajax.status==200)){
				var resp = ajax.responseText;
				if(resp=='1'){
					var nombre = "usuario";
					grabarCookie(nombre,usuario);
					respuesta = "Bienvenido !";;
					//document.getElementById('esLoguin').style.visibility = "hidden";				
				}else if(resp == '2'){
					respuesta = "Complete Usuario y Password";		
					//document.getElementById('esLoguin').style.visibility = "visible";
					//document.getElementById('mmenu').style.visibility = "hidden";
				}else{respuesta = "Usuario / Password Incorrectos";	}				
				document.getElementById('respuesta').innerHTML=respuesta;
			}// (ajax.readyState==4) && (ajax.status==200)
		}// function()
		ajax.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
		ajax.send(null);
		return;
	}else{alert("No se pudo crear la instancia");}       
}


/*function validarUsuario() {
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
	if (XMLHttp.responseText == '1') {
		var usuario = document.getElementById('usuario').value;
		var nombre = "usuario";
		grabarCookie(nombre,usuario);
		respuesta = "Bienvenido !";;
		document.getElementById('esLoguin').style.visibility = "hidden";				
		return;
	} else if (XMLHttp.responseText == '2') {
		respuesta = "Complete Usuario y Password";		
		document.getElementById('esLoguin').style.visibility = "visible";
		//document.getElementById('mmenu').style.visibility = "hidden";
	} else {
		respuesta = "Usuario / Password Incorrectos";	
	}
	document.getElementById('respuesta').innerHTML=respuesta;
 } 

}
*/