// JavaScript Document


function validarUsuario(){	
	var parametros = "funcion=verifica";
	var usuario = document.getElementById('usuario').value; usuario = usuario.trim();	
	if(usuario!=""){parametros+= "&usuario=" + encodeURIComponent(usuario);		
	}else{
		alert("\nERROR: Ingresar Usuario.\n");
		document.getElementById('usuario').focus();
		return;
	}
  	var clave = document.getElementById('clave').value; clave = clave.trim();
	if(clave!=""){parametros+= "&clave=" + encodeURIComponent(clave);		
	}else{
		alert("\nERROR: Ingresar Clave Correcta.\n");
		document.getElementById('clave').focus();
		return;
	}	
    ajax = crearInstancia();
	if(ajax){
		ajax.abort();
		var url = "funciones/loguin.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp);
				resp = resp.trim();
				var mensaje = " ERROR ";
				if(resp!=""){
					var r = resp.split("@@");
					var can = r[0];
					if(can=="0"){
						mensaje = "ERROR:<br>Usuario / Password Incorrecto"; 
						document.getElementById('respuesta').innerHTML = mensaje; 
						document.getElementById('clave').value="";
						document.getElementById('usuario').focus();
					}
					if(can=="1"){
						mensaje = "BIENVENIDO! " + r[1]; // + " del " + r[2];
						document.getElementById('respuesta').innerHTML = mensaje; 
						var cadena = "usuario=" + usuario + "|tribunal=" + r[2];
						grabarCookie("usuario", cadena);
					}								
				}				
			}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);
		return;
	}else{alert("No se pudo crear la instancia"); }  				
}


