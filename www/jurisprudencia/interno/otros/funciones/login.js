// JavaScript Document
function validarUsuario() {
	 var usuario = document.getElementById('usuario').value;
  	 var clave = document.getElementById('clave').value;
	 if(usuario!="" && clave!=""){	 
		 ajax = crearInstancia();
		 if(ajax){
  			 url="funciones/login.php?usuario=" + usuario + "&clave=" + clave;
			 // alert(url);
			  ajax.open("GET",url,true)
			  ajax.onreadystatechange=cambiaEstado 
			  ajax.send(null)
		 }else {
		 	alert('No se pudo crear la instancia');
		 }
	 }else{
		 var respuesta = "Ingresar Usuario y Pass.";
		 document.getElementById('respuesta').innerHTML = respuesta;
	 }
}

function cambiaEstado() { 
 if (ajax.readyState==4) {  	//$estado."@@".$juz."@@".$cir;
	var resp = ajax.responseText;  //alert(resp); return;
	if(resp!=""){//$estado."@@".$rol."@@".$circunscripcion."@@".$breve."@@".$nombre;
		//re = resp.replace(/\r/g, ""); re = resp.replace(/\n/g, "");
		var re = resp.split("@@");
		var estado = re[0];		
		var rol = re[1];
		var circ = re[2];		
		var breve = re[3];		
		var tribunal = re[4];
		var graba = false;
		if(estado==1){
			var usuario = document.getElementById('usuario').value;
			//var clave = document.getElementById('clave').value;
			var datosCookie = "usuario=" + usuario;
			datosCookie+= "&tribunal=" + tribunal;
			datosCookie+= "&circ=" + circ;
			datosCookie+= "&breve=" + breve;
			datosCookie+= "&rol=" + rol;
			var respuesta= "Bienvenido!";
			var graba = grabarCookie(datosCookie);
			if(true==graba){
				if(rol==1){document.getElementById('f1').action = "index.php"; }
				if(rol==2){document.getElementById('f1').action = "consulta.php"; }
				document.getElementById('f1').submit();
			}			
		}else if(estado==2){//estado==1
			var respuesta = "Complete Usuario y Password";		
		
		}else{
			var respuesta = "Usuario / Password Incorrectos";	
		}
		document.getElementById('respuesta').innerHTML=respuesta;
	}//resp!=""
	
 } 

}