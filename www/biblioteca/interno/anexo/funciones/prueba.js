// USUARIOS
function buscarUs(idUs,ape,nom,dni,accion){//buscar Usuario
	var parametros = "funcion=buscarUs";
	parametros+= "&id_usuario=" + encodeURIComponent(idUs); 	
	parametros+= "&apellido=" + encodeURIComponent(ape); 
	parametros+= "&nombre=" + encodeURIComponent(nom); 
	parametros+= "&dni=" + encodeURIComponent(dni); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/usuarios.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText;// alert(resp); return
			if(accion=="paraPrestar"){
				var r = resp.split("@@");
				var msg = "";
				var n = "";
				if(r[0]==0){msg = "Usuario Inexistente"; }
				if(r[0]==1){msg = "Usuario: " + r[0]; }
				if(r[0]>1){msg = "Usuarios: " + r[0]; }		
				if($('acordUs').classList){ n = $('acordUs').parentNode.classList.contains("open"); }
				else{ n = /\bopen\b/g.test($('acordUs').parentNode.className); 				}
				
				if(r[0]>0){	
					if(n===false){$('acordUs').click(); }
				}else{
					if(n===true){$('acordUs').click();}
				}				
				$('acordUs').innerText = msg; 
				$('losUs').innerHTML = r[1];				
				return;
			}//paraPrestar
			
			
			
			
			
			
			if(accion=="listarDevolver"){
				$('esRespuesta').innerHTML = resp;
				return;
			}//listarDevolver
			
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
}
