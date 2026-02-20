// UNIDADES

function buscarUn(inv,ubi,aut,tit,accion){//buscar Unidad
	var parametros = "funcion=buscarUn";
	parametros+= "&inventario=" + encodeURIComponent(inv); 
	//parametros+= "&ubicacion=" + encodeURIComponent(ubi); 
	parametros+= "&autor=" + encodeURIComponent(aut); 
	parametros+= "&titulo=" + encodeURIComponent(tit); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busquedas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; alert(resp); return;
			/*var r = resp.replace(/\n/ig,"");				
			if(r==""){r = "Sin Coincidencias"; }
			else{
				if(r==0){r="La Unidad NO existe"; }
				else{r=resp; }
			}
				
			*/
			
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
}


// USUARIOS
function buscarUs(idU,ape,nom,dni,accion){//buscar Usuario
	var parametros = "funcion=buscarUs";
	parametros+= "&id_usuario=" + encodeURIComponent(idU); 	
	parametros+= "&apellido=" + encodeURIComponent(ape); 
	parametros+= "&nombre=" + encodeURIComponent(nom); 
	parametros+= "&dni=" + encodeURIComponent(dni); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busquedas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			
			var resp = ajax.responseText;
			//$('esRespuesta').innerHTML = resp;
			if(accion=="listarDevolverU"){
				var r = resp.split("@@");
				var msg = '<div class="cantidad">';
				if(r[0]==0){msg+= "Sin Coincidencias"; }
				if(r[0]==1){msg+= ""; }
				if(r[0]>1){msg+= "Coincidencias: " + r[0]; }
				msg+= '</div>';
				
				if(r[0]>0){
					msg+= '<div class="listado">' + r[1] + '</div>';	
				}
				
				$('esRespuesta').innerHTML = msg;
			}//accion=="listarDevolver"
						
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
}


// PRESTAMOS



function buscarPU(idP,idU,fec,inv,accion){
	//var m = "idPr= " + idPr + "\n";
	//m+= "idUs= " + idUs + "\n";
	//m+= "fec= " + fec + "\n";
	//m+= "inv= " + inv + "\n";
	//m+= "accion= " + accion + "\n";
	//alert(m); return;	
	//$('buscando').style.display = "block";	
	//$('esRespuesta').innerHTML = "";
	var msg = "";
	var Us = "";
	if(accion=="listarDevolverPU"){
		if(idU > 0){
			$('inventario').value = "";
			var id_aux = "u" + idU;
			var usuario  = $(id_aux).innerText; 
			Us = usuario.split("-");	
		}
	
	}//(accion=="listarDevolverPU")
	
	
	
	var parametros = "funcion=buscarPU";	
	parametros+= "&id_prestamo=" + encodeURIComponent(idP); 
	parametros+= "&id_usuario=" + encodeURIComponent(idU); 
	parametros+= "&fecha=" + encodeURIComponent(fec); 
	parametros+= "&inventario=" + encodeURIComponent(inv); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busquedas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			//$('buscando').style.display = "none";
			var resp = ajax.responseText; //alert(resp); // return;			
			var r = resp.replace(/\n/ig,"");
			if(r==""){
				if(idU > 0){msg+= Us[0] + " NO registra préstamos a su nombre "; }
				if(inv > 0){msg+= "Inventario: " + inv + " NO está prestado "; }
			}
			$('esRespuesta').innerHTML = msg + r;
		
			return;
		
		
			if(r==""){r = "Sin Coincidencias"; }
			
			if(accion=="todos"){$('todos').innerHTML = r; }
			else{
				$('esRespuesta').innerHTML = r; 
			}//return;
			if(accion=="listarUs"){
			}//(accion=="listarUs")
			//var r = resp.split("@@");			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
}
